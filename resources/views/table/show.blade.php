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
    <style>
        .menu-grid { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .menu-card img { width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:1rem; margin-bottom:1rem; }
        .quantity-input { width: 100px; }
        .main-grid { display: grid; gap: 1rem; }
        
        @media (max-width: 768px) {
            .menu-grid { grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: .75rem; }
            .quantity-input { width: 100%; }
            .main-grid { grid-template-columns: 1fr !important; }
        }
    </style>
    
    <div class="main-grid" style="grid-template-columns: 1fr 300px;">
        <div class="card">
            <h2>Daftar Menu</h2>
            <div class="grid menu-grid">
                @forelse($menuItems as $item)
                    <div class="menu-card">
                        @if($item->image_path)
                            <img src="{{ asset($item->image_path) }}" alt="{{ $item->name }}">
                        @endif
                        <small>{{ ucfirst($item->category) }}</small>
                        <h3>{{ $item->name }}</h3>
                        <p>{{ $item->description }}</p>
                        <strong>Rp {{ number_format($item->price, 0, ',', '.') }}</strong>
                        <form action="{{ route('table.addToCart', $table->code) }}" method="POST" style="margin-top: 1rem; display: grid; gap: .75rem;">
                            @csrf
                            <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                            <input type="number" name="quantity" value="1" min="1" class="form-control quantity-input">
                            <button type="submit" class="button">Tambah</button>
                        </form>
                    </div>
                @empty
                    <p>Belum ada menu tersedia.</p>
                @endforelse
            </div>
        </div>
        <div class="card" style="height: fit-content; position: sticky; top: 1rem;">
            <h2 style="font-size: 1.1rem; margin-bottom: 1rem;">Ringkasan</h2>
            <p><strong>{{ count($cartItems) }}</strong> item</p>
            <p style="font-size: 1.3rem; font-weight: 700; color: #0f766e;">Rp {{ number_format($cartTotal, 0, ',', '.') }}</p>
            <a href="{{ route('table.cart', $table->code) }}" class="button" style="width: 100%;">Ke Keranjang</a>
        </div>
    </div>
@endsection
