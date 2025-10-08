<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="/logo_simpel.ico">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=TikTok+Sans:opsz,wght@12..36,300..900&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <div class="max-w-full font-tiktoksans mx-auto px-4 py-2">
        {{-- navbar --}}
        <header class="mb-3">
            @include('partials.navbar')
        </header>
        <div class="p-6 space-y-6">
            <h1 class="text-2xl text-gray-700 font-bold mb-6">Dashboard Analisis Pelaku Usaha</h1>

            {{-- Statistics Cards --}}
            <div class="bg-white rounded-lg shadow-sm w-full p-6 mb-6">
                <x-statistics-card :data="$stats" />
            </div>

            {{-- Charts Row 1 --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow">
                    <h3 class="text-lg text-gray-700 font-semibold mb-4">Tren Pendaftaran Pelaku Usaha per Tahun</h3>
                    <div id="chart-trend"></div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow">
                    <h3 class="text-lg text-gray-700 font-semibold mb-4">Distribusi Pelaku Usaha per Kategori</h3>
                    <div id="chart-kategori"></div>
                </div>
            </div>

            {{-- Charts Row 2 --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Top 5 KBLI Terpopuler</h3>

                        <!-- Filter Tahun -->
                        <form method="GET" action="{{ route('dashboard') }}">
                            <select name="tahun" onchange="this.form.submit()"
                                class="border rounded-lg px-3 py-2 text-sm">
                                <option value="">Semua Tahun</option>
                                @foreach ($daftarTahun as $tahun)
                                    <option value="{{ $tahun }}" {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                        {{ $tahun }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <div id="chart-top-kbli"></div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow">
                    <!-- component -->
                    <h3 class="text-lg text-gray-700 font-semibold mb-4">Top 5 Pelaku Usaha KBLI Terbanyak</h3>
                    <div class="block w-full overflow-x-auto">
                        <table class="items-center font-tiktoksans bg-transparent w-full border-collapse ">
                            <thead>
                                <tr>
                                    <th
                                        class="px-6 bg-gray-50 text-gray-500 align-middle border border-solid border-gray-100 py-3 text-xs uppercase border-l-0 border-r-0 whitespace-nowrap font-semibold text-left">
                                        Nama Pelaku Usaha
                                    </th>
                                    <th
                                        class="px-6 bg-gray-50 text-gray-500 align-middle border border-solid border-gray-100 py-3 text-xs uppercase border-l-0 border-r-0 whitespace-nowrap font-semibold text-left">
                                        Jumlah KBLI
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($perusahaanTop as $pelaku_usaha)
                                    <tr>
                                        <th
                                            class="border-t-0 px-6 align-middle border-l-0 border-r-0 text-xs whitespace-nowrap p-4 text-left text-gray-700 ">
                                            {{ $pelaku_usaha->nama_pelaku_usaha }}
                                        </th>
                                        <td
                                            class="border-t-0 px-6 align-middle text-gray-600 border-l-0 border-r-0 text-xs whitespace-nowrap p-4 ">
                                            {{ $pelaku_usaha->kblis_count }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // Line Chart - Tren Pelaku Usaha
        var trendOptions = {
            chart: { type: 'line', height: 300 },
            series: [{
                name: 'Pelaku Usaha',
                data: @json($trendData)
            }],
            xaxis: {
                categories: @json($trendLabels)
            }
        };
        new ApexCharts(document.querySelector("#chart-trend"), trendOptions).render();

        // Pie Chart - Distribusi Kategori
        var kategoriOptions = {
            chart: { type: 'pie', height: 300 },
            labels: @json($kategoriLabels),
            series: @json($kategoriData),
            legend: { position: 'bottom' }
        };
        new ApexCharts(document.querySelector("#chart-kategori"), kategoriOptions).render();

        // Bar Chart - Top 5 KBLI
        var topKbliKode = @json($topKbliKode);
        var topKbliLabels = @json($topKbliLabels);

        var topKbliCombined = topKbliKode.map((kode, index) => kode + " - " + topKbliLabels[index]);

        var topKbliOptions = {
            chart: { type: 'bar', height: 300 },
            series: [{
                name: 'Jumlah',
                data: @json($topKbliData)
            }],
            xaxis: {
                categories: topKbliCombined,
                labels: { style: { fontSize: '12px' } }
            },
            plotOptions: {
                bar: { horizontal: true }
            },
            tooltip: {
                custom: function ({ series, seriesIndex, dataPointIndex, w }) {
                    return `<div style="max-width: 350px; white-space:normal; word-wrap:break-word; padding:8px;">
                            <span style="font-weight: 500;">${w.globals.labels[dataPointIndex]}</span><br>
                            Jumlah: ${series[seriesIndex][dataPointIndex]}
                        </div>`;
                }
            }
        };
        new ApexCharts(document.querySelector("#chart-top-kbli"), topKbliOptions).render();

        // Donut Chart - Pelaku Usaha Berdasarkan Kategori
        var distribusiOptions = {
            chart: { type: 'donut', height: 300 },
            labels: @json($kategoriLabels),
            series: @json($kategoriData),
            legend: { position: 'bottom' }
        };
        new ApexCharts(document.querySelector("#chart-distribusi"), distribusiOptions).render();
    </script>
</body>

</html>
