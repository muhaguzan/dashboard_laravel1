<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'email' => 'required|email|unique:t_pelanggan,email',
            'alamat' => 'nullable|string|max:200',
        ]);

        // Format huruf besar di awal kata
        $namaFormatted = ucwords(strtolower($request->nama_pelanggan));

        // Simpan ke database
        Pelanggan::create([
            'nama_pelanggan' => $namaFormatted,
            'email' => $request->email,
            'alamat' => $request->alamat,
        ]);

        // Kembali ke dashboard
        return redirect()->route('dashboard')->with('success', 'Pelanggan baru berhasil ditambahkan!');
    }
}