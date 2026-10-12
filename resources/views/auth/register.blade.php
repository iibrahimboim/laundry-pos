@extends('layouts.app')

@section('title', 'Daftar Pengguna Baru - Laundry POS')

@section('content')
<div class="card">
    <div class="flex-between">
        <h2>Daftar Pengguna Baru</h2>
        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Kembali</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">Kata Sandi (min. 8 karakter)</label>
            <input type="password" id="password" name="password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Kata Sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <div class="form-group">
            <label for="role">Peran</label>
            <select id="role" name="role" required>
                <option value="">-- Pilih Peran --</option>
                <option value="cashier" {{ old('role') === 'cashier' ? 'selected' : '' }}>Kasir</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            @error('role') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">Buat Akun</button>
    </form>
</div>
@endsection
