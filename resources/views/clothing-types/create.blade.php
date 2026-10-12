@extends('layouts.app')
@section('title', 'Tambah Jenis Pakaian')

@section('content')
<div class="card" style="max-width: 540px;">
    <h2>Tambah Jenis Pakaian</h2>

    <form method="POST" action="{{ route('clothing-types.store') }}">
        @csrf

        <div class="form-group">
            <label for="name">Nama Jenis Pakaian <span style="color:#dc2626">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="contoh: Kaos, Jaket, Selimut" autofocus>
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="price">Harga (Rp) <span style="color:#dc2626">*</span></label>
            <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="100" placeholder="contoh: 5000">
            @error('price') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div style="display:flex; gap:8px; margin-top:8px;">
            <button type="submit" class="btn btn-primary">Simpan Jenis Pakaian</button>
            <a href="{{ route('clothing-types.index') }}" class="btn btn-warning">Batal</a>
        </div>
    </form>
</div>
@endsection
