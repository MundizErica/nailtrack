<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NailTrack — Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-2xl shadow-md w-full max-w-sm p-8">
        <h1 class="text-2xl font-bold text-pink-600 text-center mb-1">NailTrack</h1>
        <p class="text-sm text-gray-400 text-center mb-6">Sign in to your account</p>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm
                rounded-lg px-4 py-3 mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email"
                    value="{{ old('email') }}" autofocus
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>

            <button class="w-full bg-pink-600 text-white py-2 rounded-lg
                text-sm font-medium hover:bg-pink-700">
                Log In
            </button>
        </form>
    </div>

</body>
</html>
