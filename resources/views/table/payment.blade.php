@extends('layouts.app')

@section('title', 'Pembayaran Pesanan')

@section('page-title', 'Bayar Pesanan Anda')
@section('page-subtitle', 'Pilih metode pembayaran dan lanjutkan.')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('table.show', $order->table->code) }}" class="button secondary">Kembali ke Menu</a>
    </div>
@endsection

@section('content')
    <div class="card" style="max-width: 720px; margin: 0 auto; text-align: center;">
        <h2>Pesanan Meja {{ $order->table->name }}</h2>
        <p>Total pembayaran: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></p>
        <p>Status pesanan: <strong id="order-status">{{ ucfirst($order->status) }}</strong></p>

        @if($order->payment_method === 'qris')
            @if($order->xendit_invoice_url)
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=320x320&data={{ urlencode($order->xendit_invoice_url) }}" alt="QRIS" class="qr-image">
                <p style="margin: 1rem 0;">Scan QRIS ini dengan aplikasi pembayaran Anda. Jika diperlukan, buka juga tautan di bawah ini:</p>
                <p><a href="{{ $order->xendit_invoice_url }}" target="_blank" rel="noopener noreferrer">Buka tautan pembayaran QRIS</a></p>
                <form action="{{ route('order.pay', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="button">Konfirmasi Bayar</button>
                </form>
            @else
                <div class="alert error">Tidak dapat membuat invoice Xendit. Silakan hubungi admin.</div>
            @endif
        @else
            <p style="margin: 1rem 0;">Metode pembayaran: <strong>Tunai</strong></p>
            <p style="margin: 1rem 0;">Silakan selesaikan pembayaran ke kasir. Setelah dibayar, kasir/admin akan menandai pesanan sebagai lunas.</p>
            <p style="margin: 1rem 0;">Status saat ini: <strong>{{ ucfirst($order->status) }}</strong></p>
            <a href="{{ route('order.thankyou', $order) }}" class="button">Lihat Ringkasan</a>
        @endif
    </div>

    <script>
        const statusElement = document.getElementById('order-status');
        const statusUrl = '{{ route('order.status', $order) }}';

        async function refreshOrderStatus() {
            const response = await fetch(statusUrl, { cache: 'no-store' });
            if (!response.ok) {
                return;
            }

            const data = await response.json();
            statusElement.textContent = data.status.charAt(0).toUpperCase() + data.status.slice(1);

            if (data.status === 'paid') {
                window.location.href = '{{ route('order.thankyou', $order) }}';
            }
        }

        refreshOrderStatus();
        setInterval(refreshOrderStatus, 5000);
    </script>
@endsection
