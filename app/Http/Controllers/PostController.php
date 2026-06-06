<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy("created_at","desc")->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'title' => 'required|max:20',
            'content' => 'required',
        ]);

        $post = Post::create([
            'title' => $validate['title'],
            'content' => $validate['content'],
        ]);

        $posts = Post::orderBy("created_at","desc")->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validate = $request->validate([
            'title' => 'required|max:20',
            'content' => 'required',
        ]);

        $post->update([
            'title' => $validate['title'],
            'content' => $validate['content'],
        ]);

        $posts = Post::orderBy('created_at','desc')->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function destroy(Post $post)
    {
        $post->delete();

        $posts = Post::orderBy('created_at','desc')->paginate(10);

        return redirect()->route('posts.index', compact('posts'));
    }
}
