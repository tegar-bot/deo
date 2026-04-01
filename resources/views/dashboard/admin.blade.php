@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Dashboard Admin</h3>

    <a href="{{ route('users.index') }}" class="btn btn-primary">Kelola User</a>
    <a href="{{ route('alat.index') }}" class="btn btn-success">Kelola Alat</a>
    <a href="{{ route('kategori.index') }}" class="btn btn-warning">Kelola Kategori</a>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-info">Data Peminjaman</a>
</div>
@endsection