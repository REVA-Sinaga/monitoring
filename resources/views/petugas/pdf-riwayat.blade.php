<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan - {{ $petugas->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            color: #243746;
            padding: 25px;
            background: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== HEADER ===== */
        .header {
            border-bottom: 3px solid #1A3B5C;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .header h1 {
            font-size: 18px;
            color: #1A3B5C;
            font-weight: 700;
        }
        .header .subtitle {
            color: #7F8C8D;
            font-size: 11px;
            margin-top: 3px;
        }

        /* ===== INFO BOX ===== */
        .info-box {
            background: #f8fafc;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 18px;
        }
        .info-box .row {
            display: flex;
            align-items: center;
            padding: 3px 0;
        }
        .info-box .label {
            color: #1A3B5C;
            font-size: 10px;
            font-weight: 700;
            width: 110px;
            flex-shrink: 0;
            text-align: left;
        }
        .info-box .label::after {
            content: ':';
            margin-left: 0;
        }
        .info-box .value {
            color: #243746;
            font-size: 10px;
            padding-left: 8px;
        }

        /* ===== TABLE ===== */
        .table-wrapper {
            flex: 1;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        table thead {
            background: #1A3B5C;
            color: #fff;
        }
        table thead th {
            padding: 8px 12px;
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
            padding: 8px 12px;
            border-bottom: 1px solid #e9ecef;
            font-size: 10px;
            vertical-align: middle;
        }
        table tbody tr:last-child td {
            border-bottom: none;
        }
        table tbody tr:hover {
            background: #f8fafc;
        }

        /* ===== BADGE ===== */
        .badge {
            background: #e9ecef;
            padding: 2px 10px;
            border-radius: 10px;
            font-size: 9px;
            color: #555;
            display: inline-block;
        }
        .badge-pemantauan {
            background: #cff4fc;
            color: #055160;
        }
        .badge-survey {
            background: #d1e7dd;
            color: #0f6848;
        }
        .badge-pemeliharaan {
            background: #fff3cd;
            color: #856404;
        }

        /* ===== PHOTO ===== */
        .photo-thumb {
            width: 35px;
            height: 35px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #e9ecef;
            display: block;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 40px 0;
            color: #7F8C8D;
        }

        /* ===== FOOTER ===== */
        .footer {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid #e9ecef;
            text-align: center;
            color: #7F8C8D;
            font-size: 9px;
            position: fixed;
            bottom: 20px;
            left: 25px;
            right: 25px;
        }

        /* ===== TEXT UTILITY ===== */
        .text-muted {
            color: #7F8C8D;
        }
        .text-center {
            text-align: center;
        }

        @page {
            margin: 20px;
        }
    </style>
</head>
<body>

    <!-- ===== HEADER ===== -->
    <div class="header">
        <h1>Riwayat Laporan</h1>
        <div class="subtitle">Sistem Monitoring Kegiatan Lapangan BBWS Sumatera II</div>
    </div>

    <!-- ===== INFO BOX ===== -->
    <div class="info-box">
        <div class="row">
            <span class="label">Petugas</span>
            <span class="value">{{ $petugas->name }}</span>
        </div>
        <div class="row">
            <span class="label">Email</span>
            <span class="value">{{ $petugas->email }}</span>
        </div>
        <div class="row">
            <span class="label">Total Laporan</span>
            <span class="value">{{ $laporans->count() }}</span>
        </div>
        <div class="row">
            <span class="label">Tanggal Cetak</span>
            <span class="value">{{ now()->translatedFormat('d F Y H:i') }}</span>
        </div>
    </div>

    <!-- ===== TABLE ===== -->
    <div class="table-wrapper">
        @if($laporans->isEmpty())
            <div class="empty-state">
                <div style="font-size: 30px; opacity: 0.3; display: block; margin-bottom: 8px;">📄</div>
                <p>Belum ada laporan yang dibuat.</p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th style="width: 20%;">Kegiatan</th>
                        <th style="width: 10%;">Jenis</th>
                        <th style="width: 8%;">Foto</th>
                        <th style="width: 40%;">Deskripsi</th>
                        <th style="width: 22%;">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laporans as $laporan)
                        <tr>
                            <!-- KEGIATAN -->
                            <td>
                                <div style="font-weight: 600; color: #1A3B5C; font-size: 10px;">
                                    {{ $laporan->kegiatan->nama_kegiatan }}
                                </div>
                                <div style="font-size: 8px; color: #7F8C8D; margin-top: 1px;">
                                    {{ $laporan->kegiatan->lokasi }}
                                </div>
                            </td>
                            <!-- JENIS -->
                            <td>
                                @php
                                    $jenis = $laporan->kegiatan->jenis_kegiatan;
                                    $badgeClass = match($jenis) {
                                        'pemantauan' => 'badge-pemantauan',
                                        'survey' => 'badge-survey',
                                        'pemeliharaan' => 'badge-pemeliharaan',
                                        default => ''
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $jenis }}</span>
                            </td>
                            <!-- FOTO -->
                            <td>
                                @if($laporan->foto_path)
                                    <img src="{{ public_path('storage/' . $laporan->foto_path) }}"
                                         alt="Foto"
                                         class="photo-thumb">
                                @else
                                    <span class="text-muted" style="font-size: 8px;">-</span>
                                @endif
                            </td>
                            <!-- DESKRIPSI -->
                            <td>
                                <span style="font-size: 9px; line-height: 1.5;">
                                    {{ Str::limit($laporan->deskripsi_progress, 120) }}
                                </span>
                            </td>
                            <!-- TANGGAL -->
                            <td>
                                <div style="font-size: 10px;">
                                    {{ $laporan->tanggal_laporan->translatedFormat('d M Y') }}
                                </div>
                                <div style="font-size: 8px; color: #7F8C8D; margin-top: 1px;">
                                    {{ $laporan->created_at->translatedFormat('H:i') }}
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <!-- ===== FOOTER ===== -->
    <div class="footer">
        Dicetak pada {{ now()->translatedFormat('d F Y H:i:s') }} &bull;
        Sistem Monitoring Kegiatan Lapangan BBWS Sumatera II
    </div>

</body>
</html>