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

            $conflictExists = Booking::active()
                ->where('field_id', $lockedBooking->field_id)
                ->whereDate('booking_date', $lockedBooking->booking_date)
                ->where('id', '!=', $lockedBooking->id)
                ->where('start_time', '<', $lockedBooking->end_time)
                ->where('end_time', '>', $lockedBooking->start_time)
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
