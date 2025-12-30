@extends('layouts.app')

@section('content')

<h2 class="text-2xl font-semibold mb-6 mt-6 ml-6">Rackets</h2>

<div class="flex justify-center">
    <table class="table-auto border-collapse border border-gray-300 w-full max-w-5xl">
        <thead>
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
                    $borrow = $borrowed->firstWhere('post_id', $post->id);
                @endphp
                <tr>
                    <td class="border px-4 py-2">{{ $post->brand }}</td>
                    <td class="border px-4 py-2">{{ $post->color }}</td>
                    <td class="border px-4 py-2">{{ $post->weight }}</td>
                    <td class="border px-4 py-2">
                        @if($borrow && !$borrow->returned_at)
                            Borrowed
                        @else
                            Available
                        @endif
                    </td>
                    <td class="border px-4 py-2">
                        <div class="flex gap-2 items-center flex-wrap">
                            @if(!$borrow || $borrow->returned_at)
                                <form method="POST" action="{{ route('borrow.request', $post->id) }}">
                                    @csrf
                                    <button class="bg-green-500 px-3 py-1 text-white rounded hover:bg-green-600">
                                        Borrow
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('posts.edit', $post->id) }}"
                               class="px-4 py-1 rounded text-white transition
                               {{ auth()->user()?->role === 'admin' ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-gray-400 cursor-not-allowed pointer-events-none' }}">
                                Edit
                            </a>

                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-1 rounded text-white transition
                                {{ auth()->user()?->role === 'admin' ? 'bg-red-600 hover:bg-red-700' : 'bg-gray-400 cursor-not-allowed' }}"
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

<div class="mb-6 mt-6 ml-6">
    <a href="{{ route('homepage') }}">
        <button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Back to Home
        </button>
    </a>
</div>

@endsection
