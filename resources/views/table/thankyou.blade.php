@extends('layouts.app')

@section('title', 'Terima Kasih')

@section('page-title', 'Pembayaran Berhasil')
@section('page-subtitle', 'Terima kasih atas pesanan Anda. Berikut ringkasan pesanan.')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('table.show', $order->table->code) }}" class="button secondary">Kembali ke Menu</a>
    </div>
@endsection

@section('content')
    <div class="card" style="max-width: 720px; margin: 0 auto;">
        <h2>Pesanan Selesai</h2>
        <p>Meja: {{ $order->table->name }}</p>
        <p>Nama Pelanggan: {{ $order->customer_name ?? 'Tamu' }}</p>
        <p>Metode pembayaran: <strong>{{ ucfirst($order->payment_method ?? '–') }}</strong></p>
        <p>Status: <span class="badge">{{ ucfirst($order->status) }}</span></p>
        <p>Total: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></p>

        @if($order->payment_method === 'cash' && $order->status === 'pending')
            <div class="alert" style="background:#fef3c7; color:#92400e; margin:1rem 0; border-radius:.75rem; padding:1rem;">
                Pembayaran tunai sedang menunggu konfirmasi kasir. Admin akan mengubah status pesanan menjadi lunas setelah menerima uang.
            </div>
        @endif

        <div style="margin-top: 1rem;">
            <h3>Detail Pesanan</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->menuItem->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
