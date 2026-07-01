@extends('layouts.app')

@section('title', 'Buat Pesanan')

@section('page-title', 'Buat Pesanan untuk Pelanggan')
@section('page-subtitle', 'Masukkan detail pesanan pelanggan')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('admin.dashboard') }}" class="button secondary">Dashboard</a>
    </div>
@endsection

@section('content')
    <style>
        .order-form { max-width: 800px; margin: 0 auto; }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: .5rem; font-weight: 600; }
        .form-control, .form-select { width: 100%; padding: .75rem; border: 1px solid #ddd; border-radius: .25rem; font-size: 1rem; }
        .form-control:focus, .form-select:focus { outline: none; border-color: #0f766e; box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1); }
        .items-section { background: #f5f5f5; padding: 1rem; border-radius: .25rem; margin-bottom: 1.5rem; }
        .item-row { display: grid; grid-template-columns: 1fr 100px 100px 50px; gap: .5rem; margin-bottom: 1rem; align-items: center; }
        .item-row button { padding: .5rem 1rem; }
        .cart-item { background: white; padding: .75rem; border-radius: .25rem; margin-bottom: .5rem; display: flex; justify-content: space-between; align-items: center; }
        .cart-item-name { flex: 1; }
        .cart-item-qty { color: #666; font-size: .9rem; }
        .cart-item-price { font-weight: 600; min-width: 100px; text-align: right; }
        .cart-item-remove { margin-left: .5rem; }
        .total-section { background: white; padding: 1rem; border: 2px solid #0f766e; border-radius: .25rem; margin-bottom: 1.5rem; }
        .total-section p { margin: .5rem 0; font-size: 1.1rem; }
        .total-section .total-amount { font-size: 1.5rem; font-weight: 700; color: #0f766e; }
        .button-group { display: flex; gap: .5rem; }
        .button-group button { flex: 1; }
        
        @media (max-width: 768px) {
            .item-row { grid-template-columns: 1fr 80px 80px 40px; }
        }
    </style>

    @if ($errors->any())
        <div class="card" style="background: #fee; border-left: 4px solid #c33; padding: 1rem; margin-bottom: 1rem;">
            <strong style="color: #c33;">Terjadi kesalahan:</strong>
            <ul style="margin-top: .5rem; margin-bottom: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.cashier.order.store') }}" method="POST" class="order-form">
        @csrf

        <div class="card">
            <h2>Informasi Pesanan</h2>

            <div class="form-group">
                <label for="cafe_table_id" class="form-label">Meja <span style="color: red;">*</span></label>
                <select id="cafe_table_id" name="cafe_table_id" class="form-select" required>
                    <option value="">Pilih meja...</option>
                    @foreach ($tables as $table)
                        <option value="{{ $table->id }}" @selected(old('cafe_table_id') == $table->id)>{{ $table->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="customer_name" class="form-label">Nama Pelanggan</label>
                <input type="text" id="customer_name" name="customer_name" class="form-control" placeholder="Opsional" value="{{ old('customer_name') }}">
            </div>

            <div class="form-group">
                <label for="payment_method" class="form-label">Metode Pembayaran <span style="color: red;">*</span></label>
                <select id="payment_method" name="payment_method" class="form-select" required>
                    <option value="">Pilih metode...</option>
                    <option value="cash" @selected(old('payment_method') == 'cash')>Tunai</option>
                    <option value="qris" @selected(old('payment_method') == 'qris')>QRIS</option>
                </select>
            </div>
        </div>

        <div class="card">
            <h2>Menu Pesanan</h2>

            <div class="items-section">
                <div class="item-row" style="margin-bottom: .5rem; font-weight: 600; border-bottom: 1px solid #ddd; padding-bottom: .5rem;">
                    <div>Menu</div>
                    <div style="text-align: center;">Harga</div>
                    <div style="text-align: center;">Qty</div>
                    <div></div>
                </div>

                @foreach ($menuItems as $item)
                    <div class="item-row">
                        <div>
                            <strong>{{ $item->name }}</strong>
                            <div style="font-size: .85rem; color: #666;">{{ $item->category }}</div>
                        </div>
                        <div style="text-align: center;">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                        <input type="number" name="items[{{ $item->id }}][quantity]" class="form-control item-qty" value="0" min="0" style="text-align: center;">
                        <button type="button" class="button secondary" onclick="addItem({{ $item->id }}, '{{ $item->name }}', {{ $item->price }})">+</button>
                    </div>
                @endforeach
            </div>

            <h3 style="margin-top: 1.5rem; margin-bottom: 1rem;">Ringkasan Pesanan</h3>
            <div id="cart" style="margin-bottom: 1rem;">
                <!-- Cart items will be inserted here -->
            </div>

            <div class="total-section">
                <p>Subtotal: <span id="subtotal" style="float: right;">Rp 0</span></p>
                <p class="total-amount">Total: <span id="total" style="float: right;">Rp 0</span></p>
            </div>
        </div>

        <div class="button-group">
            <a href="{{ route('admin.dashboard') }}" class="button secondary">Batal</a>
            <button type="submit" class="button">Buat Pesanan</button>
        </div>
    </form>

    <script>
        let cart = {};
        const prices = {
            @foreach ($menuItems as $item)
                {{ $item->id }}: {{ $item->price }},
            @endforeach
        };
        const names = {
            @foreach ($menuItems as $item)
                {{ $item->id }}: '{{ addslashes($item->name) }}',
            @endforeach
        };

        function addItem(itemId, itemName, price) {
            const input = document.querySelector(`input[name="items[${itemId}][quantity]"]`);
            const qty = parseInt(input.value) || 0;

            if (qty > 0) {
                cart[itemId] = {
                    name: itemName,
                    qty: qty,
                    price: price
                };
            } else {
                delete cart[itemId];
            }

            // Update hidden inputs
            const form = document.querySelector('form');
            form.querySelectorAll('input[name^="items["]').forEach(input => {
                input.remove();
            });

            Object.keys(cart).forEach(itemId => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `items[${itemId}][menu_item_id]`;
                input.value = itemId;
                form.appendChild(input);

                const qtyInput = document.createElement('input');
                qtyInput.type = 'hidden';
                qtyInput.name = `items[${itemId}][quantity]`;
                qtyInput.value = cart[itemId].qty;
                form.appendChild(qtyInput);
            });

            renderCart();
        }

        function removeItem(itemId) {
            delete cart[itemId];
            const input = document.querySelector(`input[name="items[${itemId}][quantity]"]`);
            input.value = 0;
            renderCart();
        }

        function renderCart() {
            const cartDiv = document.getElementById('cart');
            cartDiv.innerHTML = '';

            let total = 0;

            Object.keys(cart).forEach(itemId => {
                const item = cart[itemId];
                const subtotal = item.price * item.qty;
                total += subtotal;

                const itemDiv = document.createElement('div');
                itemDiv.className = 'cart-item';
                itemDiv.innerHTML = `
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-qty">${item.qty}x</div>
                    <div class="cart-item-price">Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</div>
                    <button type="button" class="button danger cart-item-remove" onclick="removeItem(${itemId})">Hapus</button>
                `;
                cartDiv.appendChild(itemDiv);
            });

            document.getElementById('subtotal').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(total)}`;
            document.getElementById('total').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(total)}`;
        }

        renderCart();
    </script>
@endsection
