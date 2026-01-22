<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MotorController extends Controller
{
  public function index()
  {
    return view('motor'); // Pastikan ada motor.blade.php
  }

  public function store(Request $request)
  {
    try {
      // Validasi input
      $validated = $request->validate([
        'plat_nomor'   => 'required|string|min:5|max:12',
        'nip'          => 'required|string|min:5|max:8',
        'tipe_motor'   => 'required|string|max:50',
        'merek_motor'  => 'required|string|max:50',
        'tahun_motor'  => 'required|integer|min:2000|max:' . now()->year,
      ], [
        'nip.min' => 'Field Nomor STNK harus minimal 5 karakter.',
        'nip.required' => 'Field Nomor STNK wajib diisi.',
        'nip.max' => 'Field Nomor STNK maksimal 8 karakter.',
      ]);

      // Simpan ke session (bukan ke database langsung)
      session()->put('motor', $validated);

      return redirect()->route('costumer')->with('success', 'Data motor berhasil disimpan. Silakan isi data costumer.');
    } catch (\Throwable $e) {
      return redirect()->back()
        ->withInput()
        ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
  }
}