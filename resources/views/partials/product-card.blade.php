<a href="{{ route('product.show', $product->slug) }}" class="group">
    <div class="bg-white rounded-xl overflow-hidden border border-stone-200 hover:border-amber-500 hover:shadow-lg transition-all">
        {{-- Image --}}
        <div class="relative aspect-square bg-stone-100">
            @if($product->images && count($product->images) > 0)
                <img 
                    src="{{ Storage::url($product->images[0]) }}" 
                    alt="{{ $product->name }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                >
            @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-16 h-16 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            @endif

            {{-- Badges --}}
            <div class="absolute top-2 left-2 flex flex-col gap-1">
                @if($product->discount_percentage)
                    <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">
                        -{{ $product->discount_percentage }}%
                    </span>
                @endif
                @if($product->is_featured)
                    <span class="bg-amber-500 text-white text-xs font-bold px-2 py-1 rounded">
                        Unggulan
                    </span>
                @endif
            </div>

            @if($product->is_sold)
                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                    <span class="bg-red-600 text-white font-bold px-4 py-2 rounded-lg">TERJUAL</span>
                </div>
            @endif
        </div>

        {{-- Content --}}
        <div class="p-4">
            <span class="text-xs text-amber-600 font-medium">{{ $product->category->name }}</span>
            <h3 class="font-semibold text-stone-900 mt-1 line-clamp-2 group-hover:text-amber-600">
                {{ $product->name }}
            </h3>

            <div class="mt-2">
                <p class="text-lg font-bold text-amber-600">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>
                @if($product->original_price)
                    <p class="text-sm text-stone-400 line-through">
                        Rp {{ number_format($product->original_price, 0, ',', '.') }}
                    </p>
                @endif
            </div>

            <div class="flex items-center gap-2 mt-3 text-xs text-stone-500">
                <span class="bg-stone-100 px-2 py-1 rounded">{{ $product->condition }}</span>
                <span class="flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    {{ $product->location }}
                </span>
            </div>
        </div>
    </div>
</a>
