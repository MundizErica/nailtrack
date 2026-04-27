<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NailTrack</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 min-h-screen">

    <nav class="bg-white border-b border-pink-200 px-6 py-4
        flex items-center justify-between">
        <span class="text-lg font-semibold text-pink-600">
            NailTrack
        </span>
        <div class="flex gap-4 text-sm">
            <a href="{{ route('appointments.index') }}"
               class="text-gray-600 hover:text-pink-600">Appointments</a>
            <a href="{{ route('services.index') }}"
               class="text-gray-600 hover:text-pink-600">Services</a>
            <a href="{{ route('payments.index') }}"
               class="text-gray-600 hover:text-pink-600">Payments</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-gray-400 hover:text-red-500">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200
                text-green-700 text-sm rounded-lg px-4 py-3">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </div>

</body>
</html>
