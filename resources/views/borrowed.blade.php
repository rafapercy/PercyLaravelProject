@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto p-6">

    <h2 class="text-2xl font-semibold mb-6">Borrowed Items</h2>

    <table class="table-auto border-collapse border border-gray-300 w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-4 py-2">Item</th>
                <th class="border px-4 py-2">Borrowed By</th>
                <th class="border px-4 py-2">Borrowed At</th>
                <th class="border px-4 py-2">Returned At</th>
                <th class="border px-4 py-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($borrows as $borrow)
            <tr>
                <td class="border px-4 py-2">{{ $borrow->post->brand ?? 'N/A' }}</td>
                <td class="border px-4 py-2">{{ $borrow->user->name }}</td>
                <td class="border px-4 py-2">{{ $borrow->borrowed_at ? $borrow->borrowed_at->format('Y-m-d H:i') : '-' }}</td>
                <td class="border px-4 py-2">
                    {{ $borrow->returned_at ? $borrow->returned_at->format('Y-m-d H:i') : '-' }}
                </td>
                <td class="border px-4 py-2">
                    @if(auth()->id() === $borrow->user_id && $borrow->status === 'approved')
                        <form method="POST" action="{{ route('borrow.return', $borrow->id) }}">
                            @csrf
                            <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                Return
                            </button>
                        </form>
                    @else
                        @if($borrow->status === 'returned')
                            <span class="text-green-600 font-semibold">Returned</span>
                        @elseif($borrow->status === 'pending')
                            <span class="text-yellow-600 font-semibold">Pending Approval</span>
                        @elseif($borrow->status === 'rejected')
                            <span class="text-red-600 font-semibold">Rejected</span>
                        @endif
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="border px-4 py-2 text-center">No borrowed items</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('homepage') }}" class="inline-block mt-4 px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
        Back to Home
    </a>
</div>
@endsection
