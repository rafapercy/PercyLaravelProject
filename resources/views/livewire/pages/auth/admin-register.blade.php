<x-app-layout>
    <div class="py-6 max-w-md mx-auto">
        <h2 class="text-2xl font-bold mb-4">Admin: Register New User</h2>

        <form method="POST" action="{{ route('admin.register') }}">
            @csrf

            <div class="mb-4">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border px-3 py-2 rounded">
            </div>

            <div class="mb-4">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border px-3 py-2 rounded">
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password" name="password" class="w-full border px-3 py-2 rounded">
            </div>

            <div class="mb-4">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" class="w-full border px-3 py-2 rounded">
            </div>

            <div>
        <label for="role">Role</label>
        <select name="role" required>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
    </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full">Register</button>
        </form>
    </div>
</x-app-layout>
