@extends('layouts.app')

@section('title', $title)

@section('page-title', $title)
@section('page-subtitle', 'Isi nama meja dan kode unik untuk QR scan.')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('admin.tables.index') }}" class="button secondary">Kembali</a>
        <a href="{{ route('admin.menu.index') }}" class="button secondary">Menu</a>
    </div>
@endsection

@section('content')
    <div class="card" style="max-width: 680px; margin: 0 auto;">
        <form action="{{ $table->exists ? route('admin.tables.update', $table) : route('admin.tables.store') }}" method="POST">
            @csrf
            @if($table->exists)
                @method('PUT')
            @endif

            <div style="margin-bottom: 1rem;">
                <label for="name">Nama Meja</label>
                <input id="name" name="name" value="{{ old('name', $table->name) }}" class="form-control" required>
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="code">Kode Meja</label>
                <input id="code" name="code" value="{{ old('code', $table->code) }}" class="form-control" required>
                <small>Contoh: meja-1. Kode ini akan menjadi link QR untuk scan.</small>
            </div>

            <button type="submit" class="button">Simpan Meja</button>
        </form>
    </div>
@endsection
