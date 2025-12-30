<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        Auth::login($user);

        $this->redirect(route('homepage'));
    }
};
?>

<div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold text-center mb-6">Register</h2>
    <form wire:submit.prevent="register" class="space-y-4">
        <input type="text" wire:model="name" placeholder="Full Name" class="w-full border px-3 py-2 rounded-md">
        <input type="email" wire:model="email" placeholder="Email" class="w-full border px-3 py-2 rounded-md">
        <input type="password" wire:model="password" placeholder="Password" class="w-full border px-3 py-2 rounded-md">
        <input type="password" wire:model="password_confirmation" placeholder="Confirm Password" class="w-full border px-3 py-2 rounded-md">
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">Register</button>
    </form>
    <div class="text-center mt-5">
            Already have an account? <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
    </div>
</div>


