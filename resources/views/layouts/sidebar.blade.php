<div class="sidebar bg-light text-dark p-3 shadow-sm vh-100">
    <h5 class="text-center mb-4 fw-bold text-primary">Inventaris</h5>

    <ul class="nav nav-pills flex-column gap-2">

        {{-- DASHBOARD --}}
        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->is('dashboard') ? 'active bg-primary text-white' : 'text-dark' }}">
                Dashboard
            </a>
        </li>

        {{-- ================= ADMIN ================= --}}
        @if(Auth::user()->role == 'admin')
            <li class="nav-item">
                <a href="{{ route('users.index') }}"
                    class="nav-link {{ request()->is('users*') ? 'active bg-primary text-white' : 'text-dark' }}">
                    Manajemen User
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('kategori.index') }}"
                    class="nav-link {{ request()->is('kategori*') ? 'active bg-primary text-white' : 'text-dark' }}">
                    Kategori Alat
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('alat.index') }}"
                    class="nav-link {{ request()->is('alat*') ? 'active bg-primary text-white' : 'text-dark' }}">
                    Alat
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('peminjaman.index') }}"
                    class="nav-link {{ request()->is('peminjaman*') ? 'active bg-primary text-white' : 'text-dark' }}">
                    Peminjaman
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('log.aktivitas') }}"
                    class="nav-link {{ request()->is('log*') ? 'active bg-primary text-white' : 'text-dark' }}">
                    Log Aktivitas
                </a>
            </li>

            <li class="nav-item">
    <a href="{{ route('laporan.index') }}"
       class="nav-link {{ request()->is('laporan*') ? 'active bg-primary text-white' : 'text-dark' }}">
        Laporan
    </a>
</li>
        @endif

        {{-- ================= PENGGUNA / PETUGAS ================= --}}
        @if(Auth::user()->role == 'pengguna')
            <li class="nav-item">
                <a href="{{ route('peminjaman.index') }}"
                    class="nav-link {{ request()->query('mode') !== 'monitoring' ? 'active bg-primary text-white' : 'text-dark' }}">
                    Peminjaman (Approval)
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('peminjaman.index', ['mode' => 'monitoring']) }}"
                    class="nav-link {{ request()->query('mode') === 'monitoring' ? 'active bg-primary text-white' : 'text-dark' }}">
                    Monitoring (Pengembalian)
                </a>
            </li>
<li class="nav-item">
    <a href="{{ route('laporan.index') }}"
       class="nav-link {{ request()->is('laporan*') ? 'active bg-primary text-white' : 'text-dark' }}">
        Laporan
    </a>
</li>
        @endif

        {{-- ================= PEMINJAM ================= --}}
        @if(Auth::user()->role == 'peminjam')
            <li class="nav-item">
                <a href="{{ route('alat.index') }}"
                    class="nav-link {{ request()->is('alat*') ? 'active bg-primary text-white' : 'text-dark' }}">
                    Lihat Alat
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('peminjaman.index') }}"
                    class="nav-link {{ request()->is('peminjaman*') ? 'active bg-primary text-white' : 'text-dark' }}">
                    Peminjaman Saya
                </a>
            </li>
        @endif

    </ul>
</div>