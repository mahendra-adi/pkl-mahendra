@extends('layouts.app', ['title' => 'Data Penduduk - Sistem Informasi Kependudukan'])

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

        .main-content {
            margin-left: 260px;
            transition: margin-left 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 0;
        }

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

        .content-area {
            padding: 2rem;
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

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .card-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }

        .btn {
            padding: 0.6rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #75ea66 0%, #09aa41 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-success {
            background: #2ed573;
            color: white;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-warning {
            background: #ffa502;
            color: white;
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }

        .table-controls {
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            flex: 1;
            min-width: 250px;
            max-width: 400px;
        }

        .search-box input {
            border: none;
            background: transparent;
            padding: 0.3rem;
            width: 100%;
            outline: none;
        }

        .filter-group {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .filter-select {
            padding: 0.6rem 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            outline: none;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8f9fa;
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #333;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            color: #666;
            font-size: 0.9rem;
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        .badge.L {
            background: rgba(52, 152, 219, 0.1);
            color: #3498db;
        }

        .badge.P {
            background: rgba(231, 76, 164, 0.1);
            color: #e74ca4;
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

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            width: 90%;
            max-width: 700px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
        }

        .close-modal {
            cursor: pointer;
            font-size: 1.5rem;
            color: #999;
        }

        .modal-body {
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        .form-group label .required {
            color: #e74c3c;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-control.error {
            border-color: #e74c3c;
        }

        .error-message {
            color: #e74c3c;
            font-size: 0.8rem;
            margin-top: 0.3rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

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

            .content-area {
                padding: 1rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .table-controls {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                max-width: 100%;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            th,
            td {
                padding: 0.7rem;
                font-size: 0.85rem;
            }

            .modal-content {
                width: 95%;
                margin: 1rem;
            }
        }

        .dropdown-export {
            position: relative;
            display: inline-block;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            min-width: 180px;
            z-index: 1000;
            overflow: hidden;
        }

        .dropdown-menu.show {
            display: block;
            animation: dropdownSlide 0.2s ease;
        }

        @keyframes dropdownSlide {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem 1.2rem;
            color: #333;
            text-decoration: none;
            transition: background 0.2s;
            font-size: 0.9rem;
        }

        .dropdown-item:hover {
            background: #f8f9fa;
        }

        .dropdown-item span {
            font-size: 1.2rem;
        }
    </style>
@endsection

@section('main')
    <main class="main-content" id="mainContent">
        <!-- Header -->
        @include('layouts.header')

        <div class="content-area">
            <div class="page-header">
                <div>
                    <h2 class="page-title">Data Penduduk</h2>
                    <div class="breadcrumb">Dashboard / Data Penduduk</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Penduduk</h3>
                    <button class="btn btn-primary" onclick="openModal()">
                        <span>➕</span>
                        <span>Tambah Penduduk</span>
                    </button>
                </div>

                <div class="table-controls">
                    <div class="search-box">
                        <span>🔍</span>
                        <input type="text" placeholder="Cari NIK, Nama, atau No KK..." id="searchInput">
                    </div>

                    <div class="filter-group">
                        <select class="filter-select" id="filterJenisKelamin">
                            <option value="">Semua Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>

                        <div class="dropdown-export">
                            <button class="btn btn-secondary btn-sm" id="exportBtn">
                                📊 Export
                            </button>
                            <div class="dropdown-menu" id="dropdownMenu">
                                <a href="{{ route('penduduk.export.pdf') }}" class="dropdown-item" target="_blank">
                                    <span style="color: #e74c3c;">📄</span> Export PDF
                                </a>
                                <a href="{{ route('penduduk.export.excel') }}" class="dropdown-item">
                                    <span style="color: #2ed573;">📊</span> Export Excel
                                </a>
                            </div>
                        </div>
                    </div>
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
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @forelse ($penduduks as $penduduk)
                                @if($penduduk->validasi->status_validasi == 'diterima' || $penduduk->validasi->status_validasi == 'pending')
                                    <tr>
                                        <td>{{ $penduduks->firstItem() + $loop->index }}</td>
                                        <td>{{ $penduduk->nik }}</td>
                                        <td>{{ $penduduk->kartuKeluarga->nama_lengkap }}</td>
                                        <td>{{ $penduduk->tempat_lahir }}, {{ $penduduk->tanggal_lahir }}</td>
                                        <td class="jns_klm">{{ $penduduk->jenis_kelamin }}</td>
                                        <td>{{ $penduduk->agama->nama_agama }}</td>
                                        <td>{{ $penduduk->kartuKeluarga->no_kk }}</td>
                                        <td>{{ $penduduk->status_hubungan_keluarga }}</td>
                                        @if ($penduduk->validasi->status_validasi == 'pending')
                                            <td style="text-align: center;">
                                                <strong>Silahkan menuju ke halaman Validasi Data <a
                                                        href="{{ route('validasi.index') }}">disini</a>.</strong>
                                            </td>
                                        @else
                                            <td style="display: flex; justify-content: center;">
                                                <button class="btn btn-warning btn-sm" style="margin-right: 10px;"
                                                    onclick="editData('{{ $penduduk->nik }}', '{{ $penduduk->kartuKeluarga->no_kk }}', '{{ $penduduk->tempat_lahir }}', '{{ $penduduk->tanggal_lahir }}', '{{ $penduduk->jenis_kelamin }}', {{ $penduduk->agama->id_agama }}, '{{ $penduduk->status_hubungan_keluarga }}', '{{ $penduduk->nik_ibu }}', '{{ $penduduk->nik_ayah }}')">Edit</button>
                                                <button class="btn btn-danger btn-sm"
                                                    onclick="deleteData({{ $penduduk->nik }})">Hapus</button>
                                            </td>
                                        @endif
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="9" style="text-align: center;">Data kosong</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    <div class="pagination-info">
                        Menampilkan {{ $penduduks->firstItem() }}-{{ $penduduks->lastItem() }} dari
                        {{ $penduduks->total() }} data
                    </div>

                    <div class="pagination-buttons">

                        @if ($penduduks->onFirstPage())
                            <button class="page-btn" disabled>‹ Prev</button>
                        @else
                            <a href="{{ $penduduks->previousPageUrl() }}" class="page-btn" style="text-decoration: none;">‹
                                Prev</a>
                        @endif

                        @php
                            $current = $penduduks->currentPage();
                            $last = $penduduks->lastPage();
                            $start = max(1, $current - 2);
                            $end = min($last, $current + 2);
                        @endphp

                        @if ($start > 1)
                            <a href="{{ $penduduks->url(1) }}" class="page-btn">1</a>
                            @if ($start > 2)
                                <span class="page-dots">…</span>
                            @endif
                        @endif

                        @for ($i = $start; $i <= $end; $i++)
                            @if ($i == $current)
                                <button class="page-btn active">{{ $i }}</button>
                            @else
                                <a href="{{ $penduduks->url($i) }}" class="page-btn">{{ $i }}</a>
                            @endif
                        @endfor

                        @if ($end < $last)
                            @if ($end < $last - 1)
                                <span class="page-dots">…</span>
                            @endif
                            <a href="{{ $penduduks->url($last) }}" class="page-btn">{{ $last }}</a>
                        @endif

                        @if ($penduduks->hasMorePages())
                            <a href="{{ $penduduks->nextPageUrl() }}" class="page-btn" style="text-decoration: none;">Next
                                ›</a>
                        @else
                            <button class="page-btn" disabled>Next ›</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal" id="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Tambah Data Penduduk</h3>
                <span class="close-modal" onclick="closeModal()">✕</span>
            </div>
            <form id="pendudukForm">
                <div class="modal-body">
                    <input type="hidden" id="is_edit">
                    <input type="hidden" id="nik_lama">

                    <div class="form-row">
                        <div class="form-group">
                            <label>NIK <span class="required">*</span></label>
                            <input type="text" class="form-control" id="nik" maxlength="16" placeholder="16 digit" required>
                            <span class="error-message" id="nikError"></span>
                        </div>
                        <div class="form-group">
                            <label>No KK <span class="required">*</span></label>
                            <select class="form-control" id="no_kk" required>
                                <option value="">Pilih No KK</option>
                                @foreach ($kartuKeluarga as $kk)
                                    <option value="{{ $kk->no_kk }}" data-nama="{{ $kk->nama_lengkap }}">
                                        {{ $kk->nama_lengkap }} ({{ $kk->no_kk }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap <span class="required">*</span></label>
                        <input type="text" class="form-control" id="nama_lengkap" placeholder="Masukkan nama lengkap"
                            disabled>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tempat Lahir <span class="required">*</span></label>
                            <input type="text" class="form-control" id="tempat_lahir" placeholder="Kota/Kabupaten" required>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir <span class="required">*</span></label>
                            <input type="date" class="form-control" id="tanggal_lahir" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Jenis Kelamin <span class="required">*</span></label>
                            <select class="form-control" id="jenis_kelamin" required>
                                <option value="">Pilih</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Agama <span class="required">*</span></label>
                            <select class="form-control" id="id_agama" required>
                                <option value="">Pilih Agama</option>
                                @foreach ($agama as $ag)
                                    <option value="{{ $ag->id_agama }}">{{ $ag->nama_agama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Status Hubungan dalam Keluarga <span class="required">*</span></label>
                        <select class="form-control" id="status_hubungan_keluarga" required>
                            <option value="">Pilih Status berdasarkan Jenis Kelamin</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>NIK Ibu (Opsional)</label>
                            <select class="form-control" id="nik_ibu">
                                <option value="">Pilih NIK Ibu</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>NIK Ayah (Opsional)</label>
                            <select class="form-control" id="nik_ayah">
                                <option value="">Pilih NIK Ayah</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group" id="pendatangGroup">
                        <label for="jenis_status">Status Penduduk <span class="required">*</span></label>
                        <select class="form-control" id="jenis_status">
                            <option value="">-- Pilih --</option>
                            @foreach ($jenis_status as $jenis)
                                <option value="{{ $jenis->id_jenis_status }}" style="text-transform: capitalize;">
                                    {{ $jenis->nama_status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const menuToggle = document.getElementById('menuToggle');
        const overlay = document.getElementById('overlay');
        const modal = document.getElementById('modal');
        const modalTitle = document.getElementById('modalTitle');
        const pendudukForm = document.getElementById('pendudukForm');
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const exportBtn = document.getElementById('exportBtn');
        const dropdownMenu = document.getElementById('dropdownMenu');

        const noKKSelect = document.getElementById('no_kk');
        const jenisKelaminSelect = document.getElementById('jenis_kelamin');
        const statusSelect = document.getElementById('status_hubungan_keluarga');

        const allStatusOptions = [
            { value: 'Kepala Keluarga', label: 'Kepala Keluarga' },
            { value: 'Suami', label: 'Suami', jk: 'L' },
            { value: 'Istri', label: 'Istri', jk: 'P' },
            { value: 'Anak', label: 'Anak' },
            { value: 'Menantu', label: 'Menantu' },
            { value: 'Cucu', label: 'Cucu' },
            { value: 'Orang Tua', label: 'Orang Tua' },
            { value: 'Famili Lain', label: 'Famili Lain' },
        ];

        function updateStatusByGender(jk) {
            statusSelect.innerHTML = '<option value="">Pilih Status</option>';

            allStatusOptions.forEach(opt => {
                if (!opt.jk || opt.jk === jk) {
                    const option = document.createElement('option');
                    option.value = opt.value;
                    option.textContent = opt.label;
                    statusSelect.appendChild(option);
                }
            });
        }

        noKKSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const namaLengkap = selectedOption.getAttribute('data-nama');

            const inputNama = document.getElementById('nama_lengkap');

            if (namaLengkap) {
                inputNama.value = namaLengkap;
            } else {
                inputNama.value = '';
            }
        });

        jenisKelaminSelect.addEventListener('change', function () {
            updateStatusByGender(this.value);
        });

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

        function openModal() {
            modal.classList.add('active');
            modalTitle.textContent = 'Tambah Data Penduduk';

            document.getElementById('is_edit').value = 0;
            document.getElementById('pendatangGroup').style.display = 'block';
            document.getElementById('jenis_status').setAttribute('required', true);

            pendudukForm.reset();
        }

        function closeModal() {
            modal.classList.remove('active');
            pendudukForm.reset();
        }

        function editData(nik, no_kk, tempat_lahir, tanggal_lahir, jenis_kelamin, id_agama, status_hubungan_keluarga, nik_ibu, nik_ayah) {
            modal.classList.add('active');
            modalTitle.textContent = 'Edit Data Penduduk';

            document.getElementById('is_edit').value = 1;
            document.getElementById('nik_lama').value = nik;

            document.getElementById('pendatangGroup').style.display = 'none';
            document.getElementById('jenis_status').removeAttribute('required');
            document.getElementById('jenis_status').value = '';

            document.getElementById('nik').value = nik;
            document.getElementById('no_kk').value = no_kk;
            document.getElementById('tempat_lahir').value = tempat_lahir;
            document.getElementById('tanggal_lahir').value = tanggal_lahir;
            document.getElementById('jenis_kelamin').value = jenis_kelamin;
            document.getElementById('id_agama').value = id_agama;

            document.getElementById('no_kk').dispatchEvent(new Event('change'));
            updateStatusByGender(jenis_kelamin);

            setTimeout(() => {
                document.getElementById('status_hubungan_keluarga').value = status_hubungan_keluarga;
            }, 0);

            document.getElementById('nik_ibu').value = nik_ibu;
            document.getElementById('nik_ayah').value = nik_ayah;
        }

        function deleteData(nik) {
            if (!confirm("Yakin ingin menghapus?")) return;

            fetch(`/admin/penduduk/delete/${nik}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrf
                }
            })
                .then(res => res.json())
                .then(data => {
                    alert(data.success);
                    location.reload();
                });
        }

        pendudukForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const isEdit = document.getElementById('is_edit').value == 1;
            const nikLama = document.getElementById('nik_lama').value;

            const nik = document.getElementById('nik').value;
            const no_kk = document.getElementById('no_kk').value;
            const tempat_lahir = document.getElementById('tempat_lahir').value;
            const tanggal_lahir = document.getElementById('tanggal_lahir').value;
            const jenis_kelamin = document.getElementById('jenis_kelamin').value;
            const id_agama = document.getElementById('id_agama').value;
            const status_hubungan_keluarga = document.getElementById('status_hubungan_keluarga').value;
            const nik_ibu = document.getElementById('nik_ibu').value;
            const nik_ayah = document.getElementById('nik_ayah').value;
            const jenis_status = isEdit ? null : document.getElementById('jenis_status').value;

            let url = isEdit ? `/admin/penduduk/update/${nikLama}` : '/admin/penduduk/store';

            if (nik.length !== 16 || !/^\d+$/.test(nik)) {
                document.getElementById('nikError').textContent = 'NIK harus 16 digit angka';
                document.getElementById('nik').classList.add('error');
                return;
            }

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    _method: isEdit ? 'PUT' : 'POST',
                    nik: nik,
                    no_kk: no_kk,
                    tempat_lahir: tempat_lahir,
                    tanggal_lahir: tanggal_lahir,
                    jenis_kelamin: jenis_kelamin,
                    id_agama: id_agama,
                    status_hubungan_keluarga: status_hubungan_keluarga,
                    nik_ibu: nik_ibu,
                    nik_ayah: nik_ayah,
                    jenis_status: jenis_status
                })
            })
                .then(res => res.json())
                .then(data => {
                    alert(data.success);
                    location.reload(); // reload untuk update tampilan
                });

            closeModal();
        });

        document.getElementById('searchInput').addEventListener('keyup', function () {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });

        document.getElementById('filterJenisKelamin').addEventListener('change', function () {
            const filterValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#tableBody tr');

            rows.forEach(row => {
                if (filterValue === '') {
                    row.style.display = '';
                } else {
                    const jenis_kelamin = row.querySelector('.jns_klm');
                    const status = jenis_kelamin.textContent.toLowerCase();
                    row.style.display = status.includes(filterValue) ? '' : 'none';
                }
            });
        });

        document.getElementById('no_kk').addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').substring(0, 16);
            document.getElementById('nokkError').textContent = '';
            this.classList.remove('error');
        });

        document.getElementById('no_kk').addEventListener('blur', function () {
            const noKK = this.value;
            if (noKK.length !== 16) return;

            fetch(`/admin/penduduk/by-kk/${noKK}`)
                .then(res => res.json())
                .then(data => {
                    const nikAyah = document.getElementById('nik_ayah');
                    const nikIbu = document.getElementById('nik_ibu');

                    nikAyah.innerHTML = '<option value="">Pilih NIK Ayah</option>';
                    nikIbu.innerHTML = '<option value="">Pilih NIK Ibu</option>';

                    if (data.ayah) {
                        nikAyah.innerHTML += `
                                            <option value="${data.ayah.nik}" selected>
                                                ${data.ayah.nik} - ${data.ayah.nama}
                                            </option>`;
                    }

                    if (data.ibu) {
                        nikIbu.innerHTML += `
                                            <option value="${data.ibu.nik}" selected>
                                                ${data.ibu.nik} - ${data.ibu.nama}
                                            </option>`;
                    }
                });
        });



        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });

        exportBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            dropdownMenu.classList.toggle('show');
        });

        document.addEventListener('click', function (e) {
            if (!exportBtn.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.remove('show');
            }
        });

        document.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', function () {
                dropdownMenu.classList.remove('show');
            });
        });
    </script>
@endsection