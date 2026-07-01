<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\XenditService;
use Illuminate\Http\Request;

class TableController extends Controller
{
    protected function getCartKey(string $code): string
    {
        return "cart.{$code}";
    }

    protected function resolveCart(string $code): array
    {
        return session($this->getCartKey($code), []);
    }

    protected function cartDetails(array $cart): array
    {
        $items = [];

        foreach ($cart as $menuItemId => $quantity) {
            $menuItem = MenuItem::find($menuItemId);

            if (! $menuItem) {
                continue;
            }

            $items[] = [
                'menu_item' => $menuItem,
                'quantity' => $quantity,
                'subtotal' => $menuItem->price * $quantity,
            ];
        }

        return $items;
    }

    public function show(string $code)
    {
        $table = CafeTable::where('code', $code)->firstOrFail();

        $menuItems = MenuItem::where('active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $cart = $this->resolveCart($code);
        $cartItems = $this->cartDetails($cart);
        $cartTotal = collect($cartItems)->sum('subtotal');

        return view('table.show', compact('table', 'menuItems', 'cartItems', 'cartTotal', 'cart'));
    }

    public function addToCart(Request $request, string $code)
    {
        $table = CafeTable::where('code', $code)->firstOrFail();

        $attributes = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $quantity = $attributes['quantity'] ?? 1;
        $cart = $this->resolveCart($table->code);
        $cart[$attributes['menu_item_id']] = ($cart[$attributes['menu_item_id']] ?? 0) + $quantity;

        session([$this->getCartKey($table->code) => $cart]);

        return redirect()->route('table.show', ['code' => $table->code])
            ->with('success', 'Menu berhasil ditambahkan ke keranjang.');
    }

    public function cart(string $code)
    {
        $table = CafeTable::where('code', $code)->firstOrFail();
        $cart = $this->resolveCart($table->code);
        $cartItems = $this->cartDetails($cart);
        $cartTotal = collect($cartItems)->sum('subtotal');

        return view('table.cart', compact('table', 'cartItems', 'cartTotal'));
    }

    public function removeCartItem(Request $request, string $code)
    {
        $table = CafeTable::where('code', $code)->firstOrFail();

        $attributes = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
        ]);

        $cart = $this->resolveCart($table->code);
        unset($cart[$attributes['menu_item_id']]);

        session([$this->getCartKey($table->code) => $cart]);

        return redirect()->route('table.cart', ['code' => $table->code])
            ->with('success', 'Item keranjang berhasil dihapus.');
    }

    public function checkout(Request $request, string $code)
    {
        $table = CafeTable::where('code', $code)->firstOrFail();

        $attributes = $request->validate([
            'customer_name' => 'nullable|string|max:100',
            'payment_method' => 'required|in:qris,cash',
        ]);

        $cart = $this->resolveCart($table->code);
        $cartItems = $this->cartDetails($cart);

        if (empty($cartItems)) {
            return redirect()->route('table.show', ['code' => $table->code])
                ->with('error', 'Keranjang kosong. Silakan pilih menu terlebih dahulu.');
        }

        $total = collect($cartItems)->sum('subtotal') * 1.007; // Adding 0.7% service fee

        $order = Order::create([
            'cafe_table_id' => $table->id,
            'status' => 'pending',
            'payment_method' => $attributes['payment_method'],
            'total' => $total,
            'customer_name' => $attributes['customer_name'] ?? null,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_item_id' => $item['menu_item']->id,
                'quantity' => $item['quantity'],
                'price' => $item['menu_item']->price,
            ]);
        }

        if ($order->payment_method === 'qris') {
            $xendit = new XenditService();
            $externalIdPrefix = config('services.xendit.external_id_prefix', 'cafemu');
            $invoice = $xendit->createInvoice([
                'external_id' => $externalIdPrefix . '-order-' . $order->id . '-' . time(),
                'amount' => (int) round($order->total),
                'description' => 'Pembayaran pesanan meja ' . $table->name,
            ]);

            if (! empty($invoice['id'])) {
                $order->update([
                    'xendit_invoice_id' => $invoice['id'],
                    'xendit_invoice_url' => $invoice['invoice_url'] ?? null,
                ]);
            }
        }

        session()->forget($this->getCartKey($table->code));

        return redirect()->route('order.payment', ['order' => $order->id]);
    }

    public function payment(Order $order)
    {
        return view('table.payment', compact('order'));
    }

    public function pay(Request $request, Order $order, XenditService $xendit)
    {
        if ($order->payment_method === 'qris') {
            if (! $order->xendit_invoice_id) {
                return back()->with('error', 'Invoice QRIS belum tersedia.');
            }

            $invoice = $xendit->getInvoice($order->xendit_invoice_id);
            $status = strtoupper($invoice['status'] ?? '');

            if (! in_array($status, ['PAID', 'SETTLED', 'PAID'])) {
                return back()->with('error', 'Pembayaran QRIS belum selesai. Silakan tunggu konfirmasi.');
            }

            $order->status = 'paid';
            $order->save();

            return redirect()->route('order.thankyou', ['order' => $order->id])
                ->with('success', 'Pembayaran QRIS berhasil. Terima kasih!');
        }

        return redirect()->route('order.thankyou', ['order' => $order->id])
            ->with('success', 'Pembayaran tunai dicatat. Silakan tunggu konfirmasi kasir.');
    }

    public function status(Order $order, XenditService $xendit)
    {
        $data = [
            'status' => $order->status,
            'payment_method' => $order->payment_method,
        ];

        if ($order->payment_method === 'qris' && $order->xendit_invoice_id) {
            $invoice = $xendit->getInvoice($order->xendit_invoice_id);
            $data['xendit_status'] = $invoice['status'] ?? null;
            if (in_array(strtoupper($data['xendit_status'] ?? ''), ['PAID', 'SETTLED', 'PAID']) && $order->status !== 'paid') {
                $order->update(['status' => 'paid']);
                $data['status'] = 'paid';
            }
        }

        return response()->json($data);
    }

    public function thankYou(Order $order)
    {
        return view('table.thankyou', compact('order'));
    }
}
