@extends('layouts.app')

@section('title', 'Daftar Lapangan | FutsalHub')

@section('content')
    <section class="hero">
        <h1>Mau main jam berapa?</h1>
        <p>Pilih lapangan, lihat jam yang masih kosong, lalu booking.</p>
    </section>

    <form method="GET" action="{{ route('fields.index') }}" class="bar card search-bar">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama lapangan..." aria-label="Cari nama lapangan">
        <input type="number" name="max_price" min="0" value="{{ request('max_price') }}" placeholder="Harga maks/jam" aria-label="Harga maksimal per jam">
        @if(request('type'))
            <input type="hidden" name="type" value="{{ request('type') }}">
        @endif
        <button class="btn s" type="submit">Cari</button>
    </form>

    <div class="chips">
        <a class="chip {{ request('type') ? '' : 'on' }}" href="{{ request()->fullUrlWithQuery(['type' => null, 'page' => null]) }}">Semua jenis</a>
        @foreach($types as $type)
            <a class="chip {{ request('type') === $type ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['type' => $type, 'page' => null]) }}">{{ $type }}</a>
        @endforeach
        <span class="cnt">{{ $fields->total() }} lapangan</span>
    </div>

    <div class="grid">
        @forelse($fields as $field)
            <article class="card fc">
                <div class="pitch {{ \App\Models\Field::TYPE_CLASS[$field->type] ?? '' }}"><span>{{ $field->type }}</span></div>
                <div class="fb">
                    <h2>{{ $field->name }}</h2>
                    <p>{{ $field->description ?: 'Lapangan futsal siap untuk pertandingan Anda.' }}</p>
                    <div class="pr">
                        <b>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}<small> /jam</small></b>
                        <a href="{{ route('bookings.create', $field) }}" class="btn s">Booking</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty" style="grid-column:1/-1">Lapangan tidak ditemukan.</div>
        @endforelse
    </div>

    {{ $fields->links() }}
@endsection
