<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CartService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public const SHIPPING_FLAT_COST = 500;

    public function __construct(
        protected CartService $cartService
    ) {}

    /**
     * Display the checkout page.
     */
    public function index(): View
    {
        $cartItems = $this->cartService->getItems();
        $subtotal = $this->cartService->getTotalPrice();
        $shippingCost = $cartItems->isEmpty() ? 0 : self::SHIPPING_FLAT_COST;
        $totalAmount = $subtotal + $shippingCost;

        return view('pages.checkout', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'shippingCost' => $shippingCost,
            'totalAmount' => $totalAmount,
            'formattedSubtotal' => 'IDR ' . number_format($subtotal, 0, ',', '.'),
            'formattedShippingCost' => 'IDR ' . number_format($shippingCost, 0, ',', '.'),
            'formattedTotalAmount' => 'IDR ' . number_format($totalAmount, 0, ',', '.'),
        ]);
    }

    /**
     * Process checkout form and store order.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nomor' => ['required', 'string', 'max:25'],
            'alamat' => ['required', 'string', 'max:500'],
            'pesan' => ['nullable', 'string', 'max:1000'],
            'payment' => ['required', 'string', 'in:dana,gopay,ovo,cod'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nomor.required' => 'Nomor WhatsApp wajib diisi.',
            'alamat.required' => 'Alamat pengiriman lengkap wajib diisi.',
            'payment.required' => 'Pilih metode pembayaran.',
            'payment.in' => 'Metode pembayaran tidak valid.',
        ]);

        $rawCart = $this->cartService->getRawCart();

        if (empty($rawCart)) {
            return redirect()->route('keranjang')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        try {
            $order = DB::transaction(function () use ($validated, $rawCart) {
                // Fetch products with locking to prevent overselling
                $products = Product::whereIn('id', array_keys($rawCart))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $calculatedSubtotal = 0;
                $itemsToCreate = [];

                foreach ($rawCart as $productId => $quantity) {
                    $qty = (int) $quantity;
                    if ($qty < 1) {
                        continue;
                    }

                    $product = $products->get($productId);

                    if (! $product || ! $product->is_active) {
                        throw new Exception('Produk "' . ($product?->name ?? 'ID ' . $productId) . '" saat ini tidak lagi tersedia.');
                    }

                    if ($product->stock < $qty) {
                        throw new Exception('Stok produk "' . $product->name . '" tidak mencukupi (sisa stok: ' . $product->stock . ', permintaan: ' . $qty . ').');
                    }

                    $itemSubtotal = $product->price * $qty;
                    $calculatedSubtotal += $itemSubtotal;

                    $itemsToCreate[] = [
                        'product' => $product,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $qty,
                        'subtotal' => $itemSubtotal,
                    ];
                }

                if (empty($itemsToCreate)) {
                    throw new Exception('Tidak ada item valid di dalam keranjang.');
                }

                // Generate unique order code
                do {
                    $orderCode = 'SBC-' . date('Ymd') . '-' . strtoupper(Str::random(5));
                } while (Order::where('order_code', $orderCode)->exists());

                $shippingCost = self::SHIPPING_FLAT_COST;
                $totalAmount = $calculatedSubtotal + $shippingCost;

                // Create Order record
                $order = Order::create([
                    'order_code' => $orderCode,
                    'customer_name' => $validated['nama'],
                    'customer_phone' => $validated['nomor'],
                    'shipping_address' => $validated['alamat'],
                    'notes' => $validated['pesan'] ?? null,
                    'payment_method' => $validated['payment'],
                    'status' => 'pending',
                    'subtotal' => $calculatedSubtotal,
                    'shipping_cost' => $shippingCost,
                    'total_amount' => $totalAmount,
                ]);

                // Create OrderItems and decrement stock
                foreach ($itemsToCreate as $itemData) {
                    $order->items()->create([
                        'product_id' => $itemData['product_id'],
                        'product_name' => $itemData['product_name'],
                        'price' => $itemData['price'],
                        'quantity' => $itemData['quantity'],
                        'subtotal' => $itemData['subtotal'],
                    ]);

                    $itemData['product']->decrement('stock', $itemData['quantity']);
                }

                // Clear session cart on successful transaction
                $this->cartService->clear();

                return $order;
            });

            return redirect()->route('order.success', $order->order_code)
                ->with('success', 'Pesanan Anda dengan nomor ' . $order->order_code . ' berhasil dibuat!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the order confirmation / success page.
     */
    public function success(string $order_code): View
    {
        $order = Order::with('items')->where('order_code', $order_code)->firstOrFail();

        $rawNumber = (string) config('services.whatsapp.admin_number', '');
        $adminNumber = preg_replace('/[^0-9]/', '', $rawNumber);

        // Normalize leading 0 to Indonesian 62
        if (str_starts_with($adminNumber, '0')) {
            $adminNumber = '62' . substr($adminNumber, 1);
        }

        $waUrl = null;
        if (! empty($adminNumber)) {
            $itemsSummary = '';
            foreach ($order->items as $item) {
                $itemsSummary .= "\n- " . $item->product_name . ' (' . $item->quantity . 'x) : ' . $item->formatted_subtotal;
            }

            $message = "Halo Warung Sembakoci, saya ingin konfirmasi pesanan:\n\n" .
                "*No. Pesanan:* " . $order->order_code . "\n" .
                "*Nama:* " . $order->customer_name . "\n" .
                "*No. WhatsApp:* " . $order->customer_phone . "\n" .
                "*Alamat:* " . $order->shipping_address . "\n" .
                ($order->notes ? "*Catatan:* " . $order->notes . "\n" : "") .
                "*Metode Pembayaran:* " . strtoupper($order->payment_method) . "\n" .
                "\n*Daftar Belanja:* " . $itemsSummary . "\n\n" .
                "*Subtotal:* " . $order->formatted_subtotal . "\n" .
                "*Ongkir:* " . $order->formatted_shipping_cost . "\n" .
                "*Total Pembayaran:* " . $order->formatted_total_amount . "\n\n" .
                "Mohon diproses, terima kasih!";

            $waUrl = 'https://wa.me/' . $adminNumber . '?text=' . rawurlencode($message);
        }

        return view('pages.order-success', [
            'order' => $order,
            'waUrl' => $waUrl,
            'hasAdminWa' => ! empty($adminNumber),
        ]);
    }
}
