@extends('layouts.app')

@section('title', ($field->exists ? 'Edit' : 'Tambah').' Lapangan | FutsalHub')

@section('content')
    <div class="form-wrap">
        <div class="ph">
            <div><h1>{{ $field->exists ? 'Edit' : 'Tambah' }} Lapangan</h1><p>Lengkapi informasi lapangan.</p></div>
        </div>
        <div class="card">
            <form method="POST" action="{{ $field->exists ? route('admin.fields.update', $field) : route('admin.fields.store') }}">
                @csrf
                @if($field->exists) @method('PUT') @endif
                <x-input name="name" label="Nama lapangan" :value="$field->name"/>

                <div class="fg">
                    <label class="l" for="type">Jenis</label>
                    <select id="type" name="type" @class(['bad' => $errors->has('type')])>
                        @foreach($types as $type)
                            <option value="{{ $type }}" @selected(old('type', $field->type) === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('type')<div class="err">{{ $message }}</div>@enderror
                </div>

                <x-input name="price_per_hour" label="Harga per jam (Rp)" type="number" :value="$field->price_per_hour"/>
                <x-input name="description" label="Deskripsi" :value="$field->description"/>

                <label class="check-row">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $field->exists ? $field->is_active : true))>
                    Lapangan aktif
                </label>
                @error('is_active')<div class="err">{{ $message }}</div>@enderror

                <div class="form-actions">
                    <button class="btn" type="submit">Simpan</button>
                    <a href="{{ route('admin.fields.index') }}" class="btn o">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
