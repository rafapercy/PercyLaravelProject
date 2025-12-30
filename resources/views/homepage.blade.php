<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Racket Borrowing System') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">

                <div class="flex items-center gap-2">
                    <h2><span class="font-bold text-xl text-green-600">
                        🎾 TENNIS UP RACKET SERVICES
                    </span></h2>
                </div>

                <nav class="flex items-center gap-6">
                    <a href="{{ route('homepage') }}"
                       class="pb-1 border-b-2
                       {{ request()->routeIs('homepage') ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-gray-600 hover:text-blue-600' }}">
                        Home
                    </a>

                    <a href="{{ route('profile') }}"
                       class="pb-1 border-b-2
                       {{ request()->routeIs('profile') ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-gray-600 hover:text-blue-600' }}">
                        My Profile
                    </a>
                            <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="text-red-500 hover:text-red-600">Logout</button>
                            </form>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-1 p-6 max-w-7xl mx-auto px-6 py-8">
        <h1 class="text-3xl font-bold mb-6">Welcome, {{ auth()->user()->name }} 👋</h1>

<div class="space-y-8">
<div class=" grid grid-cols-1 md:grid-cols-3 gap-6">

    @if(auth()->user()->role === 'admin')
    <a href="{{ route('dashboard') }}"
       class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <h3 class="text-xl text-center font-semibold mb-2">Racket Inventory</h3>
    </a>
    @endif

    @if(auth()->user()->role === 'admin')
    <a href="{{ route('admin.users') }}"
       class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <h3 class="text-xl text-center font-semibold mb-2">User Database</h3>
    </a>
    @endif
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      @if(auth()->user()->role === 'admin')
    <a href="{{ route('posts.create') }}"
       class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <h3 class="text-xl text-center font-semibold mb-2">Add New Racket</h3>
    </a>
    @endif
    <a href="{{ route('dashboard') }}"
       class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <h3 class="text-xl text-center font-semibold mb-2">Borrow a Racket</h3>
    </a>

    <a href="{{ route('borrowed') }}"
       class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
        <h3 class="text-xl text-center font-semibold mb-2">Return a Racket</h3>
    </a>
</div>
</div>
    </main>

</body>
</html>
