@extends('layouts.app')

@section('title', 'Data Booking | FutsalHub')

@section('content')
    <div class="ph">
        <div><h1>Data Booking</h1><p>Pantau dan kelola semua pesanan.</p></div>
    </div>

    <form method="GET" action="{{ route('admin.bookings.index') }}" class="bar b3">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Nama pemesan" aria-label="Cari nama pemesan">
        <select name="status" aria-label="Filter status">
            <option value="">Semua status</option>
            @foreach($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <input type="date" name="date" value="{{ request('date') }}" aria-label="Filter tanggal">
        <button class="btn s" type="submit">Filter</button>
    </form>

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
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" aria-label="Status booking" onchange="this.form.submit()">
                                    @foreach($statuses as $status)
                                        <option value="{{ $status }}" @selected($booking->status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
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
