@extends('layouts.app')

@section('title', 'Detail Booking #'.$booking->id.' | FutsalHub')

@section('content')
    <div class="ph">
        <div>
            <h1>Detail Booking</h1>
            <p>Informasi lengkap pesanan #{{ $booking->id }}.</p>
        </div>
        <div class="form-actions">
            <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn">Edit Jadwal</a>
            <a href="{{ route('admin.bookings.index') }}" class="btn o">Kembali ke Data Booking</a>
        </div>
    </div>

    <div class="booking-detail-grid">
        <section class="card booking-detail-card">
            <div class="booking-detail-heading">
                <div>
                    <span class="detail-eyebrow">Booking #{{ $booking->id }}</span>
                    <h2>{{ $booking->field->name }}</h2>
                </div>
                <span class="pill {{ $booking->status }}">{{ $booking->statusLabel() }}</span>
            </div>

            <dl class="detail-list">
                <div><dt>Tanggal bermain</dt><dd>{{ $booking->booking_date->translatedFormat('l, d F Y') }}</dd></div>
                <div><dt>Jam bermain</dt><dd>{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</dd></div>
                <div><dt>Durasi</dt><dd>{{ $duration }} jam</dd></div>
                <div><dt>Lapangan</dt><dd>{{ $booking->field->name }}</dd></div>
                <div><dt>Jenis lapangan</dt><dd class="capitalize">{{ $booking->field->type }}</dd></div>
                <div class="detail-total"><dt>Total pembayaran</dt><dd>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd></div>
            </dl>
        </section>

        <section class="card booking-detail-card">
            <div class="booking-detail-heading">
                <div>
                    <span class="detail-eyebrow">Informasi pelanggan</span>
                    <h2>{{ $booking->user->name }}</h2>
                </div>
                <span class="av detail-avatar">{{ strtoupper(substr($booking->user->name, 0, 1)) }}</span>
            </div>

            <dl class="detail-list">
                <div><dt>Nama</dt><dd>{{ $booking->user->name }}</dd></div>
                <div><dt>Email</dt><dd>{{ $booking->user->email }}</dd></div>
                <div><dt>Nomor HP</dt><dd>{{ $booking->user->phone ?: 'Belum diisi' }}</dd></div>
                <div><dt>Dibuat pada</dt><dd>{{ $booking->created_at->format('d/m/Y H:i') }}</dd></div>
                <div><dt>Terakhir diperbarui</dt><dd>{{ $booking->updated_at->format('d/m/Y H:i') }}</dd></div>
            </dl>

            <a href="{{ route('admin.bookings.index', ['search' => $booking->user->name]) }}" class="btn o s">Lihat booking pelanggan ini</a>
        </section>
    </div>
@endsection
