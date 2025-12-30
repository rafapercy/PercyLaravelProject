<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-10 rounded-xl shadow-lg text-center w-96" style="background-image: url'{{ asset('images/welcome.jpg') }}');">
        <h1 class="text-3xl font-bold mb-6">Welcome to</h1>
        <h1 class="text-3xl font-bold mb-6">Tennis Up Racket Services!</h1>
        <h2 class="text-3xl font-bold mb-6">🎾</h2>
        <p class="text-gray-600 mb-6">Please log in to access your profile.</p>

        <div class="flex flex-col gap-4">

            <a href="{{ route('login') }}"
               class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                Log In
            </a>

            <a href="{{ route('register') }}"
               class="w-full bg-gray-200 text-gray-700 py-2 rounded-lg hover:bg-gray-300 transition">
                Register
            </a>

        </div>
    </div>

</body>
</html>

