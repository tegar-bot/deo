@extends('layouts.app')

@section('title','Pinjam Alat')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            <!-- Pilih Alat -->
            <select name="alat_id" class="form-control mb-2">
                @foreach($alat as $a)
                    <option value="{{ $a->id }}">
                        {{ $a->nama_barang }} (stok: {{ $a->stok }})
                    </option>
                @endforeach
            </select>

            <!-- Jumlah Pinjam -->
            <input type="number" name="jumlah" class="form-control mb-3"
                   placeholder="Jumlah pinjam" min="1">

            <!-- Tanggal Pinjam -->
            <label for="tanggal_pinjam">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                   class="form-control mb-3" 
                   value="{{ date('Y-m-d') }}" required>

            <button class="btn btn-primary">Pinjam</button>
        </form>
    </div>
</div>
@endsection