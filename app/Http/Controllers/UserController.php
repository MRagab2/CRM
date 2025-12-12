<?php

namespace App\Http\Controllers;

use App\Models\User;

use App\Http\Requests\StoreUserRequest;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.admin.index', compact('users'));
    }

    public function employees()
    {
        $employees = User::where('role', 'employee')->get();
        return view('users.admin.employees', compact('employees'));
    }

    public function customers()
    {
        $customers = User::where('role', 'customer')
            ->with('assignment.employee')
            ->get();

        $employees = User::where('role', 'employee')->get();

        return view('users.admin.customers', compact('customers', 'employees'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');

    }

    // Show the form for creating a new user.
    public function create()
    {
        return view('users.admin.create');
    }
}
