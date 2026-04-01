<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\LogHelper;

class PeminjamanController extends Controller
{
    // =========================
    // LIST DATA
    // =========================
    public function index()
    {
        $user = Auth::user();
        $mode = request()->query('mode'); // mode bisa 'approval' atau 'monitoring'

        if ($user->role === 'admin') {
            $peminjaman = Peminjaman::with(['user','alat'])->latest()->get();
        } elseif (in_array($user->role, ['pengguna','petugas'])) {
            if ($mode === 'monitoring') {
                // hanya alat yang sedang dipinjam
                $peminjaman = Peminjaman::with(['user','alat'])
                    ->where('status', 'dipinjam')
                    ->latest()
                    ->get();
            } else {
                // default approval: alat menunggu persetujuan
                $peminjaman = Peminjaman::with(['user','alat'])
                    ->where('status', 'menunggu')
                    ->latest()
                    ->get();
            }
        } else {
            // peminjam lihat peminjaman miliknya sendiri
            $peminjaman = Peminjaman::with(['user','alat'])
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('peminjaman.index', compact('peminjaman', 'mode'));
    }

    // =========================
    // FORM PINJAM (PEMINJAM)
    // =========================
    public function create()
    {
        if (Auth::user()->role !== 'peminjam') abort(403);

        $alat = Alat::where('status', '!=', 'stok_habis')->get();
        return view('peminjaman.create', compact('alat'));
    }

    // =========================
    // SIMPAN PEMINJAMAN
    // =========================
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'peminjam') abort(403);

        $request->validate([
            'alat_id' => 'required|exists:alat,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        if ($request->jumlah > $alat->stok) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $request->alat_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'jumlah' => $request->jumlah,
            'status' => 'menunggu'
        ]);

        LogHelper::catat('Mengajukan peminjaman alat: ' . $alat->nama_barang, 'create');

        return redirect()->route('peminjaman.index')
            ->with('success','Menunggu persetujuan pengguna/petugas');
    }

    // =========================
    // APPROVE PEMINJAMAN (PENGGUNA / PETUGAS)
    // =========================
    public function approve(Peminjaman $peminjaman)
    {
        $user = Auth::user();
        if (!in_array($user->role, ['pengguna','petugas'])) abort(403);

        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error','Peminjaman sudah diproses');
        }

        $alat = $peminjaman->alat;

        if ($peminjaman->jumlah > $alat->stok) {
            return back()->with('error','Stok tidak cukup');
        }

        $alat->stok -= $peminjaman->jumlah;
        $alat->status = $alat->stok > 0 ? 'tersedia' : 'stok_habis';
        $alat->save();

        $peminjaman->update(['status' => 'dipinjam']);

        return back()->with('success','Peminjaman disetujui');
    }

    // =========================
    // PENGEMBALIAN (PEMINJAM)
    // =========================
    public function update(Peminjaman $peminjaman)
    {
        if (Auth::user()->role !== 'peminjam') abort(403);
        if ($peminjaman->user_id !== Auth::id()) abort(403);
        if ($peminjaman->status !== 'dipinjam') return back();

        $alat = $peminjaman->alat;
        $alat->stok += $peminjaman->jumlah;
        $alat->status = 'tersedia';
        $alat->save();

        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now()
        ]);

        LogHelper::catat('Mengembalikan alat: ' . $alat->nama_barang, 'update');

        return back()->with('success','Alat berhasil dikembalikan');
    }
}