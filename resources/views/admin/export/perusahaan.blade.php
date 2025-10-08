<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Data Pelaku Usaha - Dinas Perindustrian dan Perdagangan Kota Kupang</title>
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
            bottom: 2;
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
    <div class="kop-surat-container">
        <div class="kop-surat">
            <table style="
                        width: 90%;
                        border-collapse: collapse;
                        margin: 0 auto;
                    ">
                <tr>
                    <td style="width: 20%; text-align: right">
                        <img src="{{ public_path('logo.png') }}" alt="Logo" style="width: 175px" />
                    </td>
                    <td style="text-align: center">
                        <h2 style="margin: 0; font-size: 32px;">PEMERINTAH KOTA KUPANG</h2>
                        <h3 style="margin: 0; font-size: 34px;">
                            DINAS PERINDUSTRIAN DAN PERDAGANGAN
                        </h3>
                        <p style="margin: 5px 0 0 0; font-size: 22px">
                            Jl. Frans Seda (Bundaran PU) Telp. (0380)
                            823985, Fax (0380) 823985 - KUPANG<br />
                        </p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="garis-atas"></div>
        <div class="garis-bawah"></div>
    </div>
    <div class="info">
        <p><strong>Total Data:</strong> {{ count($data) }} Pelaku Usaha</p>
    </div>

    @if(count($data) > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">Nama Pelaku Usaha</th>
                    <th style="width: 25%;">Alamat Usaha</th>
                    <th style="width: 10%;">NIB</th>
                    <th style="width: 10%;">Tanggal Terbit OSS</th>
                    <th style="width: 10%;">No. Telepon</th>
                    <th style="width: 10%;">Jumlah KBLI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $item)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $item->nama_pelaku_usaha }}</td>
                        <td>{{ $item->alamat_usaha }}</td>
                        <td>{{ $item->nib }}</td>
                        <td>{{ $item->tanggal_terbit_oss->format('Y-m-d') }}</td>
                        <td>{{ $item->no_telp }}</td>
                        <td>{{ $item->kblis->count() }}</td>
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
        Dicetak pada: {{ date('d F Y') }}
    </div>
</body>

</html>
