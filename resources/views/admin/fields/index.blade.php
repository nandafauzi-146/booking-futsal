@extends('layouts.app')

@section('title', 'Data Lapangan | FutsalHub')

@section('content')
    <div class="ph">
        <div><h1>Data Lapangan</h1><p>Kelola daftar lapangan yang tersedia.</p></div>
        <a href="{{ route('admin.fields.create') }}" class="btn"><x-icon name="plus"/>Tambah Lapangan</a>
    </div>

    <form method="GET" action="{{ route('admin.fields.index') }}" class="bar">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari lapangan" aria-label="Cari lapangan">
        <select name="type" aria-label="Filter jenis lapangan">
            <option value="">Semua jenis</option>
            @foreach($types as $type)
                <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
            @endforeach
        </select>
        <div class="filter-actions">
            <button class="btn s" type="submit">Cari lapangan</button>
            @if(request()->hasAny(['search', 'type']))
                <a class="btn o s" href="{{ route('admin.fields.index') }}">Atur ulang</a>
            @endif
        </div>
    </form>

    <div class="tw">
        <table>
            <thead><tr><th>Nama</th><th>Jenis</th><th>Harga/jam</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($fields as $field)
                    <tr>
                        <td><b>{{ $field->name }}</b></td>
                        <td class="capitalize">{{ $field->type }}</td>
                        <td>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</td>
                        <td><span class="pill {{ $field->is_active ? '' : 'cancelled' }}">{{ $field->is_active ? 'aktif' : 'nonaktif' }}</span></td>
                        <td class="acts">
                            <a href="{{ route('admin.fields.edit', $field) }}" class="btn o s">Edit</a>
                            <form method="POST" action="{{ route('admin.fields.destroy', $field) }}" data-confirm="Hapus lapangan ini?">
                                @csrf
                                @method('DELETE')
                                <button class="btn d s" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">
                        <div class="empty-state compact">
                            <span class="empty-icon"><x-icon name="grid"/></span>
                            <h2>Lapangan tidak ditemukan</h2>
                            <p>Ubah filter atau tambahkan lapangan baru.</p>
                            <a class="btn s" href="{{ route('admin.fields.create') }}"><x-icon name="plus"/>Tambah lapangan</a>
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $fields->links() }}
@endsection
