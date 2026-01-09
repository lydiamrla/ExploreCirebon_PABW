<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    //
    public function index()
    {
        return Post::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'require|string|max:255',
            'author' => 'require|string|max:255',
            'article' => 'required',
        ]);

        return Post::create($request->all());
    }

    public function shor($id)
    {
        return Post::find($id);
    }
    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        $request->validate([
            'title' => 'string|max:255',
            'author' => '|string|max:255',
            'article' => 'nullable',
        ]);

        $post->update($request->all());

        return $post;
    }
    
    public function destroy($id)
    {
        return Post::destroy($id);
    }
}
