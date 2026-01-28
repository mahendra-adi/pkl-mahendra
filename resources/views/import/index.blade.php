@extends('layouts.app', ['title' => 'Import Data Penduduk - Sistem Informasi Kependudukan'])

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
            max-width: 1000px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .breadcrumb {
            color: #666;
            font-size: 0.9rem;
        }

        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }

        .btn-success {
            background: #2ed573;
            color: white;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .card-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #eee;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-body {
            padding: 2rem;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .alert-info {
            background: #e3f2fd;
            color: #1976d2;
            border-left: 4px solid #1976d2;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }

        .alert-error {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }

        .upload-area {
            border: 3px dashed #ddd;
            border-radius: 12px;
            padding: 4rem 2rem;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            background: #fafafa;
        }

        .upload-area:hover {
            border-color: #667eea;
            background: #f0f4ff;
        }

        .upload-area.dragover {
            border-color: #667eea;
            background: #e8f0ff;
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 5rem;
            color: #667eea;
            margin-bottom: 1rem;
        }

        .upload-text {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .upload-hint {
            color: #999;
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .upload-format {
            display: inline-block;
            padding: 0.4rem 1rem;
            background: #667eea;
            color: white;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .file-input {
            display: none;
        }

        .file-preview {
            display: none;
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 10px;
            align-items: center;
            justify-content: space-between;
            border: 2px solid #e0e0e0;
        }

        .file-preview.show {
            display: flex;
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .file-icon {
            font-size: 2.5rem;
        }

        .file-details {
            text-align: left;
        }

        .file-name {
            font-weight: 600;
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 0.3rem;
        }

        .file-size {
            font-size: 0.9rem;
            color: #666;
        }

        .remove-file {
            color: #e74c3c;
            cursor: pointer;
            font-size: 2rem;
            transition: transform 0.2s;
        }

        .remove-file:hover {
            transform: scale(1.2);
        }

        .progress-container {
            display: none;
            margin-top: 1.5rem;
        }

        .progress-container.show {
            display: block;
        }

        .progress-bar {
            width: 100%;
            height: 40px;
            background: #e0e0e0;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: width 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1rem;
        }

        .result-container {
            display: none;
        }

        .result-container.show {
            display: block;
        }

        .result-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
            border: 2px solid #f0f0f0;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .stat-number.success {
            color: #2ed573;
        }

        .stat-number.error {
            color: #e74c3c;
        }

        .stat-number.total {
            color: #667eea;
        }

        .stat-label {
            color: #666;
            font-size: 1rem;
            font-weight: 500;
        }

        .error-list {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            max-height: 400px;
            overflow-y: auto;
        }

        .error-item {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #eee;
        }

        .error-item:last-child {
            border-bottom: none;
        }

        .error-row {
            font-weight: 600;
            color: #e74c3c;
            margin-bottom: 0.3rem;
        }

        .error-message {
            color: #666;
            font-size: 0.95rem;
        }

        .format-info {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-top: 1.5rem;
        }

        .format-info h4 {
            color: #333;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
        }

        .format-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        .format-table th {
            background: #667eea;
            color: white;
            padding: 0.8rem;
            text-align: left;
            font-size: 0.9rem;
        }

        .format-table td {
            padding: 0.8rem;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
        }

        .format-table tr:last-child td {
            border-bottom: none;
        }

        .code {
            background: #2d3748;
            color: #fff;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
        }

        .action-buttons {
            margin-top: 1.5rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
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

            .content-area {
                padding: 1rem;
            }

            .upload-area {
                padding: 3rem 1.5rem;
            }

            .upload-icon {
                font-size: 4rem;
            }

            .upload-text {
                font-size: 1.1rem;
            }

            .result-stats {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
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
                <h2 class="page-title">Import Data Penduduk</h2>
                <div class="breadcrumb">
                    <a href="{{ route('dashboard') }}">Dashboard</a> /
                    Import Data
                </div>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success">
                    <span style="font-size: 1.5rem;">✓</span>
                    <div>
                        <strong>Berhasil!</strong><br>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    <span style="font-size: 1.5rem;">✕</span>
                    <div>
                        <strong>Gagal!</strong><br>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Upload Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <span>📤</span> Upload File CSV
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <span style="font-size: 1.5rem;">ℹ️</span>
                        <div>
                            <strong>Petunjuk:</strong><br>
                            Upload file CSV yang berisi data kependudukan. Pastikan format file sesuai dengan ketentuan
                            di bawah ini.
                        </div>
                    </div>

                    <form id="importForm" enctype="multipart/form-data">
                        @csrf
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-icon">📄</div>
                            <div class="upload-text">Klik atau Drag & Drop File CSV</div>
                            <div class="upload-hint">File maksimal 5MB</div>
                            <div class="upload-format">Format: CSV (.csv)</div>
                            <input type="file" class="file-input" id="fileInput" name="file" accept=".csv" required>
                        </div>

                        <div class="file-preview" id="filePreview">
                            <div class="file-info">
                                <span class="file-icon">📄</span>
                                <div class="file-details">
                                    <div class="file-name" id="fileName">-</div>
                                    <div class="file-size" id="fileSize">-</div>
                                </div>
                            </div>
                            <span class="remove-file" id="removeFile" title="Hapus file">🗑️</span>
                        </div>

                        <div class="progress-container" id="progressContainer">
                            <div class="progress-bar">
                                <div class="progress-fill" id="progressFill" style="width: 0%;">0%</div>
                            </div>
                        </div>

                        <div class="action-buttons">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <span>⬆️</span> Upload & Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Result Container -->
            <div class="result-container" id="resultContainer">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <span>📊</span> Hasil Import
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="result-stats">
                            <div class="stat-card">
                                <div class="stat-number total" id="totalData">0</div>
                                <div class="stat-label">Total Data</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number success" id="successData">0</div>
                                <div class="stat-label">Berhasil</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number error" id="errorData">0</div>
                                <div class="stat-label">Gagal</div>
                            </div>
                        </div>

                        <div id="errorListContainer" style="display: none;">
                            <h4
                                style="margin-bottom: 1rem; color: #e74c3c; display: flex; align-items: center; gap: 0.5rem;">
                                <span>⚠️</span> Data yang Gagal Diimport
                            </h4>
                            <div class="error-list" id="errorList"></div>
                        </div>

                        <div class="action-buttons">
                            <a href="{{ route('penduduk.index') }}" class="btn btn-success">
                                <span>✓</span> Lihat Data Penduduk
                            </a>
                            <button onclick="location.reload()" class="btn btn-primary">
                                <span>🔄</span> Import Lagi
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Format Info Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <span>📋</span> Format File CSV
                    </h3>
                </div>
                <div class="card-body">
                    <div class="format-info">
                        <h4>
                            <span>📄</span> Kolom yang Harus Ada (Header):
                        </h4>
                        <table class="format-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kolom</th>
                                    <th>Keterangan</th>
                                    <th>Contoh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td><span class="code">NAMA_KEC</span></td>
                                    <td>Nama Kecamatan</td>
                                    <td>Menteng</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td><span class="code">NAMA_KEL</span></td>
                                    <td>Nama Kelurahan</td>
                                    <td>Pegangsaan</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td><span class="code">NO_KK</span></td>
                                    <td>Nomor Kartu Keluarga (16 digit)</td>
                                    <td>3171012201230001</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td><span class="code">NAMA_KEP_KEL</span></td>
                                    <td>Nama Kepala Keluarga</td>
                                    <td>Ahmad Suryadi</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td><span class="code">ALAMAT</span></td>
                                    <td>Alamat Lengkap</td>
                                    <td>Jl. Cikini Raya No. 15</td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td><span class="code">NAMA_LENGKAP_ANGGOTA_KELUARGA</span></td>
                                    <td>Nama Lengkap</td>
                                    <td>Ahmad Suryadi</td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td><span class="code">NIK</span></td>
                                    <td>NIK (16 digit)</td>
                                    <td>3171011234567890</td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td><span class="code">TMPT_LHR</span></td>
                                    <td>Tempat Lahir</td>
                                    <td>Jakarta</td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td><span class="code">TGL_LHR</span></td>
                                    <td>Tanggal Lahir (DD-MM-YYYY)</td>
                                    <td>15-06-1970</td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td><span class="code">JENIS_KELAMIN</span></td>
                                    <td>L = Laki-laki, P = Perempuan</td>
                                    <td>L</td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td><span class="code">STATUS_HUBUNGAN_DLM_KELUARGA</span></td>
                                    <td>Status dalam Keluarga</td>
                                    <td>Kepala Keluarga</td>
                                </tr>
                                <tr>
                                    <td>12</td>
                                    <td><span class="code">AGAMA</span></td>
                                    <td>Agama</td>
                                    <td>Islam</td>
                                </tr>
                                <tr>
                                    <td>13</td>
                                    <td><span class="code">ORANG_TUA_IBU</span></td>
                                    <td>Nama Ibu (opsional)</td>
                                    <td>Siti Aminah</td>
                                </tr>
                                <tr>
                                    <td>14</td>
                                    <td><span class="code">ORANG_TUA_AYAH</span></td>
                                    <td>Nama Ayah (opsional)</td>
                                    <td>Ahmad Suryadi</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info" style="margin-top: 1.5rem;">
                        <span style="font-size: 1.5rem;">💡</span>
                        <div>
                            <strong>Tips:</strong><br>
                            • Pastikan header CSV sesuai dengan nama kolom di atas<br>
                            • Data dalam satu KK sebaiknya diimport bersamaan<br>
                            • Urutan data: Kepala Keluarga → Istri → Anak-anak<br>
                            • Format tanggal harus DD-MM-YYYY (contoh: 15-06-1990)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const menuToggle = document.getElementById('menuToggle');
        const overlay = document.getElementById('overlay');
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const filePreview = document.getElementById('filePreview');
        const removeFile = document.getElementById('removeFile');
        const importForm = document.getElementById('importForm');
        const progressContainer = document.getElementById('progressContainer');
        const progressFill = document.getElementById('progressFill');
        const resultContainer = document.getElementById('resultContainer');
        const submitBtn = document.getElementById('submitBtn');

        // Toggle Sidebar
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

        // Upload Area Click
        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        // Drag & Drop
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const file = files[0];
                if (file.name.endsWith('.csv')) {
                    fileInput.files = files;
                    displayFilePreview(file);
                } else {
                    alert('Hanya file CSV yang diperbolehkan!');
                }
            }
        });

        // File Input Change
        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                displayFilePreview(e.target.files[0]);
            }
        });

        // Display File Preview
        function displayFilePreview(file) {
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');

            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);

            filePreview.classList.add('show');
        }

        // Format File Size
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }

        // Remove File
        removeFile.addEventListener('click', (e) => {
            e.stopPropagation();
            fileInput.value = '';
            filePreview.classList.remove('show');
        });

        // Form Submit
        importForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(importForm);

            // Validasi file
            if (!fileInput.files || fileInput.files.length === 0) {
                alert('Silakan pilih file CSV terlebih dahulu!');
                return;
            }

            const fileName = fileInput.files[0].name;
            if (!fileName.toLowerCase().endsWith('.csv')) {
                alert('File harus berformat CSV (.csv)');
                return;
            }

            if (fileInput.files[0].size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal 5MB');
                return;
            }
            // Show progress
            progressContainer.classList.add('show');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>⏳</span> Memproses...';

            // Simulate progress
            let progress = 0;
            const progressInterval = setInterval(() => {
                progress += 5;
                if (progress <= 90) {
                    progressFill.style.width = progress + '%';
                    progressFill.textContent = progress + '%';
                }
            }, 200);

            try {
                const response = await fetch('{{ route("import.process") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });

                clearInterval(progressInterval);

                if (!response.ok) {
                    const text = await response.text();
                    console.error('Response Error:', text);

                    try {
                        const errorData = JSON.parse(text);
                        throw new Error(errorData.message || 'Terjadi kesalahan pada server');
                    } catch (parseError) {
                        if (text.includes('<!DOCTYPE') || text.includes('<html')) {
                            throw new Error('Server mengembalikan halaman error. Cek console untuk detail.');
                        }
                        throw new Error('Error: ' + response.status + ' - ' + response.statusText);
                    }
                }

                const result = await response.json();

                progressFill.style.width = '100%';
                progressFill.textContent = '100%';

                setTimeout(() => {
                    progressContainer.classList.remove('show');
                    displayResult(result);
                }, 500);

            } catch (error) {
                clearInterval(progressInterval);
                console.error('Import Error:', error);

                alert('Terjadi kesalahan saat import data:\n' + error.message + '\n\nSilakan cek console browser (F12) untuk detail error.');

                submitBtn.disabled = false;
                submitBtn.innerHTML = '<span>⬆️</span> Upload & Import';
                progressContainer.classList.remove('show');
            }
        });

        // Display Result
        function displayResult(result) {
            document.getElementById('totalData').textContent = result.total;
            document.getElementById('successData').textContent = result.success;
            document.getElementById('errorData').textContent = result.failed;

            if (result.errors && result.errors.length > 0) {
                const errorListContainer = document.getElementById('errorListContainer');
                const errorList = document.getElementById('errorList');

                errorListContainer.style.display = 'block';
                errorList.innerHTML = '';

                result.errors.forEach(error => {
                    const errorItem = document.createElement('div');
                    errorItem.className = 'error-item';
                    errorItem.innerHTML = `
                                        <div class="error-row">Baris ${error.row}</div>
                                        <div class="error-message">${error.message}</div>
                                    `;
                    errorList.appendChild(errorItem);
                });
            }

            resultContainer.classList.add('show');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<span>⬆️</span> Upload & Import';

            // Reset form
            fileInput.value = '';
            filePreview.classList.remove('show');

            // Scroll to result
            resultContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    </script>
@endsection