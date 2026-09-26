@extends('layouts.app')
@section('title', 'Edit Customer')

@section('content')
<div class="card" style="max-width: 540px;">
    <h2>Edit Customer</h2>

    <form method="POST" action="{{ route('customers.update', $customer) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Name <span style="color:#dc2626">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $customer->name) }}">
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}">
            @error('phone') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address">{{ old('address', $customer->address) }}</textarea>
            @error('address') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div style="display:flex; gap:8px; margin-top:8px;">
            <button type="submit" class="btn btn-primary">Update Customer</button>
            <a href="{{ route('customers.index') }}" class="btn btn-warning">Cancel</a>
        </div>
    </form>
</div>
@endsection
