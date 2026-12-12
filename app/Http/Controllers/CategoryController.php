<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:30',
                Rule::unique('categories', 'name')->where('user_id', $user->id),
            ],
            'icon' => ['required', Rule::in(Category::ICONS)],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 30 karakter.',
            'name.unique' => 'Kategori ini sudah ada.',
            'icon.*' => 'Pilih salah satu ikon.',
        ]);

        $category = $user->categories()->create($data);

        return response()->json([
            'id' => $category->id,
            'name' => $category->name,
            'icon' => $category->icon,
        ], 201);
    }
}
