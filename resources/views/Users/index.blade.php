@extends('layouts.app')

@section('title','Manajemen User')
@section('page-title','Manajemen User')

@section('content')

<a href="{{ route('users.create') }}" class="btn btn-primary mb-3">
    + Tambah User
</a>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-hover align-middle">
    <thead class="table-dark">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>
    <tbody>
    @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <span class="badge 
                    {{ $user->role == 'admin' ? 'bg-danger' : 
                       ($user->role == 'pengguna' ? 'bg-primary' : 'bg-success') }}">
                    {{ ucfirst($user->role) }}
                </span>
            </td>
            <td>
                <a href="{{ route('users.edit',$user->id) }}" 
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('users.destroy',$user->id) }}" 
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus user?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection
