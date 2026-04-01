@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Log Aktivitas</h3>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>User</th>
                            <th>Aktivitas</th>
                            <th>Tipe</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($log as $l)
                        <tr>
                            <td>{{ $l->user->name ?? '-' }}</td>
                            <td>{{ $l->aktivitas }}</td>
                            <td>
                                <span class="badge 
                                    {{ $l->tipe === 'create' ? 'bg-success' : ($l->tipe === 'update' ? 'bg-primary' : 'bg-danger') }}">
                                    {{ ucfirst($l->tipe) }}
                                </span>
                            </td>
                            <td>{{ $l->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada log aktivitas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-center">
            {{ $log->links() }}
        </div>
    </div>
</div>
@endsection