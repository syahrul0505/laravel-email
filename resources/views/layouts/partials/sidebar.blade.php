<!-- Sidebar -->
<nav class="p-4">
    <ul class="space-y-2">

        <li>
            <a href="{{ route('users.index') }}" class="block p-2 rounded hover:bg-blue-100">Users</a>
        </li>

        <li>
            <a href="/mails" class="block p-2 rounded hover:bg-blue-100">Email</a>
        </li>

        <li>
            <form method="POST" action="/logout">
                @csrf
                <button class="w-full text-left p-2 rounded hover:bg-red-100 text-red-600">
                    Logout
                </button>
            </form>
        </li>

    </ul>
</nav>