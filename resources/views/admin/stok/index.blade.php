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
        href="https://fonts.googleapis.com/css2?family=Bitcount+Prop+Single:wght@100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=TikTok+Sans:opsz,wght@12..36,300..900&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .table-excel {
            border-collapse: collapse;
            background: white;
        }

        .table-excel th,
        .table-excel td {
            border: 1px solid #e5e7eb;
            padding: 8px 12px;
            text-align: left;
        }

        .table-excel th {
            background: linear-gradient(to bottom, #f8fafc, #f1f5f9);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table-excel tbody tr:hover {
            background-color: #f9fafb;
        }

        .input-excel {
            border: 1px solid #d1d5db;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.2s;
            width: 100%;
        }

        .input-excel:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            display: none;
        }

        .alert.success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert.error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            overflow-y: scroll;
        }

        .modal-content {
            position: relative;
            background-color: white;
            margin: 2% auto;
            padding: 20px;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
        }

        .read-only-field {
            background-color: #f9fafb;
            color: #6b7280;
            cursor: not-allowed;
        }

        .calculated-field {
            font-weight: 600;
            color: #059669;
        }


        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .progress-bar {
            width: 100%;
            background-color: #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            height: 8px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #059669);
            transition: width 0.3s ease;
        }
    </style>
</head>

