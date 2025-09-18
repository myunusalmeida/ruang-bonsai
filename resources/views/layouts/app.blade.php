<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title . ' - Ruang Bonsai' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- <link rel="stylesheet" href="{{ asset('build/assets/app-CbpMtXIO.css') }}">
    <script src="{{ asset('build/assets/app-T1DpEqax.js') }}"></script> --}}

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    @stack('addon-style')
</head>

<body class="font-sans antialiased">
    @include('components.navbar')

    @yield('content')

    <footer class="py-10 bg-[#ecf4d3]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-3 items-center justify-between gap-5">
                <a href="#" class="text-2xl font-semibold">Ruang Bonsai</a>
                <div class="flex justify-center gap-10">
                    <a href="{{ route('home') }}" class="text-black hover:text-primary">Beranda</a>
                    <a href="{{ route('home.products') }}" class="text-black hover:text-primary">Produk</a>
                    <a href="#" class="text-black hover:text-primary">Tentang</a>
                    <a href="#" class="text-black hover:text-primary">Kontak</a>
                </div>
                <div class="flex md:justify-end items-center gap-5">
                    <a href="#" class="text-black hover:text-primary text-xl">
                        <i class='bx bxl-facebook-circle'></i>
                    </a>
                    <a href="#" class="text-black hover:text-primary text-xl">
                        <i class='bx bxl-instagram'></i>
                    </a>
                    <a href="#" class="text-black hover:text-primary text-xl">
                        <i class='bx bxl-youtube'></i>
                    </a>
                    <a href="#" class="text-black hover:text-primary text-xl">
                        <i class='bx bxl-twitter'></i>
                    </a>
                </div>
            </div>
            <p class="text-center text-gray-500 text-sm mt-10">© 2023 Ruang Bonsai. Hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>
        // JavaScript for mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.remove('hidden');
        });

        document.getElementById('close-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.add('hidden');
        });
    </script>
    @stack('addon-script')
</body>

</html>
