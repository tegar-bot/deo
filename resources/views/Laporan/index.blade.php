@extends('layouts.app')

@section('title','Laporan Peminjaman')

@section('content')

<h3>Laporan Peminjaman Alat</h3>

<!-- Filter tanggal -->
<form method="GET" class="mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label for="tanggal_awal" class="form-label">Tanggal Awal</label>
            <input type="date" name="tanggal_awal" id="tanggal_awal"
                   value="{{ request('tanggal_awal') }}"
                   class="form-control">
        </div>
        <div class="col-md-3">
            <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" id="tanggal_akhir"
                   value="{{ request('tanggal_akhir') }}"
                   class="form-control">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('laporan.cetakPdf', request()->only(['tanggal_awal','tanggal_akhir'])) }}"
               class="btn btn-success" target="_blank">
               Cetak PDF
            </a>
        </div>
    </div>
</form>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjaman as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->alat->nama_barang }}</td>
                <td>{{ $p->jumlah }}</td>
                <td>{{ $p->tanggal_pinjam }}</td>
                <td>{{ $p->tanggal_kembali ?? '-' }}</td>
                <td>
                    @if($p->status === 'dipinjam')
                        <span class="badge bg-warning text-dark">Dipinjam</span>
                    @elseif($p->status === 'menunggu')
                        <span class="badge bg-secondary">Menunggu</span>
                    @else
                        <span class="badge bg-success">Dikembalikan</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection