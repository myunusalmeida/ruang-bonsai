@extends('layouts.app')

@section('content')
    <header class="bg-header" style="background-image: url({{ asset('img/home-hero-bg.jpg') }})">
        <div class="min-h-screen flex flex-col items-center justify-center" style="z-index: 1">
            <p class="text-center text-white tracking-wider uppercase mb-7">
                Welcome to Urban Jungle Co.
            </p>
            <h1 class="text-7xl font-medium text-center text-white md:w-[60%] mx-auto mb-10">
                Discover the Beauty of Nature at Your Fingertips
            </h1>
            <div class="flex gap-3">
                <a href="{{ route('home.products') }}" class="btn-primary font-semibold">
                    Shop Now
                </a>
                @auth
                    @if (Auth::user()->roles == 'Customer')
                        <a href="{{ route('orders.index') }}" class="items-center flex gap-2 btn-secondary font-semibold px-10">
                            <i class='bx bx-shopping-bag-alt text-xl'></i> Pesanan Saya
                        </a>
                    @endif
                    <a href="{{ route('filament.app.pages.dashboard') }}"
                        class="items-center flex gap-2 btn-secondary font-semibold px-10">
                        <i class='bx bx-user-group text-xl'></i> Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('filament.app.auth.login') }}"
                        class="items-center flex gap-2 btn-secondary font-semibold px-10">
                        Log In
                    </a>
                @endauth
            </div>
        </div>
    </header>
    <section class="py-10 md:py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 items-center justify-between gap-5 md:gap-10">
                <article>
                    <div class="bg-yellow-100 p-4 flex items-center justify-center rounded-full w-max h-max mx-auto">
                        <i class='bx bxs-credit-card text-3xl'></i>
                    </div>
                    <p class="text-center text-xl font-medium mt-5 mb-0">Secure Payment</p>
                    <p class="text-center text-gray-700">Lorem ipsum</p>
                </article>
                <article>
                    <div class="bg-yellow-100 p-4 flex items-center justify-center rounded-full w-max h-max mx-auto">
                        <i class='bx bxs-package text-3xl'></i>
                    </div>
                    <p class="text-center text-xl font-medium mt-5 mb-0">Free Shipping</p>
                    <p class="text-center text-gray-700">For $50 order</p>
                </article>
                <article>
                    <div class="bg-yellow-100 p-4 flex items-center justify-center rounded-full w-max h-max mx-auto">
                        <i class='bx bxs-package text-3xl'></i>
                    </div>
                    <p class="text-center text-xl font-medium mt-5 mb-0">Delivered with Care</p>
                    <p class="text-center text-gray-700">Lacinia pallentesque leo</p>
                </article>
                <article>
                    <div class="bg-yellow-100 p-4 flex items-center justify-center rounded-full w-max h-max mx-auto">
                        <i class='bx bx-heart text-3xl'></i>
                    </div>
                    <p class="text-center text-xl font-medium mt-5 mb-0">Excellent Service</p>
                    <p class="text-center text-gray-700">Blandit gravida viverra</p>
                </article>
            </div>
            <hr class="mt-10">
        </div>
    </section>
    <section class="py-10 md:pb-24">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-4xl text-center font-semibold mb-10">Trending Products</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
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
    <section class="py-10 md:py-24">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-4xl text-center font-semibold mb-10">Our Categories</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                @foreach ($categories as $category)
                    <x-category-card :category="$category" />
                @endforeach
            </div>
        </div>
    </section>
    <div class="bg-[#ecf4d3] py-10 md:py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-10 md:gap-24">
                <img src="{{ asset('img/stats-count.jpg') }}" alt="">
                <div>
                    <h2 class="text-5xl font-normal mb-5">
                        Your Premier <br class="hidden md:block"> Destination for All <br class="hidden md:block">Green.
                    </h2>
                    <p class="text-gray-900">
                        At Urban Jungle Co., we believe in the transformative power of plants. Whether you’re a seasoned
                        gardener or just starting your green journey, our curated selection of plants will inspire and
                        enrich your living space.
                    </p>
                    <hr class="my-10">
                    <div class="grid grid-cols-2 gap-10">
                        <div>
                            <h3 class="text-3xl font-medium mb-2">98%</h3>
                            <p class="text-gray-700">Customer Satisfaction</p>
                        </div>
                        <div>
                            <h3 class="text-3xl font-medium mb-2">108K</h3>
                            <p class="text-gray-700">Plants Sold</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="py-10 md:py-24">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-4xl text-center font-semibold mb-10">Popular Products</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
