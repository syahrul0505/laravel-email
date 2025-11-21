<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex justify-center mt-20">
    <div class="w-full max-w-sm bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>

        @if ($errors->any())
            <div class="bg-red-200 text-red-700 p-2 mb-3 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <label>Email</label>
            <input type="email" name="email"
                   class="w-full border rounded p-2 mb-3" required>

            <label>Password</label>
            <input type="password" name="password"
                   class="w-full border rounded p-2 mb-3" required>

            <button class="w-full bg-blue-600 text-white p-2 rounded">
                Login
            </button>
        </form>

        <p class="text-center mt-3">
            Belum punya akun?
            <a href="/register" class="text-blue-600">Daftar</a>
        </p>

    </div>
</div>

</body>
</html>
