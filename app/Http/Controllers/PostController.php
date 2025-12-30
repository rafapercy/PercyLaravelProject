<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Models\Borrow;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['borrows' => function($q) {
            $q->latest();
        }])->get();

        return view('dashboard', compact('posts'));
    }

    public function create()
    {

        return view('posts.create');
    }

    public function store(Request $request)
    {
           $validated = $request->validate([
            'brand' => 'required',
            'color' => 'required',
            'weight' => 'required',
        ]);

        Post::create($validated);
        return redirect()->route('dashboard')->with('success', 
        'Post created successfully!');
    }

    public function dashboard()
{
    $posts = Post::all();
    $borrowed = Borrow::with('user')->get();

    return view('posts.index', compact('posts', 'borrowed'));
}
    public function show(Post $post)
    {
        $post->load(['borrows.user']);

    return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
{
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

    return view('posts.edit', compact('post'));
}


public function update(Request $request, Post $post)
{
    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

    $validated = $request->validate([
        'brand' => 'required',
        'color' => 'required',
        'weight' => 'required',
    ]);

    $post->update($validated);

    return redirect()
        ->route('dashboard')
        ->with('success', 'Post updated successfully!');
}


    public function destroy($id)
{
    $post = Post::findOrFail($id);

    if (! auth()->user() || auth()->user()->role !== 'admin') {
        abort(403, 'Unauthorized');
    }

    $post->delete();

    return redirect()->route('dashboard')->with('success', 'Post deleted successfully!');
}
}
