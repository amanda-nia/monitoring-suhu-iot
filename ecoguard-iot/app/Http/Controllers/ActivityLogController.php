<?php

namespace App\Http\Controllers;

use App\Models\LogIot; 
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index()
    {
        // 1. Ambil data terbaru dari database
        $logs = LogIot::latest()->take(50)->get();

        // 2. Kirim variabel $logs ke dalam view logs
        return view('admin.logs', compact('logs')); 
    }
}