<header class="fixed top-0 left-0 w-full h-16 bg-purple-600 text-white flex items-center justify-between px-6 shadow z-50">

    <!-- LEFT -->
    <h1 class="font-semibold text-lg">
        Tracking WNA
    </h1>

    <!-- RIGHT -->
    <div class="flex items-center gap-4">
        <span class="text-sm">
            {{ auth()->user()->name ?? 'User' }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="bg-purple-800 px-3 py-1 rounded text-sm hover:bg-purple-900">
                Logout
            </button>
        </form>
    </div>

</header>