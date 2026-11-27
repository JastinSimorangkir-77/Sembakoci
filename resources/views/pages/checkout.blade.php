<x-layouts.app title="Checkout" :active="'checkout'">

    <div class="max-w-screen-xl mx-auto px-8 py-12">
        <h1 class="text-3xl font-bold text-[#2b2925] mb-8">Checkout Pesanan</h1>

        <div class="flex flex-col lg:flex-row gap-12">

            <!-- Left: Form -->
            <div class="flex-1">
                <form id="checkout-form" action="{{ route('checkout.store') }}" method="POST" class="space-y-8">
                    @csrf

                    <!-- Contact Info -->
                    <div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="nama" class="block font-bold text-[#2b2925] text-2xl mb-3">Nama</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap" required
                                       class="w-full border @error('nama') border-red-500 @else border-[#2b2925]/30 @enderror rounded-xl px-4 py-3 bg-white/60 text-[#2b2925] text-base outline-none focus:border-[#2b2925] transition-colors">
                                @error('nama')
                                    <p class="text-red-600 text-sm mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="nomor" class="block font-bold text-[#2b2925] text-2xl mb-3">Nomor</label>
                                <input type="tel" id="nomor" name="nomor" value="{{ old('nomor') }}" placeholder="Nomor WhatsApp (contoh: 08123456789)" required
                                       class="w-full border @error('nomor') border-red-500 @else border-[#2b2925]/30 @enderror rounded-xl px-4 py-3 bg-white/60 text-[#2b2925] text-base outline-none focus:border-[#2b2925] transition-colors">
                                @error('nomor')
                                    <p class="text-red-600 text-sm mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="alamat" class="block font-bold text-[#2b2925] text-2xl mb-3">Alamat</label>
                        <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" placeholder="Alamat lengkap pengiriman" required
                               class="w-full border @error('alamat') border-red-500 @else border-[#2b2925]/30 @enderror rounded-xl px-4 py-3 bg-white/60 text-[#2b2925] text-base outline-none focus:border-[#2b2925] transition-colors">
                        @error('alamat')
                            <p class="text-red-600 text-sm mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Pesan/Note -->
                    <div>
                        <label for="pesan" class="block font-bold text-[#2b2925] text-2xl mb-3">Pesan</label>
                        <textarea id="pesan" name="pesan" rows="4" placeholder="Catatan tambahan untuk pesanan (opsional)"
                                  class="w-full border @error('pesan') border-red-500 @else border-[#2b2925]/30 @enderror rounded-xl px-4 py-3 bg-white/60 text-[#2b2925] text-base outline-none focus:border-[#2b2925] transition-colors resize-none">{{ old('pesan') }}</textarea>
                        @error('pesan')
                            <p class="text-red-600 text-sm mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <h3 class="font-bold text-[#2b2925] text-2xl mb-5">Metode Pembayaran</h3>
                        @php $currentPayment = old('payment', 'dana'); @endphp
                        <div class="flex items-center gap-5 flex-wrap">
                            <label class="cursor-pointer">
                                <input type="radio" name="payment" value="dana" class="sr-only peer" {{ $currentPayment === 'dana' ? 'checked' : '' }}>
                                <div class="border-2 border-transparent peer-checked:border-[#2b2925] rounded-xl p-2 hover:border-[#b9ac99] transition-colors bg-white/70">
                                    <div class="w-16 h-16 rounded-lg flex items-center justify-center font-bold text-sm text-[#2b2925]">
                                        DANA
                                    </div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="payment" value="gopay" class="sr-only peer" {{ $currentPayment === 'gopay' ? 'checked' : '' }}>
                                <div class="border-2 border-transparent peer-checked:border-[#2b2925] rounded-xl p-2 hover:border-[#b9ac99] transition-colors bg-white/70">
                                    <div class="w-16 h-16 rounded-lg flex items-center justify-center font-bold text-xs text-[#2b2925]">
                                        GoPay
                                    </div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="payment" value="ovo" class="sr-only peer" {{ $currentPayment === 'ovo' ? 'checked' : '' }}>
                                <div class="border-2 border-transparent peer-checked:border-[#2b2925] rounded-xl p-2 hover:border-[#b9ac99] transition-colors bg-white/70">
                                    <div class="w-16 h-16 rounded-lg flex items-center justify-center font-bold text-xs text-[#2b2925]">
                                        OVO
                                    </div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="payment" value="cod" class="sr-only peer" {{ $currentPayment === 'cod' ? 'checked' : '' }}>
                                <div class="border-2 border-transparent peer-checked:border-[#2b2925] rounded-xl p-2 hover:border-[#b9ac99] transition-colors bg-white/70">
                                    <div class="w-16 h-16 rounded-lg flex items-center justify-center font-bold text-xs text-[#2b2925]">
                                        COD
                                    </div>
                                </div>
                            </label>
                        </div>
                        <p class="text-[#615a57] text-base font-semibold mt-4">Pilih pembayaran melalui e-wallet atau bayar tunai di tempat (COD).</p>
                        @error('payment')
                            <p class="text-red-600 text-sm mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                </form>
            </div>

            <!-- Divider -->
            <div class="hidden lg:block w-px bg-[#2b2925]/20"></div>

            <!-- Right: Order Summary -->
            <div class="w-full lg:w-96">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-bold text-[#2b2925] text-2xl">Rincian</h3>
                    <a href="{{ route('keranjang') }}" class="text-[#615a57] hover:text-[#2b2925] text-sm underline transition-colors">
                        Ubah Keranjang
                    </a>
                </div>

                <!-- Product Items List -->
                <div class="space-y-4 max-h-[360px] overflow-y-auto pr-2 mb-6">
                    @forelse($cartItems as $item)
                        @php $product = $item['product']; @endphp
                        <div class="flex items-start gap-4 pb-4 border-b border-[#2b2925]/10 last:border-none">
                            <div class="w-20 h-20 bg-[#d9d9d9] rounded-xl overflow-hidden shrink-0">
                                <img src="{{ asset($product->image_path ?: 'images/product-card.png') }}" alt="{{ $product->name }}"
                                     class="w-full h-full object-cover"
                                     onerror="this.onerror=null; this.src='{{ asset('images/product-card.png') }}';">
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[#2b2925] text-base font-medium truncate">{{ $product->name }}</p>
                                <p class="text-[#615a57] text-sm">({{ $item['quantity'] }} &times; {{ $product->formatted_price }})</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[#2b2925] text-sm font-semibold">{{ $item['formatted_subtotal'] }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center bg-white/40 rounded-xl border border-[#2b2925]/10 p-4">
                            <p class="text-[#615a57] text-sm">Keranjang belanja Anda masih kosong.</p>
                            <a href="{{ route('belanja') }}" class="inline-block mt-2 text-xs font-bold text-[#2b2925] underline">
                                Mulai Belanja
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Totals -->
                <div class="space-y-3 py-6 border-t border-[#2b2925]/20">
                    <div class="flex justify-between">
                        <span class="text-[#2b2925] text-xl font-normal">Subtotal</span>
                        <span class="text-[#615a57] text-base">{{ $formattedSubtotal }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#2b2925] text-xl font-normal">Ongkir</span>
                        <span class="text-[#615a57] text-base">{{ $formattedShippingCost }}</span>
                    </div>
                </div>
                <div class="flex justify-between py-4 border-t border-[#2b2925]/20">
                    <span class="font-bold text-[#2b2925] text-xl">Total</span>
                    <span class="text-[#2b2925] text-xl font-bold">{{ $formattedTotalAmount }}</span>
                </div>

                <!-- Order Button -->
                @if($cartItems->isEmpty())
                    <a href="{{ route('belanja') }}"
                       class="mt-6 block w-full bg-[#2b2925] text-[#efe9de] font-bold text-xl rounded-[40px] px-8 py-4 text-center hover:bg-[#3d3730] transition-colors duration-200">
                        Mulai Belanja
                    </a>
                @else
                    <button type="submit" form="checkout-form"
                            class="mt-6 block w-full bg-[#2b2925] text-[#efe9de] font-bold text-xl rounded-[40px] px-8 py-4 text-center hover:bg-[#3d3730] transition-colors duration-200 cursor-pointer">
                        Pesan Sekarang
                    </button>
                @endif
            </div>
        </div>
    </div>

</x-layouts.app>
