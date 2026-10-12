@extends('layouts.app')

@section('title', 'Dasbor - Laundry POS')

@section('content')
<div class="card">
    <h2>Dasbor</h2>
    <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>! Peran: <span class="badge" style="background:#e0e7ff;color:#3730a3;">{{ Auth::user()->role === 'admin' ? 'Admin' : 'Kasir' }}</span></p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
    <a href="{{ route('transactions.index') }}" class="card" style="text-decoration:none;text-align:center;">
        <h2 style="color:#2563eb;">Transaksi</h2>
        <p class="text-muted">Kelola transaksi laundry</p>
    </a>
    <a href="{{ route('customers.index') }}" class="card" style="text-decoration:none;text-align:center;">
        <h2 style="color:#16a34a;">Pelanggan</h2>
        <p class="text-muted">Kelola data pelanggan</p>
    </a>
    <a href="{{ route('clothing-types.index') }}" class="card" style="text-decoration:none;text-align:center;">
        <h2 style="color:#f59e0b;">Jenis Pakaian</h2>
        <p class="text-muted">Kelola jenis pakaian</p>
    </a>
    @if(Auth::user()->isAdmin())
    <a href="{{ route('register') }}" class="card" style="text-decoration:none;text-align:center;">
        <h2 style="color:#7c3aed;">Daftar Pengguna</h2>
        <p class="text-muted">Buat akun pengguna baru</p>
    </a>
    @endif
</div>
@endsection
