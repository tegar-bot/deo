@extends('layouts.app')

@section('title','Kategori Alat')
@section('page-title','Kategori Alat')

@section('content')

<a href="{{ route('kategori.create') }}" class="btn btn-primary mb-3">
    + Tambah Kategori
</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th width="160">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kategori as $k)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $k->nama_kategori }}</td>
            <td>
                <a href="{{ route('kategori.edit',$k->id) }}" 
                   class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('kategori.destroy',$k->id) }}" 
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus kategori?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
