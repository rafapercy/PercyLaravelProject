@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    <h2 class="text-2xl font-semibold mb-6">Racket Inventory</h2>

    <div class="overflow-x-auto">
         <table class="table-auto border-collapse border border-gray-300 w-full">
        <thead class="bg-gray-200">
                <tr>
                    <th class="border px-4 py-2">Brand</th>
                    <th class="border px-4 py-2">Color</th>
                    <th class="border px-4 py-2">Weight</th>
                    <th class="border px-4 py-2">Status</th>
                    <th class="border px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                    @php
                        // Get latest borrow for this post
                        $borrow = $post->borrows->sortByDesc('created_at')->first();
                    @endphp
                    <tr>
                        <td class="border px-4 py-2"> <a href="{{ route('posts.show', $post) }}"
                        class="text-blue-600 hover:underline font-medium"> {{ $post->brand }}</a></td>
                        <td class="border px-4 py-2">{{ $post->color }}</td>
                        <td class="border px-4 py-2">{{ $post->weight }}</td>

                        {{-- STATUS --}}
                        <td class="border px-4 py-2">
                            @if(!$borrow || in_array($borrow->status, ['returned','rejected']))
                                <span class="text-green-600 font-semibold">Available</span>
                            @elseif($borrow->status === 'pending')
                                <span class="text-yellow-600 font-semibold">Pending Approval</span>
                            @elseif($borrow->status === 'approved')
                                <span class="text-red-600 font-semibold">Borrowed</span>
                            @endif
                        </td>

                        {{-- ACTIONS --}}
                        <td class="border px-4 py-2">
                            <div class="flex flex-wrap items-center gap-2">

                                {{-- Request Borrow for available rackets --}}
                                @if(!$borrow || in_array($borrow->status, ['returned','rejected']))
                                    <form method="POST" action="{{ route('borrow.request', $post->id) }}">
                                        @csrf
                                        <button class="bg-green-500 px-3 py-1 text-white rounded hover:bg-green-600">
                                            Request Borrow
                                        </button>
                                    </form>
                                @endif

                                {{-- Return button for the user --}}
                                @if(auth()->id() === $borrow?->user_id && $borrow?->status === 'approved')
                                    <form method="POST" action="{{ route('borrow.return', $borrow->id) }}">
                                        @csrf
                                        <button class="bg-blue-500 px-3 py-1 text-white rounded hover:bg-blue-600">
                                            Return
                                        </button>
                                    </form>
                                @endif

                                {{-- Admin approve/reject for pending --}}
                                @if(auth()->user()?->role === 'admin' && $borrow?->status === 'pending')
                                    <form method="POST" action="{{ route('borrow.approve', $borrow->id) }}">
                                        @csrf
                                        <button class="bg-green-600 px-3 py-1 text-white rounded hover:bg-green-700">
                                            Approve
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('borrow.reject', $borrow->id) }}">
                                        @csrf
                                        <button class="bg-red-600 px-3 py-1 text-white rounded hover:bg-red-700">
                                            Reject
                                        </button>
                                    </form>
                                @endif

                                {{-- Edit / Delete (admin only) --}}
                                <a href="{{ route('posts.edit', $post->id) }}"
                                   class="px-3 py-1 rounded text-white
                                   {{ auth()->user()?->role === 'admin'
                                        ? 'bg-yellow-500 hover:bg-yellow-600'
                                        : 'bg-gray-400 cursor-not-allowed pointer-events-none' }}">
                                    Edit
                                </a>
                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="px-3 py-1 rounded text-white
                                        {{ auth()->user()?->role === 'admin'
                                            ? 'bg-red-600 hover:bg-red-700'
                                            : 'bg-gray-400 cursor-not-allowed' }}"
                                        {{ auth()->user()?->role !== 'admin' ? 'disabled' : '' }}>
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 mb-6">
        <a href="{{ route('homepage') }}"
           class="inline-block mt-4 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
            Back to Home
        </a>
    </div>

</div>
@endsection
