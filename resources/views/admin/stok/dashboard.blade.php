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
</head>
<body>
    <div class="min-h-screen bg-gray-50 p-4">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="mb-4 lg:mb-0">
                <h1 class="text-3xl font-bold text-gray-800 mb-2 flex items-center">
                    <span class="text-4xl mr-3">📋</span>
                    Data Stok Bahan Pokok
                </h1>
                <p class="text-gray-600">Kelola data stok masuk dan keluar bahan pokok</p>
            </div>
            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                <a href="{{ route('stok.create') }}"
                   class="btn-large bg-blue-600 hover:bg-blue-700 text-white text-center inline-flex items-center justify-center transition-colors">
                    <span class="text-xl mr-2">➕</span>
                    Tambah Data
                </a>
                <button onclick="toggleImportModal()"
                        class="btn-large bg-green-600 hover:bg-green-700 text-white inline-flex items-center justify-center transition-colors">
                    <span class="text-xl mr-2">📥</span>
                    Import Excel
                </button>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <span class="text-xl mr-2">🔍</span>
            Filter Data
        </h2>
        <form method="GET" action="{{ route('stok.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Distributor</label>
                <select name="distributor" class="input-large w-full border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Distributor</option>
                    @foreach($distributors as $distributor)
                    <option value="{{ $distributor->id_distributor }}"
                            {{ request('distributor') == $distributor->id_distributor ? 'selected' : '' }}>
                        {{ $distributor->nama_distributor }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select name="kategori" class="input-large w-full border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id_kategori }}"
                            {{ request('kategori') == $kategori->id_kategori ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Periode</label>
                <select name="periode" class="input-large w-full border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Periode</option>
                    @foreach($periodes as $periode)
                    <option value="{{ $periode->id_periode }}"
                            {{ request('periode') == $periode->id_periode ? 'selected' : '' }}>
                        {{ $periode->bulan }}/{{ $periode->tahun }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit"
                        class="btn-large bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center transition-colors">
                    <span class="text-lg mr-2">🔍</span>
                    Cari
                </button>
                <a href="{{ route('stok.index') }}"
                   class="btn-large bg-gray-500 hover:bg-gray-600 text-white flex items-center justify-center transition-colors">
                    <span class="text-lg mr-2">🔄</span>
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Data -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800 flex items-center">
                <span class="text-xl mr-2">📊</span>
                Daftar Data Stok ({{ $dataStok->total() }} data)
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="table-excel w-full">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Distributor</th>
                        <th>Komoditas</th>
                        <th>Kategori</th>
                        <th>Periode</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Stok Awal</th>
                        <th class="text-right">Pengadaan</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-right">Penyaluran</th>
                        <th class="text-right">Stok Akhir</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataStok as $index => $stok)
                    <tr class="hover:bg-gray-50">
                        <td class="text-center font-medium">{{ $dataStok->firstItem() + $index }}</td>
                        <td class="font-medium">{{ $stok->nama_distributor }}</td>
                        <td>{{ $stok->nama_komoditas }} <span class="text-sm text-gray-500">({{ $stok->satuan }})</span></td>
                        <td><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm">{{ $stok->nama_kategori }}</span></td>
                        <td class="text-center">{{ $stok->bulan }}/{{ $stok->tahun }}</td>
                        <td class="text-right">Rp {{ number_format($stok->harga, 0, ',', '.') }}</td>
                        <td class="text-right text-blue-600 font-medium">{{ number_format($stok->stok_awal, 0, ',', '.') }}</td>
                        <td class="text-right text-green-600 font-medium">{{ number_format($stok->pengadaan, 0, ',', '.') }}</td>
                        <td class="text-right text-purple-600 font-medium">{{ number_format($stok->jumlah, 0, ',', '.') }}</td>
                        <td class="text-right text-red-600 font-medium">{{ number_format($stok->penyaluran, 0, ',', '.') }}</td>
                        <td class="text-right text-yellow-600 font-bold">{{ number_format($stok->stok_akhir, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <div class="flex justify-center space-x-2">
                                <a href="{{ route('stok.edit', $stok->id_stok) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm transition-colors">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('stok.destroy', $stok->id_stok) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Yakin ingin hapus data ini?')"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition-colors">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-8 text-gray-500">
                            <span class="text-4xl">📭</span>
                            <p class="mt-2 text-lg">Tidak ada data stok</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-6 border-t border-gray-200">
            {{ $dataStok->links() }}
        </div>
    </div>
</div>

<!-- Modal Import Excel -->
<div id="importModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <span class="text-xl mr-2">📥</span>
                    Import Data Excel
                </h3>
                <button onclick="toggleImportModal()" class="text-gray-500 hover:text-gray-700 text-2xl">×</button>
            </div>

            <form action="{{ route('stok.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih File Excel</label>
                    <input type="file" name="file" accept=".xlsx,.xls"
                           class="input-large w-full border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-sm text-gray-500 mt-2">Format: .xlsx atau .xls (maksimal 10MB)</p>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                    <h4 class="text-sm font-medium text-yellow-800 mb-2">Format Excel:</h4>
                    <p class="text-sm text-yellow-700">
                        Kolom: ID Distributor | ID Komoditas | ID Periode | Harga | Stok Awal | Pengadaan | Penyaluran
                    </p>
                </div>

                <div class="flex space-x-3">
                    <button type="submit"
                            class="btn-large bg-green-600 hover:bg-green-700 text-white flex-1 transition-colors">
                        <span class="text-lg mr-2">📤</span>
                        Import
                    </button>
                    <button type="button"
                            onclick="toggleImportModal()"
                            class="btn-large bg-gray-500 hover:bg-gray-600 text-white flex-1 transition-colors">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleImportModal() {
    const modal = document.getElementById('importModal');
    modal.classList.toggle('hidden');
}

// Close modal when clicking outside
document.getElementById('importModal').addEventListener('click', function(e) {
    if (e.target === this) {
        toggleImportModal();
    }
});
</script>
</body>
