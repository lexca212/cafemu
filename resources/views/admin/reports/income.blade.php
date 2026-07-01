@extends('layouts.app')

@section('title', 'Laporan Pemasukan')

@section('page-title', 'Laporan Pemasukan')
@section('page-subtitle', 'Ringkasan pemasukan berdasarkan rentang tanggal.')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('admin.dashboard') }}" class="button secondary">Dashboard</a>
        <a href="{{ route('admin.menu.index') }}" class="button secondary">Menu</a>
    </div>
@endsection

@section('content')
    <style>
        .filter-form { display: flex; gap: .5rem; align-items: flex-end; flex-wrap: wrap; }
        .filter-form input { flex: 1; min-width: 140px; }
        .filter-form button { flex-shrink: 0; }
        .income-total { font-size: 1.5rem; font-weight: 700; color: #0f766e; margin: 1rem 0; }
        .income-table { overflow-x: auto; }
        
        @media (max-width: 768px) {
            .filter-form { gap: .25rem; }
            .filter-form input { min-width: 100px; }
            .filter-form button { width: 100%; }
            .income-total { font-size: 1.25rem; }
        }
    </style>
    
    <div class="card">
        <form method="GET" action="{{ route('admin.reports.income') }}" class="filter-form">
            <label>Dari</label>
            <input type="date" name="start" value="{{ $start->toDateString() }}" class="form-control">
            <label>Sampai</label>
            <input type="date" name="end" value="{{ $end->toDateString() }}" class="form-control">
            <button class="button" type="submit">Filter</button>
        </form>

        <div class="income-total">
            Total: <span id="total-income">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>

        <div class="income-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No Register</th>
                        <th>Meja</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td><strong>{{ $order->register_number }}</strong></td>
                            <td>{{ $order->table->name }}</td>
                            <td>{{ $order->customer_name ?? 'Tamu' }}</td>
                            <td><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></td>
                            <td>
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button danger" onclick="return confirm('Yakin hapus pesanan ini?')" style="padding: 0.5rem 0.75rem; font-size: 0.85rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#999;">Tidak ada data untuk periode ini</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