<body class="bg-gray-50 font-tiktoksans">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-900">Sistem Manajemen Stok</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600" id="last-updated">Terakhir update: -</span>
                    <button onclick="exportToPdf()"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                        Export PDF
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto font-tiktoksans px-4 py-6">
        <!-- Alert Messages -->
        <div id="alert-success" class="alert success">
            <strong>Berhasil!</strong> <span id="success-message"></span>
        </div>
        <div id="alert-error" class="alert error">
            <strong>Error!</strong> <span id="error-message"></span>
        </div>
        <div id="alert-info" class="alert info">
            <strong>Info!</strong> <span id="info-message"></span>
        </div>

        <!-- Stats Cards -->
        <div class="flex flex-auto md:flex-nowrap flex-wrap gap-4 w-full mb-6">
            <div class="stats-card w-full p-4 rounded-lg shadow bg-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-700">Total Produk</p>
                        <p class="text-2xl font-bold" id="total-products">0</p>
                    </div>
                </div>
            </div>
            <div class="stats-card w-full p-4 rounded-lg shadow bg-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-700">Total Stok</p>
                        <p class="text-2xl font-bold" id="total-stock">0</p>
                    </div>
                </div>
            </div>
            <div class="stats-card w-full p-4 rounded-lg shadow bg-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-700">Total Penyaluran</p>
                        <p class="text-2xl font-bold" id="total-distributed">0</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white p-6 rounded-xl shadow-sm border mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
                <h3 class="text-lg font-semibold mb-4 sm:mb-0">Filter & Input Data</h3>
                <div class="flex flex-wrap gap-2">
                    <button onclick="openAddProductModal()"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors text-sm font-medium">
                        Tambah Produk
                    </button>
                    <button onclick="openAddDistributorModal()"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors text-sm font-medium">
                        Tambah Distributor
                    </button>
                    <button onclick="openAddPeriodeModal()"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors text-sm font-medium">
                        Tambah Periode
                    </button>
                    <form action="{{ route('admin.stok.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Pilih File Excel</label>
                            <input type="file" name="file" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Import</button>
                    </form>
                </div>
            </div>
            <div class="flex items-end flex-row flex-wrap w-full gap-4 mb-6">
                <!-- Search Box -->
                <div class="w-96">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari data</label>
                    <input type="text" id="search-input" class="input-excel" placeholder="Cari nama produk..."
                        onkeyup="searchProducts()">
                </div>
                <div class="w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Distributor</label>
                    <select id="distributor-select" class="input-excel" onchange="filterData()">
                        <option value="">Semua Distributor</option>
                    </select>
                </div>
                <div class="w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Komoditas</label>
                    <select id="komoditas-select" class="input-excel" onchange="filterData()">
                        <option value="">Semua Komoditas</option>
                    </select>
                </div>
                <div class="w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
                    <select id="periode-select" class="input-excel" onchange="filterData()">
                        <option value="">Semua Periode</option>
                    </select>
                </div>
                <div class="w-fit">
                    <button onclick="clearFilters()"
                        class="btn-excel mr-2 bg-amber-400 font-semibold text-gray-800 rounded-md p-2">
                        Reset</button>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            {{-- <div class="p-6 border-b bg-gray-50">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">📋 Data Stok Produk</h3>
                    <div class="flex items-center space-x-2">
                        <button onclick="selectAllRows()" class="btn-excel">✅ Pilih Semua</button>
                        <button onclick="deleteSelected()"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-colors">
                            🗑️ Hapus Terpilih
                        </button>
                    </div>
                </div>
            </div> --}}

            <div class="overflow-x-auto" style="max-height: 600px;">
                <table class="table-excel text-sm w-full">
                    <thead>
                        <tr>
                            {{-- <th><input type="checkbox" id="select-all" onchange="toggleSelectAll()"></th> --}}
                            <th class="text-gray-500 font-medium text-sm">No</th>
                            <th class="text-gray-500 font-medium text-sm">Distributor</th>
                            <th class="text-gray-500 font-medium text-sm">Komoditas</th>
                            <th class="text-gray-500 font-medium text-sm">Nama Produk</th>
                            <th class="text-gray-500 font-medium text-sm">Harga</th>
                            <th class="text-gray-500 font-medium text-sm">Stok Awal</th>
                            <th class="text-gray-500 font-medium text-sm">Pengadaan</th>
                            <th class="text-gray-500 font-medium text-sm">Jumlah</th>
                            <th class="text-gray-500 font-medium text-sm">Penyaluran</th>
                            <th class="text-gray-500 font-medium text-sm">Stok Akhir</th>
                            <th class="text-gray-500 font-medium text-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="product-table-body">
                        <!-- Data will be populated by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content fade-in">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold" id="modal-title">Tambah Produk Baru</h2>
                <button onclick="closeProdukModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <form id="productForm" onsubmit="saveProduct(event)">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
                    <select id="modal-periode" class="input-excel" required>
                        <option value="">Pilih Periode...</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Distributor</label>
                        <select id="modal-distributor" class="input-excel" required>
                            <option value="">Pilih Distributor...</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Komoditas</label>
                        <select id="modal-komoditas" class="input-excel" required>
                            <option value="">Pilih Komoditas...</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
                    <input type="text" id="modal-produk" class="input-excel" placeholder="Contoh: Beras Premium 5kg"
                        required>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Satuan</label>
                        <select id="modal-satuan" class="input-excel" required>
                            <option value="">Pilih Satuan...</option>
                            <option value="kg" data-name="kg">Kilogram (Kg)</option>
                            <option value="ltr" data-name="ltr">Liter (ltr)</option>
                            <option value="ton" data-name="ton">Ton</option>
                            <option value="zak" data-name="zak">Zak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                        <input type="number" id="modal-harga" class="input-excel" placeholder="0" min="0" required>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok Awal</label>
                        <input type="number" id="modal-stok-awal" class="input-excel" placeholder="0" min="0"
                            oninput="calculateFields()" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pengadaan</label>
                        <input type="number" id="modal-pengadaan" class="input-excel" placeholder="0" min="0"
                            oninput="calculateFields()" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah (Stok Awal + Pengadaan)
                        <span class="text-xs text-gray-500">- Otomatis dihitung</span>
                    </label>
                    <input type="number" id="modal-jumlah" class="input-excel read-only-field calculated-field"
                        placeholder="0" readonly tabindex="-1">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Penyaluran</label>
                    <input type="number" id="modal-penyaluran" class="input-excel" placeholder="0" min="0"
                        oninput="calculateFields()" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Stok Akhir (Jumlah - Penyaluran)
                        <span class="text-xs text-gray-500">- Otomatis dihitung</span>
                    </label>
                    <input type="number" id="modal-stok-akhir" class="input-excel read-only-field calculated-field"
                        placeholder="0" readonly tabindex="-1">
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeProdukModal()" class="btn-excel">Batal</button>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div id="periodeModal" class="modal">
        <div class="modal-content fade-in">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold" id="modal-title">Tambah Periode Baru</h2>
                <button onclick="closePeriodeModal()"
                    class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <form id="periodeForm" onsubmit="savePeriode(event)">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Satuan</label>
                        <select id="modal-bulan" class="input-excel" required>
                            <option value="">Pilih Bulan...</option>
                            <option value="1" data-name="1">Januari</option>
                            <option value="2" data-name="2">Februari</option>
                            <option value="3" data-name="3">Maret</option>
                            <option value="4" data-name="4">April</option>
                            <option value="5" data-name="5">Mei</option>
                            <option value="6" data-name="6">Juni</option>
                            <option value="7" data-name="7">Juli</option>
                            <option value="8" data-name="8">Agustus</option>
                            <option value="9" data-name="9">September</option>
                            <option value="10" data-name="10">Oktober</option>
                            <option value="11" data-name="11">November</option>
                            <option value="12" data-name="12">Desember</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                        <input type="number" id="modal-tahun" class="input-excel" placeholder="Contoh: 2025" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Periode
                        <span class="text-xs text-gray-500">- Otomatis dibuat</span>
                    </label>
                    <input type="text" id="modal-nama-periode" class="input-excel read-only-field calculated-field"
                        readonly tabindex="-1">
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closePeriodeModal()" class="btn-excel">Batal</button>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Add/Edit Distributor Modal -->
    <div id="distributorModal" class="modal">
        <div class="modal-content fade-in">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold" id="modal-title">Tambah Distributor Baru</h2>
                <button onclick="closeDistributorModal()"
                    class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <form id="distributorForm" onsubmit="saveDistributor(event)">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
                    <select id="modal-distributor-periode" class="input-excel" required>
                        <option value="">Pilih Periode...</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 my-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Distributor</label>
                        <input type="text" id="modal-distributor-nama" class="input-excel"
                            placeholder="Contoh: CV. Abcde" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Komoditas</label>
                        <select id="modal-distributor-komoditas" class="input-excel" required>
                            <option value="">Pilih Komoditas...</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
                    <input type="text" id="modal-distributor-produk" class="input-excel"
                        placeholder="Contoh: Beras Premium 5kg" required>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Satuan</label>
                        <select id="modal-distributor-satuan" class="input-excel" required>
                            <option value="">Pilih Satuan...</option>
                            <option value="kg">Kilogram (kg)</option>
                            <option value="ltr">Liter (ltr)</option>
                            <option value="ton">Ton</option>
                            <option value="zak">Zak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                        <input type="number" id="modal-distributor-harga" class="input-excel" placeholder="0" min="0"
                            required>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok Awal</label>
                        <input type="number" id="modal-distributor-stok-awal" class="input-excel" placeholder="0"
                            min="0" oninput="calculateDistributorFields()" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pengadaan</label>
                        <input type="number" id="modal-distributor-pengadaan" class="input-excel" placeholder="0"
                            min="0" oninput="calculateDistributorFields()" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah (Stok Awal + Pengadaan)
                        <span class="text-xs text-gray-500">- Otomatis dihitung</span>
                    </label>
                    <input type="number" id="modal-distributor-jumlah"
                        class="input-excel read-only-field calculated-field" placeholder="0" readonly tabindex="-1">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Penyaluran</label>
                    <input type="number" id="modal-distributor-penyaluran" class="input-excel" placeholder="0" min="0"
                        oninput="calculateDistributorFields()" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Stok Akhir (Jumlah - Penyaluran)
                        <span class="text-xs text-gray-500">- Otomatis dihitung</span>
                    </label>
                    <input type="number" id="modal-distributor-stok-akhir"
                        class="input-excel read-only-field calculated-field" placeholder="0" readonly tabindex="-1">
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeDistributorModal()" class="btn-excel">Batal</button>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                        💾 Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Global variable
        let products = [];
        let editingProdukIndex = -1;
        let editingDistributorIndex = -1;
        const API_BASE_URL = '/admin/stok';
        const bulanSelect = document.getElementById("modal-bulan");
        const tahunInput = document.getElementById("modal-tahun");
        const namaPeriodeInput = document.getElementById("modal-nama-periode");
        const bulanMap = {
            1: "Jan",
            2: "Feb",
            3: "Mar",
            4: "Apr",
            5: "Mei",
            6: "Jun",
            7: "Jul",
            8: "Agu",
            9: "Sep",
            10: "Okt",
            11: "Nov",
            12: "Des"
        };

        // init
        document.addEventListener('DOMContentLoaded', function () {
            loadData();
            loadDropdowns();
            calculateFields();
            calculateDistributorFields();
            const bulanSelect = document.getElementById('modal-bulan');
            const tahunInput = document.getElementById('modal-tahun');

            if (bulanSelect && tahunInput) {
                bulanSelect.addEventListener('change', generateNamaPeriode);
                tahunInput.addEventListener('input', generateNamaPeriode);

                // Optional: Generate juga saat blur (kehilangan focus)
                tahunInput.addEventListener('blur', generateNamaPeriode);
            }
        });

        function generateNamaPeriode() {
            const bulanSelect = document.getElementById('modal-bulan');
            const tahunInput = document.getElementById('modal-tahun');
            const namaPeriodeInput = document.getElementById('modal-nama-periode');

            const bulanValue = bulanSelect.value;
            const tahunValue = tahunInput.value;

            // Mapping bulan ke 3 karakter pertama
            const bulanMaps = {
                '1': 'Jan',
                '2': 'Feb',
                '3': 'Mar',
                '4': 'Apr',
                '5': 'Mei',
                '6': 'Jun',
                '7': 'Jul',
                '8': 'Agu',
                '9': 'Sep',
                '10': 'Okt',
                '11': 'Nov',
                '12': 'Des'
            };

            // Generate nama periode jika bulan dan tahun sudah dipilih
            if (bulanValue && tahunValue) {
                const bulanNama = bulanMaps[bulanValue];
                const namaPeriode = `${bulanNama}-${tahunValue}`;
                namaPeriodeInput.value = namaPeriode;
            } else {
                namaPeriodeInput.value = '';
            }
        }

        function updateNamaPeriode() {
            generateNamaPeriode();
        }

        function calculateFields() {
            const stokAwal = parseInt(document.getElementById('modal-stok-awal').value) || 0;
            const pengadaan = parseInt(document.getElementById('modal-pengadaan').value) || 0;
            const penyaluran = parseInt(document.getElementById('modal-penyaluran').value) || 0;

            // Calculate Jumlah (Stok Awal + Pengadaan)
            const jumlah = stokAwal + pengadaan;
            document.getElementById('modal-jumlah').value = jumlah;

            // Calculate Stok Akhir (Jumlah - Penyaluran)
            const stokAkhir = jumlah - penyaluran;
            document.getElementById('modal-stok-akhir').value = stokAkhir;

            // Add visual feedback for negative stock
            const stokAkhirField = document.getElementById('modal-stok-akhir');
            if (stokAkhir < 0) {
                stokAkhirField.classList.add('text-red-600', 'border-red-300');
                stokAkhirField.classList.remove('text-green-600');
            } else {
                stokAkhirField.classList.add('text-green-600');
                stokAkhirField.classList.remove('text-red-600', 'border-red-300');
            }
        }

        // Function to calculate fields for Distributor Modal
        function calculateDistributorFields() {
            const stokAwal = parseInt(document.getElementById('modal-distributor-stok-awal').value) || 0;
            const pengadaan = parseInt(document.getElementById('modal-distributor-pengadaan').value) || 0;
            const penyaluran = parseInt(document.getElementById('modal-distributor-penyaluran').value) || 0;

            // Calculate Jumlah (Stok Awal + Pengadaan)
            const jumlah = stokAwal + pengadaan;
            document.getElementById('modal-distributor-jumlah').value = jumlah;

            // Calculate Stok Akhir (Jumlah - Penyaluran)
            const stokAkhir = jumlah - penyaluran;
            document.getElementById('modal-distributor-stok-akhir').value = stokAkhir;

            // Add visual feedback for negative stock
            const stokAkhirField = document.getElementById('modal-distributor-stok-akhir');
            if (stokAkhir < 0) {
                stokAkhirField.classList.add('text-red-600', 'border-red-300');
                stokAkhirField.classList.remove('text-green-600');
            } else {
                stokAkhirField.classList.add('text-green-600');
                stokAkhirField.classList.remove('text-red-600', 'border-red-300');
            }
        }
        // Complete JavaScript functions untuk Laravel backend integration

        async function loadData() {
            try {
                const response = await fetch(`${API_BASE_URL}/data`);
                const data = await response.json();

                products = data.map(product => {
                    product.selected = false;
                    return product;
                });

                renderTable();
                updateStatistics();
                updateLastModified();
            } catch (error) {
                console.error('Error loading data:', error);
                showNotification('Gagal memuat data dari server', 'error');
            }
        }
        // Load dropdown data
        // Load dropdown data - PERBAIKAN
        async function loadDropdowns() {
            try {
                // Load distributors
                const distributors = await fetch("/admin/stok/dropdown/distributor").then(res => res.json());
                const distributorSelect = document.getElementById("distributor-select");
                const modalDistributor = document.getElementById("modal-distributor");

                // KOSONGKAN DULU sebelum menambah data baru
                distributorSelect.innerHTML = '<option value="">Semua Distributor</option>';
                modalDistributor.innerHTML = '<option value="">Pilih Distributor</option>';

                distributors.forEach(d => {
                    distributorSelect.innerHTML += `<option value="${d.nama_distributor}">${d.nama_distributor}</option>`;
                    modalDistributor.innerHTML += `<option value="${d.id}" data-name="${d.nama_distributor}">${d.nama_distributor}</option>`;
                });

                // Load komoditas
                const komoditas = await fetch(`${API_BASE_URL}/dropdown/komoditas`).then(res => res.json());
                const komoditasSelect = document.getElementById("komoditas-select");
                const modalKomoditas = document.getElementById("modal-komoditas");
                const distributorKomoditas = document.getElementById("modal-distributor-komoditas");

                // KOSONGKAN DULU sebelum menambah data baru
                komoditasSelect.innerHTML = '<option value="">Semua Komoditas</option>';
                modalKomoditas.innerHTML = '<option value="">Pilih Komoditas</option>';
                distributorKomoditas.innerHTML = '<option value="">Pilih Komoditas</option>';

                komoditas.forEach(k => {
                    komoditasSelect.innerHTML += `<option value="${k.nama_komoditas}">${k.nama_komoditas}</option>`;
                    modalKomoditas.innerHTML += `<option value="${k.id}" data-name="${k.nama_komoditas}">${k.nama_komoditas}</option>`;
                    distributorKomoditas.innerHTML += `<option value="${k.id}" data-name="${k.nama_komoditas}">${k.nama_komoditas}</option>`;
                });

                // Load periode
                const periode = await fetch(`${API_BASE_URL}/dropdown/periode`).then(res => res.json());
                const periodeSelect = document.getElementById("periode-select");
                const periodeDistributor = document.getElementById("modal-distributor-periode");
                const periodeModal = document.getElementById("modal-periode");

                // KOSONGKAN DULU sebelum menambah data baru
                periodeSelect.innerHTML = '<option value="">Semua Periode</option>';
                periodeDistributor.innerHTML = '<option value="">Pilih Periode</option>';
                periodeModal.innerHTML = '<option value="">Pilih Periode</option>';

                periode.forEach(p => {
                    periodeSelect.innerHTML += `<option value="${p.nama_periode}">${p.nama_periode}</option>`;
                    periodeDistributor.innerHTML += `<option value="${p.id}" data-name="${p.nama_periode}">${p.nama_periode}</option>`;
                    periodeModal.innerHTML += `<option value="${p.id}" data-name="${p.nama_periode}">${p.nama_periode}</option>`;
                });

            } catch (error) {
                console.error('Error loading dropdowns:', error);
                showNotification('Gagal memuat data dropdown', 'error');
            }
        }
        // Update statistics
        async function updateStatistics() {
            try {
                const response = await fetch(`${API_BASE_URL}/statistics`);
                const stats = await response.json();
                document.getElementById('total-products').textContent = stats.total_products;
                document.getElementById('total-stock').textContent = Number(stats.total_stock).toLocaleString('id-ID');
                document.getElementById('total-distributed').textContent = Number(stats.total_distributed).toLocaleString('id-ID');
            } catch (error) {
                console.error('Error loading statistics:', error);
            }
        }

        // Save product - Updated
        async function saveProduct(event) {
            event.preventDefault();
            const isEdit = editingProdukIndex >= 0;

            // Get periode_id
            const periodeSelect = document.getElementById('modal-periode');
            let periodeId;
            if (periodeSelect.value) {
                // Ambil dari value dropdown
                periodeId = periodeSelect.value;
            } else {
                // Jika tidak ada yang dipilih, tampilkan error
                showAlert('error', 'Silakan pilih periode terlebih dahulu');
                return;
            }

            const productData = {
                distributor_id: document.getElementById('modal-distributor').value,
                komoditas_id: document.getElementById('modal-komoditas').value,
                nama_produk: document.getElementById('modal-produk').value,
                satuan: document.getElementById('modal-satuan').value,
                periode_id: periodeId,
                harga: parseFloat(document.getElementById('modal-harga').value || 0),
                stok_awal: parseInt(document.getElementById('modal-stok-awal').value || 0),
                pengadaan: parseInt(document.getElementById('modal-pengadaan').value || 0),
                penyaluran: parseInt(document.getElementById('modal-penyaluran').value || 0),
            };

            // Debug log untuk melihat data yang dikirim
            console.log('Sending data:', productData);

            try {
                let response;
                if (isEdit) {
                    const productId = products[editingProdukIndex].id;
                    console.log('Editing product ID:', productId);

                    response = await fetch(`/admin/stok/${productId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(productData)
                    });
                } else {
                    response = await fetch('/admin/stok', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(productData)
                    });
                }

                const result = await response.json();
                console.log('Server response:', result); // Debug log

                if (response.ok && result.success) {
                    showAlert('success', result.message);
                    closeProdukModal();
                    loadData();
                    editingProdukIndex = -1;
                } else {
                    // Handle validation errors
                    if (result.errors) {
                        let errorMessage = 'Validation errors:\n';
                        Object.keys(result.errors).forEach(key => {
                            errorMessage += `${key}: ${result.errors[key].join(', ')}\n`;
                        });
                        showAlert('error', errorMessage);
                        console.error('Validation errors:', result.errors);
                    } else {
                        showAlert('error', result.message || 'Terjadi kesalahan saat menyimpan data');
                    }
                }
            } catch (error) {
                console.error('Error saving product:', error);
                showAlert('error', 'Gagal menyimpan data: ' + error.message);
            }
        }
        // Save distributor with product - Updated to work with Laravel API
        async function saveDistributor(event) {
            event.preventDefault();

            const distributorData = {
                nama_distributor: document.getElementById('modal-distributor-nama').value,
                komoditas_id: document.getElementById('modal-distributor-komoditas').value,
                nama_produk: document.getElementById('modal-distributor-produk').value,
                periode_id: document.getElementById('modal-distributor-periode').value,
                satuan: document.getElementById('modal-satuan').value,
                harga_produk: parseFloat(document.getElementById('modal-distributor-harga').value || 0),
                stok_awal: parseInt(document.getElementById('modal-distributor-stok-awal').value),
                pengadaan: parseInt(document.getElementById('modal-distributor-pengadaan').value),
                penyaluran: parseInt(document.getElementById('modal-distributor-penyaluran').value),
            };

            try {
                const response = await fetch(`${API_BASE_URL}/create-distributor`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(distributorData)
                });

                const result = await response.json();

                if (result.success) {
                    showAlert('success', result.message);
                    closeDistributorModal();
                    loadData(); // Reload data from server
                    loadDropdowns(); // Reload dropdowns to include new distributor
                } else {
                    showAlert('error', result.message || 'Terjadi kesalahan saat menyimpan data');
                }
            } catch (error) {
                console.error('Error saving distributor:', error);
                showAlert('error', 'Gagal menyimpan data distributor');
            }
        }
        async function savePeriode(event) {
            event.preventDefault();

            const periodeData = {
                bulan: document.getElementById('modal-bulan').value,
                tahun: document.getElementById('modal-tahun').value,
                nama_periode: document.getElementById('modal-nama-periode').value,
            };

            try {
                const response = await fetch(`${API_BASE_URL}/create-periode`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(periodeData)
                });

                const result = await response.json();

                if (result.success) {
                    showAlert('success', result.message);
                    closePeriodeModal();
                    loadData(); // Reload data
                    loadDropdowns(); // Reload dropdowns
                } else {
                    showAlert('error', result.message || 'Terjadi kesalahan saat menyimpan data');
                }
            } catch (error) {
                console.error('Error saving distributor:', error);
                showAlert('error', 'Gagal menyimpan data periode');
            }
        }

        // Delete product - Updated to work with Laravel API
        async function deleteProduct(index) {
            if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
                try {
                    const productId = products[index].id;
                    const response = await fetch(`${API_BASE_URL}/${productId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });

                    const result = await response.json();

                    if (result.success) {
                        showAlert('success', result.message);
                        loadData(); // Reload data from server
                    } else {
                        showAlert('error', 'Gagal menghapus data');
                    }
                } catch (error) {
                    console.error('Error deleting product:', error);
                    showAlert('error', 'Gagal menghapus data');
                }
            }
        }

        // Export to Excel/CSV - Updated to work with Laravel API
        async function exportToExcel() {
            try {
                const response = await fetch(`${API_BASE_URL}/export`);

                if (response.ok) {
                    const blob = await response.blob();
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `data-stok-${new Date().toISOString().split('T')[0]}.csv`;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);

                    showAlert('success', 'Data berhasil diekspor!');
                } else {
                    showAlert('error', 'Gagal mengekspor data');
                }
            } catch (error) {
                console.error('Error exporting data:', error);
                showAlert('error', 'Gagal mengekspor data');
            }
        }

        // Render table with subtotals
        // Render table with grouping by period, then komoditas, then distributor
        // Render table with grouping by period, then komoditas, then distributor
        // Render table with grouping by period, then komoditas, then distributor
        function renderTable() {
            const tbody = document.getElementById('product-table-body');
            tbody.innerHTML = '';

            let filteredProducts = getFilteredProducts();

            // Function to parse periode format "Bulan-Tahun" to Date
            const parsePeriode = (periode) => {
                if (!periode || periode === 'Tidak Ada Periode') return new Date(1900, 0); // Very old date for sorting

                const bulanMap = {
                    // Handle both uppercase and lowercase variations
                    'jan': 0, 'Jan': 0, 'JAN': 0,
                    'feb': 1, 'Feb': 1, 'FEB': 1,
                    'mar': 2, 'Mar': 2, 'MAR': 2,
                    'apr': 3, 'Apr': 3, 'APR': 3,
                    'mei': 4, 'Mei': 4, 'MEI': 4,
                    'jun': 5, 'Jun': 5, 'JUN': 5,
                    'jul': 6, 'Jul': 6, 'JUL': 6,
                    'agu': 7, 'Agu': 7, 'AGU': 7,
                    'sep': 8, 'Sep': 8, 'SEP': 8,
                    'okt': 9, 'Okt': 9, 'OKT': 9,
                    'nov': 10, 'Nov': 10, 'NOV': 10,
                    'des': 11, 'Des': 11, 'DES': 11
                };

                try {
                    const parts = periode.split('-');
                    if (parts.length !== 2) return new Date(1900, 0);

                    const [bulan, tahun] = parts;
                    const bulanIndex = bulanMap[bulan.trim()];
                    const tahunInt = parseInt(tahun.trim());

                    console.log(`Parsing periode: ${periode}, Bulan: ${bulan}, Tahun: ${tahun}, BulanIndex: ${bulanIndex}, TahunInt: ${tahunInt}`);

                    if (bulanIndex !== undefined && !isNaN(tahunInt)) {
                        const date = new Date(tahunInt, bulanIndex);
                        console.log(`Created date: ${date.toISOString()}`);
                        return date;
                    }
                } catch (error) {
                    console.error('Error parsing periode:', periode, error);
                }

                return new Date(1900, 0); // Fallback for invalid format
            };

            // Sort: periode (newest first) → komoditas → distributor → nama produk
            filteredProducts.sort((a, b) => {
                // First by period (newest first - descending order)
                const dateA = parsePeriode(a.periode);
                const dateB = parsePeriode(b.periode);
                if (dateA.getTime() !== dateB.getTime()) {
                    return dateB.getTime() - dateA.getTime(); // Descending order (newest first)
                }

                // Then by komoditas
                if (a.komoditas < b.komoditas) return -1;
                if (a.komoditas > b.komoditas) return 1;

                // Then by distributor
                if (a.distributor < b.distributor) return -1;
                if (a.distributor > b.distributor) return 1;

                // Finally by product name
                if (a.nama < b.nama) return -1;
                if (a.nama > b.nama) return 1;
                return 0;
            });

            // Group by periode → komoditas → distributor
            const groupedByPeriode = {};
            filteredProducts.forEach(p => {
                const periode = p.periode || 'Tidak Ada Periode';
                if (!groupedByPeriode[periode]) groupedByPeriode[periode] = {};
                if (!groupedByPeriode[periode][p.komoditas]) groupedByPeriode[periode][p.komoditas] = {};
                if (!groupedByPeriode[periode][p.komoditas][p.distributor]) groupedByPeriode[periode][p.komoditas][p.distributor] = [];
                groupedByPeriode[periode][p.komoditas][p.distributor].push(p);
            });

            // Helpers untuk agregasi per-satuan
            const makeTotals = () => ({
                stokAwal: new Map(),
                pengadaan: new Map(),
                jumlah: new Map(),
                penyaluran: new Map(),
                stokAkhir: new Map(),
            });

            const add = (map, unit, val) => {
                unit = unit || '-';
                const cur = map.get(unit) || 0;
                map.set(unit, cur + (Number(val) || 0));
            };

            const addProductToTotals = (totals, p) => {
                add(totals.stokAwal, p.satuan, p.stokAwal);
                add(totals.pengadaan, p.satuan, p.pengadaan);
                add(totals.jumlah, p.satuan, p.jumlah);
                add(totals.penyaluran, p.satuan, p.penyaluran);
                add(totals.stokAkhir, p.satuan, p.stokAkhir);
            };

            const mergeTotals = (to, from) => {
                ['stokAwal', 'pengadaan', 'jumlah', 'penyaluran', 'stokAkhir'].forEach(k => {
                    from[k].forEach((v, u) => {
                        to[k].set(u, (to[k].get(u) || 0) + v);
                    });
                });
            };

            const fmt = (map) => {
                if (!map || map.size === 0) return '0';
                return [...map.entries()]
                    .map(([u, v]) => `${Number(v).toLocaleString('id-ID')} ${u}`)
                    .join(' + ');
            };

            // GRAND total (per-satuan)
            let grandTotal = makeTotals();

            // Loop through each period
            for (const periode in groupedByPeriode) {
                // Period header
                const periodRow = document.createElement('tr');
                periodRow.classList.add('bg-blue-100', 'text-gray-800', 'font-semibold');
                periodRow.innerHTML = `
            <td colspan="11" class="text-center py-3 text-base">
                PERIODE: ${periode}
            </td>
        `;
                tbody.appendChild(periodRow);

                let subtotalPeriode = makeTotals();

                // Loop through komoditas in this period
                for (const komoditas in groupedByPeriode[periode]) {
                    let subtotalKomoditas = makeTotals();

                    // Loop through distributors in this komoditas
                    for (const distributor in groupedByPeriode[periode][komoditas]) {
                        let subtotalDistributor = makeTotals();
                        let no = 1; // Reset numbering for each distributor

                        // Display products for this distributor
                        groupedByPeriode[periode][komoditas][distributor].forEach(product => {
                            const originalIndex = products.indexOf(product);
                            const row = document.createElement('tr');
                            row.classList.add('hover:bg-gray-50');
                            row.innerHTML = `
                        <td class="text-center">${no++}</td>
                        <td>${product.distributor}</td>
                        <td>${product.komoditas}</td>
                        <td>${product.nama}</td>
                        <td class="text-center">Rp ${Number(product.harga || 0).toLocaleString('id-ID')}</td>
                        <td class="text-center">${Number(product.stokAwal).toLocaleString('id-ID')} ${product.satuan || ''}</td>
                        <td class="text-center">${Number(product.pengadaan).toLocaleString('id-ID')} ${product.satuan || ''}</td>
                        <td class="text-center">${Number(product.jumlah).toLocaleString('id-ID')} ${product.satuan || ''}</td>
                        <td class="text-center">${Number(product.penyaluran).toLocaleString('id-ID')} ${product.satuan || ''}</td>
                        <td class="text-center">${Number(product.stokAkhir).toLocaleString('id-ID')} ${product.satuan || ''}</td>
                        <td class="text-center">
                            <div class="flex gap-1 justify-center">
                                <button onclick="editProduct(${originalIndex})"
                                    class="text-white bg-green-600 hover:bg-green-700 px-2 py-1 rounded-md text-xs transition-colors">
                                    Edit
                                </button>
                                <button onclick="deleteProduct(${originalIndex})"
                                    class="text-white bg-red-600 hover:bg-red-700 px-2 py-1 rounded-md text-xs transition-colors">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    `;
                            tbody.appendChild(row);

                            // Akumulasi subtotal distributor
                            addProductToTotals(subtotalDistributor, product);
                        });

                        // Subtotal distributor
                        const rowDistributor = document.createElement('tr');
                        rowDistributor.classList.add('bg-gray-100', 'font-semibold');
                        rowDistributor.innerHTML = `
                    <td></td>
                    <td colspan="4" class="text-right italic">Subtotal ${distributor}</td>
                    <td class="text-center">${fmt(subtotalDistributor.stokAwal)}</td>
                    <td class="text-center">${fmt(subtotalDistributor.pengadaan)}</td>
                    <td class="text-center">${fmt(subtotalDistributor.jumlah)}</td>
                    <td class="text-center">${fmt(subtotalDistributor.penyaluran)}</td>
                    <td class="text-center">${fmt(subtotalDistributor.stokAkhir)}</td>
                    <td></td>
                `;
                        tbody.appendChild(rowDistributor);

                        // Merge ke subtotal komoditas
                        mergeTotals(subtotalKomoditas, subtotalDistributor);
                    }

                    // Subtotal komoditas
                    const rowKomoditas = document.createElement('tr');
                    rowKomoditas.classList.add('bg-gray-200', 'font-bold');
                    rowKomoditas.innerHTML = `
                <td></td>
                <td colspan="4" class="text-right">Subtotal ${komoditas}</td>
                <td class="text-center">${fmt(subtotalKomoditas.stokAwal)}</td>
                <td class="text-center">${fmt(subtotalKomoditas.pengadaan)}</td>
                <td class="text-center">${fmt(subtotalKomoditas.jumlah)}</td>
                <td class="text-center">${fmt(subtotalKomoditas.penyaluran)}</td>
                <td class="text-center">${fmt(subtotalKomoditas.stokAkhir)}</td>
                <td></td>
            `;
                    tbody.appendChild(rowKomoditas);

                    // Merge ke subtotal periode
                    mergeTotals(subtotalPeriode, subtotalKomoditas);
                }

                // Subtotal periode
                const rowPeriode = document.createElement('tr');
                rowPeriode.classList.add('bg-blue-100', 'font-bold', 'border-b-2', 'border-blue-300');
                rowPeriode.innerHTML = `
            <td></td>
            <td colspan="4" class="text-right text-blue-800">TOTAL PERIODE ${periode}</td>
            <td class="text-center text-blue-800">${fmt(subtotalPeriode.stokAwal)}</td>
            <td class="text-center text-blue-800">${fmt(subtotalPeriode.pengadaan)}</td>
            <td class="text-center text-blue-800">${fmt(subtotalPeriode.jumlah)}</td>
            <td class="text-center text-blue-800">${fmt(subtotalPeriode.penyaluran)}</td>
            <td class="text-center text-blue-800">${fmt(subtotalPeriode.stokAkhir)}</td>
            <td></td>
        `;
                tbody.appendChild(rowPeriode);

                // Add spacing between periods
                const spacerRow = document.createElement('tr');
                spacerRow.innerHTML = `<td colspan="11" class="py-2"></td>`;
                tbody.appendChild(spacerRow);

                // Merge ke grand total
                mergeTotals(grandTotal, subtotalPeriode);
            }

            // GRAND TOTAL
            const rowGrand = document.createElement('tr');
            rowGrand.classList.add('bg-yellow-200', 'font-extrabold', 'border-2', 'border-yellow-400');
            rowGrand.innerHTML = `
        <td></td>
        <td colspan="4" class="text-right text-yellow-800 text-lg">🏆 GRAND TOTAL KESELURUHAN</td>
        <td class="text-center text-yellow-800">${fmt(grandTotal.stokAwal)}</td>
        <td class="text-center text-yellow-800">${fmt(grandTotal.pengadaan)}</td>
        <td class="text-center text-yellow-800">${fmt(grandTotal.jumlah)}</td>
        <td class="text-center text-yellow-800">${fmt(grandTotal.penyaluran)}</td>
        <td class="text-center text-yellow-800">${fmt(grandTotal.stokAkhir)}</td>
        <td></td>
    `;
            tbody.appendChild(rowGrand);

            // Add summary information
            const summaryRow = document.createElement('tr');
            summaryRow.classList.add('bg-gray-50');
            summaryRow.innerHTML = `
        <td colspan="11" class="text-center py-2 text-sm text-gray-600">
            Menampilkan ${filteredProducts.length} produk dari ${Object.keys(groupedByPeriode).length} periode
        </td>
    `;
            tbody.appendChild(summaryRow);
        }
        // Filter functions
        function getFilteredProducts() {
            const distributor = document.getElementById('distributor-select').value;
            const komoditas = document.getElementById('komoditas-select').value;
            const periode = document.getElementById('periode-select').value;
            const searchTerm = document.getElementById('search-input').value.toLowerCase();

            return products.filter(product => {
                return (!distributor || product.distributor === distributor) &&
                    (!komoditas || product.komoditas === komoditas) &&
                    (!periode || product.periode === periode) &&
                    (!searchTerm || product.nama.toLowerCase().includes(searchTerm));
            });
        }

        function filterData() {
            renderTable();
        }

        function searchProducts() {
            renderTable();
        }

        function clearFilters() {
            document.getElementById('distributor-select').value = '';
            document.getElementById('komoditas-select').value = '';
            document.getElementById('periode-select').value = '';
            document.getElementById('search-input').value = '';
            renderTable();
        }

        // Modal functions
        function openAddProductModal() {
            editingProdukIndex = -1;
            document.getElementById('modal-title').textContent = 'Tambah Produk Baru';
            document.getElementById('productForm').reset();
            calculateFields();
            document.getElementById('productModal').style.display = 'block';
        }

        function openAddDistributorModal() {
            editingDistributorIndex = -1;
            document.getElementById('distributorForm').reset();
            calculateDistributorFields();
            document.getElementById('distributorModal').style.display = 'block';
        }
        function openAddPeriodeModal() {
            document.getElementById('periodeForm').reset();
            generateNamaPeriode();
            document.getElementById('periodeModal').style.display = 'block';
        }

        function closeProdukModal() {
            document.getElementById('productModal').style.display = 'none';
        }

        function closeDistributorModal() {
            document.getElementById('distributorModal').style.display = 'none';
        }
        function closePeriodeModal() {
            document.getElementById('periodeModal').style.display = 'none';
        }

        // Modified edit function to work with server data
        function editProduct(index) {
            editingProdukIndex = index;
            const product = products[index];

            document.getElementById('modal-title').textContent = 'Edit Produk';

            // Set distributor
            const distributorSelect = document.getElementById('modal-distributor');
            for (let option of distributorSelect.options) {
                if (option.getAttribute('data-name') === product.distributor) {
                    option.selected = true;
                    break;
                }
            }
            // Set satuan
            const satuanSelect = document.getElementById('modal-satuan');
            for (let option of satuanSelect.options) {
                if (option.getAttribute('data-name') === product.satuan) {
                    option.selected = true;
                    break;
                }
            }

            // Set komoditas
            const komoditasSelect = document.getElementById('modal-komoditas');
            for (let option of komoditasSelect.options) {
                if (option.getAttribute('data-name') === product.komoditas) {
                    option.selected = true;
                    break;
                }
            }
            const periodeSelect = document.getElementById('modal-periode');
            for (let option of periodeSelect.options) {
                if (product.periode_id && option.value === product.periode_id.toString()) {
                    option.selected = true;
                    break;
                } else if (option.getAttribute('data-name') === product.periode) {
                    option.selected = true;
                    break;
                }
            }

            document.getElementById('modal-produk').value = product.nama;
            document.getElementById('modal-stok-awal').value = product.stokAwal;
            document.getElementById('modal-pengadaan').value = product.pengadaan;
            document.getElementById('modal-penyaluran').value = product.penyaluran;
            document.getElementById('modal-harga').value = product.harga || 0;
            calculateFields();
            document.getElementById('productModal').style.display = 'block';
        }

        async function exportToPdf() {
            try {
                // Get current filter values
                const distributor = document.getElementById('distributor-select').value;
                const komoditas = document.getElementById('komoditas-select').value;
                const periode = document.getElementById('periode-select').value;
                const search = document.getElementById('search-input').value;

                // Build query parameters
                const params = new URLSearchParams();
                if (distributor) params.append('distributor', distributor);
                if (komoditas) params.append('komoditas', komoditas);
                if (periode) params.append('periode', periode);
                if (search) params.append('search', search);

                // Show loading state
                showAlert('info', 'Sedang menggenerate PDF...');

                const response = await fetch(`${API_BASE_URL}/export/pdf?${params.toString()}`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                if (response.ok) {
                    const blob = await response.blob();
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `data-stok-${new Date().toISOString().split('T')[0]}.pdf`;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);

                    showAlert('success', 'PDF berhasil didownload!');
                } else {
                    const errorData = await response.json();
                    showAlert('error', errorData.message || 'Gagal mengekspor PDF');
                }
            } catch (error) {
                console.error('Error exporting PDF:', error);
                showAlert('error', 'Gagal mengekspor PDF: ' + error.message);
            }
        }

        // Alert functions
        function showAlert(type, message) {
            const alertElement = document.getElementById(`alert-${type}`);
            const messageElement = document.getElementById(`${type}-message`);

            messageElement.textContent = message;
            alertElement.style.display = 'block';

            setTimeout(() => {
                alertElement.style.display = 'none';
            }, 3000);
        }

        // Notification system
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${type === 'success' ? 'bg-green-500 text-white' :
                type === 'error' ? 'bg-red-500 text-white' :
                    type === 'warning' ? 'bg-yellow-500 text-black' :
                        'bg-blue-500 text-white'
                }`;
            notification.innerHTML = `
        <div class="flex items-center">
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-xl">&times;</button>
        </div>
    `;

            document.body.appendChild(notification);

            // Auto remove after 3 seconds
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 3000);
        }

        // Update last modified time
        function updateLastModified() {
            const now = new Date();
            const timeString = now.toLocaleString('id-ID');
            document.getElementById('last-updated').textContent = `Terakhir update: ${timeString}`;
        }

        // Close modal when clicking outside
        window.onclick = function (event) {
            const modals = document.getElementsByClassName('modal');
            for (let modal of modals) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            }
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function (event) {
            // Ctrl/Cmd + N for new product
            if ((event.ctrlKey || event.metaKey) && event.key === 'n') {
                event.preventDefault();
                openAddProductModal();
            }

            // Escape to close modal
            if (event.key === 'Escape') {
                closeProdukModal();
                closeDistributorModal();
            }
        });

        // Real-time validation for modal inputs
        document.addEventListener('input', function (event) {
            if (event.target.type === 'number') {
                const value = parseInt(event.target.value) || 0;
                if (value < 0) {
                    event.target.value = 0;
                }
            }
        });
    </script>
</body>

</html>
