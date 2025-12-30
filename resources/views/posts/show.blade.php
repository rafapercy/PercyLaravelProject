@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">
<h2 class="text-2xl font-semibold mb-6">Racket Details</h2>

<div class="bg-white shadow rounded p-6 max-w-xl">
    <p><strong>Brand:</strong> {{ $post->brand }}</p>
    <p><strong>Color:</strong> {{ $post->color }}</p>
    <p><strong>Weight:</strong> {{ $post->weight }}</p>
</div>
 <a href="{{ route('dashboard') }}" class="inline-block mt-4 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
        Back to Inventory
    </a>
</div>
@endsection
