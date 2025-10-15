<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{

    public function index()
    {
        $dataPosts = Post::all();

        $dataCategory = PostCategory::all();

        return view('administrator.post.index', compact('dataPosts', 'dataCategory'));
    }

    public function create() {}

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'content' => 'required|string|max:2500',
            'published_at' => 'required|date',
            'category_post' => 'required',
            'thumbnail' => 'nullable|file|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('post', 'public');
            $data['thumbnail'] = $path;
        }

        try {
            Post::create($data);

            return redirect()->back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data Post Telah berhasil dibuat',
            ]);
        } catch (\Throwable $th) {

            return redirect()->back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal',
                'message' => 'Data Post Telah gagal dibuat',
            ]);
        }
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        //
    }


    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'content' => 'required|string|max:2500',
            'published_at' => 'required|date',
            'category_post' => 'required',
            'thumbnail' => 'nullable|file|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $post = Post::findOrFail($id);

            // Jika ada file thumbnail baru di-upload
            if ($request->hasFile('thumbnail')) {

                // Hapus gambar lama (jika ada)
                if ($post->thumbnail && Storage::disk('public')->exists($post->thumbnail)) {
                    Storage::disk('public')->delete($post->thumbnail);
                }

                // Upload gambar baru
                $path = $request->file('thumbnail')->store('post', 'public');
                $data['thumbnail'] = $path;
            }

            // Update data post
            $post->update($data);

            return redirect()->back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data Post berhasil diperbarui',
            ]);
        } catch (\Throwable $th) {
            return redirect()->back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal',
                'message' => 'Terjadi kesalahan saat memperbarui data Post',
            ]);
        }
    }


    public function destroy(Post $post)
    {
        $post->delete();

        try {
            return redirect()->back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data Post Telah berhasil dihapus!',
            ]);
        } catch (\Throwable $th) {
            return redirect()->back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal',
                'message' => 'Data Post Telah gagal dihapus',
            ]);
        }
    }
}
