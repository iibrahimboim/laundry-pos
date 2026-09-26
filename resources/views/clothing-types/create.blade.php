@extends('layouts.app')
@section('title', 'Add Clothing Type')

@section('content')
<div class="card" style="max-width: 540px;">
    <h2>Add Clothing Type</h2>

    <form method="POST" action="{{ route('clothing-types.store') }}">
        @csrf

        <div class="form-group">
            <label for="name">Clothing Item Name <span style="color:#dc2626">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. T-Shirt, Jacket, Blanket" autofocus>
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="price">Price (Rp) <span style="color:#dc2626">*</span></label>
            <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="100" placeholder="e.g. 5000">
            @error('price') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div style="display:flex; gap:8px; margin-top:8px;">
            <button type="submit" class="btn btn-primary">Save Clothing Type</button>
            <a href="{{ route('clothing-types.index') }}" class="btn btn-warning">Cancel</a>
        </div>
    </form>
</div>
@endsection
