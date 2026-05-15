@extends('layouts.app')

@section('title', 'Pesan Meja ' . $table->name)

@section('page-title', 'Menu Cafe')
@section('page-subtitle', 'Meja: ' . $table->name . ' — Silakan pilih makanan dan minuman, lalu checkout.')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('table.cart', $table->code) }}" class="button">Lihat Keranjang ({{ count($cartItems) }})</a>
    </div>
@endsection

@section('content')
    <div class="grid grid-3" style="gap: 1rem;">
        <div class="card" style="grid-column: span 2;">
            <h2>Daftar Menu</h2>
            <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; margin-top: 1rem;">
                @forelse($menuItems as $item)
                    <div class="menu-card">
                        @if($item->image_path)
                            <img src="{{ asset($item->image_path) }}" alt="{{ $item->name }}" style="width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:1rem; margin-bottom:1rem;">
                        @endif
                        <small>{{ ucfirst($item->category) }}</small>
                        <h3>{{ $item->name }}</h3>
                        <p>{{ $item->description }}</p>
                        <strong>Rp {{ number_format($item->price, 0, ',', '.') }}</strong>
                        <form action="{{ route('table.addToCart', $table->code) }}" method="POST" style="margin-top: 1rem; display: grid; gap: .75rem;">
                            @csrf
                            <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                            <input type="number" name="quantity" value="1" min="1" class="form-control" style="width: 100px;">
                            <button type="submit" class="button">Tambah ke Keranjang</button>
                        </form>
                    </div>
                @empty
                    <p>Belum ada menu tersedia.</p>
                @endforelse
            </div>
        </div>
        <div class="card">
            <h2>Ringkasan Pesanan</h2>
            <p>Keranjang: {{ count($cartItems) }} item.</p>
            <p>Total: Rp {{ number_format($cartTotal, 0, ',', '.') }}</p>
            <a href="{{ route('table.cart', $table->code) }}" class="button">Lihat Keranjang</a>
        </div>
    </div>
@endsection
