@extends('layouts.app')
@section('title', 'Clothing Types')

@section('content')
<div class="card">
    <div class="flex-between">
        <h2>Clothing Types & Pricing</h2>
        <a href="{{ route('clothing-types.create') }}" class="btn btn-primary">+ Add Clothing Type</a>
    </div>

    <form method="GET" action="{{ route('clothing-types.index') }}" class="search-bar">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search clothing type...">
        <button type="submit" class="btn btn-primary">Search</button>
        @if($search)
            <a href="{{ route('clothing-types.index') }}" class="btn btn-warning">Clear</a>
        @endif
    </form>

    @if($clothingTypes->count())
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Price / Unit</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($clothingTypes as $i => $item)
                    <tr>
                        <td>{{ $clothingTypes->firstItem() + $i }}</td>
                        <td><strong>{{ $item->name }}</strong></td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('clothing-types.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form method="POST" action="{{ route('clothing-types.destroy', $item) }}" onsubmit="return confirm('Delete this clothing type?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 16px;">
            {{ $clothingTypes->links() }}
        </div>
    @else
        <div class="empty-state">
            <p>{{ $search ? 'No clothing types found for "' . $search . '".' : 'No clothing types yet. Add your first item!' }}</p>
        </div>
    @endif
</div>
@endsection
