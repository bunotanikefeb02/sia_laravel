<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Customer;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tasks' => Task::count(),
            'completed_tasks' => Task::where('completed', true)->count(),
            'pending_tasks' => Task::where('completed', false)->count(),
            'total_customers' => Customer::count(),
        ];

        $recent_tasks = Task::latest()->take(5)->get();
        $recent_customers = Customer::latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recent_tasks', 'recent_customers'));
    }
}
