@extends('layouts.app')
@section('title', 'Detail Pelanggan')

@section('content')
<div class="card" style="max-width: 600px;">
    <h2>Detail Pelanggan</h2>

    <table style="margin-bottom: 24px;">
        <tr>
            <th style="width: 140px;">Nama</th>
            <td>{{ $customer->name }}</td>
        </tr>
        <tr>
            <th>No. Telepon</th>
            <td>{{ $customer->phone ?? '-' }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $customer->address ?? '-' }}</td>
        </tr>
        <tr>
            <th>Terdaftar Sejak</th>
            <td>{{ $customer->created_at->format('d M Y, H:i') }}</td>
        </tr>
    </table>

    <div class="actions">
        <a href="{{ route('customers.index') }}" class="btn btn-warning">Kembali</a>
        @if(Auth::user()->isAdmin())
            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary">Edit</a>
        @endif
    </div>
</div>
@endsection
