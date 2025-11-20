<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Export Data Kegiatan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 14px;
            font-weight: normal;
        }
        .info {
            margin-bottom: 20px;
        }
        .info p {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        .no-wrap {
            white-space: nowrap;
        }
        @media print {
            body {
                margin: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA KEGIATAN SISWA/MAHASISWA PKL</h1>
        <h2>Sistem Informasi Praktek Kerja Lapangan</h2>
    </div>

    <div class="info">
        <p><strong>Tanggal Export:</strong> {{ now()->format('d F Y, H:i:s') }}</p>
        <p><strong>Total Data:</strong> {{ $kegiatan->count() }} kegiatan</p>
        @if(request('mahasiswa_id'))
            <p><strong>Filter siswa/Mahasiswa:</strong> {{ $kegiatan->first()->mahasiswa->nama ?? 'Semua' }}</p>
        @endif
        @if(request('tanggal'))
            <p><strong>Filter Tanggal:</strong> {{ \Carbon\Carbon::parse(request('tanggal'))->format('d F Y') }}</p>
        @endif
        @if(request('bulan'))
            <p><strong>Filter Bulan:</strong> {{ \Carbon\Carbon::create()->month(request('bulan'))->format('F') }} {{ request('tahun', now()->year) }}</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Nama siswa/Mahasiswa</th>
                <th style="width: 10%;">NIS/NIM</th>
                <th style="width: 8%;">Hari</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 15%;">Jam</th>
                <th style="width: 30%;">Kegiatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kegiatan as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->mahasiswa->nama ?? '-' }}</td>
                    <td class="text-center">{{ $item->mahasiswa->nim ?? '-' }}</td>
                    <td class="text-center no-wrap">{{ $item->formatted_hari }}</td>
                    <td class="text-center no-wrap">{{ $item->formatted_tanggal }}</td>
                    <td class="text-center no-wrap">{{ $item->jam }}</td>
                    <td>{{ $item->kegiatan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data kegiatan</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>{{ now()->format('d F Y') }}</p>
        <br><br><br>
        <p>________________________</p>
        <p><strong>Administrator</strong></p>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
