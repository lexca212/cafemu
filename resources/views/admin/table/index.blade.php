@extends('layouts.app')

@section('title', 'Daftar Meja')

@section('page-title', 'Daftar Meja & QR')
@section('page-subtitle', 'Setiap meja memiliki kode yang dapat discan untuk membuka menu dan memesan.')

@section('header-actions')
    <div class="nav">
        <a href="{{ route('admin.dashboard') }}" class="button secondary">Dashboard</a>
        <a href="{{ route('admin.tables.create') }}" class="button">Tambah Meja</a>
        <a href="{{ route('admin.menu.index') }}" class="button secondary">Menu</a>
    </div>
@endsection

@section('content')
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Meja</th>
                    <th>Kode</th>
                    <th>Link QR</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tables as $table)
                    <tr>
                        <td>{{ $table->name }}</td>
                        <td>{{ $table->code }}</td>
                        <td>
                            <a href="{{ route('table.show', $table->code) }}" target="_blank">Lihat</a>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode(route('table.show', ['code' => $table->code])) }}" alt="QR {{ $table->code }}" style="margin-top:.5rem;border-radius:.75rem;display:block;max-width:120px;">
                        </td>
                        <td class="actions">
                            <a href="{{ route('admin.tables.edit', $table) }}" class="button secondary">Edit</a>
                            <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" style="display:inline;">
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
