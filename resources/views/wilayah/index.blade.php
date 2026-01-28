@extends('layouts.app', ['title' => 'Data Wilayah - Sistem Informasi Kependudukan'])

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

        .tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .tab-btn {
            padding: 0.8rem 2rem;
            background: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #75ea66 0%, #09aa41 100%);
            color: white;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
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

        .page-btn:hover,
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
            max-width: 500px;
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

            .tabs {
                overflow-x: auto;
            }

            .tab-btn {
                padding: 0.6rem 1rem;
                font-size: 0.85rem;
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
                    <h2 class="page-title">Data Wilayah Administratif</h2>
                    <div class="breadcrumb">Dashboard / Data Wilayah</div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('kecamatan')">🏛️ Kecamatan</button>
                <button class="tab-btn" onclick="switchTab('kelurahan')">🏘️ Kelurahan</button>
            </div>

            <!-- Tab Kecamatan -->
            <div class="tab-content active" id="tab-kecamatan">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Kecamatan</h3>
                    </div>

                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kecamatan</th>
                                    <th>Jumlah Kelurahan</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="kecamatanTable">
                                @forelse ($kecamatan as $kec)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $kec->nama_kecamatan }}</td>
                                        <td>{{ $kec->kelurahan->count() }} Kelurahan</td>
                                        <td>{{ $kec->created_at }}</td>
                                        <td style="display: flex; justify-content: center;">
                                            <button class="btn btn-warning btn-sm" style="margin-right: 10px;"
                                                onclick="editKecamatan({{ $kec->id_kecamatan }}, '{{ $kec->nama_kecamatan }}')">Edit</button>
                                            <button class="btn btn-danger btn-sm"
                                                onclick="deleteKecamatan({{ $kec->id_kecamatan }})">Hapus</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align: center;">Data kosong</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination">
                        <div class="pagination-info">
                            Menampilkan {{ $kecamatan->firstItem() }}-{{ $kecamatan->lastItem() }} dari
                            {{ $kecamatan->total() }} data
                        </div>

                        <div class="pagination-buttons">

                            @if ($kecamatan->onFirstPage())
                                <button class="page-btn" disabled>‹ Prev</button>
                            @else
                                <a href="{{ $kecamatan->previousPageUrl() }}" class="page-btn">‹ Prev</a>
                            @endif

                            @php
                                $current = $kecamatan->currentPage();
                                $last = $kecamatan->lastPage();
                                $start = max(1, $current - 2);
                                $end = min($last, $current + 2);
                            @endphp

                            @if ($start > 1)
                                <a href="{{ $kecamatan->url(1) }}" class="page-btn">1</a>
                                @if ($start > 2)
                                    <span class="page-dots">…</span>
                                @endif
                            @endif

                            @for ($i = $start; $i <= $end; $i++)
                                @if ($i == $current)
                                    <button class="page-btn active">{{ $i }}</button>
                                @else
                                    <a href="{{ $kecamatan->url($i) }}" class="page-btn">{{ $i }}</a>
                                @endif
                            @endfor

                            @if ($end < $last)
                                @if ($end < $last - 1)
                                    <span class="page-dots">…</span>
                                @endif
                                <a href="{{ $kecamatan->url($last) }}" class="page-btn">{{ $last }}</a>
                            @endif

                            @if ($kecamatan->hasMorePages())
                                <a href="{{ $kecamatan->nextPageUrl() }}" class="page-btn">Next ›</a>
                            @else
                                <button class="page-btn" disabled>Next ›</button>
                            @endif

                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Kelurahan -->
            <div class="tab-content" id="tab-kelurahan">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Kelurahan</h3>
                        <button class="btn btn-primary" onclick="openModalKelurahan()">
                            <span>➕</span><span>Tambah Kelurahan</span>
                        </button>
                    </div>

                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kelurahan</th>
                                    <th>Kecamatan</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="kelurahanTable">
                                @forelse ($kelurahan as $kel)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $kel->nama_kelurahan }}</td>
                                        <td>{{ $kel->kecamatan->nama_kecamatan }}</td>
                                        <td>{{ $kel->created_at }}</td>
                                        <td style="display: flex; justify-content: center;">
                                            <button class="btn btn-warning btn-sm" style="margin-right: 10px;"
                                                onclick="editKelurahan({{ $kel->id_kelurahan }}, '{{ $kel->nama_kelurahan }}', {{ $kel->id_kecamatan }})">Edit</button>
                                            <button class="btn btn-danger btn-sm"
                                                onclick="deleteKelurahan({{ $kel->id_kelurahan }})">Hapus</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align: center;">Data kosong</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination">
                        <div class="pagination-info">
                            Menampilkan {{ $kelurahan->firstItem() }}-{{ $kelurahan->lastItem() }} dari
                            {{ $kelurahan->total() }} data
                        </div>

                        <div class="pagination-buttons">

                            @if ($kelurahan->onFirstPage())
                                <button class="page-btn" disabled>‹ Prev</button>
                            @else
                                <a href="{{ $kelurahan->previousPageUrl() }}" class="page-btn"
                                    style="text-decoration: none;">‹ Prev</a>
                            @endif

                            @php
                                $current = $kelurahan->currentPage();
                                $last = $kelurahan->lastPage();
                                $start = max(1, $current - 2);
                                $end = min($last, $current + 2);
                            @endphp

                            @if ($start > 1)
                                <a href="{{ $kelurahan->url(1) }}" class="page-btn">1</a>
                                @if ($start > 2)
                                    <span class="page-dots">…</span>
                                @endif
                            @endif

                            @for ($i = $start; $i <= $end; $i++)
                                @if ($i == $current)
                                    <button class="page-btn active">{{ $i }}</button>
                                @else
                                    <a href="{{ $kelurahan->url($i) }}" class="page-btn">{{ $i }}</a>
                                @endif
                            @endfor

                            @if ($end < $last)
                                @if ($end < $last - 1)
                                    <span class="page-dots">…</span>
                                @endif
                                <a href="{{ $kelurahan->url($last) }}" class="page-btn">{{ $last }}</a>
                            @endif

                            @if ($kelurahan->hasMorePages())
                                <a href="{{ $kelurahan->nextPageUrl() }}" class="page-btn"
                                    style="text-decoration: none;">Next ›</a>
                            @else
                                <button class="page-btn" disabled>Next ›</button>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Kecamatan -->
    <div class="modal" id="modalKecamatan">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitleKecamatan">Tambah Kecamatan</h3>
                <span class="close-modal" onclick="closeModal('kecamatan')">✕</span>
            </div>
            <form id="kecamatanForm">
                @csrf
                <input type="hidden" id="id_kecamatan">

                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Kecamatan <span class="required" style="color: red;">*</span></label>
                        <input type="text" class="form-control" id="nama_kecamatan" placeholder="Contoh: Menteng"
                            required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('kecamatan')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Kelurahan -->
    <div class="modal" id="modalKelurahan">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitleKelurahan">Tambah Kelurahan</h3>
                <span class="close-modal" onclick="closeModal('kelurahan')">✕</span>
            </div>
            <form id="kelurahanForm">
                @csrf
                <input type="hidden" id="id_kelurahan">

                <div class="modal-body">
                    <div class="form-group">
                        <label>Kecamatan <span class="required" style="color: red;">*</span></label>
                        <select class="form-control" id="kelurahan_id_kecamatan" required>
                            <option value="" disabled selected>Pilih Kecamatan</option>
                            @foreach ($kecamatan as $kec)
                                <option value="{{ $kec->id_kecamatan }}">{{ $kec->nama_kecamatan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Kelurahan <span class="required" style="color: red;">*</span></label>
                        <input type="text" class="form-control" id="nama_kelurahan" placeholder="Contoh: Pegangsaan"
                            required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('kelurahan')">Batal</button>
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

        // Tab Switching
        function switchTab(tabName) {
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            event.target.classList.add('active');
            document.getElementById('tab-' + tabName).classList.add('active');
        }

        // Modal Functions
        function openModalKecamatan() {
            document.getElementById('modalKecamatan').classList.add('active');
            document.getElementById('modalTitleKecamatan').textContent = 'Tambah Kecamatan';
            document.getElementById('kecamatanForm').reset();
        }

        function openModalKelurahan() {
            document.getElementById('modalKelurahan').classList.add('active');
            document.getElementById('modalTitleKelurahan').textContent = 'Tambah Kelurahan';
            document.getElementById('kelurahanForm').reset();
        }

        function closeModal(type) {
            document.getElementById('modal' + (type.charAt(0).toUpperCase() + type.slice(1))).classList.remove('active');
        }

        function editKecamatan(id, nama_kecamatan) {
            document.getElementById('modalKecamatan').classList.add('active');
            document.getElementById('modalTitleKecamatan').textContent = 'Edit Kecamatan';

            document.getElementById('id_kecamatan').value = id;
            document.getElementById('nama_kecamatan').value = nama_kecamatan;
        }

        function deleteKecamatan(id) {
            if (!confirm("Yakin ingin menghapus?")) return;

            fetch(`/admin/wilayah/kecamatan/delete/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
                .then(res => res.json())
                .then(data => {
                    alert(data.success);
                    location.reload();
                });
        }

        function editKelurahan(id, nama_kelurahan, id_kecamatan) {
            document.getElementById('modalKelurahan').classList.add('active');
            document.getElementById('modalTitleKelurahan').textContent = 'Edit Kelurahan';

            document.getElementById('id_kelurahan').value = id;
            document.getElementById('nama_kelurahan').value = nama_kelurahan;
            document.getElementById('kelurahan_id_kecamatan').value = id_kecamatan;
        }

        function deleteKelurahan(id) {
            if (!confirm("Yakin ingin menghapus?")) return;

            fetch(`/admin/wilayah/kelurahan/delete/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                }
            })
                .then(res => res.json())
                .then(data => {
                    alert(data.success);
                    location.reload();
                });
        }

        // Form Submit
        document.getElementById('kecamatanForm').addEventListener('submit', function (e) {
            e.preventDefault();

            let id_kecamatan = document.getElementById('id_kecamatan').value;
            let nama = document.getElementById('nama_kecamatan').value;
            let url = id_kecamatan ? `/admin/wilayah/kecamatan/update/${id_kecamatan}` : '';

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    _method: id_kecamatan ? 'PUT' : 'POST',
                    id_kecamatan: id_kecamatan,
                    nama_kecamatan: nama
                })
            })
                .then(res => res.json())
                .then(data => {
                    alert(data.success);
                    location.reload(); // reload untuk update tampilan
                });

            closeModal('kecamatan');
        });

        document.getElementById('kelurahanForm').addEventListener('submit', function (e) {
            e.preventDefault();

            let id_kelurahan = document.getElementById('id_kelurahan').value;
            let id_kecamatan = document.getElementById('kelurahan_id_kecamatan').value;
            let nama = document.getElementById('nama_kelurahan').value;
            let url = id_kelurahan ? `/admin/wilayah/kelurahan/update/${id_kelurahan}` : `/admin/wilayah/kelurahan/store`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({
                    _method: id_kelurahan ? 'PUT' : 'POST',
                    id_kelurahan: id_kelurahan,
                    id_kecamatan: id_kecamatan,
                    nama_kelurahan: nama
                })
            })
                .then(res => res.json())
                .then(data => {
                    alert(data.success);
                    location.reload(); // reload untuk update tampilan
                });

            closeModal('kelurahan');
        });

        // Search Functions
        document.getElementById('searchKecamatan').addEventListener('keyup', function () {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#kecamatanTable tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });

        document.getElementById('searchKelurahan').addEventListener('keyup', function () {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('#kelurahanTable tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            if (window.location.search.includes('kelurahan_page')) {
                switchTab('kelurahan');
            }
        });
    </script>
@endsection