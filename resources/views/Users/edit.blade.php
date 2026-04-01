@extends('layouts.app')

@section('title','Edit User')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h5>Edit User</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('users.update',$user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control"
                       value="{{ $user->name }}" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ $user->email }}" required>
            </div>

            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-select" required>
                    <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                    <option value="pengguna" {{ $user->role=='pengguna'?'selected':'' }}>Petugas</option>
                    <option value="peminjam" {{ $user->role=='peminjam'?'selected':'' }}>Peminjam</option>
                </select>
            </div>

            <button class="btn btn-warning">Update</button>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
