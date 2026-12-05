<!DOCTYPE html>
<html>
<head>
    <title>{{ $jenisLabel }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 15px;
            color: #222;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #114455;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #114455;
        }
        .header h2 {
            margin: 4px 0 0 0;
            font-size: 13px;
            color: #b01818;
        }
        .meta {
            margin-bottom: 12px;
            background: #f4f7f8;
            padding: 8px 12px;
            border-left: 4px solid #114455;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #bbb;
            padding: 6px 8px;
            text-align: left;
            font-size: 10px;
        }
        th {
            background-color: #114455;
            color: #ffffff;
            text-align: center;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
        .badge-tersedia {
            background-color: #0d6efd;
            color: #fff;
            padding: 2px 6px;
            border-radius: 3px;
        }
        .badge-diterima {
            background-color: #198754;
            color: #fff;
            padding: 2px 6px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    @php
        $logoPath = public_path('images/logo/logo-arafaire.png');
        $logoBase64 = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : null;
    @endphp
    <div class="header">
        @if($logoBase64)
            <img src="{{ $logoBase64 }}" alt="Arafaire Employment Agency" style="height: 52px; width: auto; margin-bottom: 6px;">
        @else
            <h1>ARAFAIRE — EMPLOYMENT AGENCY</h1>
        @endif
        <h2>{{ $jenisLabel }}</h2>
    </div>

    <div class="meta">
        <strong>Periode Laporan:</strong> {{ $periodeLabel }} &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Total Data:</strong> {{ $data->count() }} Pekerja &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Sudah Diterima:</strong> {{ $data->where('status', 'diterima')->count() }} Pekerja &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Kode</th>
                <th>Nama Pekerja</th>
                <th>Kategori Job</th>
                <th>Umur / L/P</th>
                <th>Tempat, Tgl Lahir</th>
                <th>Pendidikan</th>
                <th>No. Telp / Alamat</th>
                <th>Tanggal Masuk</th>
                <th>Status</th>
                <th>Tanggal Diterima</th>
                <th>Nama Majikan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $row)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center"><strong>{{ $row->kode_pekerja }}</strong></td>
                    <td><strong>{{ $row->nama }}</strong></td>
                    <td>{{ $row->lowongan->posisi ?? '-' }}</td>
                    <td class="text-center">{{ $row->umur_hitung }} Thn ({{ $row->jenis_kelamin === 'Laki-Laki' ? 'L' : 'P' }})</td>
                    <td>{{ $row->tempat_lahir }}, {{ $row->tanggal_lahir ? \Carbon\Carbon::parse($row->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $row->pendidikan_terakhir ?: '-' }}</td>
                    <td>{{ $row->phone ?: '-' }}<br><small>{{ $row->alamat }}</small></td>
                    <td class="text-center">{{ $row->tanggal_masuk ? \Carbon\Carbon::parse($row->tanggal_masuk)->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $row->status_label }}</td>
                    <td class="text-center">{{ $row->tanggal_diterima ? \Carbon\Carbon::parse($row->tanggal_diterima)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $row->nama_majikan ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="text-center">Tidak ada data pekerja pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

