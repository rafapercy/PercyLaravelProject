@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">Edit Racket</h1>

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Brand</label>
            <input type="text"
                   name="brand"
                   value="{{ old('brand', $post->brand) }}"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Color</label>
            <input type="text"
                   name="color"
                   value="{{ old('color', $post->color) }}"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        <div class="mb-6">
            <label class="block mb-1 font-semibold">Weight (grams)</label>
            <input type="text"
                   name="weight"
                   value="{{ old('weight', $post->weight) }}"
                   class="w-full border px-3 py-2 rounded"
                   required>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                Cancel
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Update Racket
            </button>
        </div>
    </form>
</div>
@endsection
