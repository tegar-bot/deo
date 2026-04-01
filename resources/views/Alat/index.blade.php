@extends('layouts.app')

@section('title','Data Alat')

@section('content')

{{-- Tombol Tambah hanya untuk Admin --}}
@if(auth()->user()->role === 'admin')
    <a href="{{ route('alat.create') }}" class="btn btn-primary mb-3">
        + Tambah Alat
    </a>
@endif

{{-- Notifikasi --}}
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-hover">
    <thead class="table-dark">
        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Status</th>
            @if(auth()->user()->role === 'admin')
                <th width="180">Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($alat as $a)
        <tr>
            <td>{{ $a->nama_barang }}</td>
            <td>{{ $a->kategori->nama_kategori }}</td>
            <td>{{ $a->stok }}</td>
            <td>{{ $a->status }}</td>

            {{-- Aksi hanya untuk Admin --}}
            @if(auth()->user()->role === 'admin')
            <td>
                <a href="{{ route('alat.edit',$a->id) }}" 
                   class="btn btn-warning btn-sm">
                   Edit
                </a>

                <form action="{{ route('alat.destroy',$a->id) }}" 
                      method="POST" 
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus alat?')">
                        Hapus
                    </button>
                </form>
            </td>
            @endif

        </tr>
        @endforeach
    </tbody>
</table>

@endsection