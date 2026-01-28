<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Penduduk</title>
    <style>
        @page {
            margin: 15mm;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            line-height: 1.3;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #667eea;
        }
        
        .header h2 {
            margin: 0;
            color: #667eea;
            font-size: 18pt;
        }
        
        .header p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 10pt;
        }
        
        .info {
            margin-bottom: 15px;
            font-size: 9pt;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th {
            background: #667eea;
            color: white;
            padding: 8px 5px;
            text-align: center;
            font-size: 8pt;
            font-weight: bold;
            border: 1px solid #555;
        }
        
        td {
            padding: 6px 5px;
            border: 1px solid #ddd;
            font-size: 8pt;
            vertical-align: top;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .no {
            text-align: center;
            width: 30px;
        }
        
        .nik {
            width: 110px;
        }
        
        .nama {
            width: 120px;
        }
        
        .alamat {
            width: 150px;
            font-size: 7pt;
        }
        
        .ttl {
            width: 100px;
            font-size: 7.5pt;
        }
        
        .jk {
            text-align: center;
            width: 40px;
        }
        
        .status {
            width: 90px;
            font-size: 7.5pt;
        }
        
        .footer {
            margin-top: 20px;
            font-size: 8pt;
            text-align: right;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>DATA PENDUDUK</h2>
        <p>Sistem Informasi Kependudukan</p>
    </div>
    
    <div class="info">
        <strong>Tanggal Cetak:</strong> {{ date('d F Y, H:i') }} WIB<br>
        <strong>Total Data:</strong> {{ $penduduks->count() }} Penduduk
    </div>
    
    <table>
        <thead>
            <tr>
                <th class="no">NO</th>
                <th>KECAMATAN</th>
                <th>KELURAHAN</th>
                <th class="nik">NO KK</th>
                <th class="nama">NAMA</th>
                <th class="alamat">ALAMAT</th>
                <th class="nik">NIK</th>
                <th class="ttl">TTL</th>
                <th class="jk">JK</th>
                <th class="status">STATUS</th>
                <th>AGAMA</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penduduks as $penduduk)
            <tr>
                <td class="no">{{ $loop->iteration }}</td>
                <td>{{ $penduduk->kartuKeluarga->kelurahan->kecamatan->nama_kecamatan ?? '-' }}</td>
                <td>{{ $penduduk->kartuKeluarga->kelurahan->nama_kelurahan ?? '-' }}</td>
                <td class="nik">{{ $penduduk->no_kk }}</td>
                <td class="nama">{{ $penduduk->kartuKeluarga->nama_lengkap ?? '-' }}</td>
                <td class="alamat">{{ $penduduk->kartuKeluarga->alamat ?? '-' }}</td>
                <td class="nik">{{ $penduduk->nik }}</td>
                <td class="ttl">{{ $penduduk->tempat_lahir }}, {{ $penduduk->tanggal_lahir }}</td>
                <td class="jk">{{ $penduduk->jenis_kelamin }}</td>
                <td class="status">{{ $penduduk->status_hubungan_keluarga }}</td>
                <td>{{ $penduduk->agama->nama_agama ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        Dicetak dari Sistem Informasi Kependudukan
    </div>
</body>
</html>