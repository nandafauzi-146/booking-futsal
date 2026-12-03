@extends('layouts.app')

@section('title', 'Riwayat Booking | FutsalHub')

@section('content')
    <div class="ph">
        <div><h1>Riwayat Booking</h1><p>Semua pesanan lapangan Anda.</p></div>
    </div>
    <div class="tw">
        <table>
            <thead>
                <tr><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td><b>{{ $booking->field->name }}</b></td>
                        <td>{{ $booking->booking_date->format('d/m/Y') }}</td>
                        <td>{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</td>
                        <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td><span class="pill {{ $booking->status }}">{{ $booking->statusLabel() }}</span></td>
                        <td>
                            @if($booking->status === \App\Models\Booking::STATUS_PENDING)
                                <form method="POST" action="{{ route('bookings.cancel', $booking) }}" data-confirm="Batalkan booking ini?" data-label="Batalkan">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn d s" type="submit">Batalkan</button>
                                </form>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">
                        <div class="empty-state compact">
                            <span class="empty-icon"><x-icon name="calendar"/></span>
                            <h2>Belum ada booking</h2>
                            <p>Booking lapangan pertama Anda akan muncul di sini.</p>
                            <a class="btn s" href="{{ route('fields.index') }}">Cari lapangan</a>
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $bookings->links() }}
@endsection
