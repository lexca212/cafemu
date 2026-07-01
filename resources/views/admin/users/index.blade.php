@extends('layouts.app')

@section('title', 'Daftar Kasir')

@section('page-title', 'Daftar Kasir')
@section('page-subtitle', 'Buat dan kelola akun kasir untuk aplikasi cafe.')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('admin.dashboard') }}" class="button secondary">Dashboard</a>
        <a href="{{ route('admin.users.create') }}" class="button">Tambah Kasir</a>
        <a href="{{ route('admin.menu.index') }}" class="button secondary">Menu</a>
        <a href="{{ route('admin.tables.index') }}" class="button secondary">Meja</a>
    </div>
@endsection

@section('content')
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                        <td class="actions">
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada akun kasir.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
