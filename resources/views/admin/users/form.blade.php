@extends('layouts.app')

@section('title', 'Tambah Kasir')

@section('page-title', 'Tambah Kasir')
@section('page-subtitle', 'Buat akun kasir baru yang bisa membantu melayani pesanan.')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('admin.users.index') }}" class="button secondary">Kembali</a>
        <a href="{{ route('admin.dashboard') }}" class="button secondary">Dashboard</a>
    </div>
@endsection

@section('content')
    <div class="card" style="max-width: 680px; margin: 0 auto;">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 1rem;">
                <label for="name">Nama Kasir</label>
                <input id="name" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="email">Email Kasir</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control" required>
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" class="form-control" required>
            </div>

            <button type="submit" class="button">Buat Kasir</button>
        </form>
    </div>
@endsection
