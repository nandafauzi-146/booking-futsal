@extends('layouts.app')

@section('title', 'Edit Jadwal Booking #'.$booking->id.' | FutsalHub')

@section('content')
    <div class="ph">
        <div>
            <h1>Edit Jadwal Booking</h1>
            <p>Perbarui lapangan, tanggal, atau jam tanpa mengubah pemesan dan status.</p>
        </div>
        <a href="{{ route('admin.bookings.show', $booking) }}" class="btn o">Kembali ke Detail</a>
    </div>

    <div class="booking-edit-layout">
        <section class="card">
            <div class="booking-edit-summary">
                <span class="detail-eyebrow">Booking #{{ $booking->id }}</span>
                <span class="pill {{ $booking->status }}">{{ $booking->statusLabel() }}</span>
                <p>{{ $booking->user->name }} · {{ $booking->user->email }}</p>
            </div>

            <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
                @csrf
                @method('PUT')

                <div class="fg">
                    <label class="l" for="field_id">Lapangan</label>
                    <select id="field_id" name="field_id" @class(['bad' => $errors->has('field_id')]) required>
                        @foreach($fields as $field)
                            <option value="{{ $field->id }}" @selected((int) old('field_id', $booking->field_id) === $field->id)>
                                {{ $field->name }} — Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}/jam
                            </option>
                        @endforeach
                    </select>
                    @error('field_id')<div class="err">{{ $message }}</div>@enderror
                    @if($fields->isEmpty())
                        <div class="err">Belum ada lapangan aktif untuk dipilih.</div>
                    @endif
                </div>

                <div class="fg">
                    <label class="l" for="booking_date">Tanggal</label>
                    <input id="booking_date" name="booking_date" type="date" min="{{ today()->toDateString() }}"
                        value="{{ old('booking_date', $booking->booking_date->toDateString()) }}"
                        @class(['bad' => $errors->has('booking_date')]) required>
                    @error('booking_date')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div class="edit-time-grid">
                    <div class="fg">
                        <label class="l" for="start_time">Jam mulai</label>
                        <select id="start_time" name="start_time" @class(['bad' => $errors->has('start_time')]) required>
                            @foreach(\App\Models\Booking::startSlots() as $time)
                                <option value="{{ $time }}" @selected(old('start_time', substr($booking->start_time, 0, 5)) === $time)>{{ $time }}</option>
                            @endforeach
                        </select>
                        @error('start_time')<div class="err">{{ $message }}</div>@enderror
                    </div>
                    <div class="fg">
                        <label class="l" for="end_time">Jam selesai</label>
                        <select id="end_time" name="end_time" @class(['bad' => $errors->has('end_time')]) required>
                            @foreach(\App\Models\Booking::endSlots() as $time)
                                <option value="{{ $time }}" @selected(old('end_time', substr($booking->end_time, 0, 5)) === $time)>{{ $time }}</option>
                            @endforeach
                        </select>
                        @error('end_time')<div class="err">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn" type="submit" @disabled($fields->isEmpty())>Simpan Perubahan Jadwal</button>
                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn o">Batal</a>
                </div>
            </form>
        </section>

        <aside class="card edit-note">
            <span class="empty-icon"><x-icon name="calendar-check"/></span>
            <h2>Jadwal tetap aman</h2>
            <p>Sistem mengecek bentrok lagi saat disimpan. Jika waktu tersebut sudah ditempati booking lain yang menunggu atau dikonfirmasi, perubahan akan ditolak.</p>
            <p>Harga total dihitung ulang mengikuti durasi dan harga lapangan baru. Pemesan dan status booking tidak berubah.</p>
        </aside>
    </div>
@endsection
