<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Bulanan - {{ $namaBulan }} {{ $tahun }}</title>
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

        /* ===== KOP SURAT ===== */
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

        /* ===== INFO BOX - TANDA : SEJAJAR ===== */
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

        /* ===== TABLE ===== */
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

        .badge-status {
            font-weight: 600;
            font-size: 9px;
        }
        .badge-status.direncanakan { color: #6c757d; }
        .badge-status.siap_dikerjakan { color: #0DCAF0; }
        .badge-status.dalam_proses { color: #FFC107; }
        .badge-status.selesai { color: #198754; }
        .badge-status.ditolak { color: #DC3545; }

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
        <div class="judul-laporan">Laporan Bulanan Kegiatan Lapangan</div>
        <div class="periode">{{ $namaBulan }} {{ $tahun }}</div>
    </div>

    <!-- ===== INFO BOX - TANDA : SEJAJAR ===== -->
    <div class="info-box">
        <div class="row">
            <span class="label">Bulan<span class="colon">:</span></span>
            <span class="value">{{ $namaBulan }} {{ $tahun }}</span>
        </div>
        <div class="row">
            <span class="label">Total Kegiatan<span class="colon">:</span></span>
            <span class="value">{{ $kegiatans->count() }}</span>
        </div>
        <div class="row">
            <span class="label">Total Laporan<span class="colon">:</span></span>
            <span class="value">{{ $kegiatans->sum(fn($k) => $k->laporans->count()) }}</span>
        </div>
        <div class="row">
            <span class="label">Tanggal Cetak<span class="colon">:</span></span>
            <span class="value">{{ now()->translatedFormat('d F Y H:i') }}</span>
        </div>
    </div>

    <div class="table-wrapper">
        @if($kegiatans->isEmpty())
            <div style="text-align: center; padding: 30px 0; color: #7F8C8D;">
                <p>Belum ada kegiatan pada bulan {{ $namaBulan }} {{ $tahun }}.</p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th style="width: 25%;">Nama Kegiatan</th>
                        <th style="width: 12%;">Jenis</th>
                        <th style="width: 12%;">Status</th>
                        <th style="width: 10%;">Laporan</th>
                        <th style="width: 16%;">Tanggal Mulai</th>
                        <th style="width: 25%;">Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kegiatans as $kegiatan)
                        <tr>
                            <td><strong>{{ $kegiatan->nama_kegiatan }}</strong></td>
                            <td><span style="font-size: 9px; color: #555;">{{ $kegiatan->jenis_kegiatan }}</span></td>
                            <td>
                                @php
                                    $statusColors = [
                                        'direncanakan' => 'direncanakan',
                                        'siap_dikerjakan' => 'siap_dikerjakan',
                                        'dalam_proses' => 'dalam_proses',
                                        'selesai' => 'selesai',
                                        'ditolak' => 'ditolak',
                                    ];
                                    $color = $statusColors[$kegiatan->status] ?? 'direncanakan';
                                    $label = ucfirst(str_replace('_', ' ', $kegiatan->status));
                                @endphp
                                <span class="badge-status {{ $color }}">{{ $label }}</span>
                            </td>
                            <td>
                                <span style="font-size: 9px; color: #055160; font-weight: 500;">
                                    {{ $kegiatan->laporans->count() }}
                                </span>
                            </td>
                            <td>
                                <span style="font-size: 9px;">{{ $kegiatan->tanggal_mulai->translatedFormat('d M Y') }}</span>
                            </td>
                            <td>
                                <span style="font-size: 9px; color: #6c757d;">{{ $kegiatan->lokasi }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="footer">
        Dicetak pada {{ now()->translatedFormat('d F Y H:i:s') }} &bull;
        Sistem Monitoring Kegiatan Lapangan BBWS Sumatera II
    </div>

</body>
</html>