@extends('layouts.app')

@section('title', 'Dashboard Admin | FutsalHub')

@section('content')
    <div class="ph">
        <div><h1>Dashboard</h1><p>Ringkasan aktivitas booking.</p></div>
    </div>

    <div class="stats">
        <a class="card st" href="{{ route('admin.fields.index') }}">
            <span class="st-label">Total lapangan</span>
            <b data-count="{{ $totalFields }}">{{ $totalFields }}</b>
            <span class="st-link">Kelola lapangan <span aria-hidden="true">→</span></span>
        </a>
        <div class="card st">
            <span class="st-label">Total pengguna</span>
            <b data-count="{{ $totalUsers }}">{{ $totalUsers }}</b>
            <span class="st-note">Akun terdaftar</span>
        </div>
        <a class="card st st-attention" href="{{ route('admin.bookings.index', ['status' => 'pending']) }}">
            <span class="st-label">Booking menunggu</span>
            <b data-count="{{ $pending }}">{{ $pending }}</b>
            <span class="st-link">Periksa booking <span aria-hidden="true">→</span></span>
        </a>
        <a class="card st" href="{{ route('admin.bookings.index', ['status' => 'confirmed']) }}">
            <span class="st-label">Pendapatan terkonfirmasi</span>
            <b data-count="{{ $revenue }}" data-rp>Rp {{ number_format($revenue, 0, ',', '.') }}</b>
            <span class="st-link">Lihat booking <span aria-hidden="true">→</span></span>
        </a>
    </div>

    <div class="section-heading">
        <div><h2 class="section-title">Booking terbaru</h2><p>Pesanan terakhir yang masuk ke FutsalHub.</p></div>
    </div>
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
                        <td><div class="acts">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn o s">Detail</a>
                            <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn o s">Edit</a>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6">
                        <div class="empty-state compact">
                            <span class="empty-icon"><x-icon name="calendar"/></span>
                            <h2>Belum ada booking</h2>
                            <p>Pesanan terbaru akan muncul di sini.</p>
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
