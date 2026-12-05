<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $jenisLabel }}</title>
</head>
<body>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th colspan="12" style="font-size: 15px; font-weight: bold; text-align: center; background-color: #114455; color: #ffffff;">
                    ARAFAIRE EMPLOYMENT AGENCY — {{ $jenisLabel }}
                </th>
            </tr>
            <tr>
                <th colspan="12" style="text-align: left; background-color: #f4f7f8;">
                    Periode: {{ $periodeLabel }} | Total Data: {{ $data->count() }} Pekerja | Sudah Diterima: {{ $data->where('status', 'diterima')->count() }} Pekerja
                </th>
            </tr>
            <tr style="background-color: #dbe7e8; font-weight: bold;">
                <th>No</th>
                <th>Kode Pekerja</th>
                <th>Nama Pekerja</th>
                <th>Kategori Job</th>
                <th>Jenis Kelamin</th>
                <th>Umur</th>
                <th>Tempat, Tgl Lahir</th>
                <th>Pendidikan</th>
                <th>No. Telp / Alamat</th>
                <th>Tanggal Masuk</th>
                <th>Status</th>
                <th>Tgl Diterima / Nama Majikan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->kode_pekerja }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->lowongan->posisi ?? '-' }}</td>
                    <td>{{ $row->jenis_kelamin }}</td>
                    <td>{{ $row->umur_hitung }} Thn</td>
                    <td>{{ $row->tempat_lahir }}, {{ $row->tanggal_lahir ? \Carbon\Carbon::parse($row->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $row->pendidikan_terakhir ?: '-' }}</td>
                    <td>{{ $row->phone ?: '-' }} / {{ $row->alamat }}</td>
                    <td>{{ $row->tanggal_masuk ? \Carbon\Carbon::parse($row->tanggal_masuk)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $row->status_label }}</td>
                    <td>
                        {{ $row->tanggal_diterima ? \Carbon\Carbon::parse($row->tanggal_diterima)->format('d/m/Y') : '-' }}
                        @if($row->nama_majikan)
                            ({{ $row->nama_majikan }})
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" style="text-align: center;">Tidak ada data pekerja pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

