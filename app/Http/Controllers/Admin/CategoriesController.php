<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\StoreCategoryRequest;
use App\Http\Requests\Admin\Category\UpdateCategoryRequest;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataCategory = Category::all();

        return view('administrator.category.index', compact('dataCategory'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        try {
            $data = $request->validated();

            Category::create($data);

            return redirect()->back()->with('toast', [
                'variant' => 'success',
                'title' => 'Kategori Dibuat!',
                'message' => 'Kategori baru berhasil diterbitkan untuk siswa terpilih.'
            ]);
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Kategory Gagal ditambahkan!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        try {
            $data = $request->validated();

            $category->update($data);

            return redirect()->back()->with('success', 'Kategory Berhasil diupdated!');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Kategory Gagal diupdated!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();
            return redirect()->back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Kategori Dihapus!',
                'message' => 'Kategori berhasil dihapus.'
            ]);
        } catch (\Throwable $th) {
            return redirect()->back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Kategori Gagal Dihapus!',
                'message' => 'Kategori gagal dihapus.'
            ]);
        }
    }
}
