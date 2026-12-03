@extends('layouts.app')

@section('title', 'Data Booking | FutsalHub')

@section('content')
    <div class="ph">
        <div><h1>Data Booking</h1><p>Pantau dan kelola semua pesanan.</p></div>
    </div>

    <form method="GET" action="{{ route('admin.bookings.index') }}" class="bar booking-filters">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Nama pemesan" aria-label="Cari nama pemesan">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <input type="date" name="date" value="{{ request('date') }}" aria-label="Filter tanggal">
        <button class="btn s" type="submit">Filter</button>
    </form>

    <div class="chips status-filters" aria-label="Filter status booking">
        <a class="chip {{ request('status') ? '' : 'on' }}" href="{{ request()->fullUrlWithQuery(['status' => null, 'page' => null]) }}">Semua</a>
        @foreach($statuses as $status)
            <a class="chip {{ request('status') === $status ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => $status, 'page' => null]) }}">
                @if($status === 'pending') Menunggu
                @elseif($status === 'confirmed') Dikonfirmasi
                @else Dibatalkan
                @endif
            </a>
        @endforeach
    </div>

    <div class="tw">
        <table>
            <thead><tr><th>Pemesan</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td><b>{{ $booking->user->name }}</b></td>
                        <td>{{ $booking->field->name }}</td>
                        <td>{{ $booking->booking_date->format('d/m/Y') }}</td>
                        <td>{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</td>
                        <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $nextStatus = $booking->status === 'confirmed' ? 'cancelled' : 'confirmed';
                                $statusLabel = $booking->statusLabel();
                                $nextStatusLabel = match ($booking->status) {
                                    'pending' => 'Konfirmasi',
                                    'confirmed' => 'Batalkan',
                                    default => 'Aktifkan',
                                };
                            @endphp
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $nextStatus }}">
                                <button class="pill status-trigger {{ $booking->status }}" type="submit" aria-label="Status {{ $statusLabel }}. Klik untuk {{ strtolower($nextStatusLabel) }} booking">
                                    <span class="status-current">{{ $statusLabel }}</span>
                                    <span class="status-next">{{ $nextStatusLabel }} <span aria-hidden="true">›</span></span>
                                </button>
                            </form>
                        </td>
                        <td>
                            <div class="acts">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn o s">Detail</a>
                                <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" data-confirm="Hapus booking ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn d s" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Data kosong.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $bookings->links() }}
@endsection
