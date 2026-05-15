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
    <div class="card">
        <form method="GET" action="{{ route('admin.reports.income') }}" style="display:flex; gap: .5rem; align-items:center;">
            <label>Start</label>
            <input type="date" name="start" value="{{ $start->toDateString() }}" class="form-control">
            <label>End</label>
            <input type="date" name="end" value="{{ $end->toDateString() }}" class="form-control">
            <button class="button" type="submit">Tampilkan</button>
        </form>

        <h3 style="margin-top:1rem;">Total pemasukan: Rp {{ number_format($total, 0, ',', '.') }}</h3>

        <table class="table" style="margin-top:1rem;">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nomor Pesanan</th>
                    <th>Meja</th>
                    <th>Nama Pelanggan</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->table->name }}</td>
                        <td>{{ $order->customer_name ?? 'Tamu' }}</td>
                        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
