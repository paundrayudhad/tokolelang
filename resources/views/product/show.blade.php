@extends('layouts.app')

@section('title', $product->name)
@section('description', Str::limit(strip_tags($product->description), 160))

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-stone-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-amber-600">Beranda</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <a href="{{ route('category.show', $product->category->slug) }}" class="hover:text-amber-600">
                {{ $product->category->name }}
            </a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="text-stone-900">{{ Str::limit($product->name, 30) }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Images --}}
            <div>
                <div class="aspect-square bg-stone-100 rounded-xl overflow-hidden mb-4">
                    @if($product->images && count($product->images) > 0)
                        <img
                            src="{{ Storage::url($product->images[0]) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover"
                            id="mainImage"
                        >
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-24 h-24 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>

                @if($product->images && count($product->images) > 1)
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($product->images as $image)
                            <button
                                onclick="document.getElementById('mainImage').src='{{ Storage::url($image) }}'"
                                class="aspect-square bg-stone-100 rounded-lg overflow-hidden hover:ring-2 hover:ring-amber-500"
                            >
                                <img src="{{ Storage::url($image) }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Product Info --}}
            <div>
                <span class="inline-block bg-amber-100 text-amber-700 text-sm font-medium px-3 py-1 rounded-full mb-4">
                    {{ $product->category->name }}
                </span>

                <h1 class="text-2xl md:text-3xl font-bold text-stone-900 mb-4">{{ $product->name }}</h1>

                {{-- Price --}}
                <div class="bg-stone-50 rounded-xl p-6 mb-6">
                    <p class="text-sm text-stone-500 mb-1">Harga Lelang</p>
                    <p class="text-3xl font-bold text-amber-600">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                    @if($product->original_price)
                        <div class="flex items-center gap-2 mt-2">
                            <p class="text-stone-400 line-through">
                                Rp {{ number_format($product->original_price, 0, ',', '.') }}
                            </p>
                            <span class="bg-red-100 text-red-600 text-sm font-medium px-2 py-0.5 rounded">
                                Hemat {{ $product->discount_percentage }}%
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Quick Info --}}
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-white border border-stone-200 rounded-lg p-4">
                        <p class="text-sm text-stone-500">Kondisi</p>
                        <p class="font-semibold text-stone-900">{{ $product->condition }}</p>
                    </div>
                    <div class="bg-white border border-stone-200 rounded-lg p-4">
                        <p class="text-sm text-stone-500">Lokasi</p>
                        <p class="font-semibold text-stone-900">{{ $product->location }}</p>
                    </div>
                    @if($product->warranty)
                        <div class="bg-white border border-stone-200 rounded-lg p-4 col-span-2">
                            <p class="text-sm text-stone-500">Garansi</p>
                            <p class="font-semibold text-stone-900">{{ $product->warranty }}</p>
                        </div>
                    @endif
                </div>

                {{-- CTA Buttons --}}
                @php
                    $whatsapp = config('store.whatsapp');
                    $phone = config('store.phone');
                    $message = urlencode("Halo, saya tertarik dengan produk:\n\n*{$product->name}*\nHarga: Rp " . number_format($product->price, 0, ',', '.') . "\nLokasi: {$product->location}\n\nApakah masih tersedia?");
                @endphp

                <div class="space-y-3">
                    <a
                        href="https://wa.me/{{ $whatsapp }}?text={{ $message }}"
                        target="_blank"
                        class="flex items-center justify-center gap-2 w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors"
                    >
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Chat WhatsApp
                    </a>

                    <div class="grid grid-cols-2 gap-3">
                        <a
                            href="sms:{{ $phone }}?body={{ $message }}"
                            class="flex items-center justify-center gap-2 w-full border-2 border-amber-600 text-amber-600 hover:bg-amber-50 font-semibold py-3 px-6 rounded-lg transition-colors"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            Kirim SMS
                        </a>

                        <a
                            href="tel:{{ $phone }}"
                            class="flex items-center justify-center gap-2 w-full border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-semibold py-3 px-6 rounded-lg transition-colors"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            Telepon
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Description & Specifications --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-12">
            <div class="lg:col-span-2">
                <h2 class="text-xl font-bold text-stone-900 mb-4">Deskripsi Produk</h2>
                <div class="prose prose-stone max-w-none">
                    {!! $product->description !!}
                </div>
            </div>

            @php
    $specs = $product->specifications;

    // kalau masih string, decode JSON
    if (is_string($specs)) {
        $decoded = json_decode($specs, true);

        // kalau hasil decode masih string (double encoded), decode lagi
        if (is_string($decoded)) {
            $decoded = json_decode($decoded, true);
        }

        // kalau karena escape berlebihan, coba bersihkan
        if (!is_array($decoded)) {
            $clean = stripslashes(trim($specs, '"'));
            $decoded = json_decode($clean, true);
        }

        $specs = $decoded;
    }
@endphp

@if(!empty($specs) && is_array($specs))
    <div>
        <h2 class="text-xl font-bold text-stone-900 mb-4">Spesifikasi</h2>
        <div class="bg-stone-50 rounded-xl p-6">
            <dl class="space-y-3">
                @foreach($specs as $key => $value)
                    <div class="flex justify-between">
                        <dt class="text-stone-500">{{ $key }}</dt>
                        <dd class="font-medium text-stone-900">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
@endif

        </div>

        {{-- Related Products --}}
        @if($relatedProducts->isNotEmpty())
            <section class="mt-12 pt-12 border-t border-stone-200">
                <h2 class="text-xl font-bold text-stone-900 mb-6">Produk Serupa</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $relatedProduct)
                        @include('partials.product-card', ['product' => $relatedProduct])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
