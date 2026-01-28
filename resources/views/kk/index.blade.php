@extends('layouts.app', ['title' => 'Kartu Keluarga - Sistem Informasi Kependudukan'])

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
            background: #75ea66;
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
            max-width: 600px;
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

        textarea.form-control {
            resize: vertical;
            min-height: 80px;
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
    </style>
@endsection

@section('main')
    <main class="main-content" id="mainContent">
        <!-- Header -->
        @include('layouts.header')

        <div class="content-area">
            <div class="page-header">
                <div>
                    <h2 class="page-title">Data Kartu Keluarga</h2>
                    <div class="breadcrumb">Dashboard / Kartu Keluarga</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Kartu Keluarga</h3>
                    <button class="btn btn-primary" onclick="openModal()">
                        <span>➕</span><span>Tambah KK</span>
                    </button>
                </div>

                <div class="table-controls">
                    <div class="search-box">
                        <span>🔍</span>
                        <input type="text" placeholder="Cari No KK atau Nama Kepala Keluarga..." id="searchInput">
                    </div>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No KK</th>
                                <th>Nama Lengkap</th>
                                <th>Alamat</th>
                                <th>Kelurahan</th>
                                <th>Kecamatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kartuKeluarga as $kk)
                                <tr>
                                    <td>{{ $kartuKeluarga->firstItem() + $loop->index }}</td>
                                    <td>{{ $kk->no_kk }}</td>
                                    <td>{{ $kk->nama_lengkap }}</td>
                                    <td>{{ $kk->alamat }}</td>
                                    <td>{{ $kk->kelurahan->nama_kelurahan }}</td>
                                    <td>{{ $kk->kelurahan->kecamatan->nama_kecamatan }}</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm"
                                            onclick="editData('{{ $kk->no_kk }}', {{ $kk->kelurahan->id_kelurahan }}, '{{ $kk->nama_lengkap }}', '{{ $kk->alamat }}')">Edit</button>
                                        <button class="btn btn-danger btn-sm"
                                            onclick="deleteData('{{ $kk->no_kk }}')">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align: center;">Data Kosong. Silahkan untuk menambahkan data
                                        terlebih dahulu</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    <div class="pagination-info">
                        Menampilkan {{ $kartuKeluarga->firstItem() }}-{{ $kartuKeluarga->lastItem() }} dari
                        {{ $kartuKeluarga->total() }} data
                    </div>

                    <div class="pagination-buttons">

                        @if ($kartuKeluarga->onFirstPage())
                            <button class="page-btn" disabled>‹ Prev</button>
                        @else
                            <a href="{{ $kartuKeluarga->previousPageUrl() }}" class="page-btn" style="text-decoration: none;">‹
                                Prev</a>
                        @endif

                        @php
                            $current = $kartuKeluarga->currentPage();
                            $last = $kartuKeluarga->lastPage();
                            $start = max(1, $current - 2);
                            $end = min($last, $current + 2);
                        @endphp

                        @if ($start > 1)
                            <a href="{{ $kartuKeluarga->url(1) }}" class="page-btn">1</a>
                            @if ($start > 2)
                                <span class="page-dots">…</span>
                            @endif
                        @endif

                        @for ($i = $start; $i <= $end; $i++)
                            @if ($i == $current)
                                <button class="page-btn active">{{ $i }}</button>
                            @else
                                <a href="{{ $kartuKeluarga->url($i) }}" class="page-btn">{{ $i }}</a>
                            @endif
                        @endfor

                        @if ($end < $last)
                            @if ($end < $last - 1)
                                <span class="page-dots">…</span>
                            @endif
                            <a href="{{ $kartuKeluarga->url($last) }}" class="page-btn">{{ $last }}</a>
                        @endif

                        @if ($kartuKeluarga->hasMorePages())
                            <a href="{{ $kartuKeluarga->nextPageUrl() }}" class="page-btn" style="text-decoration: none;">Next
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
                <h3 class="modal-title" id="modalTitle">Tambah Kartu Keluarga</h3>
                <span class="close-modal" onclick="closeModal()">✕</span>
            </div>
            <form id="kkForm">
                <div class="modal-body">
                    <input type="hidden" id="is_edit">
                    <div class="form-group">
                        <label>Nomor KK <span class="required">*</span></label>
                        <input type="text" class="form-control" id="no_kk" maxlength="16"
                            placeholder="Masukkan 16 digit nomor KK" required>
                        <span class="error-message" id="nokkError"></span>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap <span class="required">*</span></label>
                        <input type="text" class="form-control" id="nama_lengkap" placeholder="Masukkan nama lengkap"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Kelurahan <span class="required">*</span></label>
                        <select class="form-control" id="kelurahan" required>
                            <option value="">Pilih Kelurahan</option>
                            @foreach ($kelurahan as $klrh)
                                <option value="{{ $klrh->id_kelurahan }}">{{ $klrh->nama_kelurahan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Alamat Lengkap <span class="required">*</span></label>
                        <textarea class="form-control" id="alamat" placeholder="Masukkan alamat lengkap (Jalan, No, RT/RW)"
                            required></textarea>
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
        const kkForm = document.getElementById('kkForm');
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content')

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
            document.getElementById('modalTitle').textContent = 'Tambah Kartu Keluarga';
            kkForm.reset();
        }

        function closeModal() {
            modal.classList.remove('active');
            kkForm.reset();
        }

        function editData(no_kk, id_kelurahan, nama_lengkap, alamat) {
            modal.classList.add('active');
            document.getElementById('modalTitle').textContent = 'Edit Kartu Keluarga';

            document.getElementById('is_edit').value = 1;
            document.getElementById('no_kk').value = no_kk;
            document.getElementById('kelurahan').value = id_kelurahan;
            document.getElementById('nama_lengkap').value = nama_lengkap;
            document.getElementById('alamat').value = alamat;
        }

        function deleteData(nik) {
            if (!confirm("Yakin ingin menghapus?")) return;

            fetch(`/admin/kk/delete/${nik}`, {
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

        kkForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const isEdit = document.getElementById('is_edit').value == 1;
            const noKk = document.getElementById('no_kk').value;
            const id_kelurahan = document.getElementById('kelurahan').value;
            const nama_lengkap = document.getElementById('nama_lengkap').value;
            const alamat = document.getElementById('alamat').value;

            let url = isEdit ? `/admin/kk/update/${noKk}` : '/admin/kk/store';

            if (noKk.length !== 16 || !/^\d+$/.test(noKk)) {
                document.getElementById('nokkError').textContent = 'Nomor KK harus 16 digit angka';
                document.getElementById('no_kk').classList.add('error');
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
                    no_kk: noKk,
                    id_kelurahan: id_kelurahan,
                    nama_lengkap: nama_lengkap,
                    alamat: alamat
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

        document.getElementById('no_kk').addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').substring(0, 16);
            document.getElementById('nokkError').textContent = '';
            this.classList.remove('error');
        });

        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    </script>
@endsection