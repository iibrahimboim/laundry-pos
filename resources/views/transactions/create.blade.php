@extends('layouts.app')
@section('title', 'Transaksi Baru')
@section('content')

<div class="card" style="max-width: 700px;">

    <h2>Transaksi Laundry Baru</h2>

    <form method="POST" action="{{ route('transactions.store') }}">
        @csrf

        <input type="hidden" name="item_count" value="{{ $itemCount }}">

        {{-- Customer --}}
        <div class="form-group">
            <label for="customer_id">Pilih Pelanggan <span style="color:#dc2626">*</span></label>
            <select id="customer_id" name="customer_id">
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }} {{ $customer->phone ? '('.$customer->phone.')' : '' }}</option>
                @endforeach
            </select>
            @error('customer_id') <p class="error">{{ $message }}</p> @enderror
            @if($customers->isEmpty())
                <p class="text-muted" style="margin-top:4px;">Belum ada pelanggan. <a href="{{ route('customers.create') }}">Tambahkan pelanggan terlebih dahulu</a>.</p>
            @endif
        </div>

        {{-- Laundry Weight --}}
        <div class="form-group">
            <label for="weight">Berat Laundry (kg) <span class="text-muted" style="font-weight:400;">(Opsional)</span></label>
            <input type="number" id="weight" name="weight" value="{{ old('weight') }}" step="0.1" min="3" placeholder="Opsional (min. 3 kg jika diisi)">
            <p class="text-muted" style="margin-top:4px;">Tarif: Rp 5.000 / kg | Opsional, namun jika diisi minimal 3 kg (atau pilih minimal 1 jenis pakaian di bawah).</p>
            @error('weight') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Estimated Ready Time --}}
        <div class="form-group">
            <label for="estimated_ready_at">Perkiraan Waktu Selesai <span style="color:#dc2626">*</span></label>
            <input type="datetime-local" id="estimated_ready_at" name="estimated_ready_at" value="{{ old('estimated_ready_at') }}">
            <p class="text-muted" style="margin-top:4px;">Tentukan tanggal dan waktu perkiraan selesai untuk pengambilan.</p>
            @error('estimated_ready_at') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Clothing Items --}}
        <div style="margin:20px 0;">

            <div style="margin-bottom:8px;">
                <label style="font-weight:600; font-size:14px;">Jenis Pakaian Tambahan (Opsional)</label>
            </div>

            <p class="text-muted" style="margin-bottom:10px;">Jenis pakaian bersifat opsional. Anda dapat memproses laundry tanpa menambahkan jenis pakaian tambahan.</p>

            <div id="items-container">
                @for($i = 0; $i < $itemCount; $i++)
                    <div class="form-group">
                        <select name="items[{{ $i }}][clothing_type_id]">
                            <option value="">-- Pakaian (Opsional) --</option>
                            @foreach($clothingTypes as $ct)
                                <option value="{{ $ct->id }}" {{ old("items.$i.clothing_type_id") == $ct->id ? 'selected' : '' }}>{{ $ct->name }} — Rp {{ number_format($ct->price, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                        <input type="number" name="items[{{ $i }}][quantity]" value="{{ old("items.$i.quantity") }}" min="1" step="1" placeholder="Jumlah">
                    </div>
                @endfor
            </div>

            @error('items') <p class="error">{{ $message }}</p> @enderror
            @error('items.*.clothing_type_id') <p class="error">{{ $message }}</p> @enderror
            @error('items.*.quantity') <p class="error">{{ $message }}</p> @enderror

            <button type="submit" name="action" value="add_item" class="btn btn-success btn-sm">+ Tambah Jenis Pakaian</button>

        </div>

        {{-- Action Buttons --}}
        <div style="display:flex; gap:8px; margin-top:16px;">
            <button type="submit" name="action" value="process" class="btn btn-primary">Proses Transaksi</button>
            <a href="{{ route('transactions.index') }}" class="btn btn-warning">Batal</a>
        </div>

    </form>

</div>

@endsection
