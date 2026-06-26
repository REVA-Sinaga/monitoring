<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Tahunan - {{ $tahun }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            color: #243746;
            padding: 25px;
            background: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #1A3B5C;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .kop-surat .instansi {
            font-size: 14px;
            font-weight: 700;
            color: #1A3B5C;
            letter-spacing: 0.05rem;
            text-transform: uppercase;
        }
        .kop-surat .divisi {
            font-size: 11px;
            color: #555;
            margin-top: 2px;
        }
        .kop-surat .judul-laporan {
            font-size: 13px;
            font-weight: 700;
            color: #1A3B5C;
            margin-top: 6px;
            text-transform: uppercase;
            letter-spacing: 0.04rem;
        }
        .kop-surat .periode {
            font-size: 11px;
            color: #555;
            margin-top: 2px;
        }

        .info-box {
            background: #f8fafc;
            padding: 10px 16px;
            border-radius: 4px;
            margin-bottom: 16px;
        }
        .info-box .row {
            display: flex;
            align-items: center;
            padding: 3px 0;
        }
        .info-box .label {
            color: #1A3B5C;
            font-size: 10px;
            font-weight: 600;
            width: 120px;
            flex-shrink: 0;
            text-align: left;
            padding-right: 6px;
        }
        .info-box .label .colon {
            color: #1A3B5C;
            margin-left: 4px;
        }
        .info-box .value {
            color: #243746;
            font-size: 10px;
            padding-left: 4px;
        }

        .table-wrapper {
            flex: 1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table thead th {
            background: #1A3B5C;
            color: #fff;
            padding: 7px 10px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 600;
        }
        table thead th:first-child {
            border-radius: 4px 0 0 0;
        }
        table thead th:last-child {
            border-radius: 0 4px 0 0;
        }
        table tbody td {
            padding: 6px 10px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 10px;
            vertical-align: middle;
        }
        table tbody tr:last-child td {
            border-bottom: none;
        }

        .footer {
            margin-top: auto;
            padding-top: 10px;
            border-top: 1px solid #e0e0e0;
            text-align: center;
            color: #7F8C8D;
            font-size: 8px;
            position: fixed;
            bottom: 20px;
            left: 25px;
            right: 25px;
        }

        .text-muted { color: #7F8C8D; }

        @page {
            margin: 20px;
        }
    </style>
</head>
<body>

    <div class="kop-surat">
        <div class="instansi">Balai Besar Wilayah Sungai Sumatera II</div>
        <div class="divisi">Divisi Sungai dan Pantai 1</div>
        <div class="judul-laporan">Laporan Tahunan Kegiatan Lapangan</div>
        <div class="periode">Tahun {{ $tahun }}</div>
    </div>

    <div class="info-box">
        <div class="row">
            <span class="label">Tahun<span class="colon">:</span></span>
            <span class="value">{{ $tahun }}</span>
        </div>
        <div class="row">
            <span class="label">Total Kegiatan<span class="colon">:</span></span>
            <span class="value">{{ array_sum(array_column($rekapBulanan, 'total_kegiatan')) }}</span>
        </div>
        <div class="row">
            <span class="label">Total Laporan<span class="colon">:</span></span>
            <span class="value">{{ array_sum(array_column($rekapBulanan, 'total_laporan')) }}</span>
        </div>
        <div class="row">
            <span class="label">Tanggal Cetak<span class="colon">:</span></span>
            <span class="value">{{ now()->translatedFormat('d F Y H:i') }}</span>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width: 20%;">Bulan</th>
                    <th style="width: 25%;">Total Kegiatan</th>
                    <th style="width: 25%;">Kegiatan Selesai</th>
                    <th style="width: 30%;">Total Laporan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekapBulanan as $item)
                    <tr>
                        <td><strong>{{ $item['bulan'] }}</strong></td>
                        <td><span style="font-size: 9px; color: #555;">{{ $item['total_kegiatan'] }}</span></td>
                        <td><span style="font-size: 9px; color: #0f6848;">{{ $item['kegiatan_selesai'] }}</span></td>
                        <td><span style="font-size: 9px; color: #055160;">{{ $item['total_laporan'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        Dicetak pada {{ now()->translatedFormat('d F Y H:i:s') }} &bull;
        Sistem Monitoring Kegiatan Lapangan BBWS Sumatera II
    </div>

</body>
</html>