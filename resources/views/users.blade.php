@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">
<h2 class="text-2xl font-semibold mb-6 mt-6 ml-3">Registered Users</h2>

<div class="overflow-x-auto">
    <table class="table-auto border-collapse border border-gray-300 w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Name</th>
                <th class="border px-4 py-2">Email</th>
                <th class="border px-4 py-2">Role</th>
                <th class="border px-4 py-2">Registered At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td class="border px-4 py-2">{{ $user->id }}</td>
                    <td class="border px-4 py-2">{{ $user->name }}</td>
                    <td class="border px-4 py-2">{{ $user->email }}</td>
                    <td class="border px-4 py-2 capitalize">
                        {{ $user->role ?? 'user' }}
                    </td>
                    <td class="border px-4 py-2">
                        {{ $user->created_at->format('Y-m-d') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mb-6 mt-6">
    <a href="{{ route('homepage') }}">
        <button class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Back to Home
        </button>
    </a>
</div>
</div>
@endsection

