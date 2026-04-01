@extends('layouts.app')

@section('title','Data Alat')

@section('content')

<a href="{{ route('alat.create') }}" class="btn btn-primary mb-3">
    + Tambah Alat
</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-hover">
    <thead class="table-dark">
        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Status</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($alat as $a)
        <tr>
            <td>{{ $a->nama_barang }}</td>
            <td>{{ $a->kategori->nama_kategori }}</td>
            <td>{{ $a->stok }}</td>
            <td>{{ $a->status }}</td>
            <td>
                <a href="{{ route('alat.edit',$a->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('alat.destroy',$a->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus alat?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
