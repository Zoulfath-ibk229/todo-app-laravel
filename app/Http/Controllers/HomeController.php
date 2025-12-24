<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $tasks = Task::where('user_id', auth()->id())
                 ->orderBy('due_date', 'asc')
                 ->orderBy('created_at', 'desc')
                 ->get();

    return view('home', compact('tasks'));  // ← on utilise home.blade.php
    }
}