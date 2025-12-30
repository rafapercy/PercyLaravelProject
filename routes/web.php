<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PostController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Models\Borrow;
use App\Http\Controllers\Admin\UserController;

Route::get('/', fn() => view('welcome'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', fn() => view('livewire.pages.auth.login'))->name('login');
    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/homepage');
        }
        return back()->withErrors(['email' => 'Invalid email or password.']);
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/admin/users', [UserController::class, 'index'])
        ->name('admin.users');
});


Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/homepage', fn() => view('homepage'))->name('homepage');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    
    Route::resource('posts', PostController::class);

    
    Route::post('/borrow/request/{post}', [BorrowController::class, 'request'])->name('borrow.request');
    Route::post('/borrow/return/{borrow}', [BorrowController::class, 'returnRacket'])->name('borrow.return');

    
    Route::get('/borrowed', function () {
        $borrows = Borrow::with('post')->where('user_id', auth()->id())->get();
        return view('borrowed', compact('borrows'));
    })->name('borrowed');

    Route::middleware('auth')->group(function () {
    Route::post('/borrow/approve/{borrow}', [BorrowController::class, 'approve'])
         ->name('borrow.approve');

    Route::post('/borrow/reject/{borrow}', [BorrowController::class, 'reject'])
         ->name('borrow.reject');
});

});
