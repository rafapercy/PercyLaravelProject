<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Borrow;

class ProfileController extends Controller
{
    public function index()
    {
        $borrows = Borrow::with('post')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved']) 
            ->get();

        return view('profile', compact('borrows'));
    }
}

