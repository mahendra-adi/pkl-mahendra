@extends('layouts.app', ['title' => 'Statistik Dinamika Penduduk - Sistem Informasi Kependudukan'])

@section('css')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
        }

        .chart-box {
            width: 100%;
            width: 400px;
            height: 300px;
            margin: 0 auto 1rem auto;
        }

        .content-area {
            padding: 1rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.8rem;
            color: #333;
        }

        .breadcrumb {
            color: #666;
            font-size: 0.9rem;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(135deg, #75ea66 0%, #09aa41 100%);
            color: white;
            transition: transform 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .sidebar::-webkit-scrollbar {
            display: none;
        }

        .sidebar.closed {
            transform: translateX(-260px);
        }

        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h2 {
            font-size: 1.3rem;
            margin-bottom: 0.3rem;
        }

        .sidebar-header p {
            font-size: 0.85rem;
            opacity: 0.8;
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.9rem 1.5rem;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
            cursor: pointer;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(255, 255, 255, 0.1);
        }

        .menu-item span:first-child {
            margin-right: 0.8rem;
            font-size: 1.2rem;
        }

        .menu-section {
            padding: 1rem 1.5rem 0.5rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            opacity: 0.7;
            font-weight: 600;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            transition: margin-left 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 0;
        }

        /* Header */
        .header {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .menu-toggle {
            cursor: pointer;
            font-size: 1.5rem;
            color: #333;
        }

        .header h1 {
            font-size: 1.5rem;
            color: #333;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .notification {
            position: relative;
            cursor: pointer;
            font-size: 1.3rem;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            cursor: pointer;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #75ea66 0%, #09aa41 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        /* Dashboard Content */
        .dashboard-content {
            padding: 2rem;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-icon.blue {
            background: rgba(102, 126, 234, 0.1);
        }

        .stat-icon.green {
            background: rgba(46, 213, 115, 0.1);
        }

        .stat-icon.orange {
            background: rgba(255, 165, 2, 0.1);
        }

        .stat-icon.purple {
            background: rgba(155, 89, 182, 0.1);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.3rem;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }

        .card-action {
            color: #667eea;
            text-decoration: none;
            font-size: 0.9rem;
        }

        /* Table */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fa;
            padding: 0.8rem;
            text-align: left;
            font-weight: 600;
            color: #333;
            font-size: 0.9rem;
        }

        td {
            padding: 0.8rem;
            border-bottom: 1px solid #eee;
            color: #666;
            font-size: 0.9rem;
        }

        .pagination {
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .pagination-info {
            color: #666;
            font-size: 0.9rem;
        }

        .pagination-buttons {
            display: flex;
            gap: 0.4rem;
            flex-wrap: wrap;
            max-width: 100%;
        }

        .page-btn {
            min-width: 38px;
            padding: 0.45rem 0.7rem;
            font-size: 0.85rem;
            border-radius: 6px;
            text-align: center;
            white-space: nowrap;
            text-decoration: none;
        }

        .page-dots {
            padding: 0.45rem 0.6rem;
            color: #999;
            font-size: 0.9rem;
            user-select: none;
        }

        .page-btn:hover {
            background: #75ea66 0%;
            color: white;
            border-color: #75ea66;
        }

        .page-btn.active {
            background: #75ea66;
            color: white;
            border-color: #75ea66;
        }

        .badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .badge.success {
            background: rgba(46, 213, 115, 0.1);
            color: #2ed573;
        }

        .badge.danger {
            background: rgba(255, 165, 2, 0.1);
            color: #ff0f02ff;
        }

        /* Activity List */
        .activity-list {
            list-style: none;
        }

        .activity-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .activity-content h4 {
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
            color: #333;
        }

        .activity-content p {
            font-size: 0.8rem;
            color: #999;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-260px);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .header h1 {
                font-size: 1.2rem;
            }

            .header-right {
                gap: 1rem;
            }

            .user-profile span {
                display: none;
            }

            .dashboard-content {
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Overlay for mobile */
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .overlay.active {
            display: block;
        }
    </style>
@endsection

@section('main')
    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <!-- Header -->
        @include('layouts.header')

        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <div class="page-header">
                <div>
                    <h2 class="page-title">Statistik Dinamika Penduduk</h2>
                    <div class="breadcrumb">Dashboard / Statistik Dinamika Penduduk</div>
                </div>
            </div>

            <div class="content-grid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Data Kelahiran Terbaru</h3>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIK</th>
                                    <th>Nama Lengkap</th>
                                    <th>TTL</th>
                                    <th>JK</th>
                                    <th>Agama</th>
                                    <th>No KK</th>
                                    <th>Status Keluarga</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                @forelse ($kelahirans as $kelahiran)
                                    <tr>
                                        <td>{{ $kelahirans->firstItem() + $loop->index }}</td>
                                        <td>{{ $kelahiran->nik }}</td>
                                        <td>{{ $kelahiran->kartuKeluarga->nama_lengkap }}</td>
                                        <td>{{ $kelahiran->tempat_lahir }}, {{ $kelahiran->tanggal_lahir }}</td>
                                        <td class="jns_klm">{{ $kelahiran->jenis_kelamin }}</td>
                                        <td>{{ $kelahiran->agama->nama_agama }}</td>
                                        <td>{{ $kelahiran->kartuKeluarga->no_kk }}</td>
                                        <td>{{ $kelahiran->status_hubungan_keluarga }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" style="text-align: center;">Data kosong</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination">
                        <div class="pagination-info">
                            Menampilkan {{ $kelahirans->firstItem() }}-{{ $kelahirans->lastItem() }} dari
                            {{ $kelahirans->total() }} data
                        </div>

                        <div class="pagination-buttons">

                            @if ($kelahirans->onFirstPage())
                                <button class="page-btn" disabled>‹ Prev</button>
                            @else
                                <a href="{{ $kelahirans->previousPageUrl() }}" class="page-btn" style="text-decoration: none;">‹
                                    Prev</a>
                            @endif

                            @php
                                $current = $kelahirans->currentPage();
                                $last = $kelahirans->lastPage();
                                $start = max(1, $current - 2);
                                $end = min($last, $current + 2);
                            @endphp

                            @if ($start > 1)
                                <a href="{{ $kelahirans->url(1) }}" class="page-btn">1</a>
                                @if ($start > 2)
                                    <span class="page-dots">…</span>
                                @endif
                            @endif

                            @for ($i = $start; $i <= $end; $i++)
                                @if ($i == $current)
                                    <button class="page-btn active">{{ $i }}</button>
                                @else
                                    <a href="{{ $kelahirans->url($i) }}" class="page-btn">{{ $i }}</a>
                                @endif
                            @endfor

                            @if ($end < $last)
                                @if ($end < $last - 1)
                                    <span class="page-dots">…</span>
                                @endif
                                <a href="{{ $kelahirans->url($last) }}" class="page-btn">{{ $last }}</a>
                            @endif

                            @if ($kelahirans->hasMorePages())
                                <a href="{{ $kelahirans->nextPageUrl() }}" class="page-btn" style="text-decoration: none;">Next
                                    ›</a>
                            @else
                                <button class="page-btn" disabled>Next ›</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-grid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Data Kematian Terbaru</h3>
                    </div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIK</th>
                                    <th>Nama Lengkap</th>
                                    <th>TTL</th>
                                    <th>JK</th>
                                    <th>Agama</th>
                                    <th>No KK</th>
                                    <th>Status Keluarga</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                @forelse ($kematians as $kematian)
                                    <tr>
                                        <td>{{ $kematians->firstItem() + $loop->index }}</td>
                                        <td>{{ $kematian->nik }}</td>
                                        <td>{{ $kematian->kartuKeluarga->nama_lengkap }}</td>
                                        <td>{{ $kematian->tempat_lahir }}, {{ $kematian->tanggal_lahir }}</td>
                                        <td class="jns_klm">{{ $kematian->jenis_kelamin }}</td>
                                        <td>{{ $kematian->agama->nama_agama }}</td>
                                        <td>{{ $kematian->kartuKeluarga->no_kk }}</td>
                                        <td>{{ $kematian->status_hubungan_keluarga }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" style="text-align: center;">Data kosong</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination">
                        <div class="pagination-info">
                            Menampilkan {{ $kematians->firstItem() }}-{{ $kematians->lastItem() }} dari
                            {{ $kematians->total() }} data
                        </div>

                        <div class="pagination-buttons">

                            @if ($kematians->onFirstPage())
                                <button class="page-btn" disabled>‹ Prev</button>
                            @else
                                <a href="{{ $kematians->previousPageUrl() }}" class="page-btn" style="text-decoration: none;">‹
                                    Prev</a>
                            @endif

                            @php
                                $current = $kematians->currentPage();
                                $last = $kematians->lastPage();
                                $start = max(1, $current - 2);
                                $end = min($last, $current + 2);
                            @endphp

                            @if ($start > 1)
                                <a href="{{ $kematians->url(1) }}" class="page-btn">1</a>
                                @if ($start > 2)
                                    <span class="page-dots">…</span>
                                @endif
                            @endif

                            @for ($i = $start; $i <= $end; $i++)
                                @if ($i == $current)
                                    <button class="page-btn active">{{ $i }}</button>
                                @else
                                    <a href="{{ $kematians->url($i) }}" class="page-btn">{{ $i }}</a>
                                @endif
                            @endfor

                            @if ($end < $last)
                                @if ($end < $last - 1)
                                    <span class="page-dots">…</span>
                                @endif
                                <a href="{{ $kematians->url($last) }}" class="page-btn">{{ $last }}</a>
                            @endif

                            @if ($kematians->hasMorePages())
                                <a href="{{ $kematians->nextPageUrl() }}" class="page-btn" style="text-decoration: none;">Next
                                    ›</a>
                            @else
                                <button class="page-btn" disabled>Next ›</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-value">{{ $statistikKematian }}</div>
                            <div class="stat-label">Total Kematian</div>
                        </div>
                        <div class="stat-icon blue">💀</div>
                    </div>
                </div>
            </div>

            <div class="content-grid">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Statistik Kelahiran</h3>
                    </div>

                    <div>
                        <canvas id="chartKelahiran" height="120"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const menuToggle = document.getElementById('menuToggle');
        const overlay = document.getElementById('overlay');

        const kelahiranLabels = {!! json_encode($statistikKelahiran->pluck('tahun')) !!};
        const kelahiranData = {!! json_encode($statistikKelahiran->pluck('jumlah')) !!};

        menuToggle.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('active');
            } else {
                sidebar.classList.toggle('closed');
                mainContent.classList.toggle('expanded');
            }
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        });

        // Close sidebar when clicking menu item on mobile
        if (window.innerWidth <= 768) {
            document.querySelectorAll('.menu-item').forEach(item => {
                item.addEventListener('click', () => {
                    sidebar.classList.remove('open');
                    overlay.classList.remove('active');
                });
            });
        }

        // ===============================
        // CHART KELAHIRAN
        // ===============================
        new Chart(document.getElementById('chartKelahiran'), {
            type: 'bar',
            data: {
                labels: kelahiranLabels,
                datasets: [{
                    data: kelahiranData
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>
@endsection