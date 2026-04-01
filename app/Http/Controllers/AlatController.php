<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Helpers\LogHelper;

class AlatController extends Controller
{
    // TAMPIL DATA
    public function index()
    {
        $alat = Alat::with('kategori')->get();
        return view('alat.index', compact('alat'));
    }
 public function baseng ()
    {
        $alat = Alat::with('kategori')->get();
        return view('admin.alat', compact('alat'));
    }

    // FORM TAMBAH
    public function create()
    {
        $kategori = Kategori::all();
        return view('alat.create', compact('kategori'));
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'id_kategori' => 'required',
            'stok' => 'required|integer|min:0',
            'status' => 'required'
        ]);

        Alat::create([
            'nama_barang' => $request->nama_barang,
            'id_kategori' => $request->id_kategori,
            'stok' => $request->stok,
            'status' => $request->status,
        ]);
        LogHelper::catat('Menambahkan alat: ' . $request->nama_barang, 'create');

        return redirect()->route('alat.index')
            ->with('success','Alat berhasil ditambahkan');
    }

    // FORM EDIT  ✅ (INI YANG TADI BIKIN ERROR)
    public function edit(Alat $alat)
    {
        $kategori = Kategori::all();
        return view('alat.edit', compact('alat','kategori'));
    }

    // UPDATE DATA
    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'nama_barang' => 'required',
            'id_kategori' => 'required',
            'stok' => 'required|integer|min:0',
            'status' => 'required'
        ]);

        $alat->update([
            'nama_barang' => $request->nama_barang,
            'id_kategori' => $request->id_kategori,
            'stok' => $request->stok,
            'status' => $request->status,
        ]);
        LogHelper::catat('Mengupdate alat: ' . $alat->nama_barang, 'update');

        return redirect()->route('alat.index')
            ->with('success','Alat berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy(Alat $alat)
    {
        LogHelper::catat('Menghapus alat: ' . $alat->nama_barang, 'delete');
        $alat->delete();
        return back()->with('success','Alat berhasil dihapus');
    }
}
