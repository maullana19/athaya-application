<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $dataCategory = Category::when($search, function ($query, $search) {
            $query->where('name_category', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        })->paginate(10);

        return view('administrator.category.show', compact('dataCategory', 'search'));
    }

    public function create() {}

    public function store(Request $request)
    {
        $request->validate([
            'name_category' => 'required|string|max:255',
            'description' => 'string',
        ]);

        Category::create([
            'name_category' => $request->name_category,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.show')->with('success', 'Kategori Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('administator.category-edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name_category' => 'required|string|max:255',
            'description' => 'string',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name_category' => $request->name_category,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.show')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.categories.show')->with('success', 'Kategori berhasil dihapus.');
    }
}
