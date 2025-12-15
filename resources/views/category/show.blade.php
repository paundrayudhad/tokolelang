@extends('layouts.app')

@section('title', $category->name)
@section('description', $category->description)

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-stone-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-amber-600">Beranda</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-stone-900">{{ $category->name }}</span>
        </nav>

        {{-- Category Header --}}
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 rounded-xl p-8 mb-8 text-white">
            <h1 class="text-3xl font-bold mb-2">{{ $category->name }}</h1>
            @if($category->description)
                <p class="text-amber-100">{{ $category->description }}</p>
            @endif
            <p class="mt-4 text-amber-200">{{ $products->total() }} produk ditemukan</p>
        </div>

        {{-- Search in Category --}}
        <div class="mb-8">
            <form action="{{ route('category.show', $category->slug) }}" method="GET" class="max-w-md">
                <div class="relative">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ $search }}"
                        placeholder="Cari di kategori {{ $category->name }}..."
                        class="w-full pl-10 pr-4 py-3 border border-stone-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                    >
                    <svg class="w-5 h-5 text-stone-400 absolute left-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </form>
        </div>

        @if($search)
            <div class="bg-amber-50 rounded-lg p-4 mb-6 flex items-center justify-between">
                <p class="text-stone-700">
                    Hasil pencarian untuk: <span class="font-semibold">"{{ $search }}"</span>
                </p>
                <a href="{{ route('category.show', $category->slug) }}" class="text-amber-600 hover:text-amber-700 font-medium">
                    Hapus filter
                </a>
            </div>
        @endif

        {{-- Products Grid --}}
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
@endsection
