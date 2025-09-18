@extends('layouts.app')

@section('content')
    <header class="bg-cover" style="background-image: url({{ asset('img/home-hero-bg.jpg') }})">
        <div class="h-[400px] flex flex-col items-center justify-center" style="z-index: 1">
            <h1 class="text-7xl font-medium text-center text-white md:w-[60%] mx-auto mb-10">
                Let's Connect
            </h1>
        </div>
    </header>

    <div class="py-10 md:py-24">
        <div class="max-w-5xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <h2 class="text-lg md:text-3xl font-semibold mb-10">Kirim Kami Pesan</h2>
                    <div class="flex items-center gap-5 mb-10">
                        <div
                            class="w-20 h-20 bg-[#ecf4d3] text-slate-900 flex items-center justify-center p-3 rounded-full">
                            <i class="bx bx-phone text-2xl"></i>
                        </div>
                        <div>
                            <h5 class="text-lg font-medium">Phone</h5>
                            <p class="text-gray-700">628123456789</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-5 mb-10">
                        <div
                            class="w-20 h-20 bg-[#ecf4d3] text-slate-900 flex items-center justify-center p-3 rounded-full">
                            <i class="bx bx-envelope text-2xl"></i>
                        </div>
                        <div>
                            <h5 class="text-lg font-medium">Email</h5>
                            <p class="text-gray-700">email@bonsai.com</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-5 mb-10">
                        <div
                            class="w-20 h-20 bg-[#ecf4d3] text-slate-900 flex items-center justify-center p-3 rounded-full">
                            <i class="bx bx-map-pin text-2xl"></i>
                        </div>
                        <div>
                            <h5 class="text-lg font-medium">Address</h5>
                            <p class="text-gray-700">Jl. Soekarno Hatta</p>
                        </div>
                    </div>
                </div>
                <div>
                    <form action="{{ route('contact.send') }}" method="post">
                        @csrf
                        @if (session('success'))
                            <div class="bg-green-100 border border-green-400 text-success-700 px-4 py-3 rounded mb-4">
                                {{ session('success') }}
                            </div>
                        @endif
                        <div class="mb-4">
                            <label for="name" class="block text-gray-700 text-sm mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="input" required>
                        </div>
                        <div class="mb-4">
                            <label for="email" class="block text-gray-700 text-sm mb-2">Email</label>
                            <input type="email" id="email" name="email" class="input" required>
                        </div>
                        <div class="mb-4">
                            <label for="phone" class="block text-gray-700 text-sm mb-2">Phone</label>
                            <input type="tel" id="phone" name="phone" class="input" required>
                        </div>
                        <div class="mb-4">
                            <label for="message" class="block text-gray-700 text-sm mb-2">Message</label>
                            <textarea name="message" id="message" cols="30" rows="5" class="input" required></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Kirim</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <section class="bg-[#ecf4d3] py-10 md:py-24">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-center text-2xl md:text-4xl font-medium mb-10">
                Our Core Values that Drive Everything We Do
            </h2>

        </div>
    </section>
    <div class="py-10 md:py-24 bg-cover bg-center" style="background-image: url({{ asset('img/home-hero-bg.jpg') }})">
        <div class="max-w-7xl mx-auto px-6">
            <div class="md:w-[40%] mx-auto">
                <h2 class="text-center text-white text-5xl font-medium mb-5">
                    Flash Sale: Up to 50% Off On Select Items!
                </h2>
                <p class="text-center text-white mb-7">
                    Don't miss out on our flash sale event! For a limited time, enjoy up to 50% off on a selection of our
                    best-selling products.
                </p>
                <a href="{{ route('home.products') }}"
                    class="block mx-auto w-max py-3 px-6 rounded-full text-white bg-transparent border border-white hover:bg-white hover:text-black transition">
                    Shop Now
                </a>
            </div>
        </div>
    </div>
@endsection
