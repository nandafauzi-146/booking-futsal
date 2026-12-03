<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FieldController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(Field::TYPES)],
            'max_price' => ['nullable', 'integer', 'min:0'],
        ]);

        $fields = Field::query()
            ->where('is_active', true)
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('name', 'like', '%'.$search.'%'))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when(isset($filters['max_price']) && $filters['max_price'] !== '', fn ($query) => $query->where('price_per_hour', '<=', $filters['max_price']))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('fields.index', [
            'fields' => $fields,
            'types' => Field::TYPES,
        ]);
    }
}
