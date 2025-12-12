<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\CustomerAssignation;

class CustomerAssignationController
{
    public function index()
    {
        $customers = User::where('role', 'customer')
            ->with('assignment.employee')
            ->get();

        $employees = User::where('role', 'employee')->get();

        return view('users.admin.customers', compact('customers', 'employees'));
    }

    public function assignEmployee(Request $request, $id)
    {
        $request->validate([
            'employee_id' => 'required|exists:users,id'
        ]);

        CustomerAssignation::updateOrCreate(
            ['customer_id' => $id],
            ['employee_id' => $request->employee_id]
        );

        return redirect()->back()->with('success', 'Employee Assigned Successfully!');
    }

}
