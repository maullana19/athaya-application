<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostUserController extends Controller
{
    public function show($id)
    {
        $dataPost = Post::findOrFail($id);

        return view('user.content.show', compact(
            'dataPost',
        ));
    }
}
