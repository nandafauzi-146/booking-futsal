<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FutsalBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_auth_pages_and_root_redirects_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke FutsalHub')
            ->assertSee('data-toggle-password', false)
            ->assertSee('Tampilkan password');
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Daftar akun')
            ->assertSee('Buat akun untuk memesan lapangan.')
            ->assertSee('Tampilkan password');
    }

    public function test_user_can_register_and_password_is_hashed(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Ayu',
            'email' => 'ayu@example.test',
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('fields.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'ayu@example.test',
            'role' => 'user',
        ]);
        $this->assertTrue(Hash::check('rahasia123', User::where('email', 'ayu@example.test')->firstOrFail()->password));
    }

    public function test_admin_and_user_are_redirected_to_their_own_dashboard_after_login(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password')]);
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('fields.index'));

        auth()->logout();

        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);
        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->get(route('admin.schedule.index'))
            ->assertForbidden();
    }

    public function test_user_can_filter_active_fields(): void
    {
        $user = User::factory()->create();
        Field::create([
            'name' => 'Lapangan Vinyl',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        Field::create([
            'name' => 'Lapangan Rumput',
            'type' => 'rumput sintetis',
            'price_per_hour' => 140000,
            'is_active' => true,
        ]);
        Field::create([
            'name' => 'Lapangan Nonaktif',
            'type' => 'vinyl',
            'price_per_hour' => 50000,
            'is_active' => false,
        ]);

        $this->actingAs($user)
            ->get(route('fields.index', ['type' => 'vinyl', 'max_price' => 110000]))
            ->assertOk()
            ->assertSee('class="sidebar"', false)
            ->assertSee('Menu pengguna')
            ->assertSee('aria-controls="user-nav"', false)
            ->assertSee('Keluar')
            ->assertSee('data-confirm="Yakin ingin keluar?"', false)
            ->assertSee('data-label="Keluar"', false)
            ->assertSee('data-confirm-description="Anda perlu masuk kembali untuk menggunakan akun."', false)
            ->assertSee('Lapangan Vinyl')
            ->assertDontSee('Lapangan Rumput')
            ->assertDontSee('Lapangan Nonaktif');
    }

    public function test_user_can_book_a_free_period_and_server_calculates_total(): void
    {
        $user = User::factory()->create();
        $field = Field::create([
            'name' => 'Lapangan A',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        $date = today()->addDay()->toDateString();

        $this->actingAs($user)
            ->post(route('bookings.store', $field), [
                'booking_date' => $date,
                'start_time' => '18:00',
                'end_time' => '20:00',
            ])
            ->assertRedirect(route('bookings.history'));

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'field_id' => $field->id,
            'booking_date' => $date,
            'start_time' => '18:00',
            'end_time' => '20:00',
            'total_price' => 200000,
            'status' => Booking::STATUS_PENDING,
        ]);

        $this->get(route('bookings.history'))
            ->assertOk()
            ->assertSee('Lapangan A')
            ->assertSee('Menunggu')
            ->assertDontSee('>pending<', false);
    }

    public function test_overlapping_booking_is_rejected_but_adjacent_booking_is_allowed(): void
    {
        $user = User::factory()->create();
        $field = Field::create([
            'name' => 'Lapangan A',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        $date = today()->addDay()->toDateString();
        Booking::create([
            'user_id' => $user->id,
            'field_id' => $field->id,
            'booking_date' => $date,
            'start_time' => '18:00',
            'end_time' => '19:00',
            'total_price' => 100000,
        ]);

        $this->actingAs($user)
            ->from(route('bookings.create', ['field' => $field, 'date' => $date]))
            ->post(route('bookings.store', $field), [
                'booking_date' => $date,
                'start_time' => '18:00',
                'end_time' => '20:00',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('start_time');

        $this->post(route('bookings.store', $field), [
            'booking_date' => $date,
            'start_time' => '19:00',
            'end_time' => '20:00',
        ])->assertRedirect(route('bookings.history'));

        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_user_cannot_book_a_slot_after_admin_confirms_an_existing_booking(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $field = Field::create([
            'name' => 'Lapangan A',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        $date = today()->addDay()->toDateString();
        $booking = Booking::create([
            'user_id' => User::factory()->create()->id,
            'field_id' => $field->id,
            'booking_date' => $date,
            'start_time' => '18:00',
            'end_time' => '20:00',
            'total_price' => 200000,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.status', $booking), ['status' => Booking::STATUS_CONFIRMED])
            ->assertRedirect();

        $this->actingAs($user)
            ->get(route('bookings.create', ['field' => $field, 'date' => $date]))
            ->assertOk()
            ->assertSee('data-h="18" aria-pressed="false" disabled', false)
            ->assertSee('data-h="19" aria-pressed="false" disabled', false);

        $this->from(route('bookings.create', ['field' => $field, 'date' => $date]))
            ->post(route('bookings.store', $field), [
                'booking_date' => $date,
                'start_time' => '19:00',
                'end_time' => '21:00',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_CONFIRMED,
        ]);
    }

    public function test_user_can_cancel_only_their_own_pending_booking(): void
    {
        $user = User::factory()->create();
        $field = Field::create([
            'name' => 'Lapangan A',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        $booking = Booking::create([
            'user_id' => $user->id,
            'field_id' => $field->id,
            'booking_date' => today()->addDay()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '19:00',
            'total_price' => 100000,
        ]);

        $this->actingAs($user)
            ->patch(route('bookings.cancel', $booking))
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_CANCELLED,
        ]);

        $this->get(route('bookings.history'))
            ->assertOk()
            ->assertSee('Dibatalkan')
            ->assertDontSee('>cancelled<', false);
    }

    public function test_admin_can_access_dashboard_and_confirm_booking(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['phone' => '081234567890']);
        $field = Field::create([
            'name' => 'Lapangan A',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        $booking = Booking::create([
            'user_id' => $user->id,
            'field_id' => $field->id,
            'booking_date' => today()->addDay()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '19:00',
            'total_price' => 100000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Booking menunggu')
            ->assertSee('Menunggu')
            ->assertDontSee('Kalender lapangan')
            ->assertDontSee('Semua booking');
        $this->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('Lapangan A')
            ->assertSee(route('admin.bookings.show', $booking), false)
            ->assertSee('data-confirm="Hapus booking ini?"', false)
            ->assertSee('Menunggu')
            ->assertSee('value="confirmed"', false)
            ->assertSee('Klik untuk konfirmasi booking')
            ->assertDontSee('status-next')
            ->assertDontSee('<dialog', false)
            ->assertDontSee('<select name="status"', false);
        $this->get(route('admin.fields.index'))
            ->assertOk()
            ->assertSee('data-confirm="Hapus lapangan ini?"', false);
        $this->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee('Detail Booking')
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee($user->phone)
            ->assertSee($field->name)
            ->assertSee('18:00–19:00')
            ->assertSee('Menunggu')
            ->assertSee('Rp 100.000');
        $this->patch(route('admin.bookings.status', $booking), ['status' => Booking::STATUS_CONFIRMED])
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $this->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('value="cancelled"', false)
            ->assertSee('Klik untuk batalkan booking')
            ->assertSee('Dikonfirmasi');

        $this->patch(route('admin.bookings.status', $booking), ['status' => Booking::STATUS_CANCELLED])
            ->assertRedirect();

        $this->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee('value="confirmed"', false)
            ->assertSee('Klik untuk aktifkan booking');
    }

    public function test_admin_cannot_reactivate_a_booking_that_overlaps_an_active_booking(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $field = Field::create([
            'name' => 'Lapangan A',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        $date = today()->addDay()->toDateString();
        Booking::create([
            'user_id' => $user->id,
            'field_id' => $field->id,
            'booking_date' => $date,
            'start_time' => '18:00',
            'end_time' => '20:00',
            'total_price' => 200000,
            'status' => Booking::STATUS_CONFIRMED,
        ]);
        $cancelledBooking = Booking::create([
            'user_id' => $user->id,
            'field_id' => $field->id,
            'booking_date' => $date,
            'start_time' => '19:00',
            'end_time' => '21:00',
            'total_price' => 200000,
            'status' => Booking::STATUS_CANCELLED,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.status', $cancelledBooking), ['status' => Booking::STATUS_CONFIRMED])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('bookings', [
            'id' => $cancelledBooking->id,
            'status' => Booking::STATUS_CANCELLED,
        ]);
    }

    public function test_admin_can_view_calendar_with_booked_slots_and_edit_a_booking_schedule(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $field = Field::create([
            'name' => 'Lapangan A',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        $date = today()->addDay()->toDateString();
        $booking = Booking::create([
            'user_id' => $user->id,
            'field_id' => $field->id,
            'booking_date' => $date,
            'start_time' => '18:00',
            'end_time' => '20:00',
            'total_price' => 200000,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.schedule.index', [
                'month' => substr($date, 0, 7),
                'field_id' => $field->id,
                'date' => $date,
            ]))
            ->assertOk()
            ->assertSee('Jadwal Lapangan')
            ->assertSee($user->name)
            ->assertSee('13 dari 15 slot masih kosong')
            ->assertSee(route('admin.bookings.edit', $booking), false);

        $this->get(route('admin.bookings.edit', $booking))
            ->assertOk()
            ->assertSee('Edit Jadwal Booking')
            ->assertSee($user->name)
            ->assertSee($field->name);
    }

    public function test_admin_can_move_a_booking_but_cannot_save_a_conflicting_schedule(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $field = Field::create([
            'name' => 'Lapangan A',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        $newField = Field::create([
            'name' => 'Lapangan B',
            'type' => 'interlock',
            'price_per_hour' => 125000,
            'is_active' => true,
        ]);
        $date = today()->addDay()->toDateString();
        $booking = Booking::create([
            'user_id' => $user->id,
            'field_id' => $field->id,
            'booking_date' => $date,
            'start_time' => '18:00',
            'end_time' => '19:00',
            'total_price' => 100000,
            'status' => Booking::STATUS_PENDING,
        ]);
        Booking::create([
            'user_id' => User::factory()->create()->id,
            'field_id' => $field->id,
            'booking_date' => $date,
            'start_time' => '19:00',
            'end_time' => '20:00',
            'total_price' => 100000,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.bookings.update', $booking), [
                'field_id' => $field->id,
                'booking_date' => $date,
                'start_time' => '19:00',
                'end_time' => '20:00',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('booking_date');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'field_id' => $field->id,
            'start_time' => '18:00',
            'end_time' => '19:00',
            'total_price' => 100000,
        ]);

        $this->put(route('admin.bookings.update', $booking), [
            'field_id' => $newField->id,
            'booking_date' => $date,
            'start_time' => '20:00',
            'end_time' => '22:00',
        ])->assertRedirect(route('admin.bookings.show', $booking));

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'user_id' => $user->id,
            'field_id' => $newField->id,
            'booking_date' => $date,
            'start_time' => '20:00',
            'end_time' => '22:00',
            'total_price' => 250000,
            'status' => Booking::STATUS_PENDING,
        ]);
    }

    public function test_user_cannot_cancel_another_users_booking(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $field = Field::create([
            'name' => 'Lapangan A',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        $booking = Booking::create([
            'user_id' => $anotherUser->id,
            'field_id' => $field->id,
            'booking_date' => today()->addDay()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '19:00',
            'total_price' => 100000,
        ]);

        $this->actingAs($user)
            ->patch(route('bookings.cancel', $booking))
            ->assertForbidden();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => Booking::STATUS_PENDING,
        ]);
    }

    public function test_non_admin_cannot_view_admin_booking_details(): void
    {
        $user = User::factory()->create();
        $field = Field::create([
            'name' => 'Lapangan A',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        $booking = Booking::create([
            'user_id' => $user->id,
            'field_id' => $field->id,
            'booking_date' => today()->addDay()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '19:00',
            'total_price' => 100000,
        ]);

        $this->actingAs($user)
            ->get(route('admin.bookings.show', $booking))
            ->assertForbidden();

        $this->get(route('admin.bookings.edit', $booking))
            ->assertForbidden();
    }

    public function test_admin_can_manage_field_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->get(route('admin.fields.create'))
            ->assertOk()
            ->assertSee('Tambah Lapangan');
        $this->post(route('admin.fields.store'), [
            'name' => 'Lapangan Baru',
            'type' => 'interlock',
            'price_per_hour' => 80000,
            'description' => 'Lapangan indoor',
            'is_active' => '1',
        ])
            ->assertRedirect(route('admin.fields.index'));

        $field = Field::where('name', 'Lapangan Baru')->firstOrFail();
        $this->assertTrue($field->is_active);

        $this->put(route('admin.fields.update', $field), [
            'name' => 'Lapangan Diperbarui',
            'type' => 'vinyl',
            'price_per_hour' => 90000,
            'is_active' => '1',
        ])->assertRedirect(route('admin.fields.index'));

        $this->assertDatabaseHas('fields', ['id' => $field->id, 'name' => 'Lapangan Diperbarui']);
    }

    public function test_admin_can_delete_a_field_and_its_bookings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $field = Field::create([
            'name' => 'Lapangan Hapus',
            'type' => 'vinyl',
            'price_per_hour' => 100000,
            'is_active' => true,
        ]);
        $booking = Booking::create([
            'user_id' => $user->id,
            'field_id' => $field->id,
            'booking_date' => today()->addDay()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '19:00',
            'total_price' => 100000,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.fields.destroy', $field))
            ->assertRedirect();

        $this->assertDatabaseMissing('fields', ['id' => $field->id]);
        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }
}
