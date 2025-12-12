<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'role',
        'phone',
        'address',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];


    // Relationships
    public function assignment()
    {
        return $this->hasOne(CustomerAssignation::class, 'customer_id');
    }

    public function customersAssigned()
    {
        return $this->hasMany(CustomerAssignation::class, 'employee_id');
    }
    public function logs()
    {
        return $this->hasMany(Log::class, 'employee_id');
    }
}
