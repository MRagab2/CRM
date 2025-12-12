<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerAssignationController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LogController;

// Landing page
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/* Admin View */

// All users
Route::get('/admin/users', [UserController::class, 'index'])
    ->name('admin.users.index')
    ->middleware('auth');

// Employees only
Route::get('/admin/employees', [UserController::class, 'employees'])
    ->name('admin.users.employees')
    ->middleware('auth');

// Customers only
Route::get('/admin/customers', [UserController::class, 'customers'])
    ->name('admin.users.customers')
    ->middleware('auth');

// Create User
Route::get('/admin/users/create', [UserController::class, 'create'])
    ->name('admin.users.create')
    ->middleware('auth');
Route::post('/admin/users', [UserController::class, 'store'])
    ->name('admin.users.store')
    ->middleware('auth');

// Assign Employee to Customer
Route::post('/admin/customers/{id}/assign', [CustomerAssignationController::class, 'assignEmployee'])
    ->name('admin.customers.assign')
    ->middleware('auth');

// Logs
Route::get('/admin/logs', [LogController::class, 'index'])
    ->name('admin.logs.index')
    ->middleware('auth');


/* Employee View */

// List Assgined Customers
Route::get('/employee/index', [EmployeeController::class, 'index'])
    ->name('employee.index');

// Create Customer
Route::get('/employee/customer/create', [EmployeeController::class, 'createCustomer'])
    ->name('employee.customer.create');
Route::post('/employee/customer/store', [EmployeeController::class, 'storeCustomer'])
    ->name('employee.customer.store');

// Make Action
Route::post('/employee/customer/{id}/action', [LogController::class, 'addAction'])
    ->name('employee.customer.action');
