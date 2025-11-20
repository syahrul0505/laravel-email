<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ config('app.name','Laravel Mail App') }}</title>
    <!-- Tailwind CDN untuk demo cepat -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto p-4">
        <header class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold">Email</h1>
            <nav class="space-x-3">
                <a class="text-blue-600" href="{{ route('mails.index') }}">Outbox</a>
                <a class="text-blue-600" href="{{ route('mails.create') }}">Kirim</a>
            </nav>
        </header>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>