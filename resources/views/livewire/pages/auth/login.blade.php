@extends('layouts.app')
@section('content')
<div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold text-center mb-6">Log In</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-1 text-gray-700">Email</label>
            <input name="email" type="email" required class="w-full border px-3 py-2 rounded-md">
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-gray-700">Password</label>
            <input name="password" type="password" required class="w-full border px-3 py-2 rounded-md">
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700">
            Log In
        </button>
    </form>

    <p class="mt-5 text-center text-sm">
        No account? <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Register</a>
    </p>
</div>
@endsection