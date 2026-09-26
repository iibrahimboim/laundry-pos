@extends('layouts.app')
@section('title', 'New Transaction')
@section('content')

<div class="card" style="max-width: 700px;">

    <h2>New Laundry Transaction</h2>

    <form method="POST" action="{{ route('transactions.store') }}">
        @csrf

        <input type="hidden" name="item_count" value="{{ $itemCount }}">

        {{-- Customer --}}
        <div class="form-group">
            <label for="customer_id">Select Customer <span style="color:#dc2626">*</span></label>
            <select id="customer_id" name="customer_id">
                <option value="">-- Choose Customer --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }} {{ $customer->phone ? '('.$customer->phone.')' : '' }}</option>
                @endforeach
            </select>
            @error('customer_id') <p class="error">{{ $message }}</p> @enderror
            @if($customers->isEmpty())
                <p class="text-muted" style="margin-top:4px;">No customers found. <a href="{{ route('customers.create') }}">Add customer first</a>.</p>
            @endif
        </div>

        {{-- Laundry Weight --}}
        <div class="form-group">
            <label for="weight">Laundry Weight (kg) <span style="color:#dc2626">*</span></label>
            <input type="number" id="weight" name="weight" value="{{ old('weight') }}" step="0.1" min="3" placeholder="Min. 3 kg">
            <p class="text-muted" style="margin-top:4px;">Price: Rp 5.000 / kg | Minimum weight: 3 kg</p>
            @error('weight') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Estimated Ready Time --}}
        <div class="form-group">
            <label for="estimated_ready_at">Estimated Ready Time <span style="color:#dc2626">*</span></label>
            <input type="datetime-local" id="estimated_ready_at" name="estimated_ready_at" value="{{ old('estimated_ready_at') }}">
            <p class="text-muted" style="margin-top:4px;">Set expected completion date and time for pickup.</p>
            @error('estimated_ready_at') <p class="error">{{ $message }}</p> @enderror
        </div>

        {{-- Clothing Items --}}
        <div style="margin:20px 0;">

            <div style="margin-bottom:8px;">
                <label style="font-weight:600; font-size:14px;">Clothing Items (Optional)</label>
            </div>

            <p class="text-muted" style="margin-bottom:10px;">Clothing items are optional. You can process the laundry without adding clothing items.</p>

            <div id="items-container">
                @for($i = 0; $i < $itemCount; $i++)
                    <div class="form-group">
                        <select name="items[{{ $i }}][clothing_type_id]">
                            <option value="">-- Clothing (Optional) --</option>
                            @foreach($clothingTypes as $ct)
                                <option value="{{ $ct->id }}" {{ old("items.$i.clothing_type_id") == $ct->id ? 'selected' : '' }}>{{ $ct->name }} — Rp {{ number_format($ct->price, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                        <input type="number" name="items[{{ $i }}][quantity]" value="{{ old("items.$i.quantity") }}" min="1" step="1" placeholder="Qty">
                    </div>
                @endfor
            </div>

            @error('items') <p class="error">{{ $message }}</p> @enderror
            @error('items.*.clothing_type_id') <p class="error">{{ $message }}</p> @enderror
            @error('items.*.quantity') <p class="error">{{ $message }}</p> @enderror

            <button type="submit" name="action" value="add_item" class="btn btn-success btn-sm">+ Add Clothing Item</button>

        </div>

        {{-- Action Buttons --}}
        <div style="display:flex; gap:8px; margin-top:16px;">
            <button type="submit" name="action" value="process" class="btn btn-primary">Process Transaction</button>
            <a href="{{ route('transactions.index') }}" class="btn btn-warning">Cancel</a>
        </div>

    </form>

</div>

@endsection
