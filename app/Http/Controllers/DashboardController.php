<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total pelanggan dan transaksi
        $totalPelanggan = Pelanggan::count();
        $totalTransaksi = Transaksi::count();

        // Top 3 pelanggan berdasarkan jumlah transaksi (banyaknya transaksi)
        $topPelanggan = DB::table('t_transaksi')
            ->join('t_pelanggan', 't_transaksi.id_pelanggan', '=', 't_pelanggan.id_pelanggan')
            ->select('t_pelanggan.nama_pelanggan', DB::raw('COUNT(t_transaksi.id_transaksi) as jumlah_transaksi'))
            ->groupBy('t_pelanggan.nama_pelanggan')
            ->orderByDesc('jumlah_transaksi')
            ->limit(3)
            ->get();

        // 🆕 Top 3 pelanggan berdasarkan total uang transaksi
        $topPelangganByUang = DB::table('t_transaksi')
            ->join('t_pelanggan', 't_transaksi.id_pelanggan', '=', 't_pelanggan.id_pelanggan')
            ->select('t_pelanggan.nama_pelanggan', DB::raw('SUM(t_transaksi.total_transaksi) as total_uang'))
            ->groupBy('t_pelanggan.nama_pelanggan')
            ->orderByDesc('total_uang')
            ->limit(3)
            ->get();

        // Daftar transaksi
        $daftarTransaksi = Transaksi::join('t_pelanggan', 't_transaksi.id_pelanggan', '=', 't_pelanggan.id_pelanggan')
            ->select('t_transaksi.*', 't_pelanggan.nama_pelanggan', 't_pelanggan.email')
            ->orderBy('t_transaksi.id_transaksi', 'desc')
            ->get();

        // Dropdown pelanggan
        $pelanggan = Pelanggan::all();

        return view('dashboard', compact(
            'totalPelanggan',
            'totalTransaksi',
            'topPelanggan',
            'topPelangganByUang',
            'daftarTransaksi',
            'pelanggan'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'tanggal_transaksi' => 'required|date',
            'total_transaksi' => 'required|numeric'
        ]);

        Transaksi::create([
            'id_pelanggan' => $request->id_pelanggan,
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'total_transaksi' => $request->total_transaksi
        ]);

        return redirect()->route('dashboard')->with('success', 'Data transaksi berhasil ditambahkan.');
    }
}
