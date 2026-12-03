<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'field_id' => ['nullable', 'integer', Rule::exists('fields', 'id')],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $month = $filters['month'] ?? today()->format('Y-m');
        $monthStart = Carbon::createFromFormat('!Y-m', $month);
        $monthEnd = $monthStart->copy()->endOfMonth();
        $fields = Field::query()->orderByDesc('is_active')->orderBy('name')->get();
        $defaultField = $fields->firstWhere('is_active', true) ?? $fields->first();
        $selectedFieldId = isset($filters['field_id'])
            ? (int) $filters['field_id']
            : $defaultField?->id;
        $selectedField = $fields->firstWhere('id', $selectedFieldId);
        $selectedDate = isset($filters['date']) && str_starts_with($filters['date'], $month)
            ? $filters['date']
            : ($month === today()->format('Y-m') ? today()->toDateString() : $monthStart->toDateString());
        $calendarStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);
        $calendarDates = [];

        for ($date = $calendarStart->copy(); $date->lte($calendarEnd); $date->addDay()) {
            $calendarDates[] = $date->copy();
        }

        $bookingsByDate = collect();

        if ($selectedField !== null) {
            $bookingsByDate = Booking::query()
                ->with('user')
                ->active()
                ->where('field_id', $selectedField->id)
                ->whereBetween('booking_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
                ->orderBy('booking_date')
                ->orderBy('start_time')
                ->get()
                ->groupBy(fn (Booking $booking): string => $booking->booking_date->toDateString());
        }

        $selectedDateBookings = $bookingsByDate->get($selectedDate, collect());
        $slots = collect(Booking::HOURS)->map(function (int $hour) use ($selectedDateBookings): array {
            $booking = $selectedDateBookings->first(
                fn (Booking $booking): bool => (int) substr($booking->start_time, 0, 2) <= $hour
                    && (int) substr($booking->end_time, 0, 2) > $hour,
            );

            return [
                'hour' => $hour,
                'booking' => $booking,
            ];
        });

        return view('admin.schedule.index', [
            'fields' => $fields,
            'selectedField' => $selectedField,
            'month' => $month,
            'monthStart' => $monthStart,
            'monthEnd' => $monthEnd,
            'selectedDate' => $selectedDate,
            'calendarDates' => $calendarDates,
            'bookingsByDate' => $bookingsByDate,
            'selectedDateBookings' => $selectedDateBookings,
            'slots' => $slots,
            'availableSlotCount' => $selectedField?->is_active ? $slots->whereNull('booking')->count() : 0,
            'previousMonth' => $monthStart->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $monthStart->copy()->addMonth()->format('Y-m'),
        ]);
    }
}
