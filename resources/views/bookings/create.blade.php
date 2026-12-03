@extends('layouts.app')

@section('title', 'Booking '.$field->name.' | FutsalHub')

@section('content')
    <div class="ph centered">
        <div>
            <h1>Booking {{ $field->name }}</h1>
            <p>Pilih tanggal, lalu pilih jam mulai dan jam terakhir yang ingin dipakai.</p>
        </div>
    </div>

    <div class="two">
        <section class="card">
            <form method="GET" action="{{ route('bookings.create', $field) }}" class="fg date-picker" data-date-form>
                <label class="l" for="booking-date">Tanggal</label>
                <input id="booking-date" type="date" name="date" min="{{ today()->toDateString() }}" value="{{ $date }}">
                <div class="date-shortcuts" role="group" aria-label="Pilih tanggal cepat">
                    <button class="chip {{ $date === today()->toDateString() ? 'on' : '' }}" type="button" data-date-offset="0">Hari ini</button>
                    <button class="chip {{ $date === today()->addDay()->toDateString() ? 'on' : '' }}" type="button" data-date-offset="1">Besok</button>
                </div>
            </form>
            <form method="POST" action="{{ route('bookings.store', $field) }}" data-slots data-price="{{ $field->price_per_hour }}">
                @csrf
                <input type="hidden" name="booking_date" value="{{ $date }}">
                <div class="slot-heading">
                    <label class="l">Jam bermain</label>
                    <button class="btn o s" type="button" data-clear-slots disabled>Bersihkan pilihan</button>
                </div>
                <p class="slot-hint" id="slotHint" aria-live="polite">Pilih jam mulai, lalu slot jam terakhir. Untuk booking satu jam, pilih satu slot.</p>
                <div class="leg">
                    <span><i></i>Kosong</span>
                    <span><i class="selected-key"></i>Dipilih</span>
                    <span><i class="taken-key"></i>Terisi</span>
                </div>
                <div class="slots">
                    @foreach($hours as $hour)
                        <button type="button" class="sl" data-h="{{ $hour }}" aria-pressed="false" @disabled(in_array($hour, $taken, true))>
                            {{ sprintf('%02d:00', $hour) }}
                        </button>
                    @endforeach
                </div>
                <input type="hidden" name="start_time" id="start_time" value="{{ old('start_time') }}">
                <input type="hidden" name="end_time" id="end_time" value="{{ old('end_time') }}">
                <div class="err slot-error" id="slotMsg" role="alert">
                    @error('start_time'){{ $message }}@enderror
                    @error('end_time'){{ $message }}@enderror
                </div>
                @error('booking_date')<div class="err">{{ $message }}</div>@enderror
                <div class="booking-actions">
                    <button class="btn" type="submit" data-submit-booking disabled>Konfirmasi Booking</button>
                    <a href="{{ route('fields.index') }}" class="btn o">Kembali</a>
                </div>
            </form>
        </section>

        <aside class="card sum" aria-live="polite">
            <h2>Ringkasan</h2>
            <div><span>Lapangan</span><span>{{ $field->name }}</span></div>
            <div><span>Jenis</span><span class="capitalize">{{ $field->type }}</span></div>
            <div><span>Harga</span><span>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}/jam</span></div>
            <div><span>Tanggal</span><span>{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l, d F Y') }}</span></div>
            <div><span>Jam</span><span id="sumJam">-</span></div>
            <div><span>Durasi</span><span id="sumDur">-</span></div>
            <div class="sum-total"><span>Total</span><span id="sumTotal">Pilih jam</span></div>
            <p class="sum-note">Total akan dihitung otomatis dari durasi bermain.</p>
        </aside>
    </div>
@endsection
