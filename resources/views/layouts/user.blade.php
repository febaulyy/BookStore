<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Toko Buku') }}</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- SweetAlert2 --}}
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body class="bg-white-50 text-gray-800 font-sans min-h-screen">

    <div id="app">
        {{-- Navbar --}}
        <nav class="bg-white shadow fixed top-0 w-full z-50">
            <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">

                {{-- Kiri: Nama / Logo --}}
                <a href="{{ url('/user/dashboard') }}" class="text-xl font-bold text-gray-800">
                    📚 {{ Auth::user()->name }}
                </a>

                {{-- Tengah: Menu Navigasi --}}
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('user.dashboard') }}"
                        class="{{ request()->routeIs('user.dashboard') ? 'text-green-600 font-bold' : 'text-gray-700 hover:text-green-600 font-medium' }}">
                        Home
                    </a>
                    <a href="{{ route('user.about') }}"
                        class="{{ request()->routeIs('user.about') ? 'text-green-600 font-bold' : 'text-gray-700 hover:text-green-600 font-medium' }}">
                        About Us
                    </a>
                    <a href="{{ route('user.cart') }}"
                        class="{{ request()->routeIs('user.cart') ? 'text-green-600 font-bold' : 'text-gray-700 hover:text-green-600 font-medium' }} relative">
                        Cart
                        @if(!empty($cartCount) && $cartCount > 0)
                            <span class="absolute -top-2 -right-3 bg-green-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('user.transactions') }}"
                        class="{{ request()->routeIs('user.transactions') ? 'text-green-600 font-bold' : 'text-gray-700 hover:text-green-600 font-medium' }}">
                        History
                    </a>
                    {{-- ✅ Chat dengan notif --}}
                    <a href="{{ route('user.chat') }}"
                        class="{{ request()->routeIs('user.chat') ? 'text-green-600 font-bold' : 'text-gray-700 hover:text-green-600 font-medium' }} relative">
                        Chat
                        @if (!empty($unreadChats) && $unreadChats > 0)
                            <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                {{ $unreadChats }}
                            </span>
                        @endif
                    </a>
                </div>

                {{-- Kanan: Dropdown Logout --}}
                <div class="relative">
                    <button type="button" class="text-gray-700 hover:text-green-600 focus:outline-none" onclick="toggleDropdown()">
                        <div class="space-y-1">
                            <span class="block w-6 h-0.5 bg-gray-700"></span>
                            <span class="block w-6 h-0.5 bg-gray-700"></span>
                            <span class="block w-6 h-0.5 bg-gray-700"></span>
                        </div>
                    </button>

                    <div id="dropdownMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded shadow text-gray-700 z-50">
                        <a href="{{ route('logout') }}"
                            class="block px-4 py-2 hover:bg-gray-100"
                            id="logout-btn">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Konten --}}
        <main class="pt-32 pb-10">
            @yield('content')
        </main>
    </div>

    {{-- Script Dropdown --}}
    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById('dropdownMenu');
            dropdown.classList.toggle('hidden');
        }

        // ✅ SweetAlert2 Logout Confirmation
        document.addEventListener("DOMContentLoaded", function () {
            const logoutBtn = document.getElementById("logout-btn");
            logoutBtn.addEventListener("click", function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Apakah yakin mau keluar?',
                    text: "Kamu akan logout dari akun ini.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, keluar',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logout-form').submit();
                    }
                });
            });
        });
    </script>
</body>
</html>
