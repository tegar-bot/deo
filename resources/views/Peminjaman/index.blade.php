@extends('layouts.app')

@section('title','Peminjaman Alat')

@section('content')

@if(Auth::user()->role === 'peminjam')
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary mb-3">
        + Pinjam Alat
    </a>
@endif

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<table class="table table-hover">
    <thead class="table-dark">
        <tr>
            <th>Nama Peminjam</th>
            <th>Alat</th>
            <th>Jumlah Dipinjam</th>
            <th>Tanggal Pinjam</th>
            <th>Status</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjaman as $p)
        <tr>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->alat->nama_barang }}</td>
            <td><span class="badge bg-info">{{ $p->jumlah }}</span></td>
            <td>{{ $p->tanggal_pinjam }}</td>
            <td>
                @if($p->status === 'dipinjam')
                    <span class="badge bg-warning text-dark">Dipinjam</span>
                @elseif($p->status === 'menunggu')
                    <span class="badge bg-secondary">Menunggu</span>
                @else
                    <span class="badge bg-success">Dikembalikan</span>
                @endif
            </td>
            <td>
                {{-- UNTUK PENGGUNA / PETUGAS --}}
                @if(in_array(Auth::user()->role, ['pengguna','petugas']))
                    {{-- Tombol approve hanya untuk status menunggu --}}
                    @if($p->status === 'menunggu')
                        <form action="{{ route('peminjaman.approve', $p->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success btn-sm"
                                    onclick="return confirm('Setujui peminjaman ini?')">
                                Setujui
                            </button>
                        </form>
                    @else
                        - {{-- Hanya tampilan monitoring untuk status dipinjam/dikembalikan --}}
                    @endif

                {{-- UNTUK PEMINJAM --}}
                @elseif(Auth::user()->role === 'peminjam')
                    {{-- Tombol kembalikan hanya jika status dipinjam dan peminjamnya sama --}}
                    @if($p->status === 'dipinjam' && $p->user_id === Auth::id())
                        <form action="{{ route('peminjaman.update', $p->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-success btn-sm"
                                    onclick="return confirm('Kembalikan alat ini?')">
                                Kembalikan
                            </button>
                        </form>
                    @else
                        -
                    @endif
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Tidak ada data peminjaman</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection