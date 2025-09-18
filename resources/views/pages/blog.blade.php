@extends('layouts.app')

@section('content')
    <header class="bg-cover" style="background-image: url({{ asset('img/home-hero-bg.jpg') }})">
        <div class="h-[400px] flex flex-col items-center justify-center" style="z-index: 1">
            <h1 class="text-7xl font-medium text-center text-white md:w-[60%] mx-auto mb-10">
                Artikel
            </h1>
        </div>
    </header>

    <div class="py-10 md:py-24">
        <div class="max-w-7xl mx-auto px-6">
            @if ($blogs->isEmpty())
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">No blog posts available yet.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach ($blogs as $blog)
                        <div
                            class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                            @if ($blog->image)
                                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                                    class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-500">No Image</span>
                                </div>
                            @endif

                            <div class="p-6">
                                <div class="flex items-center text-sm text-gray-500 mb-2">
                                    <span>By {{ $blog->user->name }}</span>
                                    <span class="mx-2">•</span>
                                    <span>{{ $blog->created_at->format('M d, Y') }}</span>
                                </div>

                                <h2 class="text-xl font-semibold text-gray-800 mb-2 hover:text-blue-600 transition-colors">
                                    <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                                </h2>

                                <p class="text-gray-600 mb-4 line-clamp-3">{!! $blog->description !!}</p>

                                <a href="{{ route('blogs.show', $blog->slug) }}"
                                    class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                    Read more
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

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

@push('addon-style')
    <style>
        .prose {
            line-height: 1.75;
        }

        .prose p {
            margin-bottom: 1.25em;
        }
    </style>
@endpush
