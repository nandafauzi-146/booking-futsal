<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Field;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function create(Request $request, Field $field): View
    {
        abort_unless($field->is_active, 404);

        $requestedDate = old('booking_date', $request->query('date', today()->toDateString()));
        $dateValidator = Validator::make(
            ['date' => is_string($requestedDate) ? $requestedDate : ''],
            ['date' => ['date_format:Y-m-d', 'after_or_equal:today']],
        );
        $date = $dateValidator->passes() ? $requestedDate : today()->toDateString();

        $taken = [];
        $bookings = Booking::active()
            ->where('field_id', $field->id)
            ->whereDate('booking_date', $date)
            ->get(['start_time', 'end_time']);

        foreach ($bookings as $booking) {
            for ($hour = (int) substr($booking->start_time, 0, 2); $hour < (int) substr($booking->end_time, 0, 2); $hour++) {
                $taken[] = $hour;
            }
        }

        return view('bookings.create', [
            'field' => $field,
            'date' => $date,
            'hours' => Booking::HOURS,
            'taken' => $taken,
        ]);
    }

    public function store(Request $request, Field $field): RedirectResponse
    {
        abort_unless($field->is_active, 404);

        $data = $request->validate([
            'booking_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', Rule::in(Booking::startSlots())],
            'end_time' => ['required', Rule::in(Booking::endSlots()), 'after:start_time'],
        ], [
            'booking_date.required' => 'Tanggal wajib diisi.',
            'booking_date.date_format' => 'Format tanggal tidak valid.',
            'booking_date.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'start_time.required' => 'Pilih jam bermain pada jadwal.',
            'start_time.in' => 'Jam mulai tidak valid.',
            'end_time.required' => 'Pilih jam bermain pada jadwal.',
            'end_time.in' => 'Jam selesai tidak valid.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $booking = DB::transaction(function () use ($data, $field, $request): ?Booking {
            $lockedField = Field::query()->lockForUpdate()->findOrFail($field->id);
            abort_unless($lockedField->is_active, 404);

            $conflictExists = Booking::active()
                ->where('field_id', $lockedField->id)
                ->whereDate('booking_date', $data['booking_date'])
                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time'])
                ->exists();

            if ($conflictExists) {
                return null;
            }

            $duration = (int) substr($data['end_time'], 0, 2) - (int) substr($data['start_time'], 0, 2);

            return Booking::create([
                'user_id' => $request->user()->id,
                'field_id' => $lockedField->id,
                'booking_date' => $data['booking_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'total_price' => $duration * $lockedField->price_per_hour,
                'status' => Booking::STATUS_PENDING,
            ]);
        });

        if ($booking === null) {
            return back()
                ->withErrors(['start_time' => 'Jadwal sudah dibooking, pilih jam lain.'])
                ->withInput();
        }

        return redirect()->route('bookings.history')
            ->with('success', 'Booking berhasil, menunggu konfirmasi admin.');
    }

    public function history(Request $request): View
    {
        $bookings = Booking::query()
            ->with('field')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('bookings.history', compact('bookings'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        DB::transaction(function () use ($request, $booking): void {
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            abort_unless($lockedBooking->user_id === $request->user()->id, 403);
            abort_unless($lockedBooking->status === Booking::STATUS_PENDING, 403, 'Hanya booking pending yang bisa dibatalkan.');

            $lockedBooking->update(['status' => Booking::STATUS_CANCELLED]);
        });

        return back()->with('success', 'Booking dibatalkan.');
    }
}
