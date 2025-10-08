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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .table-excel {
            border-collapse: collapse;
        }

        .table-excel th,
        .table-excel td {
            border: 1px solid #d1d5db;
            padding: 8px 12px;
            text-align: left;
        }

        .table-excel th {
            background-color: #f3f4f6;
            font-weight: 600;
        }

        .btn-excel {
            background: linear-gradient(to bottom, #f8f9fa, #e9ecef);
            border: 1px solid #adb5bd;
            padding: 6px 12px;
            font-size: 14px;
            border-radius: 3px;
            cursor: pointer;
        }

        .btn-excel:hover {
            background: linear-gradient(to bottom, #e9ecef, #dee2e6);
        }

        .input-excel {
            border: 1px solid #ced4da;
            padding: 6px 10px;
            border-radius: 3px;
            font-size: 14px;
        }

        .sidebar-item {
            padding: 12px 16px;
            border-bottom: 1px solid #e5e7eb;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .sidebar-item:hover {
            background-color: #f3f4f6;
        }

        .sidebar-item.active {
            background-color: #dbeafe;
            border-right: 3px solid #3b82f6;
        }
    </style>
</head>

<body class="bg-gray-50 font-tiktoksans">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="px-6 py-4">
            <h1 class="text-xl font-semibold text-gray-800">Sistem Data Bahan Pokok</h1>
            <p class="text-sm text-gray-600 mt-1">Kelola data stok dan distribusi bahan pokok dengan mudah</p>
        </div>
    </div>

    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-sm min-h-screen">
            <div class="p-4">
                <div class="text-sm font-medium text-gray-700 mb-3">📋 MENU UTAMA</div>
                <div class="sidebar-item active" onclick="showSection('dashboard')">
                    🏠 Dashboard
                </div>
                <div class="sidebar-item" onclick="showSection('input-data')">
                    ➕ Input Data Stok
                </div>
                <div class="sidebar-item" onclick="showSection('laporan')">
                    📊 Laporan
                </div>
                <div class="sidebar-item" onclick="showSection('master-data')">
                    ⚙️ Master Data
                </div>
                <div class="sidebar-item" onclick="showSection('import')">
                    📂 Import Excel
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            <!-- Dashboard Section -->
            <div id="dashboard" class="section">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-4">📈 Dashboard Ringkasan</h2>

                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-white p-4 rounded-lg shadow-sm border">
                            <div class="text-sm text-gray-600">Total Stok Awal</div>
                            <div class="text-2xl font-bold text-blue-600">2,450</div>
                            <div class="text-xs text-gray-500">Kg/Liter/Unit</div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm border">
                            <div class="text-sm text-gray-600">Total Pengadaan</div>
                            <div class="text-2xl font-bold text-green-600">1,850</div>
                            <div class="text-xs text-gray-500">Bulan ini</div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm border">
                            <div class="text-sm text-gray-600">Total Penyaluran</div>
                            <div class="text-2xl font-bold text-orange-600">1,920</div>
                            <div class="text-xs text-gray-500">Bulan ini</div>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm border">
                            <div class="text-sm text-gray-600">Sisa Stok</div>
                            <div class="text-2xl font-bold text-red-600">2,380</div>
                            <div class="text-xs text-gray-500">Stok akhir</div>
                        </div>
                    </div>

                    <!-- Top Distributor -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white p-4 rounded-lg shadow-sm border">
                            <h3 class="font-semibold mb-3">🏆 Top 5 Distributor</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                    <span class="font-medium">CV Maju Jaya</span>
                                    <span class="text-sm text-green-600 font-semibold">485 kg</span>
                                </div>
                                <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                    <span class="font-medium">PT Sejahtera</span>
                                    <span class="text-sm text-green-600 font-semibold">420 kg</span>
                                </div>
                                <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                    <span class="font-medium">Toko Berkah</span>
                                    <span class="text-sm text-green-600 font-semibold">380 kg</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-4 rounded-lg shadow-sm border">
                            <h3 class="font-semibold mb-3">📦 Stok per Kategori</h3>
                            <canvas id="chartKategori" width="300" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Laporan Section -->
            <div id="laporan" class="section hidden">
                <h2 class="text-lg font-semibold mb-4">📊 Laporan & Rekap Data</h2>

                <!-- Filter -->
                <div class="bg-white p-4 rounded-lg shadow-sm border mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                            <select class="input-excel w-full">
                                <option>Semua Periode</option>
                                <option>Desember 2024</option>
                                <option>Januari 2025</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Distributor</label>
                            <select class="input-excel w-full">
                                <option>Semua Distributor</option>
                                <option>CV Maju Jaya</option>
                                <option>PT Sejahtera</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                            <select class="input-excel w-full">
                                <option>Semua Kategori</option>
                                <option>Beras</option>
                                <option>Gula</option>
                                <option>Minyak</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button class="btn-excel mr-2">🔍 Filter</button>
                            <button class="btn-excel">📊 Export Excel</button>
                        </div>
                    </div>
                </div>

                <!-- Rekap per Distributor -->
                <div class="bg-white rounded-lg shadow-sm border mb-6">
                    <div class="p-4 border-b">
                        <h3 class="font-semibold">📋 Rekap Total per Distributor</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="table-excel w-full">
                            <thead>
                                <tr>
                                    <th>Distributor</th>
                                    <th>Total Stok Awal</th>
                                    <th>Total Pengadaan</th>
                                    <th>Total Jumlah</th>
                                    <th>Total Penyaluran</th>
                                    <th>Total Stok Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="font-medium">CV Maju Jaya</td>
                                    <td>850</td>
                                    <td>420</td>
                                    <td>1,270</td>
                                    <td>485</td>
                                    <td>785</td>
                                </tr>
                                <tr>
                                    <td class="font-medium">PT Sejahtera</td>
                                    <td>650</td>
                                    <td>380</td>
                                    <td>1,030</td>
                                    <td>420</td>
                                    <td>610</td>
                                </tr>
                                <tr class="bg-blue-50 font-semibold">
                                    <td>TOTAL</td>
                                    <td>1,500</td>
                                    <td>800</td>
                                    <td>2,300</td>
                                    <td>905</td>
                                    <td>1,395</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Rekap per Kategori -->
                <div class="bg-white rounded-lg shadow-sm border">
                    <div class="p-4 border-b">
                        <h3 class="font-semibold">🏷️ Rekap per Kategori Komoditas</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="table-excel w-full">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th>Total Stok</th>
                                    <th>Distributor Terlibat</th>
                                    <th>Komoditas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="font-medium">🍚 Beras</td>
                                    <td>890 kg</td>
                                    <td>CV Maju Jaya, PT Sejahtera</td>
                                    <td>Beras Premium, Beras Medium</td>
                                </tr>
                                <tr>
                                    <td class="font-medium">🍯 Gula</td>
                                    <td>320 kg</td>
                                    <td>Toko Berkah, CV Maju Jaya</td>
                                    <td>Gula Pasir, Gula Aren</td>
                                </tr>
                                <tr>
                                    <td class="font-medium">🫒 Minyak</td>
                                    <td>185 liter</td>
                                    <td>PT Sejahtera</td>
                                    <td>Minyak Goreng, Minyak Kelapa</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Master Data Section -->
            <div id="master-data" class="section hidden">
                <h2 class="text-lg font-semibold mb-4">⚙️ Master Data</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Distributor -->
                    <div class="bg-white rounded-lg shadow-sm border">
                        <div class="p-4 border-b">
                            <h3 class="font-semibold">🏪 Data Distributor</h3>
                        </div>
                        <div class="p-4">
                            <div class="mb-3">
                                <input type="text" placeholder="Nama Distributor" class="input-excel w-full mb-2">
                                <input type="text" placeholder="Alamat" class="input-excel w-full mb-2">
                                <input type="text" placeholder="Nomor Kontak" class="input-excel w-full mb-2">
                                <button class="btn-excel">➕ Tambah</button>
                            </div>
                            <div class="max-h-40 overflow-y-auto">
                                <div class="text-sm space-y-1">
                                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                        <span>CV Maju Jaya</span>
                                        <button class="text-red-500">🗑️</button>
                                    </div>
                                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                        <span>PT Sejahtera</span>
                                        <button class="text-red-500">🗑️</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div class="bg-white rounded-lg shadow-sm border">
                        <div class="p-4 border-b">
                            <h3 class="font-semibold">🏷️ Kategori Komoditas</h3>
                        </div>
                        <div class="p-4">
                            <div class="mb-3">
                                <input type="text" placeholder="Nama Kategori" class="input-excel w-full mb-2">
                                <button class="btn-excel">➕ Tambah</button>
                            </div>
                            <div class="max-h-40 overflow-y-auto">
                                <div class="text-sm space-y-1">
                                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                        <span>🍚 Beras</span>
                                        <button class="text-red-500">🗑️</button>
                                    </div>
                                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                        <span>🍯 Gula</span>
                                        <button class="text-red-500">🗑️</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Komoditas -->
                    <div class="bg-white rounded-lg shadow-sm border">
                        <div class="p-4 border-b">
                            <h3 class="font-semibold">📦 Data Komoditas</h3>
                        </div>
                        <div class="p-4">
                            <div class="mb-3">
                                <input type="text" placeholder="Nama Komoditas" class="input-excel w-full mb-2">
                                <select class="input-excel w-full mb-2">
                                    <option>Pilih Kategori...</option>
                                    <option>Beras</option>
                                    <option>Gula</option>
                                </select>
                                <input type="text" placeholder="Satuan (kg/liter/unit)" class="input-excel w-full mb-2">
                                <button class="btn-excel">➕ Tambah</button>
                            </div>
                            <div class="max-h-40 overflow-y-auto">
                                <div class="text-sm space-y-1">
                                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                        <span>Beras Premium (kg)</span>
                                        <button class="text-red-500">🗑️</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Periode -->
                    <div class="bg-white rounded-lg shadow-sm border">
                        <div class="p-4 border-b">
                            <h3 class="font-semibold">📅 Periode</h3>
                        </div>
                        <div class="p-4">
                            <div class="mb-3">
                                <select class="input-excel w-full mb-2">
                                    <option>Januari</option>
                                    <option>Februari</option>
                                    <option>Maret</option>
                                    <option>April</option>
                                    <option>Mei</option>
                                    <option>Juni</option>
                                    <option>Juli</option>
                                    <option>Agustus</option>
                                    <option>September</option>
                                    <option>Oktober</option>
                                    <option>November</option>
                                    <option>Desember</option>
                                </select>
                                <input type="number" placeholder="Tahun" class="input-excel w-full mb-2" value="2025">
                                <button class="btn-excel">➕ Tambah</button>
                            </div>
                            <div class="max-h-40 overflow-y-auto">
                                <div class="text-sm space-y-1">
                                    <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                        <span>Januari 2025</span>
                                        <button class="text-red-500">🗑️</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Import Section -->
            <div id="import" class="section hidden">
                <h2 class="text-lg font-semibold mb-4">📂 Import Data dari Excel</h2>

                <div class="bg-white rounded-lg shadow-sm border p-6">
                    <div class="text-center">
                        <div class="mb-4">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-3">
                                <span class="text-2xl">📄</span>
                            </div>
                            <h3 class="font-semibold mb-2">Upload File Excel</h3>
                            <p class="text-gray-600 text-sm">Drag & drop file Excel atau klik untuk memilih</p>
                        </div>

                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 mb-4">
                            <input type="file" accept=".xlsx,.xls" class="hidden" id="fileInput">
                            <label for="fileInput" class="cursor-pointer">
                                <span class="text-lg">📁 Pilih File Excel</span>
                            </label>
                        </div>

                        <div class="text-left">
                            <h4 class="font-medium mb-2">📝 Format Excel yang Diharapkan:</h4>
                            <div class="bg-gray-50 p-3 rounded text-sm">
                                <table class="table-excel w-full text-xs">
                                    <thead>
                                        <tr>
                                            <th>Distributor</th>
                                            <th>Komoditas</th>
                                            <th>Periode</th>
                                            <th>Harga</th>
                                            <th>Stok Awal</th>
                                            <th>Pengadaan</th>
                                            <th>Penyaluran</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>CV Maju Jaya</td>
                                            <td>Beras Premium</td>
                                            <td>Jan-2025</td>
                                            <td>12000</td>
                                            <td>100</td>
                                            <td>50</td>
                                            <td>80</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <button class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg mt-4">
                            ⬆️ Upload & Import
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Show/Hide sections
        function showSection(sectionName) {
            // Hide all sections
            const sections = document.querySelectorAll('.section');
            sections.forEach(section => section.classList.add('hidden'));

            // Show selected section
            document.getElementById(sectionName).classList.remove('hidden');

            // Update active sidebar
            const sidebarItems = document.querySelectorAll('.sidebar-item');
            sidebarItems.forEach(item => item.classList.remove('active'));
            event.target.classList.add('active');
        }

        // Chart initialization
        const ctx = document.getElementById('chartKategori').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Beras', 'Gula', 'Minyak', 'Lainnya'],
                datasets: [{
                    data: [45, 25, 15, 15],
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Auto calculate functions
        function hitungJumlah(element) {
            const row = element.closest('tr');
            const stokAwal = parseFloat(row.cells[1].querySelector('input').value) || 0;
            const pengadaan = parseFloat(row.cells[2].querySelector('input').value) || 0;
            const jumlah = stokAwal + pengadaan;
            row.cells[3].querySelector('input').value = jumlah;

            // Also calculate stok akhir if penyaluran exists
            const penyaluran = parseFloat(row.cells[4].querySelector('input').value) || 0;
            if (penyaluran > 0) {
                row.cells[5].querySelector('input').value = jumlah - penyaluran;
            }
        }

        function hitungStokAkhir(element) {
            const row = element.closest('tr');
            const jumlah = parseFloat(row.cells[3].querySelector('input').value) || 0;
            const penyaluran = parseFloat(row.cells[4].querySelector('input').value) || 0;
            const stokAkhir = jumlah - penyaluran;
            row.cells[5].querySelector('input').value = stokAkhir;
        }

        // File upload handler
        document.getElementById('fileInput').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                alert('File ' + file.name + ' siap diupload!\n\nCatatan: Fitur import akan diimplementasi di backend Laravel.');
            }
        });
    </script>
</body>

</html>