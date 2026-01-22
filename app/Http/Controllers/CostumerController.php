<?php

namespace App\Http\Controllers;

use App\Models\Costumer;
use App\Models\Motor;
use App\Models\Transaksi;
use App\Models\User;
use App\Mail\ReservationSuccessMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CostumerController extends Controller
{
  public function index()
  {
    return view('costumer');
  }

  public function store(Request $request)
  {
    $motor = session('motor');
    $nip = $motor['nip'] ?? null;

    if (!$nip) {
      return redirect()->back()->with('error', 'NIP tidak ditemukan di session.');
    }

    // Validasi data costumer (tanpa nip)
    $validated = $request->validate([
      'nama'    => 'required|string|max:255',
      'alamat'  => 'required|string',
      'telepon' => 'required|string|max:15',
      'email'   => 'required|email|max:255',
    ]);

    // Tambahkan nip dari session ke data validated
    $validated['nip'] = $nip;

    // Simpan data costumer
    $costumer = Costumer::create($validated);

    // Ambil ulang data dari session
    $transaksi = session('transaksi');
    // dd($costumer);

    // Simpan motor
    if ($motor) {
      $motor['nip'] = $costumer->nip; // jaga-jaga kalau nip session beda
      Motor::create($motor);
    }

    // Simpan transaksi
    if ($costumer) {
      Transaksi::create([
        'costumer_id'       => $costumer->id,
        'kerusakan'         => $transaksi['kerusakan'] ?? null,
        'sparepart'         => $transaksi['sparepart'] ?? null,
        'biaya_perbaikan'   => $transaksi['biaya_perbaikan'] ?? null,
        'biaya_sparepart'   => $transaksi['biaya_sparepart'] ?? null,
        'status_perbaikan'  => $transaksi['status_perbaikan'] ?? 'belum selesai',
        'harga_final'       => $transaksi['harga_final'] ?? null,
      ]);
    }

    // Bersihkan session
    session()->forget(['motor', 'transaksi']);

    // Kirim email notifikasi
    try {
      Mail::to($costumer->email)->send(new ReservationSuccessMail($costumer));
    } catch (\Exception $e) {
      Log::error('Gagal mengirim email reservasi: ' . $e->getMessage());
      // Optional: lanjutkan tanpa error fatal
    }

    return redirect()->route('done')->with('success', 'Reservasi berhasil dan email notifikasi telah dikirim.');
  }


  public function redirect()
  {
    return Socialite::driver('google')->redirect();
  }

  public function callback()
  {
    try {
      $socialUser = Socialite::driver('google')->user();

      $registeredUser = User::where('email', $socialUser->email)->first();

      if (!$registeredUser) {
        return redirect()->route('filament.admin.auth.login')->with([
          'error' => 'Email Anda belum terdaftar sebagai admin.'
        ]);
      }

      Auth::login($registeredUser);

      return redirect()->intended('/admin');
    } catch (\Exception $e) {
      return redirect()->route('filament.admin.auth.login')->with([
        'error' => 'Terjadi kesalahan saat login dengan Google.'
      ]);
    }
  }

  public function logout(Request $request)
  {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/')->with('success', 'Anda telah berhasil logout.');
  }
}
