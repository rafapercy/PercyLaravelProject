@extends('layouts.app')
@section('content')

<main class="max-w-7xl mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold mb-6">My Profile</h1>
    <p class="mb-6">
        <strong>Name:</strong> {{ auth()->user()->name }} <br>
        <strong>Email:</strong> {{ auth()->user()->email }}
    </p>

    <h3 class="text-xl font-bold mb-4">My Borrowed Rackets</h3>

    @if($borrows->isEmpty())
        <p class="text-gray-600">You are not borrowing any rackets.</p>
    @else
        <table class="table-auto border-collapse border border-gray-300 w-full">
            <thead>
                <tr>
                    <th class="border px-4 py-2">Brand</th>
                    <th class="border px-4 py-2">Color</th>
                    <th class="border px-4 py-2">Borrowed At</th>
                    <th class="border px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrows as $borrow)
                    <tr>
                        <td class="border px-4 py-2">{{ $borrow->post->brand ?? 'N/A' }}</td>
                        <td class="border px-4 py-2">{{ $borrow->post->color ?? 'N/A' }}</td>
                        <td class="border px-4 py-2">{{ optional($borrow->borrowed_at)->format('Y-m-d H:i') }}</td>
                        <td class="border px-4 py-2">
                            @if($borrow->status === 'approved')
                                <form method="POST" action="{{ route('borrow.return', $borrow->id) }}">
                                    @csrf
                                    <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                        Return
                                    </button>
                                </form>
                            @elseif($borrow->status === 'returned')
                                <span class="text-green-600 font-semibold">Returned</span>
                            @elseif($borrow->status === 'pending')
                                <span class="text-yellow-600 font-semibold">Pending Approval</span>
                            @elseif($borrow->status === 'rejected')
                                <span class="text-red-600 font-semibold">Rejected</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</main>

@endsection
