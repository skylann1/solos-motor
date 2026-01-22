<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
  public function store(Request $request)
  {
    // dd($request);
    $validated = $request->validate([
      'first_name' => 'required|string|max:100',
      'last_name' => 'required|string|max:100',
      'no_telepon' => 'required|string|max:15',
      'email' => 'required|email',
      'message' => 'required|string',
    ]);

    Contact::create($validated);

    return back()->with('success', 'Pesan berhasil dikirim ke admin!');
  }
}
