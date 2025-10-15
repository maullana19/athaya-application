<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use PHPUnit\Event\Code\Throwable;

class PostCategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataPostCategories = PostCategory::all();

        return view('administrator.post.category.index', compact('dataPostCategories'));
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
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
        ]);

        try {
            PostCategory::create($data);
            return redirect()->back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data Kategori Post Telah berhasil dibuat',
            ]);
        } catch (\Throwable $th) {
            return redirect()->back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal !',
                'message' => 'Data Post Kategori Telah gagal dibuat',
            ]);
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PostCategory $post_category)
    {
        try {
            $post_category->delete();
            return redirect()->back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data Kategori Post Telah berhasil dibuat',
            ]);
        } catch (Throwable) {
            return redirect()->back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal',
                'message' => 'Data Kategori Post Gagal dibuat',
            ]);
        }
    }
}
