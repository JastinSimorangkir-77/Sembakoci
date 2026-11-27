<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutOrderTest extends TestCase
{
    use RefreshDatabase;

    protected Product $product1;
    protected Product $secondProduct;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CategorySeeder::class);
        $this->seed(ProductSeeder::class);

        $this->product1 = Product::where('slug', 'minyak-goreng')->first();
        $this->secondProduct = Product::where('slug', 'gula-pasir')->first();
    }

    public function test_1_checkout_page_can_be_opened(): void
    {
        session(['cart' => [$this->product1->id => 2]]);

        $response = $this->get(route('checkout'));
        $response->assertStatus(200);
        $response->assertSee('Checkout Pesanan');
        $response->assertSee($this->product1->name);
        $response->assertSee('IDR 35.000');
        $response->assertSee('Pesan Sekarang');
    }

    public function test_2_checkout_fails_if_cart_is_empty(): void
    {
        session()->forget('cart');

        $response = $this->post(route('checkout.store'), [
            'nama' => 'Budi Santoso',
            'nomor' => '08123456789',
            'alamat' => 'Jl. Merdeka No. 10',
            'payment' => 'dana',
        ]);

        $response->assertRedirect(route('keranjang'));
        $response->assertSessionHas('error');
        $this->assertEquals(0, Order::count());
    }

    public function test_3_customer_form_validation_works(): void
    {
        session(['cart' => [$this->product1->id => 1]]);

        $response = $this->post(route('checkout.store'), [
            'nama' => '',
            'nomor' => '',
            'alamat' => '',
            'payment' => 'invalid_method',
        ]);

        $response->assertSessionHasErrors(['nama', 'nomor', 'alamat', 'payment']);
        $this->assertEquals(0, Order::count());
    }

    public function test_4_and_5_order_and_order_items_stored_successfully(): void
    {
        session(['cart' => [
            $this->product1->id => 2,
            $this->secondProduct->id => 1,
        ]]);

        $response = $this->post(route('checkout.store'), [
            'nama' => 'Siti Rahma',
            'nomor' => '08987654321',
            'alamat' => 'Gang Melati No. 5',
            'pesan' => 'Tolong antar sore hari',
            'payment' => 'dana',
        ]);

        $this->assertEquals(1, Order::count());
        $order = Order::first();

        $this->assertNotNull($order);
        $this->assertStringStartsWith('SBC-', $order->order_code);
        $this->assertEquals('Siti Rahma', $order->customer_name);
        $this->assertEquals('08987654321', $order->customer_phone);
        $this->assertEquals('Gang Melati No. 5', $order->shipping_address);
        $this->assertEquals('Tolong antar sore hari', $order->notes);
        $this->assertEquals('dana', $order->payment_method);
        $this->assertEquals('pending', $order->status);

        $response->assertRedirect(route('order.success', $order->order_code));

        // Check order items
        $this->assertCount(2, $order->items);
        $item1 = $order->items->where('product_id', $this->product1->id)->first();
        $this->assertNotNull($item1);
        $this->assertEquals($this->product1->name, $item1->product_name);
        $this->assertEquals(17500, $item1->price);
        $this->assertEquals(2, $item1->quantity);
        $this->assertEquals(35000, $item1->subtotal);

        $item2 = $order->items->where('product_id', $this->secondProduct->id)->first();
        $this->assertNotNull($item2);
        $this->assertEquals($this->secondProduct->name, $item2->product_name);
        $this->assertEquals(17500, $item2->price);
        $this->assertEquals(1, $item2->quantity);
        $this->assertEquals(17500, $item2->subtotal);
    }

    public function test_6_and_7_total_based_on_database_prices_and_ignores_request_tampering(): void
    {
        session(['cart' => [$this->product1->id => 3]]);

        $response = $this->post(route('checkout.store'), [
            'nama' => 'Joko Anwar',
            'nomor' => '08111222333',
            'alamat' => 'Jl. Mawar No. 1',
            'payment' => 'gopay',
            'price' => 100,
            'subtotal' => 300,
            'total_amount' => 500,
        ]);

        $order = Order::first();
        $this->assertNotNull($order);

        // 3 * 17500 = 52500 subtotal + 500 shipping = 53000 total
        $this->assertEquals(52500, $order->subtotal);
        $this->assertEquals(500, $order->shipping_cost);
        $this->assertEquals(53000, $order->total_amount);
        $this->assertEquals('IDR 53.000', $order->formatted_total_amount);
    }

    public function test_8_product_stock_decreased_after_order(): void
    {
        $initialStock1 = $this->product1->stock;
        $initialStock2 = $this->secondProduct->stock;

        session(['cart' => [
            $this->product1->id => 5,
            $this->secondProduct->id => 2,
        ]]);

        $this->post(route('checkout.store'), [
            'nama' => 'Ahmad Dahlan',
            'nomor' => '08222333444',
            'alamat' => 'Jl. Sudirman 45',
            'payment' => 'ovo',
        ]);

        $this->product1->refresh();
        $this->secondProduct->refresh();

        $this->assertEquals($initialStock1 - 5, $this->product1->stock);
        $this->assertEquals($initialStock2 - 2, $this->secondProduct->stock);
    }

    public function test_9_checkout_fails_when_stock_is_insufficient(): void
    {
        $this->product1->update(['stock' => 2]);
        $initialStock = $this->product1->stock;

        session(['cart' => [$this->product1->id => 5]]);

        $response = $this->post(route('checkout.store'), [
            'nama' => 'Budi Utomo',
            'nomor' => '08555666777',
            'alamat' => 'Jl. Diponegoro 12',
            'payment' => 'cod',
        ]);

        $response->assertSessionHas('error');
        $this->assertEquals(0, Order::count());

        $this->product1->refresh();
        $this->assertEquals($initialStock, $this->product1->stock);
    }

    public function test_10_session_cart_is_cleared_after_successful_checkout(): void
    {
        session(['cart' => [$this->product1->id => 2]]);

        $this->post(route('checkout.store'), [
            'nama' => 'Dewi Sartika',
            'nomor' => '08777888999',
            'alamat' => 'Jl. Kartini 9',
            'payment' => 'dana',
        ]);

        $this->assertEmpty(session('cart', []));
    }

    public function test_11_session_cart_is_not_cleared_if_transaction_fails(): void
    {
        $this->product1->update(['stock' => 1]);

        session(['cart' => [$this->product1->id => 4]]);

        $this->post(route('checkout.store'), [
            'nama' => 'Dewi Sartika',
            'nomor' => '08777888999',
            'alamat' => 'Jl. Kartini 9',
            'payment' => 'dana',
        ]);

        $this->assertEquals([$this->product1->id => 4], session('cart'));
    }

    public function test_12_order_confirmation_page_accessible_only_with_valid_order_code(): void
    {
        $order = Order::create([
            'order_code' => 'SBC-20261124-TEST1',
            'customer_name' => 'Rina Wijaya',
            'customer_phone' => '08123123123',
            'shipping_address' => 'Jl. Pahlawan No. 7',
            'payment_method' => 'dana',
            'status' => 'pending',
            'subtotal' => 23000,
            'shipping_cost' => 500,
            'total_amount' => 23500,
        ]);

        $order->items()->create([
            'product_id' => $this->product1->id,
            'product_name' => $this->product1->name,
            'price' => 11500,
            'quantity' => 2,
            'subtotal' => 23000,
        ]);

        // Valid code
        $responseValid = $this->get(route('order.success', 'SBC-20261124-TEST1'));
        $responseValid->assertStatus(200);
        $responseValid->assertSee('SBC-20261124-TEST1');
        $responseValid->assertSee('Rina Wijaya');
        $responseValid->assertSee('IDR 23.500');

        // Invalid code returns 404
        $responseInvalid = $this->get(route('order.success', 'INVALID-CODE-999'));
        $responseInvalid->assertStatus(404);
    }

    public function test_13_whatsapp_link_generated_properly(): void
    {
        config(['services.whatsapp.admin_number' => '081234567890']);

        $order = Order::create([
            'order_code' => 'SBC-20261124-TEST2',
            'customer_name' => 'Hasan Basri',
            'customer_phone' => '08199988877',
            'shipping_address' => 'Jl. Cempaka No. 3',
            'payment_method' => 'cod',
            'status' => 'pending',
            'subtotal' => 11500,
            'shipping_cost' => 500,
            'total_amount' => 12000,
        ]);

        $order->items()->create([
            'product_id' => $this->product1->id,
            'product_name' => $this->product1->name,
            'price' => 11500,
            'quantity' => 1,
            'subtotal' => 11500,
        ]);

        $response = $this->get(route('order.success', $order->order_code));
        $response->assertStatus(200);

        $response->assertSee('https://wa.me/6281234567890');
        $response->assertSee('Kirim Rincian Pesanan ke WhatsApp Penjual');
    }
}
