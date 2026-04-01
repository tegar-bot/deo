@extends('layouts.app')

@section('title','Edit Alat')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h5>Edit Alat</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('alat.update', $alat->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control"
                       value="{{ $alat->nama_barang }}" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="id_kategori" class="form-select" required>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}"
                            {{ $alat->id_kategori == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control"
                       value="{{ $alat->stok }}" required>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select" required>
                    <option value="tersedia" {{ $alat->status=='tersedia'?'selected':'' }}>Tersedia</option>
                    <option value="stok_habis" {{ $alat->status=='stok_habis'?'selected':'' }}>Stok Habis</option>
                    <option value="maintance" {{ $alat->status=='maintance'?'selected':'' }}>Maintenance</option>
                </select>
            </div>

            <button class="btn btn-warning">Update</button>
            <a href="{{ route('alat.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
