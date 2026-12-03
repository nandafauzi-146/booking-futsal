@extends('layouts.app')

@section('title', ($field->exists ? 'Edit' : 'Tambah').' Lapangan | FutsalHub')

@section('content')
    <div class="field-editor-layout">
        <div class="ph">
            <div><h1>{{ $field->exists ? 'Edit' : 'Tambah' }} Lapangan</h1><p>Lengkapi informasi lapangan. Pratinjau berubah saat Anda mengedit.</p></div>
        </div>
        <div class="field-editor-grid">
            <div class="card">
                <form method="POST" action="{{ $field->exists ? route('admin.fields.update', $field) : route('admin.fields.store') }}" data-field-editor>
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
                        <input type="checkbox" name="is_active" value="1" data-preview-active @checked(old('is_active', $field->exists ? $field->is_active : true))>
                        Lapangan aktif
                    </label>
                    @error('is_active')<div class="err">{{ $message }}</div>@enderror

                    <div class="form-actions">
                        <button class="btn" type="submit">Simpan</button>
                        <a href="{{ route('admin.fields.index') }}" class="btn o">Batal</a>
                    </div>
                </form>
            </div>
            <aside class="card field-preview">
                <div class="preview-heading">
                    <div><span>Pratinjau kartu</span><p>Tampilan lapangan bagi pengguna</p></div>
                    <span class="preview-status" data-preview-status>Aktif</span>
                </div>
                <article class="card fc">
                    <div class="pitch {{ \App\Models\Field::TYPE_CLASS[old('type', $field->type)] ?? '' }}" data-preview-pitch><span data-preview-type>{{ old('type', $field->type) ?: 'Jenis lapangan' }}</span></div>
                    <div class="fb">
                        <h2 data-preview-name>{{ old('name', $field->name) ?: 'Nama lapangan' }}</h2>
                        <p data-preview-description>{{ old('description', $field->description) ?: 'Lapangan futsal siap untuk pertandingan Anda.' }}</p>
                        <div class="pr">
                            <b data-preview-price>Rp {{ number_format((int) old('price_per_hour', $field->price_per_hour), 0, ',', '.') }}<small> /jam</small></b>
                            <span class="btn s preview-action" aria-hidden="true">Lihat jadwal <span>→</span></span>
                        </div>
                    </div>
                </article>
                <p class="preview-note">Kartu ini mengikuti informasi yang akan dilihat pengguna di halaman lapangan.</p>
            </aside>
        </div>
    </div>
@endsection
