@extends('layouts.app')

@section('title', 'Menu Admin')

@section('page-title', 'Daftar Menu')
@section('page-subtitle', 'Tambah, edit, dan hapus menu makanan atau minuman.')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('admin.dashboard') }}" class="button secondary">Dashboard</a>
        <a href="{{ route('admin.menu.create') }}" class="button">Tambah Menu</a>
        <a href="{{ route('admin.tables.index') }}" class="button secondary">Meja</a>
    </div>
@endsection

@section('content')
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menuItems as $item)
                    <tr>
                        <td style="width:120px;">
                            @if($item->image_path)
                                <img src="{{ asset($item->image_path) }}" alt="{{ $item->name }}" style="width:100px; height:auto; object-fit:cover; border-radius:.75rem; border:1px solid #e5e7eb;">
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $item->name }}</td>
                        <td>{{ ucfirst($item->category) }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td><span class="badge">{{ $item->active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="actions">
                            <a href="{{ route('admin.menu.edit', $item) }}" class="button secondary">Edit</a>
                            <form action="{{ route('admin.menu.destroy', $item) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
