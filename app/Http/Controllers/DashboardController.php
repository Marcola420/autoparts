<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Product; // ✅ Agora existe

class DashboardController extends Controller
{
    
public function index()
    {
        $tasks = auth()->user()->tasks()->latest()->get();
        $products = Product::latest()->take(8)->get();

        return view('dashboard', compact('tasks', 'products'));
    }
}
