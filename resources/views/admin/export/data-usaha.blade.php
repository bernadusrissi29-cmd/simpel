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

        .kop-surat-container {
            position: relative;
            max-width: 100%;
            padding: 8px;
            margin-bottom: 30px;
        }

        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            /* merah */
            padding: 2 16px;
        }

        /* Garis bawah ala kop surat */
        .garis-atas {
            position: absolute;
            bottom: 0;
            width: 100%;
            border-bottom: 4px solid #000;
        }

        .garis-bawah {
            position: absolute;
            bottom: -4px;
            width: 100%;
            border-bottom: 2px solid #000;
        }


        .info {
            margin-bottom: 20px;
            font-size: 10px;
        }

        .content {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .content th,
        .content td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }

        .content thead {
            display: table-header-group;
        }

        content. tfoot {
            display: table-footer-group;
        }

        content. th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .footer {
            position: fixed;
            bottom: 2px;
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

    <div class="info" style="margin: 0 6px">
        <p> <span><strong>Total Data: </strong> {{count($data)}}</span>
            <span style="margin: 0 8px;">
                <strong>Total Pelaku Usaha: </strong>
                {{ $total_perusahaan}} </span>
        </p>
    </div>

    @if(count($data) > 0)
        <table class="content" style="width: 100%; margin: 0 6px;">
            <thead>
                <tr>
                    <th style="width: 2%;">No</th>
                    <th style="width: 22%;">Nama Pelaku Usaha</th>
                    <th style="width: 22%;">Alamat</th>
                    <th style="width: 8%;">NIB</th>
                    <th style="width: 8%;">No. Telepon</th>
                    <th style="width: 22%;">KBLI</th>
                    <th style="width: 8%;">Tanggal Terbit OSS</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $index => $item)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $item->nama_pelaku_usaha }}</td>
                        <td>{{ $item->alamat_usaha }}</td>
                        <td>{{ $item->nib }}</td>
                        <td>{{ $item->no_telp }}</td>
                        <td>{{ $item->kode_kbli . '-' . $item->judul_kbli }}</td>
                        <td>{{ date('d-m-Y', strtotime($item->tanggal_terbit_oss)) }}</td>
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
        Dicetak pada: {{ now()->isoFormat('D MMMM Y') }}
    </div>
</body>

</html>