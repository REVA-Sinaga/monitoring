<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222
        }

        .kop {
            text-align: center;
            border-bottom: 3px solid #1A3B5C;
            padding-bottom: 10px;
            margin-bottom: 18px
        }

        .kop h2,
        .kop p {
            margin: 2px
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        th,
        td {
            border: 1px solid #777;
            padding: 6px;
            text-align: left
        }

        th {
            background: #1A3B5C;
            color: #fff
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px
        }
    </style>
</head>

<body>
    <div class="kop">
        <h2>BALAI BESAR WILAYAH SUNGAI SUMATERA II</h2>
        <p>Divisi Sungai dan Pantai 1</p>
    </div>
    @yield('content')
    <div class="footer">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}
    </div>
</body>

</html>

