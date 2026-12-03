<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(Booking::STATUSES)],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $bookings = Booking::with(['user', 'field'])
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->whereHas(
                'user',
                fn ($users) => $users->where('name', 'like', '%'.$search.'%'),
            ))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['date'] ?? null, fn ($query, $date) => $query->whereDate('booking_date', $date))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'statuses' => Booking::STATUSES,
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'field']);

        $duration = (int) substr($booking->end_time, 0, 2) - (int) substr($booking->start_time, 0, 2);

        return view('admin.bookings.show', [
            'booking' => $booking,
            'duration' => $duration,
        ]);
    }

    public function edit(Booking $booking): View
    {
        return view('admin.bookings.edit', [
            'booking' => $booking,
            'fields' => Field::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'field_id' => ['required', 'integer', Rule::exists('fields', 'id')->where('is_active', true)],
            'booking_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', Rule::in(Booking::startSlots())],
            'end_time' => ['required', Rule::in(Booking::endSlots()), 'after:start_time'],
        ], [
            'field_id.required' => 'Pilih lapangan.',
            'field_id.exists' => 'Lapangan tidak tersedia.',
            'booking_date.required' => 'Tanggal wajib diisi.',
            'booking_date.date_format' => 'Format tanggal tidak valid.',
            'booking_date.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'start_time.required' => 'Pilih jam mulai.',
            'start_time.in' => 'Jam mulai tidak valid.',
            'end_time.required' => 'Pilih jam selesai.',
            'end_time.in' => 'Jam selesai tidak valid.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $updateError = DB::transaction(function () use ($booking, $data): ?string {
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            $fieldIds = collect([$lockedBooking->field_id, (int) $data['field_id']])
                ->unique()
                ->sort()
                ->values();
            $lockedFields = Field::query()
                ->whereKey($fieldIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $field = $lockedFields->get((int) $data['field_id']);

            if (! $field?->is_active) {
                return 'field';
            }

            $conflictExists = Booking::overlapping(
                (int) $data['field_id'],
                $data['booking_date'],
                $data['start_time'],
                $data['end_time'],
                $lockedBooking->id,
            )->exists();

            if ($conflictExists) {
                return 'conflict';
            }

            $duration = (int) substr($data['end_time'], 0, 2) - (int) substr($data['start_time'], 0, 2);

            $lockedBooking->update([
                'field_id' => $field->id,
                'booking_date' => $data['booking_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'total_price' => $duration * $field->price_per_hour,
            ]);

            return null;
        });

        if ($updateError !== null) {
            $message = $updateError === 'field'
                ? 'Lapangan sudah tidak tersedia. Pilih lapangan lain.'
                : 'Jadwal tersebut sudah terbooking. Pilih tanggal atau jam lain.';

            return back()->withInput()->withErrors(['booking_date' => $message]);
        }

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Jadwal booking diperbarui.');
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Booking::STATUSES)],
        ]);

        $hasConflict = DB::transaction(function () use ($booking, $data): bool {
            $lockedBooking = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            Field::query()->lockForUpdate()->findOrFail($lockedBooking->field_id);

            if ($data['status'] === Booking::STATUS_CANCELLED) {
                $lockedBooking->update($data);

                return false;
            }

            $conflictExists = Booking::overlapping(
                $lockedBooking->field_id,
                $lockedBooking->booking_date->toDateString(),
                $lockedBooking->start_time,
                $lockedBooking->end_time,
                $lockedBooking->id,
            )
                ->exists();

            if ($conflictExists) {
                return true;
            }

            $lockedBooking->update($data);

            return false;
        });

        if ($hasConflict) {
            return back()->withErrors([
                'status' => 'Status tidak dapat diaktifkan karena jadwal bertabrakan dengan booking lain.',
            ]);
        }

        return back()->with('success', 'Status booking diperbarui.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return back()->with('success', 'Booking dihapus.');
    }
}
