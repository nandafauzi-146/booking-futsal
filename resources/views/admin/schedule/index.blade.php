@extends('layouts.app')

@section('title', 'Kalender Jadwal Lapangan | FutsalHub')

@section('content')
    <div class="ph">
        <div>
            <h1>Jadwal Lapangan</h1>
            <p>Lihat ketersediaan harian dan atur jadwal booking.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="btn o">Data Booking</a>
    </div>

    @if($fields->isEmpty())
        <div class="empty-state">
            <span class="empty-icon"><x-icon name="grid"/></span>
            <h2>Belum ada lapangan</h2>
            <p>Tambahkan lapangan sebelum mengatur jadwal.</p>
            <a class="btn s" href="{{ route('admin.fields.create') }}"><x-icon name="plus"/>Tambah lapangan</a>
        </div>
    @else
        <form class="card schedule-filters" method="GET" action="{{ route('admin.schedule.index') }}">
            <div class="fg">
                <label class="l" for="schedule-field">Lapangan</label>
                <select id="schedule-field" name="field_id">
                    @foreach($fields as $field)
                        <option value="{{ $field->id }}" @selected($selectedField?->id === $field->id)>
                            {{ $field->name }}{{ $field->is_active ? '' : ' (nonaktif)' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="date" value="{{ $selectedDate }}">
            <button type="submit" class="btn s">Tampilkan Jadwal</button>
        </form>

        @if($selectedField)
            <section class="card schedule-calendar" aria-label="Kalender jadwal {{ $selectedField->name }}">
                <div class="calendar-heading">
                    <div>
                        <span class="detail-eyebrow">Kalender ketersediaan</span>
                        <h2>{{ $selectedField->name }} <span class="capitalize">· {{ $selectedField->type }}</span></h2>
                    </div>
                    <div class="calendar-month">
                        <a class="btn o s" href="{{ route('admin.schedule.index', ['month' => $previousMonth, 'field_id' => $selectedField->id]) }}" aria-label="Bulan sebelumnya">‹</a>
                        <strong>{{ $monthStart->translatedFormat('F Y') }}</strong>
                        <a class="btn o s" href="{{ route('admin.schedule.index', ['month' => $nextMonth, 'field_id' => $selectedField->id]) }}" aria-label="Bulan berikutnya">›</a>
                    </div>
                </div>

                <div class="calendar-legend">
                    <span><i class="legend-free"></i>Ada slot kosong</span>
                    <span><i class="legend-booked"></i>Sudah ada booking</span>
                    <span><i class="legend-inactive"></i>Lapangan nonaktif</span>
                </div>

                <div class="calendar-scroll">
                    <div class="calendar-grid calendar-weekdays" aria-hidden="true">
                        @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
                            <span>{{ $weekday }}</span>
                        @endforeach
                    </div>
                    <div class="calendar-grid calendar-days">
                        @foreach($calendarDates as $calendarDate)
                            @php
                                $dayKey = $calendarDate->toDateString();
                                $dayBookings = $bookingsByDate->get($dayKey, collect());
                                $occupiedHours = $dayBookings->sum(fn ($booking) => (int) substr($booking->end_time, 0, 2) - (int) substr($booking->start_time, 0, 2));
                                $availableHours = max(count(\App\Models\Booking::HOURS) - $occupiedHours, 0);
                            @endphp
                            <a
                                href="{{ route('admin.schedule.index', ['month' => $calendarDate->format('Y-m'), 'field_id' => $selectedField->id, 'date' => $dayKey]) }}"
                                @class([
                                    'calendar-day',
                                    'outside-month' => ! $calendarDate->isSameMonth($monthStart),
                                    'selected-day' => $dayKey === $selectedDate,
                                    'has-bookings' => $dayBookings->isNotEmpty(),
                                    'field-inactive' => ! $selectedField->is_active,
                                ])
                                aria-label="{{ $calendarDate->translatedFormat('l, d F Y') }}; {{ $dayBookings->count() }} booking"
                                @if($dayKey === today()->toDateString()) aria-current="date" @endif
                            >
                                <span class="calendar-day-number">{{ $calendarDate->day }}</span>
                                @if($dayBookings->isNotEmpty())
                                    <span class="calendar-count">{{ $dayBookings->count() }} booking</span>
                                    <span class="calendar-event-preview">
                                        @foreach($dayBookings->take(2) as $dayBooking)
                                            <span>{{ substr($dayBooking->start_time, 0, 5) }} · {{ $dayBooking->user->name }}</span>
                                        @endforeach
                                        @if($dayBookings->count() > 2)
                                            <span>+{{ $dayBookings->count() - 2 }} lainnya</span>
                                        @endif
                                    </span>
                                @else
                                    <span class="calendar-free">{{ $selectedField->is_active ? $availableHours.' slot kosong' : 'Nonaktif' }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="schedule-day-section">
                <div class="section-heading">
                    <div>
                        <h2 class="section-title">{{ \Illuminate\Support\Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}</h2>
                        <p>{{ $availableSlotCount }} dari {{ count(\App\Models\Booking::HOURS) }} slot masih kosong</p>
                    </div>
                    <a class="text-link" href="{{ route('admin.bookings.index', ['date' => $selectedDate]) }}">Booking tanggal ini <span aria-hidden="true">→</span></a>
                </div>

                @if($selectedDateBookings->isNotEmpty())
                    <div class="day-bookings">
                        @foreach($selectedDateBookings as $booking)
                            <article class="card day-booking">
                                <div class="day-booking-time">
                                    <x-icon name="clock"/>
                                    <strong>{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</strong>
                                </div>
                                <div class="day-booking-person">
                                    <b>{{ $booking->user->name }}</b>
                                    <span>{{ $booking->user->email }}</span>
                                </div>
                                <span class="pill {{ $booking->status }}">{{ $booking->statusLabel() }}</span>
                                <div class="acts">
                                    <a class="btn o s" href="{{ route('admin.bookings.show', $booking) }}">Detail</a>
                                    <a class="btn s" href="{{ route('admin.bookings.edit', $booking) }}">Edit</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state compact">
                        <span class="empty-icon"><x-icon name="calendar-check"/></span>
                        <h2>Belum ada booking di tanggal ini</h2>
                        <p>Slot di bawah masih tersedia untuk dipesan.</p>
                    </div>
                @endif

                <div class="availability-slots">
                    @foreach($slots as $slot)
                        @if($slot['booking'])
                            <a class="availability-slot is-booked" href="{{ route('admin.bookings.edit', $slot['booking']) }}">
                                <span>{{ sprintf('%02d:00', $slot['hour']) }}</span>
                                <b>{{ $slot['booking']->user->name }}</b>
                                <small>{{ $slot['booking']->statusLabel() }} · Edit booking</small>
                            </a>
                        @elseif($selectedField->is_active)
                            <div class="availability-slot is-free">
                                <span>{{ sprintf('%02d:00', $slot['hour']) }}</span>
                                <b>Slot kosong</b>
                                <small>Bisa dipesan</small>
                            </div>
                        @else
                            <div class="availability-slot is-unavailable">
                                <span>{{ sprintf('%02d:00', $slot['hour']) }}</span>
                                <b>Lapangan nonaktif</b>
                                <small>Tidak bisa dipesan</small>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif
    @endif
@endsection
