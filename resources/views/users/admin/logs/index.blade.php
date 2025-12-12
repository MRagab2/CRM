@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Employee Actions Logs</h3>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Customer Email</th>
                <th>Employee Name</th>
                <th>Employee Email</th>
                <th>Action</th>
                <th>Timestamp</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->id }}</td>
                <td>{{ $log->customer->full_name }}</td>
                <td>{{ $log->customer->email }}</td>
                <td>{{ $log->employee->full_name }}</td>
                <td>{{ $log->employee->email }}</td>
                <td>{{ $log->action }}</td>
                <td>{{ $log->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
