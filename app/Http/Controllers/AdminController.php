<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Services\XenditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $attributes = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $attributes['email'])->first();

        if (! $user || ! Hash::check($attributes['password'], $user->password)) {
            return back()->with('error', 'Email atau password salah.');
        }

        // allow both admin and cashier to login
        if (! in_array($user->role, ['admin', 'cashier'])) {
            return back()->with('error', 'Akun ini tidak memiliki akses admin.');
        }

        $request->session()->put('admin_user_id', $user->id);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_user_id');

        return redirect()->route('admin.login');
    }

    public function dashboard(Request $request)
    {
        $currentUser = $request->attributes->get('admin_user') ?? null;

        return view('admin.dashboard', [
            'menuCount' => MenuItem::count(),
            'tableCount' => CafeTable::count(),
            'orderCount' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'paidOrders' => Order::where('status', 'paid')->count(),
            'recentOrders' => Order::with(['table', 'items.menuItem'])
                ->latest()
                ->take(10)
                ->get(),
            'currentUser' => $currentUser,
        ]);
    }

    /**
     * Income report view (admin only)
     */
    public function incomeReport(Request $request)
    {
        $start = $request->input('start') ? now()->parse($request->input('start'))->startOfDay() : now()->subDays(7)->startOfDay();
        $end = $request->input('end') ? now()->parse($request->input('end'))->endOfDay() : now()->endOfDay();

        $orders = Order::where('status', 'paid')
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->get();

        $total = $orders->sum('total');

        return view('admin.reports.income', compact('orders', 'total', 'start', 'end'));
    }

    public function users()
    {
        return view('admin.users.index', [
            'users' => User::where('role', 'cashier')->get(),
        ]);
    }

    public function createUser()
    {
        return view('admin.users.form');
    }

    public function storeUser(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $attributes['name'],
            'email' => $attributes['email'],
            'password' => Hash::make($attributes['password']),
            'role' => 'cashier',
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Akun kasir berhasil dibuat.');
    }

    public function destroyUser(User $user)
    {
        if ($user->role !== 'cashier') {
            return back()->with('error', 'Hanya akun kasir yang dapat dihapus dari halaman ini.');
        }

        $user->delete();

        return back()->with('success', 'Akun kasir berhasil dihapus.');
    }

    public function markOrderPaid(Order $order)
    {
        if ($order->payment_method !== 'cash') {
            return back()->with('error', 'Hanya pesanan tunai yang dapat dilunasi secara manual.');
        }

        if ($order->status !== 'paid') {
            $order->status = 'paid';
            $order->save();
        }

        return back()->with('success', 'Status pesanan tunai berhasil dilunasi.');
    }

    public function recentOrdersJson()
    {
        $orders = Order::with(['table', 'items.menuItem'])
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'orderCount' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'paidOrders' => Order::where('status', 'paid')->count(),
            'orders' => $orders->map(function ($order) {
                return [
                    'id' => $order->id,
                    'register_number' => $order->register_number,
                    'table' => $order->table->name,
                    'customer_name' => $order->customer_name ?: 'Tamu',
                    'payment_method' => ucfirst($order->payment_method ?? '-'),
                    'status' => ucfirst($order->status),
                    'items' => $order->items->map(fn ($item) => [
                        'name' => $item->menuItem->name,
                        'quantity' => $item->quantity,
                    ]),
                    'cash_action' => $order->payment_method === 'cash' && $order->status === 'pending',
                ];
            }),
        ]);
    }

    /**
     * Delete an order from income report
     */
    public function destroyOrder(Order $order)
    {
        $order->items()->delete();
        $order->delete();

        return back()->with('success', 'Pesanan berhasil dihapus dari laporan.');
    }

    /**
     * Show cashier order creation form
     */
    public function createCashierOrder(Request $request)
    {
        $currentUser = $request->attributes->get('admin_user') ?? null;
        
        if ($currentUser && $currentUser->role !== 'cashier') {
            return redirect()->route('admin.dashboard')->with('error', 'Hanya kasir yang dapat membuat pesanan.');
        }

        $tables = CafeTable::orderBy('name')->get();
        $menuItems = MenuItem::where('active', true)->orderBy('category')->orderBy('name')->get();

        return view('admin.cashier.order-create', compact('tables', 'menuItems'));
    }

    /**
     * Store order from cashier
     */
    public function storeCashierOrder(Request $request)
    {
        $currentUser = $request->attributes->get('admin_user') ?? null;
        
        if ($currentUser && $currentUser->role !== 'cashier') {
            return redirect()->route('admin.dashboard')->with('error', 'Hanya kasir yang dapat membuat pesanan.');
        }

        $attributes = $request->validate([
            'cafe_table_id' => 'required|exists:cafe_tables,id',
            'customer_name' => 'nullable|string|max:100',
            'payment_method' => 'required|in:qris,cash',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $table = CafeTable::find($attributes['cafe_table_id']);
        $total = 0;
        $cartItems = [];

        // Calculate total and prepare items
        foreach ($attributes['items'] as $item) {
            $menuItem = MenuItem::find($item['menu_item_id']);
            if ($menuItem) {
                $subtotal = $menuItem->price * $item['quantity'];
                $total += $subtotal;
                $cartItems[] = [
                    'menu_item' => $menuItem,
                    'quantity' => $item['quantity'],
                ];
            }
        }

        if ($total == 0) {
            return back()->with('error', 'Pesanan tidak valid.')->withInput();
        }

        // Create order
        $order = Order::create([
            'cafe_table_id' => $attributes['cafe_table_id'],
            'status' => 'pending',
            'payment_method' => $attributes['payment_method'],
            'total' => $total,
            'customer_name' => $attributes['customer_name'] ?? null,
        ]);

        // Create order items
        foreach ($attributes['items'] as $item) {
            $menuItem = MenuItem::find($item['menu_item_id']);
            OrderItem::create([
                'order_id' => $order->id,
                'menu_item_id' => $item['menu_item_id'],
                'quantity' => $item['quantity'],
                'price' => $menuItem->price,
            ]);
        }

        return redirect()->route('admin.dashboard')
            ->with('success', "Pesanan #{$order->register_number} untuk meja {$table->name} berhasil dibuat.");
    }
}


