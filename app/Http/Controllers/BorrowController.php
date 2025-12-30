<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrow;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class BorrowController extends Controller
{
    public function request(Post $post)
    {
        $activeBorrow = Borrow::where('post_id', $post->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($activeBorrow) {
            return back()->with('error', 'This racket is currently borrowed or pending approval.');
        }

        Borrow::create([
            'user_id' => Auth::id(),
            'post_id' => $post->id,
            'borrowed_at' => now(),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Borrow request submitted for approval.');
    }

    public function approve(Borrow $borrow)
    {
        $this->authorizeAdmin();

        $borrow->update([
            'status' => 'approved',
        ]);

        return back()->with('success', 'Borrow request approved.');
    }

    public function reject(Borrow $borrow)
    {
        $this->authorizeAdmin();

        $borrow->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Borrow request rejected.');
    }

    public function returnRacket(Borrow $borrow)
    {
        if ($borrow->user_id !== Auth::id()) {
            return back()->with('error', 'You cannot return this racket.');
        }

        if ($borrow->status !== 'approved') {
            return back()->with('error', 'This racket cannot be returned.');
        }

        $borrow->update([
            'status' => 'returned',
            'returned_at' => now(),
        ]);

        return back()->with('success', 'Racket returned successfully.');
    }

    private function authorizeAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }
}
