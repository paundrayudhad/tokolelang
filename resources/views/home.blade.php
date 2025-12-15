@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-gradient-to-br from-stone-900 via-stone-800 to-stone-900 text-white py-16 md:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6">
                Temukan Barang <span class="text-amber-500">Impian</span> Anda
            </h1>
            <p class="text-lg md:text-xl text-stone-300 max-w-2xl mx-auto mb-8">
                Platform lelang online terpercaya dengan koleksi barang berkualitas. Dapatkan penawaran terbaik untuk produk premium pilihan.
            </p>
            <a href="#products" class="inline-flex items-center gap-2 bg-amber-600 hover:bg-amber-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                Lihat Produk
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </a>
        </div>
    </section>

    {{-- Categories --}}
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-stone-900 mb-6">Kategori Populer</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @foreach($categories as $category)
                    <a href="{{ route('category.show', $category->slug) }}" class="group">
                        <div class="bg-stone-100 rounded-xl p-4 text-center hover:bg-amber-50 hover:ring-2 hover:ring-amber-500 transition-all">
                            <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-amber-200">
                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                            </div>
                            <h3 class="font-medium text-stone-900">{{ $category->name }}</h3>
                            <p class="text-sm text-stone-500">{{ $category->active_products_count }} Produk</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Search Results Notice --}}
    @if($search)
        <section class="py-4 bg-amber-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between">
                    <p class="text-stone-700">
                        Hasil pencarian untuk: <span class="font-semibold">"{{ $search }}"</span>
                        ({{ $products->total() }} produk ditemukan)
                    </p>
                    <a href="{{ route('home') }}" class="text-amber-600 hover:text-amber-700 font-medium">
                        Hapus filter
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Featured Products --}}
    @if($featuredProducts->isNotEmpty() && !$search)
        <section class="py-12 bg-stone-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-stone-900">Produk Unggulan</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- All Products --}}
    <section id="products" class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-stone-900 mb-6">
                {{ $search ? 'Hasil Pencarian' : 'Semua Produk Lelang' }}
            </h2>

            @if($products->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-stone-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="text-lg font-medium text-stone-900 mb-2">Tidak ada produk ditemukan</h3>
                    <p class="text-stone-500">Coba kata kunci pencarian yang berbeda</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $products->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
