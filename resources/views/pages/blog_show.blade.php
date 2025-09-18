@extends('layouts.app')

@section('content')
    <header class="bg-cover" style="background-image: url({{ asset('img/home-hero-bg.jpg') }})">
        <div class="h-[400px] flex flex-col items-center justify-center" style="z-index: 1">
            <h1 class="text-7xl font-medium text-center text-white md:w-[60%] mx-auto mb-10">
                {{ $blog->title }}
            </h1>
        </div>
    </header>

    <div class="py-10 md:py-24">
        <div class="max-w-5xl mx-auto px-6">
            <article class="bg-white rounded-lg overflow-hidden">
                @if ($blog->image)
                    <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}"
                        class="w-full h-96 object-cover">
                @else
                    <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500">No Image</span>
                    </div>
                @endif

                <div class="p-8">
                    <div class="flex items-center text-sm text-gray-500 mb-4">
                        <span>By {{ $blog->user->name }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ $blog->created_at->format('M d, Y') }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ $blog->created_at->diffForHumans() }}</span>
                    </div>

                    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $blog->title }}</h1>

                    <div class="prose max-w-none text-gray-700">
                        {!! $blog->description !!}
                    </div>
                </div>
            </article>
        </div>
    </div>

    <div class="py-10 md:py-24 bg-cover bg-center" style="background-image: url({{ asset('img/home-hero-bg.jpg') }})">
        <div class="max-w-7xl mx-auto px-6">
            <div class="md:w-[40%] mx-auto">
                <h2 class="text-center text-white text-5xl font-medium mb-5">
                    Flash Sale: Up to 50% Off On Select Items!
                </h2>
                <p class="text-center text-white mb-7">
                    Don't miss out on our flash sale event! For a limited time, enjoy up to 50% off on a selection of
                    our
                    best-selling products.
                </p>
                <a href="{{ route('home.products') }}"
                    class="block mx-auto w-max py-3 px-6 rounded-full text-white bg-transparent border border-white hover:bg-white hover:text-black transition">
                    Shop Now
                </a>
            </div>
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
