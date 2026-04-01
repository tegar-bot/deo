<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // Halaman daftar laporan
    public function index(Request $request)
    {
        $peminjaman = $this->getPeminjamanQuery($request)->get();

        return view('laporan.index', compact('peminjaman'));
    }

    // Cetak PDF
    public function cetakPdf(Request $request)
    {
        $peminjaman = $this->getPeminjamanQuery($request)->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('peminjaman'));

        return $pdf->download('laporan-peminjaman.pdf');
    }

    // Query builder untuk laporan (supaya DRY)
    private function getPeminjamanQuery(Request $request)
    {
        $query = Peminjaman::with(['user', 'alat']);

        // Filter tanggal jika ada
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_pinjam', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        // Cek role
        if (!in_array(Auth::user()->role, ['admin','pengguna','petugas'])) {
            $query->where('user_id', Auth::id());
        }

        return $query->latest();
    }
}