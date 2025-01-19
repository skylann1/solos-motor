<?php

// namespace App\Http\Controllers;
// use App\Models\Costumer;
// use Illuminate\Http\Request;
// use App\Models\Motor;
// use App\Mail\ReservasiBerhasil;
// use Illuminate\Support\Facades\Mail;


// class CostumerController extends Controller
// {
//     public function index()
//     {
//         // Render halaman costumer
//         return view('costumer'); // Pastikan ada file view costumer.blade.php
//     }

//         public function store(Request $request)
//         {
//             // Validasi data costumer
//             $validated = $request->validate([
//                 'nama' => 'required|string|max:255',
//                 'nip' => 'required|string|max:255',
//                 'alamat' => 'required|string',
//                 'telepon' => 'required|string|max:15',
//                 'email' => 'required|email',
//             ]);

//             // Simpan data costumer ke database
//             $costumer = Costumer::create($validated);

//             // Ambil data motor yang disimpan di session
//             $motor = session('motor');
            
//             if ($motor) {
//                 // Menambahkan nip yang sesuai pada motor
//                 $motor['nip'] = $costumer->nip;  // Menggunakan nip dari costumer yang baru dibuat
                
//                 // Simpan data motor ke database
//                 Motor::create($motor);
//             }

//             // Hapus data motor dari session
//             session()->forget('motor');



//             // Redirect dengan pesan sukses
//             return redirect()->route('done')->with('success', 'Data costumer dan motor berhasil disimpan.');
//         }

// }



namespace App\Http\Controllers;

use App\Models\Costumer;
use App\Models\Motor;
use App\Mail\ReservationSuccessMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CostumerController extends Controller
{
    public function index()
    {
        return view('costumer'); // Pastikan ada view untuk form costumer
    }

    public function store(Request $request)
    {
        // Validasi data costumer
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:15',
            'email' => 'required|email|max:255',
        ]);

        // Simpan data costumer ke database
        $costumer = Costumer::create($validated);

        // Ambil data motor yang disimpan di session
        $motor = session('motor');
        
        if ($motor) {
            // Menambahkan nip yang sesuai pada motor
            $motor['nip'] = $costumer->nip; // Menggunakan nip dari costumer yang baru dibuat
            
            // Simpan data motor ke database
            Motor::create($motor);
        }

        // Hapus data motor dari session
        session()->forget('motor');

        // Kirim email notifikasi
        try {
            Mail::to($costumer->email)->send(new ReservationSuccessMail($costumer));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal mengirim email reservasi: ' . $e->getMessage());
        }

        // Redirect ke halaman done dengan session success
        return redirect()->route('done')->with('success', 'Reservasi berhasil dan email notifikasi telah dikirim.');
    }
}
