<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\MenuItem;
use App\Models\Order;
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

        if ($user->role !== 'admin') {
            return back()->with('error', 'Hanya admin yang bisa mengakses halaman ini.');
        }

        $request->session()->put('admin_user_id', $user->id);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_user_id');

        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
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
        ]);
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
}
