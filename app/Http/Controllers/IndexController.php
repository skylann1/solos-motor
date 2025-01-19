<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        // Render halaman index
        return view('index'); // Pastikan ada file view index.blade.php
    }
}
