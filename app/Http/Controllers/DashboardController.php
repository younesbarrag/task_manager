<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'todo' => Task::where('user_id', auth()->id())->where('status', 'todo')->count(),
            'in_progress' => Task::where('user_id', auth()->id())->where('status', 'in_progress')->count(),
            'done' => Task::where('user_id', auth()->id())->where('status', 'done')->count(),
        ];

        return view('dashboard', compact('counts'));
    }
}