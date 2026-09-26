@extends('layouts.app')
@section('title', 'Customers')

@section('content')
<div class="card">
    <div class="flex-between">
        <h2>Customers</h2>
        <a href="{{ route('customers.create') }}" class="btn btn-primary">+ Add Customer</a>
    </div>

    <form method="GET" action="{{ route('customers.index') }}" class="search-bar">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search name, phone, or address...">
        <button type="submit" class="btn btn-primary">Search</button>
        @if($search)
            <a href="{{ route('customers.index') }}" class="btn btn-warning">Clear</a>
        @endif
    </form>

    @if($customers->count())
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $i => $customer)
                    <tr>
                        <td>{{ $customers->firstItem() + $i }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td>{{ Str::limit($customer->address, 40) ?? '-' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('customers.show', $customer) }}" class="btn btn-success btn-sm">View</a>
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer?')">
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
            {{ $customers->links() }}
        </div>
    @else
        <div class="empty-state">
            <p>{{ $search ? 'No customers found for "' . $search . '".' : 'No customers yet. Add your first customer!' }}</p>
        </div>
    @endif
</div>
@endsection
