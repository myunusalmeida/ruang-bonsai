@extends('layouts.app')

@section('content')
    <section class="py-10 md:py-24">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-16">
                <img src="{{ asset('storage/' . $product->image) }}" class="w-full" alt="{{ $product->name }}">
                <div>
                    <div class="flex gap-2 mb-2 text-gray-500">
                        <a href="{{ route('home') }}" class="text-dark">Beranda</a> /
                        <a href="#" class="text-dark">{{ $product->categories->categories_name }}</a> /
                        {{ $product->name }}
                    </div>
                    <a href="#" class="text-primary">{{ $product->categories->categories_name }}</a>
                    <h4 class="text-2xl md:text-4xl font-bold mt-3">{{ $product->name }}</h4>

                    <!-- Tampilan Rating -->
                    <div class="flex items-center mb-2">
                        @for ($i = 1; $i <= 5; $i++)
                            <span
                                class="text-lg {{ $i <= floor($product->average_rating) ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                        @endfor
                        <span class="ml-2 text-gray-600 text-sm">({{ $product->total_reviews }} ulasan)</span>
                    </div>

                    <h5 class="text-2xl font-semibold mt-2">Rp {{ number_format($product->price) }}</h5>
                    <div class="text-gray-700 mt-5">{!! $product->description !!}</div>

                    <form action="{{ route('cart.add') }}" method="post">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="flex items-center gap-3 mt-10">
                            <input type="number" name="quantity" id="quantity"
                                class="py-3.5 px-7 border md:w-2/12 outline-none" value="1" min="1"
                                max="{{ $product->stock }}">
                            <button class="btn-primary" type="submit">Tambah ke Keranjang</button>
                        </div>
                    </form>
                    @if (session('success'))
                        <div class="mt-5 text-green-500">
                            {{ session('success') }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Bagian Ulasan -->
            <div class="mb-16">
                <h3 class="text-2xl font-bold mb-6">Ulasan Pelanggan</h3>

                @if ($product->reviews->count() > 0)
                    <div class="space-y-6">
                        @foreach ($product->reviews as $review)
                            <div class="bg-white p-6 rounded-lg shadow">
                                <div class="flex items-center mb-3">
                                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                                        <span class="text-gray-600">{{ substr($review->user->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <h4 class="font-medium">{{ $review->user->name }}</h4>
                                        <div class="flex items-center">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <span
                                                    class="{{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}">★</span>
                                            @endfor
                                            <span
                                                class="ml-2 text-gray-500 text-sm">{{ $review->created_at->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                                @if ($review->comment)
                                    <p class="text-gray-700">{{ $review->comment }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">Belum ada ulasan. Jadilah yang pertama mengulas produk ini!</p>
                @endif

                <!-- Form Tambah Ulasan (untuk pengguna yang sudah login dan membeli produk ini) -->
                @auth
                    @if (auth()->user()->hasPurchased($product->id))
                        <div class="mt-10 bg-white p-6 rounded-lg shadow">
                            <h4 class="text-lg font-medium mb-4">Tulis Ulasan</h4>
                            <form action="{{ route('reviews.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                <div class="mb-4">
                                    <label class="block text-gray-700 mb-2">Rating Anda</label>
                                    <div class="flex items-center space-x-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <div class="relative">
                                                <input type="radio" id="rating-{{ $i }}" name="rating"
                                                    value="{{ $i }}"
                                                    class="absolute opacity-0 w-full h-full cursor-pointer peer"
                                                    {{ $i == 5 ? 'checked' : '' }}>
                                                <label for="rating-{{ $i }}"
                                                    class="block text-3xl text-gray-300 peer-checked:text-yellow-400 cursor-pointer">
                                                    ★
                                                </label>
                                            </div>
                                        @endfor
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="comment" class="block text-gray-700 mb-2">Ulasan (opsional)</label>
                                    <textarea name="comment" id="comment" rows="4" class="w-full border border-gray-300 rounded p-2"></textarea>
                                </div>

                                <button type="submit" class="btn-primary">Kirim Ulasan</button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>

            <!-- Produk Terkait -->
            <div class="mb-16">
                <h3 class="text-2xl font-bold mb-6">Anda Mungkin Juga Suka</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach ($relatedProducts as $relatedProduct)
                        @include('components.product-card', ['product' => $relatedProduct])
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
