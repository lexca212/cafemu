@extends('layouts.app')

@section('title', $title)

@section('page-title', $title)
@section('page-subtitle', 'Isi detail menu makanan atau minuman.')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('admin.menu.index') }}" class="button secondary">Kembali</a>
        <a href="{{ route('admin.tables.index') }}" class="button secondary">Meja</a>
    </div>
@endsection

@section('content')
    <div class="card" style="max-width: 680px; margin: 0 auto;">
        <form action="{{ $menuItem->exists ? route('admin.menu.update', $menuItem) : route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if($menuItem->exists)
                @method('PUT')
            @endif

            <div style="margin-bottom: 1rem;">
                <label for="name">Nama Menu</label>
                <input id="name" name="name" value="{{ old('name', $menuItem->name) }}" class="form-control" required>
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $menuItem->description) }}</textarea>
            </div>

            <div style="margin-bottom: 1rem; display: grid; gap: 1rem; grid-template-columns: repeat(2, minmax(0, 1fr));">
                <div>
                    <label for="price">Harga</label>
                    <input id="price" name="price" type="number" step="0.01" value="{{ old('price', $menuItem->price) }}" class="form-control" required>
                </div>
                <div>
                    <label for="category">Kategori</label>
                    <select id="category" name="category" class="form-control" required>
                        <option value="food" {{ old('category', $menuItem->category) === 'food' ? 'selected' : '' }}>Makanan</option>
                        <option value="drink" {{ old('category', $menuItem->category) === 'drink' ? 'selected' : '' }}>Minuman</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="image">Gambar Menu</label>
                <input id="image" name="image" type="file" accept="image/*" class="form-control">
                @if($menuItem->image_path)
                    <img src="{{ asset($menuItem->image_path) }}" alt="{{ $menuItem->name }}" style="margin-top: .75rem; max-width: 180px; border-radius: .75rem; border: 1px solid #e5e7eb;">
                @endif
            </div>

            <div style="margin-bottom: 1rem; display: flex; gap: 1rem; align-items: center;">
                <label>
                    <input type="checkbox" name="active" value="1" {{ old('active', $menuItem->active) ? 'checked' : '' }}>
                    Aktifkan menu
                </label>
            </div>

            <button type="submit" class="button">Simpan Menu</button>
        </form>
    </div>
@endsection
