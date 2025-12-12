<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Log;

class LogController extends Controller
{
    public function index()
    {
        $logs = Log::with(['employee', 'customer'])->orderBy('created_at', 'desc')->get();
        return view('users.admin.logs.index', compact('logs'));
    }

    public function addAction(Request $request, $customerId)
    {
        $request->validate([
            'action' => 'required|in:call,visit,follow-up'
        ]);

        Log::create([
            'customer_id' => $customerId,
            'employee_id' => Auth::id(),
            'action' => $request->action
        ]);

        return back()->with('success', 'Action recorded successfully');
    }
}
