@extends('layouts.app')

@section('title', 'Dashboard Admin | FutsalHub')

@section('content')
    <div class="ph">
        <div><h1>Dashboard</h1><p>Ringkasan aktivitas booking.</p></div>
    </div>

    <div class="stats">
        <div class="card st"><div class="ic"><x-icon name="grid"/></div><div><span>Total Lapangan</span><b data-count="{{ $totalFields }}">{{ $totalFields }}</b></div></div>
        <div class="card st"><div class="ic"><x-icon name="users"/></div><div><span>Total User</span><b data-count="{{ $totalUsers }}">{{ $totalUsers }}</b></div></div>
        <div class="card st"><div class="ic"><x-icon name="alert"/></div><div><span>Booking Menunggu</span><b data-count="{{ $pending }}">{{ $pending }}</b></div></div>
        <div class="card st"><div class="ic"><x-icon name="cash"/></div><div><span>Pendapatan</span><b data-count="{{ $revenue }}" data-rp>Rp {{ number_format($revenue, 0, ',', '.') }}</b></div></div>
    </div>

    <h2 class="section-title">Booking terbaru</h2>
    <div class="tw">
        <table>
            <thead><tr><th>Pemesan</th><th>Lapangan</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($recent as $booking)
                    <tr>
                        <td>{{ $booking->user->name }}</td>
                        <td>{{ $booking->field->name }}</td>
                        <td>{{ $booking->booking_date->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td><span class="pill {{ $booking->status }}">{{ $booking->statusLabel() }}</span></td>
                        <td><a href="{{ route('admin.bookings.show', $booking) }}" class="btn o s">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
