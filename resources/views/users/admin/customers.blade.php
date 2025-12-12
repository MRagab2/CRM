@extends('layouts.app')

@section('content')
    <div class="container">

        <h2>Customers</h2>

        <a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3">Add New User</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Assigned Employee</th>
                    <th>Change</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($customers as $customer)
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->full_name }}</td>
                        <td>{{ $customer->phone }}</td>

                        {{-- Show assigned employee --}}
                        <td>
                            {{ $customer->assignment?->employee?->full_name ?? 'Not Assigned' }}
                        </td>

                        <td>
                            <form action="{{ route('admin.customers.assign', $customer->id) }}" method="POST">
                                @csrf

                                <select name="employee_id" onchange="this.form.submit()" class="form-select">
                                    <option value="">-- Select Employee --</option>

                                    @foreach ($employees as $emp)
                                        <option value="{{ $emp->id }}"
                                            {{ $customer->assignment?->employee_id == $emp->id ? 'selected' : '' }}>
                                            {{ $emp->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
@endsection
