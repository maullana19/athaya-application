<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;

class ContentManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $dataPostCategory = PostCategory::all();

        $dataPost = Post::with('category_posting') // eager load kategori
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })->latest()->paginate(10);

        return view('administrator.content.index', compact('dataPost', 'dataPostCategory'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug',
            'content' => 'required|string',
            'category_post' => 'required|uuid|exists:post_categories,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['title', 'slug', 'content', 'category_post', 'thumbnail']);

        // upload thumbnail jika ada
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('posts', 'public');
        }

        Post::create($data);

        return redirect()->back()->with('success', 'Content Berhasil Ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug,' . $post->id,
            'content' => 'required|string',
            'category_post' => 'required|uuid|exists:post_categories,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['title', 'slug', 'content', 'category_post']);

        // ganti thumbnail jika upload baru
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('posts', 'public');
        }

        $post->update($data);

        return redirect()->back()->with('success', 'Content berhasil diupdate!');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        $post->delete();

        return redirect()->back()->with('success', 'Content berhasil dihapus.');
    }

    // FOR CATEGORY POST
    public function addCategoryPost(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug',
        ]);

        $data = $request->only(['name', 'slug']);

        PostCategory::create($data);


        return redirect()->back()->with('success', 'Kategori Post Berhasil Ditambahkan');
    }

    public function updateCategoryPost(Request $request, $id)
    {
        $postCategory = Post::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug',
        ]);

        $data = $request->only(['name', 'slug',]);

        $postCategory->update($data);

        return redirect()->back()->with('success', 'Kategori Post Berhasil Diubah');
    }
}
