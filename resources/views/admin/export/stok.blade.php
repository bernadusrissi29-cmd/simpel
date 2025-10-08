<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Stok Produk</title>
    <style>
        @page {
            margin: 15mm 10mm;
            size: A4 landscape;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
            color: #000000;
            line-height: 1.2;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #000000;
            padding-bottom: 8px;
        }

        .header h1 {
            font-size: 16px;
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header h2 {
            font-size: 12px;
            margin: 3px 0 0 0;
            color: #000000;
        }

        .export-info {
            margin-bottom: 12px;
            font-size: 9px;
            color: #000000;
            display: flex;
            justify-content: space-between;
        }

        .filters {
            margin-bottom: 12px;
            padding: 8px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 3px;
            font-size: 8px;
        }

        .filters h3 {
            margin: 0 0 5px 0;
            font-size: 9px;
            font-weight: bold;
        }

        .filter-item {
            display: inline-block;
            margin-right: 12px;
            font-size: 8px;
        }

        .periode-title {
            margin: 15px 0 8px 0;
            font-size: 11px;
            font-weight: bold;
            color: #000000;
            background-color: #f0f0f0;
            padding: 5px 8px;
            border-left: 4px solid #007bff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 10px;
            table-layout: fixed;
        }

        th {
            background-color: #e7e7e7;
            color: rgb(0, 0, 0);
            border: 1px solid #000000;
            padding: 6px 3px;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        td {
            border: 1px solid #000000;
            padding: 3px 2px;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
            font-size: 10px;
        }

        /* Column widths */
        .col-no {
            width: 2%;
        }

        .col-distributor {
            width: 5%;
        }

        .col-komoditas {
            width: 3%;
        }

        .col-produk {
            width: 5%;
        }

        .col-harga {
            width: 2%;
        }

        .col-stok {
            width: 5%;
        }

        .col-pengadaan {
            width: 5%;
        }

        .col-jumlah {
            width: 5%;
        }

        .col-penyaluran {
            width: 5%;
        }

        .col-akhir {
            width: 5%;
        }

        .text-left {
            text-align: left !important;
            padding-left: 4px;
        }

        .text-right {
            text-align: right !important;
            padding-right: 4px;
        }

        .text-center {
            text-align: center !important;
        }

        .currency {
            text-align: right !important;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            font-size: 9px;
        }

        .number {
            text-align: center !important;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            font-size: 10px;
            color: #000000;
        }

        /* Row styling */
        .data-row {
            background-color: #ffffff;
        }

        .data-row:nth-child(even) {
            background-color: #f8f9fa;
        }

        .subtotal-distributor {
            background-color: #e9ecef !important;
            font-weight: bold;
            font-size: 7px;
        }

        .subtotal-komoditas {
            background-color: #ced4da !important;
            font-weight: bold;
            font-size: 8px;
        }

        .grand-total {
            background-color: #fff3cd !important;
            font-weight: bold;
            font-size: 8px;
            border: 2px solid #856404;
        }

        /* Page break controls */
        .page-break {
            page-break-before: always;
        }

        .no-break {
            page-break-inside: avoid;
        }

        .keep-together {
            page-break-inside: avoid;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 7px;
            color: #666;
            border-top: 1px solid #ccc;
            padding: 3px 0;
            background-color: white;
        }

        /* Print-specific adjustments */
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .footer {
                position: fixed;
                bottom: 0;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .subtotal-distributor,
            .subtotal-komoditas {
                page-break-before: avoid;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Laporan Data Stok Produk</h1>
        <h2>Sistem Manajemen Stok</h2>
    </div>

    <div class="export-info">
        <div>
            <strong>Tanggal Export:</strong> {{ $exportDate }}
        </div>
        <div>
            <strong>Total Data:</strong> {{ collect($groupedData)->flatten(2)->where('nama_produk')->count() }} produk
        </div>
    </div>

    @if($filters['distributor'] || $filters['komoditas'] || $filters['periode'] || $filters['search'])
        <div class="filters">
            <h3>Filter Yang Diterapkan:</h3>
            @if($filters['distributor'])
                <span class="filter-item"><strong>Distributor:</strong> {{ $filters['distributor'] }}</span>
            @endif
            @if($filters['komoditas'])
                <span class="filter-item"><strong>Komoditas:</strong> {{ $filters['komoditas'] }}</span>
            @endif
            @if($filters['periode'])
                <span class="filter-item"><strong>Periode:</strong> {{ $filters['periode'] }}</span>
            @endif
            @if($filters['search'])
                <span class="filter-item"><strong>Pencarian:</strong> {{ $filters['search'] }}</span>
            @endif
        </div>
    @endif

    @php $globalNo = 1; @endphp

    @foreach($groupedData as $periode => $komoditasData)
        <div class="periode-title">
            Periode: {{ $periode }}
        </div>

        <table class="keep-together">
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th class="col-distributor">Distributor</th>
                    <th class="col-komoditas">Komoditas</th>
                    <th class="col-produk">Nama Produk</th>
                    <th class="col-harga">Harga (Rp)</th>
                    <th class="col-stok">Stok Awal</th>
                    <th class="col-pengadaan">Pengadaan</th>
                    <th class="col-jumlah">Jumlah</th>
                    <th class="col-penyaluran">Penyaluran</th>
                    <th class="col-akhir">Stok Akhir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($komoditasData as $komoditas => $distributors)
                    @foreach($distributors as $distributor => $data)
                        @if($distributor !== 'komoditas_subtotals')
                            @foreach($data['products'] as $product)
                                <tr class="data-row no-break">
                                    <td class="number">{{ $globalNo++ }}</td>
                                    <td class="text-left">{{ $distributor }}</td>
                                    <td class="text-left">{{ $komoditas }}</td>
                                    <td class="text-left">{{ $product['nama_produk'] }}</td>
                                    <td class="currency">{{ number_format((float) ($product['harga'] ?? 0), 0, ',', '.') }}</td>
                                    <td class="number">
                                        {{ number_format((float) ($product['stok_awal'] ?? 0), 0, ',', '.') }}
                                        <small>{{ $product['satuan'] }}</small>
                                    </td>
                                    <td class="number">
                                        {{ number_format((float) ($product['pengadaan'] ?? 0), 0, ',', '.') }}
                                        <small>{{ $product['satuan'] }}</small>
                                    </td>
                                    <td class="number">
                                        {{ number_format((float) ($product['jumlah'] ?? 0), 0, ',', '.') }}
                                        <small>{{ $product['satuan'] }}</small>
                                    </td>
                                    <td class="number">
                                        {{ number_format((float) ($product['penyaluran'] ?? 0), 0, ',', '.') }}
                                        <small>{{ $product['satuan'] }}</small>
                                    </td>
                                    <td class="number">
                                        {{ number_format((float) ($product['stok_akhir'] ?? 0), 0, ',', '.') }}
                                        <small>{{ $product['satuan'] }}</small>
                                    </td>
                                </tr>
                            @endforeach

                            <tr class="subtotal-distributor no-break">
                                <td></td>
                                <td colspan="4" class="text-left"><strong>Subtotal {{ $distributor }}</strong></td>
                                <td class="number">
                                    @foreach($data['subtotals'] as $satuan => $totals)
                                        {{ number_format($totals['stok_awal'], 0, ',', '.') }} {{ $satuan }}
                                        @if(!$loop->last)<br>@endif
                                    @endforeach
                                </td>
                                <td class="number">
                                    @foreach($data['subtotals'] as $satuan => $totals)
                                        {{ number_format($totals['pengadaan'], 0, ',', '.') }} {{ $satuan }}
                                        @if(!$loop->last)<br>@endif
                                    @endforeach
                                </td>
                                <td class="number">
                                    @foreach($data['subtotals'] as $satuan => $totals)
                                        {{ number_format($totals['jumlah'], 0, ',', '.') }} {{ $satuan }}
                                        @if(!$loop->last)<br>@endif
                                    @endforeach
                                </td>
                                <td class="number">
                                    @foreach($data['subtotals'] as $satuan => $totals)
                                        {{ number_format($totals['penyaluran'], 0, ',', '.') }} {{ $satuan }}
                                        @if(!$loop->last)<br>@endif
                                    @endforeach
                                </td>
                                <td class="number">
                                    @foreach($data['subtotals'] as $satuan => $totals)
                                        {{ number_format($totals['stok_akhir'], 0, ',', '.') }} {{ $satuan }}
                                        @if(!$loop->last)<br>@endif
                                    @endforeach
                                </td>
                            </tr>
                        @endif
                    @endforeach

                    @if(isset($distributors['komoditas_subtotals']))
                        <tr class="subtotal-komoditas no-break">
                            <td></td>
                            <td colspan="4" class="text-left"><strong>Subtotal {{ $komoditas }}</strong></td>
                            <td class="number">
                                @foreach($distributors['komoditas_subtotals'] as $satuan => $totals)
                                    {{ number_format($totals['stok_awal'], 0, ',', '.') }} {{ $satuan }}
                                    @if(!$loop->last)<br>@endif
                                @endforeach
                            </td>
                            <td class="number">
                                @foreach($distributors['komoditas_subtotals'] as $satuan => $totals)
                                    {{ number_format($totals['pengadaan'], 0, ',', '.') }} {{ $satuan }}
                                    @if(!$loop->last)<br>@endif
                                @endforeach
                            </td>
                            <td class="number">
                                @foreach($distributors['komoditas_subtotals'] as $satuan => $totals)
                                    {{ number_format($totals['jumlah'], 0, ',', '.') }} {{ $satuan }}
                                    @if(!$loop->last)<br>@endif
                                @endforeach
                            </td>
                            <td class="number">
                                @foreach($distributors['komoditas_subtotals'] as $satuan => $totals)
                                    {{ number_format($totals['penyaluran'], 0, ',', '.') }} {{ $satuan }}
                                    @if(!$loop->last)<br>@endif
                                @endforeach
                            </td>
                            <td class="number">
                                @foreach($distributors['komoditas_subtotals'] as $satuan => $totals)
                                    {{ number_format($totals['stok_akhir'], 0, ',', '.') }} {{ $satuan }}
                                    @if(!$loop->last)<br>@endif
                                @endforeach
                            </td>
                        </tr>
                    @endif
                @endforeach

                <!-- Grand Total Row -->
                <tr class="grand-total no-break">
                    <td></td>
                    <td colspan="4" class="text-left"><strong>GRAND TOTAL</strong></td>
                    <td class="number">
                        @foreach($grandTotals as $satuan => $totals)
                            {{ number_format($totals['stok_awal'], 0, ',', '.') }} {{ $satuan }}
                            @if(!$loop->last)<br>@endif
                        @endforeach
                    </td>
                    <td class="number">
                        @foreach($grandTotals as $satuan => $totals)
                            {{ number_format($totals['pengadaan'], 0, ',', '.') }} {{ $satuan }}
                            @if(!$loop->last)<br>@endif
                        @endforeach
                    </td>
                    <td class="number">
                        @foreach($grandTotals as $satuan => $totals)
                            {{ number_format($totals['jumlah'], 0, ',', '.') }} {{ $satuan }}
                            @if(!$loop->last)<br>@endif
                        @endforeach
                    </td>
                    <td class="number">
                        @foreach($grandTotals as $satuan => $totals)
                            {{ number_format($totals['penyaluran'], 0, ',', '.') }} {{ $satuan }}
                            @if(!$loop->last)<br>@endif
                        @endforeach
                    </td>
                    <td class="number">
                        @foreach($grandTotals as $satuan => $totals)
                            {{ number_format($totals['stok_akhir'], 0, ',', '.') }} {{ $satuan }}
                            @if(!$loop->last)<br>@endif
                        @endforeach
                    </td>
                </tr>
            </tbody>
        </table>

        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

    <div class="footer">
        <p>Dicetak pada: {{ $exportDate }} | Sistem Manajemen Stok</p>
    </div>
</body>

</html>