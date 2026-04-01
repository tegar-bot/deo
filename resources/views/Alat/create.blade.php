@extends('layouts.app')

@section('title','Tambah Alat')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input class="form-control mb-2" name="nama_barang" placeholder="Nama Alat">

            <select name="id_kategori" class="form-control mb-2">
                @foreach($kategori as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                @endforeach
            </select>

            <input class="form-control mb-2" name="stok" type="number" placeholder="Stok">

            <select name="status" class="form-control mb-2">
                <option value="tersedia">Tersedia</option>
                <option value="stok_habis">Stok Habis</option>
                <option value="maintance">Maintenance</option>
            </select>

            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
