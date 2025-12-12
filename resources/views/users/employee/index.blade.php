@extends('layouts.app')

@section('content')
<h2>My Customers</h2>

<a href="{{ route('employee.customer.create') }}" class="btn btn-primary mb-3">
    Add New Customer
</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($customers as $assignation)
            <tr>
                <td>{{ $assignation->customer->full_name }}</td>
                <td>{{ $assignation->customer->phone }}</td>
                <td>{{ $assignation->customer->email }}</td>
                <td>
                    <form action="{{ route('employee.customer.action', $assignation->customer_id) }}" method="POST">
                        @csrf
                        <select name="action" class="form-select d-inline w-auto">
                            <option value="call">Call</option>
                            <option value="visit">Visit</option>
                            <option value="follow-up">Follow-up</option>
                        </select>

                        <button class="btn btn-success btn-sm">Save</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
