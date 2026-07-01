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
    <style>
        .checkout-form { display: grid; gap: 1rem; }
        .payment-option label { display: flex; gap: .75rem; align-items: center; padding: .75rem; background: #f8fafc; border-radius: .75rem; cursor: pointer; }
        .payment-option input[type="radio"] { cursor: pointer; }
        .cart-total { font-size: 1.5rem; font-weight: 700; color: #0f766e; margin: 1rem 0; }
        
        @media (max-width: 768px) {
            .cart-total { font-size: 1.25rem; }
            .checkout-form { gap: .75rem; }
        }
    </style>
    
    <div class="card">
        @if(count($cartItems) === 0)
            <p>Keranjang kosong. Kembali ke menu untuk memilih makanan dan minuman.</p>
        @else
            <div style="overflow-x: auto;">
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
                                <td style="text-align:center;">{{ $item['quantity'] }}</td>
                                <td>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('table.cart.remove', $table->code) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="menu_item_id" value="{{ $item['menu_item']->id }}">
                                        <button type="submit" class="button danger" style="font-size:.85rem; padding:.5rem .8rem;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card" style="margin-top: 1rem;">
                <h3>Checkout</h3>
                <div class="cart-total">Rp {{ number_format($cartTotal, 0, ',', '.') }}</div>
                
                <form action="{{ route('table.checkout', $table->code) }}" method="POST" class="checkout-form">
                    @csrf
                    
                    <div>
                        <label for="customer_name" style="display:block; margin-bottom:.5rem; font-weight:600;">Nama (opsional)</label>
                        <input id="customer_name" name="customer_name" class="form-control" placeholder="Nama Anda">
                    </div>

                    <div>
                        <label style="display:block; margin-bottom:.5rem; font-weight:600;">Pembayaran</label>
                        <div class="payment-option">
                            <input type="radio" id="qris" name="payment_method" value="qris" checked>
                            <label for="qris" style="margin:0; cursor:pointer; flex:1;">QRIS / Transfer</label>
                        </div>
                        <div class="payment-option">
                            <input type="radio" id="cash" name="payment_method" value="cash">
                            <label for="cash" style="margin:0; cursor:pointer; flex:1;">Tunai</label>
                        </div>
                    </div>

                    <button type="submit" class="button" style="width:100%; padding:1rem;">Lanjut Pembayaran</button>
                </form>
            </div>
        @endif
    </div>
@endsection
