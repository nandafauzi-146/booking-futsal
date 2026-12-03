<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FieldController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(Field::TYPES)],
        ]);

        $fields = Field::query()
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('name', 'like', '%'.$search.'%'))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.fields.index', [
            'fields' => $fields,
            'types' => Field::TYPES,
        ]);
    }

    public function create(): View
    {
        return view('admin.fields.form', [
            'field' => new Field,
            'types' => Field::TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['is_active' => $request->boolean('is_active')]);
        Field::create($request->validate($this->rules(), $this->messages(), $this->attributes()));

        return redirect()->route('admin.fields.index')->with('success', 'Lapangan ditambahkan.');
    }

    public function edit(Field $field): View
    {
        return view('admin.fields.form', [
            'field' => $field,
            'types' => Field::TYPES,
        ]);
    }

    public function update(Request $request, Field $field): RedirectResponse
    {
        $request->merge(['is_active' => $request->boolean('is_active')]);
        $field->update($request->validate($this->rules(), $this->messages(), $this->attributes()));

        return redirect()->route('admin.fields.index')->with('success', 'Lapangan diperbarui.');
    }

    public function destroy(Field $field): RedirectResponse
    {
        $field->delete();

        return back()->with('success', 'Lapangan dihapus.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(Field::TYPES)],
            'price_per_hour' => ['required', 'integer', 'min:10000'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'price_per_hour.min' => 'Harga minimal Rp 10.000 per jam.',
            'type.in' => 'Jenis lapangan tidak valid.',
        ];
    }

    private function attributes(): array
    {
        return [
            'name' => 'Nama lapangan',
            'type' => 'Jenis',
            'price_per_hour' => 'Harga per jam',
            'description' => 'Deskripsi',
            'is_active' => 'Status aktif',
        ];
    }
}
