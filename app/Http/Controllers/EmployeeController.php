<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CustomerAssignation;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreUserRequest;

class EmployeeController extends Controller
{
    public function index()
    {
        $employeeId = Auth::id();

        $customers = CustomerAssignation::with('customer')
            ->where('employee_id', $employeeId)
            ->get();

        return view('users.employee.index', compact('customers'));
    }

    // Show create customer form
    public function createCustomer()
    {
        return view('users.employee.create');
    }

    public function storeCustomer(StoreUserRequest $request)
    {
        $data = $request->validated();

        $customer = User::create($data);

        // Assign customer to this employee
        CustomerAssignation::create([
            'customer_id' => $customer->id,
            'employee_id' => Auth::id()
        ]);

        return redirect()->route('employee.index')->with('success', 'Customer added successfully');
    }

}
