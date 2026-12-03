@extends('layouts.app')

@section('title', 'Daftar Lapangan | FutsalHub')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <span class="hero-kicker"><x-icon name="ball"/> Waktunya main</span>
            <h1>Temukan lapangan futsal</h1>
            <p>Pilih lapangan, lihat jadwal kosong, lalu pesan waktu bermain.</p>
        </div>
        <div class="hero-mark" aria-hidden="true"><span></span></div>
    </section>

    <form method="GET" action="{{ route('fields.index') }}" class="bar card search-bar">
        <label class="search-input">
            <x-icon name="search"/>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama lapangan" aria-label="Cari nama lapangan">
        </label>
        <label class="price-input">
            <span>Harga maks/jam</span>
            <input type="number" name="max_price" min="0" value="{{ request('max_price') }}" placeholder="Tanpa batas" aria-label="Harga maksimal per jam">
        </label>
        @if(request('type'))
            <input type="hidden" name="type" value="{{ request('type') }}">
        @endif
        <div class="filter-actions">
            <button class="btn s" type="submit">Cari lapangan</button>
            @if(request()->hasAny(['search', 'max_price', 'type']))
                <a class="btn o s" href="{{ route('fields.index') }}">Atur ulang</a>
            @endif
        </div>
    </form>

    <div class="filter-row">
        <div class="chips">
            <a class="chip {{ request('type') ? '' : 'on' }}" href="{{ request()->fullUrlWithQuery(['type' => null, 'page' => null]) }}">Semua jenis</a>
            @foreach($types as $type)
                <a class="chip {{ request('type') === $type ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['type' => $type, 'page' => null]) }}">{{ $type }}</a>
            @endforeach
        </div>
        <span class="cnt">{{ $fields->total() }} lapangan tersedia</span>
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
                        <a href="{{ route('bookings.create', $field) }}" class="btn s">Booking <span aria-hidden="true">→</span></a>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state" style="grid-column:1/-1">
                <span class="empty-icon"><x-icon name="search"/></span>
                <h2>Belum ada lapangan yang cocok</h2>
                <p>Coba ubah kata pencarian, jenis, atau batas harga.</p>
                <a class="btn o s" href="{{ route('fields.index') }}">Hapus semua filter</a>
            </div>
        @endforelse
    </div>

    {{ $fields->links() }}
@endsection
