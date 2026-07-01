@extends('layouts.app')

@section('title', 'Admin Login')

@section('page-title', 'Masuk Admin')
@section('page-subtitle', 'Gunakan akun admin untuk mengelola menu, meja, dan kasir.')

@section('content')
    <div class="card" style="max-width: 520px; margin: 0 auto;">
        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1rem;">
                <label for="email">Email Admin</label>
                <input id="email" name="email" type="email" class="form-control" placeholder="admin@example.com" required>
            </div>
            <div style="margin-bottom: 1rem;">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="button">Masuk</button>
        </form>
    </div>
@endsection
