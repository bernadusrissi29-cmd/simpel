<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Data Perusahaan - Dinas Perindustrian dan Perdagangan Kota Kupang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 14px;
            font-weight: normal;
        }

        .header p {
            margin: 5px 0;
            font-size: 12px;
        }

        .info {
            margin-bottom: 20px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }

        thead {
            display: table-header-group;
        }

        tfoot {
            display: table-footer-group;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .footer {
            position: fixed;
            bottom: 20px;
            right: 20px;
            font-size: 8px;
            color: #666;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>DATA KBLI</h1>
        <h2>DINAS PERINDUSTRIAN DAN PERDAGANGAN</h2>
        <p>KOTA KUPANG</p>
    </div>

    <div class="info">
        <p><strong>Total Data:</strong> {{ count($data) }} KBLI</p>
    </div>

    @if(count($data) > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 20%;">Nama Perusahaan</th>
                    <th style="width: 20%;">Judul KBLI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $item)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $item->nama_perusahaan }}</td>
                        <td>{{ $item->judul_kbli }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <p>Tidak ada data yang ditemukan</p>
        </div>
    @endif

    <div class="footer">
        Dicetak pada: {{ date('d F Y H:i:s') }}
    </div>
</body>

</html>