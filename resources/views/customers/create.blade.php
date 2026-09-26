@extends('layouts.app')
@section('title', 'Add Customer')

@section('content')
<div class="card" style="max-width: 540px;">
    <h2>Add Customer</h2>

    <form method="POST" action="{{ route('customers.store') }}">
        @csrf

        <div class="form-group">
            <label for="name">Name <span style="color:#dc2626">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" autofocus>
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="e.g. 081234567890">
            @error('phone') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address">{{ old('address') }}</textarea>
            @error('address') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div style="display:flex; gap:8px; margin-top:8px;">
            <button type="submit" class="btn btn-primary">Save Customer</button>
            <a href="{{ route('customers.index') }}" class="btn btn-warning">Cancel</a>
        </div>
    </form>
</div>
@endsection
