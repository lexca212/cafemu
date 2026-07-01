@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Kelola menu, meja, pesanan, dan kasir dengan tampilan modern hijau-biru.')

@section('header-actions')
    <div class="nav">
        @if(optional($currentUser)->role === 'admin')
            <a href="{{ route('admin.menu.index') }}" class="button secondary">Menu</a>
            <a href="{{ route('admin.tables.index') }}" class="button secondary">Meja</a>
            <a href="{{ route('admin.users.index') }}" class="button secondary">Kasir</a>
            <a href="{{ route('admin.reports.income') }}" class="button secondary">Laporan</a>
        @elseif(optional($currentUser)->role === 'cashier')
            <a href="{{ route('admin.cashier.order.create') }}" class="button">+ Buat Pesanan</a>
        @else
            <a href="{{ route('admin.dashboard') }}" class="button secondary">Dashboard</a>
        @endif

        <form action="{{ route('admin.logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="button danger">Keluar</button>
        </form>
    </div>
@endsection

@section('content')
    <style>
        .stat-card h2 { margin: .5rem 0 .75rem; font-size: 1.15rem; }
        .stat-card .badge { font-size: 1.25rem; padding: .5rem 1rem; }
        .orders-table { overflow-x: auto; }
        .action-button { min-width: 6rem; }
        
        @media (max-width: 768px) {
            .stat-card h2 { font-size: 1rem; margin: .5rem 0 .5rem; }
            .stat-card .badge { font-size: 1rem; }
            .action-button { min-width: auto; font-size: .85rem; padding: .6rem 1rem; }
        }
    </style>
    
    <div class="grid grid-2">
        <div class="card stat-card">
            <h2>Menu aktif</h2>
            <p class="badge" id="badge-menu-count">{{ $menuCount }}</p>
        </div>
        <div class="card stat-card">
            <h2>Meja terdaftar</h2>
            <p class="badge" id="badge-table-count">{{ $tableCount }}</p>
        </div>
        <div class="card stat-card">
            <h2>Pesanan total</h2>
            <p class="badge" id="badge-order-count">{{ $orderCount }}</p>
        </div>
        <div class="card stat-card">
            <h2>Pesanan pending</h2>
            <p class="badge" id="badge-pending-orders">{{ $pendingOrders }}</p>
            <h2 style="margin-top: .75rem;">Pesanan lunas</h2>
            <p class="badge" id="badge-paid-orders">{{ $paidOrders }}</p>
        </div>
    </div>

    <div class="card" style="margin-top: 1.5rem;">
        <h2>Pesanan terbaru</h2>

        @if($recentOrders->isEmpty())
            <p>Tidak ada pesanan baru.</p>
        @else
            <div class="orders-table">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No Register</th>
                            <th>Meja</th>
                            <th>Nama</th>
                            <th>Pesanan</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td><strong>{{ $order->register_number }}</strong></td>
                                <td>{{ $order->table->name }}</td>
                                <td>{{ $order->customer_name ?? 'Tamu' }}</td>
                                <td>
                                    @foreach($order->items as $item)
                                        {{ $item->menuItem->name }} x{{ $item->quantity }}@if(! $loop->last), @endif
                                    @endforeach
                                </td>
                                <td>{{ ucfirst($order->payment_method ?? '–') }}</td>
                                <td>{{ ucfirst($order->status) }}</td>
                                <td>
                                    @if($order->payment_method === 'cash' && $order->status === 'pending')
                                        <form action="{{ route('admin.orders.pay', $order) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="button action-button">Lunas</button>
                                        </form>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <script>
    // @var int $recentOrders
    let lastOrderCount = @json(count($recentOrders));

        function playNotificationSound() {
            // Create beep sound using Web Audio API
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);

            oscillator.frequency.value = 800;
            oscillator.type = 'sine';

            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);

            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.5);
        }

        async function refreshAdminOrders() {
            const response = await fetch('{{ route("admin.orders.recent.json") }}');
            if (!response.ok) {
                return;
            }

            const data = await response.json();
            
            // Play sound if new orders arrived
            if (data.orderCount > lastOrderCount) {
                playNotificationSound();
                lastOrderCount = data.orderCount;
            }

            document.getElementById('badge-order-count').textContent = data.orderCount;
            document.getElementById('badge-pending-orders').textContent = data.pendingOrders;
            document.getElementById('badge-paid-orders').textContent = data.paidOrders;

            const tbody = document.querySelector('table.table tbody');
            if (!tbody) return;
            tbody.innerHTML = '';

            data.orders.forEach(order => {
                const row = document.createElement('tr');
                const items = order.items.map(item => `${item.name} x${item.quantity}`).join(', ');
                const action = order.cash_action ? `<form action="/admin/orders/${order.id}/pay" method="POST" style="display:inline;"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button type="submit" class="button action-button">Lunas</button></form>` : '—';

                row.innerHTML = `
                    <td><strong>${order.register_number}</strong></td>
                    <td>${order.table}</td>
                    <td>${order.customer_name}</td>
                    <td>${items}</td>
                    <td>${order.payment_method}</td>
                    <td>${order.status}</td>
                    <td>${action}</td>
                `;

                tbody.appendChild(row);
            });
        }

        refreshAdminOrders();
        setInterval(refreshAdminOrders, 5000);
    </script>
@endsection
