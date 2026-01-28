<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h2>📊 SIK Desa</h2>
        <p>Admin Panel</p>
    </div>
    <nav class="sidebar-menu">
        <a href="{{ route('dashboard') }}" class="menu-item @if(Route::is('dashboard')) active @endif">
            <span>🏠</span>
            <span>Dashboard</span>
        </a>

        <div class="menu-section">Data Master</div>
        <a href="{{ route('penduduk.index') }}" class="menu-item @if(Route::is('penduduk.index')) active @endif">
            <span>👥</span>
            <span>Data Penduduk</span>
        </a>
        <a href="{{ route('kk.index') }}" class="menu-item @if(Route::is('kk.index')) active @endif">
            <span>👨‍👩‍👧‍👦</span>
            <span>Kartu Keluarga</span>
        </a>
        <a href="{{ route('wilayah.index') }}" class="menu-item @if(Route::is('wilayah.index')) active @endif">
            <span>📍</span>
            <span>Data Wilayah</span>
        </a>
        <a href="{{ route('status.index') }}" class="menu-item @if(Route::is('status.index')) active @endif">
            <span>📋</span>
            <span>Status Penduduk</span>
        </a>
        <a href="{{ route('validasi.index') }}" class="menu-item @if(Route::is('validasi.index')) active @endif">
            <span>📕</span>
            <span>Validasi Data</span>
        </a>

        <div class="menu-section">Statistik</div>
        <a href="{{ route('statistik.penduduk') }}"
            class="menu-item @if(Route::is('statistik.penduduk')) active @endif">
            <span>👥</span>
            <span>Penduduk</span>
        </a>
        <a href="{{ route('statistik.dinamika') }}"
            class="menu-item @if(Route::is('statistik.dinamika')) active @endif">
            <span>📈</span>
            <span>Dinamika Penduduk</span>
        </a>

        <div class="menu-section">Upload Data</div>
        <a href="{{ route('import.index') }}" class="menu-item @if(Route::is('import.index')) active @endif">
            <span>📃</span>
            <span>Import Data Penduduk</span>
        </a>

        <div class="menu-section">Pengaturan</div>
        <a href="#" class="menu-item" onclick="document.getElementById('logout').click(); return false;">
            <span>🚪</span>
            <span>Logout</span>
        </a>

        <form action="{{ route('logout') }}" method="POST" style="display: none">
            @csrf
            <button id="logout" type="submit">Logout</button>
        </form>
    </nav>
</aside>