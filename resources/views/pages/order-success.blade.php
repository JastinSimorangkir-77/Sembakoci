<x-layouts.app title="Konfirmasi Pesanan" :active="''">

    <div class="max-w-3xl mx-auto px-8 py-12">
        <!-- Success Header -->
        <div class="text-center mb-10">
            <div class="w-20 h-20 mx-auto mb-5 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-[#2b2925] mb-2">Pesanan Berhasil Dibuat!</h1>
            <p class="text-[#615a57] text-base max-w-md mx-auto">
                Terima kasih, <span class="font-semibold text-[#2b2925]">{{ $order->customer_name }}</span>. Pesanan Anda telah tersimpan dan siap diproses oleh Warung Sembakoci.
            </p>
        </div>

        <!-- Order Information Card -->
        <div class="bg-white/70 rounded-2xl p-8 border border-[#2b2925]/15 shadow-sm space-y-6">
            <!-- Header Meta -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-[#2b2925]/10 gap-3">
                <div>
                    <span class="text-xs uppercase tracking-wider text-[#615a57] font-semibold">Nomor Pesanan</span>
                    <p class="text-xl font-bold text-[#2b2925] tracking-wide">{{ $order->order_code }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                        {{ strtoupper($order->status) }}
                    </span>
                    <span class="text-xs text-[#615a57]">
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </span>
                </div>
            </div>

            <!-- Customer & Delivery Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-[#615a57] font-semibold">Nama Pelanggan:</p>
                    <p class="text-[#2b2925] font-medium">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <p class="text-[#615a57] font-semibold">Nomor WhatsApp:</p>
                    <p class="text-[#2b2925] font-medium">{{ $order->customer_phone }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-[#615a57] font-semibold">Alamat Pengiriman:</p>
                    <p class="text-[#2b2925] font-medium">{{ $order->shipping_address }}</p>
                </div>
                @if($order->notes)
                    <div class="md:col-span-2">
                        <p class="text-[#615a57] font-semibold">Catatan:</p>
                        <p class="text-[#2b2925] italic">{{ $order->notes }}</p>
                    </div>
                @endif
                <div>
                    <p class="text-[#615a57] font-semibold">Metode Pembayaran:</p>
                    <p class="text-[#2b2925] font-bold uppercase">{{ $order->payment_method }}</p>
                </div>
            </div>

            <!-- Ordered Items -->
            <div class="pt-4 border-t border-[#2b2925]/10">
                <h3 class="font-bold text-[#2b2925] text-base mb-4">Daftar Barang Belanja</h3>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between text-sm py-2 border-b border-[#2b2925]/5 last:border-none">
                            <div>
                                <span class="font-semibold text-[#2b2925]">{{ $item->product_name }}</span>
                                <span class="text-[#615a57] ml-2">({{ $item->quantity }} &times; {{ $item->formatted_price }})</span>
                            </div>
                            <span class="font-semibold text-[#2b2925]">{{ $item->formatted_subtotal }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Cost Summary -->
            <div class="pt-4 border-t border-[#2b2925]/10 space-y-2 text-base">
                <div class="flex justify-between text-[#615a57]">
                    <span>Subtotal</span>
                    <span>{{ $order->formatted_subtotal }}</span>
                </div>
                <div class="flex justify-between text-[#615a57]">
                    <span>Ongkos Kirim</span>
                    <span>{{ $order->formatted_shipping_cost }}</span>
                </div>
                <div class="flex justify-between text-[#2b2925] font-bold text-lg pt-2 border-t border-[#2b2925]/10">
                    <span>Total Pembayaran</span>
                    <span>{{ $order->formatted_total_amount }}</span>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="mt-8 space-y-4 text-center">
            @if($waUrl)
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-3 w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-lg rounded-[40px] px-8 py-4 shadow-md transition-colors duration-200">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.694.074-1.135-.07-.35-.113-.799-.272-1.38-.528-2.457-1.07-4.049-3.585-4.172-3.748-.124-.165-.999-1.332-.999-2.54 0-1.21.633-1.802.859-2.047.227-.246.495-.308.66-.308.165 0 .33.001.474.008.152.008.358-.058.558.425.207.495.703 1.716.764 1.84.062.125.103.271.021.436-.083.165-.124.268-.247.412-.125.144-.262.321-.375.431-.124.124-.254.258-.11.506.144.247.64 1.055 1.373 1.708.944.841 1.74 1.101 1.988 1.225.247.124.392.103.536-.062.144-.165.619-.721.784-.969.165-.247.33-.206.557-.123.227.082 1.442.68 1.69.804.248.124.413.186.474.289.062.103.062.597-.082 1.002z"/>
                    </svg>
                    <span>Kirim Rincian Pesanan ke WhatsApp Penjual</span>
                </a>
                <p class="text-xs text-[#615a57]">Klik tombol di atas untuk membuka chat WhatsApp dengan format rincian pesanan yang sudah terisi otomatis.</p>
            @else
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-left">
                    <p class="text-sm font-semibold text-amber-900">Informasi Kontak Penjual</p>
                    <p class="text-xs text-amber-700 mt-1">
                        Nomor WhatsApp penjual belum dikonfigurasi pada sistem. Tim Warung Sembakoci akan segera menghubungi nomor Anda di <span class="font-bold">{{ $order->customer_phone }}</span> untuk mengonfirmasi pengiriman pesanan ini.
                    </p>
                </div>
            @endif

            <div>
                <a href="{{ route('belanja') }}"
                   class="inline-block text-[#2b2925] font-semibold text-base hover:underline py-2">
                    &larr; Belanja Lagi
                </a>
            </div>
        </div>
    </div>

</x-layouts.app>
