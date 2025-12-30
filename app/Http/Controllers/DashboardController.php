<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Borrow;

class DashboardController extends Controller
{
    public function index()
    {
        $posts = Post::all(); 
        $borrowed = Borrow::with('user')->get();

        return view('posts.index', compact('posts', 'borrowed'));
    }
}


