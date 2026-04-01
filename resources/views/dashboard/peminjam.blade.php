@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Dashboard Peminjam</h3>

    <a href="{{ route('alat.index') }}" class="btn btn-info">Lihat Daftar Alat</a>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">Ajukan Peminjaman</a>
</div>
@endsection