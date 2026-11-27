<x-layouts.app title="Belanja" :active="'belanja'">

    <div class="max-w-screen-xl mx-auto px-8 py-12">

        <!-- Section 1: Sembako Pokok -->
        <section class="mb-14">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-bold text-[#2b2925] text-xl">{{ $sembakoCategory?->name ?? 'Sembako Pokok' }}</h2>
                <span class="text-sm text-[#615a57]">{{ $sembakoProducts->count() }} produk</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                @forelse($sembakoProducts as $product)
                    <form action="{{ route('cart.add') }}" method="POST" class="block">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="w-full text-left cursor-pointer group" title="Tambah {{ $product->name }} ke keranjang">
                            <x-product-card :product="$product" variant="simple" />
                        </button>
                    </form>
                @empty
                    <p class="text-[#615a57] col-span-full">Belum ada produk sembako.</p>
                @endforelse
            </div>
        </section>

        <!-- Section 2: Banyak jenis pilihan lain (all other categories) -->
        <section>
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-bold text-[#2b2925] text-xl">Banyak jenis pilihan lain</h2>
                <span class="text-sm text-[#615a57]">{{ $otherProducts->count() }} produk</span>
            </div>

            @forelse($otherCategories as $cat)
                @if($cat->products->isNotEmpty())
                    <div class="mb-10">
                        <h3 class="font-semibold text-[#615a57] text-sm uppercase tracking-widest mb-4 pb-2 border-b border-[#2b2925]/10">
                            {{ $cat->name }}
                        </h3>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">
                            @foreach($cat->products as $product)
                                <form action="{{ route('cart.add') }}" method="POST" class="block">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full text-left cursor-pointer group" title="Tambah {{ $product->name }} ke keranjang">
                                        <x-product-card :product="$product" variant="simple" />
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                @endif
            @empty
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">
                    @forelse($otherProducts as $product)
                        <form action="{{ route('cart.add') }}" method="POST" class="block">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full text-left cursor-pointer group" title="Tambah {{ $product->name }} ke keranjang">
                                <x-product-card :product="$product" variant="simple" />
                            </button>
                        </form>
                    @empty
                        <p class="text-[#615a57] col-span-full">Belum ada pilihan produk lainnya.</p>
                    @endforelse
                </div>
            @endforelse
        </section>

    </div>

</x-layouts.app>
