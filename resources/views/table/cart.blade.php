@extends('layouts.app')

@section('title', 'Keranjang Pesanan')

@section('page-title', 'Keranjang Anda')
@section('page-subtitle', 'Periksa menu yang telah Anda pilih, lalu lanjut ke checkout.')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('table.show', $table->code) }}" class="button secondary">Kembali ke Menu</a>
    </div>
@endsection

@section('content')
    <div class="card">
        @if(count($cartItems) === 0)
            <p>Keranjang kosong. Kembali ke menu untuk memilih makanan dan minuman.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr>
                            <td>{{ $item['menu_item']->name }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('table.cart.remove', $table->code) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="menu_item_id" value="{{ $item['menu_item']->id }}">
                                    <button type="submit" class="button danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="card" style="margin-top: 1rem;">
                <h3>Total Pembayaran</h3>
                <p><strong>Rp {{ number_format($cartTotal, 0, ',', '.') }}</strong></p>
                <form action="{{ route('table.checkout', $table->code) }}" method="POST" style="display: grid; gap: 1rem;">
                    @csrf
                    <label for="customer_name">Nama Pelanggan (opsional)</label>
                    <input id="customer_name" name="customer_name" class="form-control" placeholder="Nama Anda">

                    <div>
                        <p>Metode pembayaran:</p>
                        <label class="form-control" style="display:flex; gap:.75rem; align-items:center;">
                            <input type="radio" name="payment_method" value="qris" checked>
                            <span>QRIS</span>
                        </label>
                        <label class="form-control" style="display:flex; gap:.75rem; align-items:center; margin-top:.5rem;">
                            <input type="radio" name="payment_method" value="cash">
                            <span>Tunai</span>
                        </label>
                    </div>

                    <button type="submit" class="button">Lanjutkan ke Pembayaran</button>
                </form>
            </div>
        @endif
    </div>
@endsection
