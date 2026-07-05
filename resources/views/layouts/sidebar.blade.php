<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link">
        <span class="brand-text font-weight-light pl-3"><b>Perpustakaan</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">MASTER DATA</li>
                <li class="nav-item">
                    <a href="{{ route('buku.index') }}" class="nav-link {{ Request::is('buku*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-database"></i>
                        <p>Data Buku</p>
                    </a>
                </li>

                <li class="nav-header">AKTIVITAS</li>
                <li class="nav-item">
                    {{-- Perhatikan penulisan rutenya di sini --}}
                    <a href="{{ route('peminjaman.index') }}" class="nav-link {{ Request::is('peminjaman*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-exchange-alt"></i>
                        <p>Peminjaman</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>