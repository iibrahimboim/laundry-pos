@extends('layouts.app')
@section('title', 'Customer Details')

@section('content')
<div class="card" style="max-width: 600px;">
    <h2>Customer Details</h2>

    <table style="margin-bottom: 24px;">
        <tr>
            <th style="width: 140px;">Name</th>
            <td>{{ $customer->name }}</td>
        </tr>
        <tr>
            <th>Phone</th>
            <td>{{ $customer->phone ?? '-' }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td>{{ $customer->address ?? '-' }}</td>
        </tr>
        <tr>
            <th>Joined</th>
            <td>{{ $customer->created_at->format('d M Y, H:i') }}</td>
        </tr>
    </table>

    <div class="actions">
        <a href="{{ route('customers.index') }}" class="btn btn-warning">Back to List</a>
        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary">Edit</a>
    </div>
</div>
@endsection
