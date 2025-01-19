<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Motor;

class MotorController extends Controller
{
    public function index()
    {
        // Render halaman motor
        return view('motor'); // Pastikan ada file view motor.blade.php
    }

    
        public function store(Request $request)
        {
            // Validasi input
            $validated = $request->validate([
                'plat_nomor' => 'required|string|max:15',
                'nip' => 'required|string|max:20',
                'tipe_motor' => 'required|string|max:50',
                'merek_motor' => 'required|string|max:50',
                'keluhan' => 'required|string|max:255',
                'tahun_motor' => 'required|integer|min:2000|max:' . now()->year,
            ]);

            session(['nip' => $request->input('nip')]);

            // Simpan data motor di session
            session(['motor' => $validated]);

            // Redirect ke halaman costumer
            return redirect()->route('costumer')->with('success', 'Data motor berhasil disimpan sementara.');
        }

}




