<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Ranking Siswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 100%;
            padding: 30px;
            background: white;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            color: #1e3a8a;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 12px;
            color: #666;
            margin: 3px 0;
        }

        .stats-section {
            margin-bottom: 25px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .stat-box {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            background: #f9fafb;
        }

        .stat-box .label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-box .value {
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table thead {
            background-color: #1e3a8a;
            color: white;
        }

        table th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            border: 1px solid #ddd;
        }

        table td {
            padding: 12px;
            border: 1px solid #ddd;
            font-size: 11px;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        table tbody tr:hover {
            background-color: #f0f4ff;
        }

        .rank-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: bold;
            text-align: center;
            font-size: 10px;
            color: white;
        }

        .rank-1 {
            background-color: #fbbf24;
        }

        .rank-2 {
            background-color: #d1d5db;
        }

        .rank-3 {
            background-color: #f97316;
        }

        .rank-other {
            background-color: #9ca3af;
        }

        .vi-badge {
            display: inline-block;
            padding: 6px 10px;
            background-color: #e0e7ff;
            color: #4f46e5;
            border-radius: 6px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #999;
        }

        .footer p {
            margin: 3px 0;
        }

        .print-date {
            text-align: right;
            font-size: 10px;
            color: #999;
            margin-bottom: 15px;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h1>LAPORAN RANKING SISWA</h1>
            <p>Sistem Penunjang Keputusan - SMKN 2 Cikarang Barat</p>
            <p>Metode: Simple Additive Weighting (SAW)</p>
        </div>

        <div class="print-date">
            Tanggal Cetak: {{ now()->format('d F Y H:i:s') }}
        </div>

        {{-- Statistics --}}
        <div class="stats-section">
            <div class="stat-box">
                <div class="label">Total Siswa</div>
                <div class="value">{{ count($results) }}</div>
            </div>
            <div class="stat-box">
                <div class="label">Nilai Tertinggi</div>
                <div class="value">
                    {{ $results ? number_format(max(array_column($results, 'vi')), 3, '.', '') : '0' }}
                </div>
            </div>
            <div class="stat-box">
                <div class="label">Nilai Terendah</div>
                <div class="value">
                    {{ $results ? number_format(min(array_column($results, 'vi')), 3, '.', '') : '0' }}
                </div>
            </div>
            <div class="stat-box">
                <div class="label">Rata-rata</div>
                <div class="value">
                    {{ $results ? number_format(array_sum(array_column($results, 'vi')) / count($results), 3, '.', '') : '0' }}
                </div>
            </div>
        </div>

        {{-- Table --}}
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 8%;">Kode</th>
                    <th style="width: 35%;">Nama Siswa</th>
                    <th style="width: 25%;">Nilai Preferensi (Vi)</th>
                    <th style="width: 27%;">Peringkat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($results as $index => $res)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $res['kode'] }}</td>
                        <td>{{ $res['nama'] }}</td>
                        <td style="text-align: center;">
                            <span class="vi-badge">{{ number_format($res['vi'], 3, ',', '.') }}</span>
                        </td>
                        <td style="text-align: center;">
                            @if($res['rank'] === 1)
                                <span class="rank-badge rank-1">#1 Peringkat 1</span>
                            @elseif($res['rank'] === 2)
                                <span class="rank-badge rank-2">#2 Peringkat 2</span>
                            @elseif($res['rank'] === 3)
                                <span class="rank-badge rank-3">#3 Peringkat 3</span>
                            @else
                                <span class="rank-badge rank-other">Peringkat {{ $res['rank'] }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999;">
                            Tidak ada data untuk ditampilkan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Footer --}}
        <div class="footer">
            <p>&copy; {{ date('Y') }} SMKN 2 Cikarang Barat. All rights reserved.</p>
            <p>Dibuat dengan penuh dedikasi oleh Mahasiswa UBSI</p>
        </div>
    </div>
</body>
</html>
