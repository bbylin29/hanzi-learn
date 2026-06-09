<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hanzi Learn</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

<!-- NAVBAR -->
<nav class="sticky top-0 z-50 bg-white shadow">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center h-16">

            <!-- LOGO -->
            <div class="flex items-center gap-3">
                <div class="bg-green-100 text-green-700 w-10 h-10 flex items-center justify-center rounded-lg text-xl font-bold">
                    汉
                </div>
                <div>
                    <h1 class="font-bold text-gray-800 leading-none">Hanzi Learn</h1>
                    <p class="text-xs text-gray-400">Writing & Pronunciation</p>
                </div>
            </div>

            <!-- MENU -->
            <div class="hidden md:flex gap-8 text-gray-600 font-medium">

                <a href="{{ route('home') }}"
                class="{{ request()->routeIs('home') ? 'text-green-600 border-b-2 border-green-600 pb-1' : 'hover:text-green-600' }}">
                    Beranda
                </a>

                <a href="{{ route('latihan') }}"
                class="{{ request()->routeIs('latihan') ? 'text-green-600 border-b-2 border-green-600 pb-1' : 'hover:text-green-600' }}">
                    Latihan
                </a>

                <a href="{{ route('riwayat') }}"
                class="{{ request()->routeIs('riwayat') ? 'text-green-600 border-b-2 border-green-600 pb-1' : 'hover:text-green-600' }}">
                    Riwayat
                </a>

                <a href="{{ route('tentang') }}"
                class="{{ request()->routeIs('tentang') ? 'text-green-600 border-b-2 border-green-600 pb-1' : 'hover:text-green-600' }}">
                    Tentang
                </a>

            </div>

            <!-- RIGHT SIDE -->
            <div class="flex items-center gap-3">

                <!-- DARK MODE ICON (dummy) -->
                <div class="w-9 h-9 flex items-center justify-center rounded-full border text-gray-500">
                    🌙
                </div>

                <!-- AUTH -->
                @auth
                <div class="relative">
                    <button onclick="toggleDropdown()" 
                        class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg">
                        👤 {{ Auth::user()->name }}
                    </button>

                    <!-- DROPDOWN -->
                    <div id="dropdownMenu"
                        class="hidden absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow">

                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 hover:bg-gray-100">
                                Logout
                            </button>
                        </form>

                    </div>
                </div>
                @else
                <a href="/login"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg">
                    Masuk
                </a>
                @endauth

            </div>

        </div>

    </div>
</nav>

<!-- CONTENT -->
<main class="max-w-7xl mx-auto px-6 py-6">
    @yield('content')
</main>

<script>
// DROPDOWN
function toggleDropdown() {
    document.getElementById("dropdownMenu").classList.toggle("hidden");
}

// klik luar nutup
window.addEventListener("click", function(e) {
    const btn = document.querySelector("button[onclick='toggleDropdown()']");
    const menu = document.getElementById("dropdownMenu");

    if (!btn.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.add("hidden");
    }
});
</script>

</body>
</html>