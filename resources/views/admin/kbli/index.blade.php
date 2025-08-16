<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
        <!-- Header -->
        {{-- navbar --}}
        <header class="mb-3">
            @include('partials.navbar')
        </header>
        @include('partials.header')

        {{-- statistic card --}}
        <div class="bg-white rounded-lg shadow-sm w-full p-6 mb-6">
            <x-statistics-card :data="$stats" />

        </div>
        <!-- Controls Panel -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex flex-wrap gap-4 items-center justify-between">
                <!-- Search -->
                <div class="flex-1 min-w-64">
                    <div class="relative">
                        <input type="text" id="searchInput" placeholder="Cari perusahaan..."
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>


                <!-- Filter -->
                <div class="flex gap-2">
                    <div class="flex gap-2">
                        <div class="relative inline-block text-left" id="filterWrapper">
                            <button type="button" id="filterBtn" class="inline-flex justify-center w-full rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white
               text-sm font-medium text-gray-700 hover:bg-gray-50" aria-expanded="false" aria-haspopup="true">
                                Filter
                                <svg class="-mr-1 ml-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 011.08 1.04l-4.25
                   4.25a.75.75 0 01-1.08 0L5.23 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div id="filterDropdown" class="origin-top-right absolute left-0 md:right-0 mt-2 min-w-96 rounded-md shadow-lg bg-white ring-1
               ring-black ring-opacity-5 hidden z-50 p-4 space-y-4">

                                <!-- Filter Kategori -->
                                <div>
                                    <h3 class="font-semibold text-sm mb-2">Filter Kategori</h3>
                                    <div class="p-2 max-h-40 overflow-y-auto border rounded" id="categoryOptions">
                                        <!-- load via JS -->
                                    </div>
                                </div>
                                <!-- Tombol Reset -->
                                <div class="flex justify-end">
                                    <button id="resetFilterBtn"
                                        class="mt-2 p-2 bg-gray-300 hover:bg-gray-400 rounded text-sm text-gray-900">
                                        Reset Filter
                                    </button>
                                </div>
                            </div>
                        </div>


                        <select id="perPageSelect"
                            class="px-3 py-2 w-42 border text-gray-700 font-medium text-sm border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="10">10 per hal</option>
                            <option value="25">25 per hal</option>
                            <option value="50">50 per hal</option>
                            <option value="100">100 per hal</option>
                        </select>
                    </div>
                </div>
                <!-- Action Buttons -->
                <div class="flex gap-2">
                    <button id="addBtn"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                        <i class="fas fa-plus"></i> Tambah
                    </button>
                    <x-export-excel-btn />
                    <x-export-pdf-btn />
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden font-opensans">
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <button class="flex items-center gap-1 hover:text-gray-700">
                                    <span class="column-header" data-column="no">No</span>
                                </button>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <button class="flex items-center gap-1 hover:text-gray-700"
                                    onclick="sortData('kode_kbli')">
                                    <span class="column-header" data-column="kode_kbli">Kode KBLI</span>
                                    <i class="fas fa-sort text-gray-400"></i>
                                </button>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <button class="flex items-center gap-1 hover:text-gray-700"
                                    onclick="sortData('judul_kbli')">
                                    <span class="column-header" data-column="judul_kbli">Judul KBLI</span>
                                    <i class="fas fa-sort text-gray-400"></i>
                                </button>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody id="dataTable" class="bg-white divide-y divide-gray-200">
                        <!-- Data will be loaded here -->
                    </tbody>
                </table>
            </div>

            <!-- Loading State -->
            <div id="loadingState" class="flex items-center justify-center py-8">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                <span class="ml-2 text-gray-600">Memuat data...</span>
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="hidden text-center py-8">
                <i class="fas fa-inbox text-gray-400 text-4xl mb-4"></i>
                <p class="text-gray-500">Tidak ada data ditemukan</p>
            </div>
        </div>

        <!-- Pagination -->
        <div class="bg-white rounded-lg shadow-sm p-4 mt-6">
            <div class="flex items-center md:justify-between justify-center flex-wrap gap-2">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-sm text-gray-700">Menampilkan</span>
                    <span id="showingInfo" class="text-sm font-medium text-gray-900">1-10 dari 100</span>
                    <span class="text-sm text-gray-700">data</span>
                </div>
                <div id="paginationContainer" class="flex items-center gap-2">
                    <!-- Pagination buttons will be generated here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Add/Edit -->
    <div id="formModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md max-h-[90vh] mx-4 overflow-hidden overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 id="modalTitle" class="text-lg font-semibold">Tambah Data KBLI</h3>
                <button id="closeModal" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="kbliForm" class="overflow-scroll">
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode KBLI</label>
                        <input id="kode_kbli" name="kode_kbli" required type="number"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul KBLI</label>
                        <textarea id="judul_kbli" name="judul_kbli" required rows="2"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" id="cancelBtn"
                        class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                        Batal
                    </button>
                    <button type="submit" id="submitBtn"
                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Global variables
        let currentPage = 1;
        let currentSort = 'kode_kbli';
        let currentSortDirection = 'asc';
        let currentSearch = '';
        let currentFilter = '';
        let currentPerPage = 10;
        let editingId = null;
        let selectedCategories = [];
        let slim;


        // CSRF Token setup
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // filter
        const filterWrapper = document.getElementById('filterWrapper');
        const filterBtn = document.getElementById('filterBtn');
        const filterDropdown = document.getElementById('filterDropdown');
        const resetFilterBtn = document.getElementById('resetFilterBtn');
        const categoryOptions = document.getElementById('categoryOptions');

        // inisialisasi
        document.addEventListener('DOMContentLoaded', function () {
            loadData();
            loadCategoryOptions();
            setupEventListeners();
        });

        resetFilterBtn.addEventListener('click', function () {
            // reset semua checkbox kategori
            const checkboxes = categoryOptions.querySelectorAll('input[type="checkbox"]');
            checkboxes.forEach(cb => cb.checked = false);

            // reset variabel filter
            selectedCategories = []; // kosongkan kategori terpilih
            currentFilter = '';
            currentSearch = ''; // kalau mau reset search juga
            currentPage = 1; // mulai lagi dari page pertama

            // reset input search di UI
            const searchInput = document.getElementById('searchInput');
            if (searchInput) searchInput.value = '';

            // tutup dropdown filter
            filterDropdown.classList.add('hidden');
            filterBtn.setAttribute('aria-expanded', 'false');

            // reload data tanpa filter
            loadData();
        });

        // toggle dropdown
        filterBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            filterDropdown.classList.toggle('hidden');
            const expanded = filterDropdown.classList.contains('hidden') ? 'false' : 'true';
            filterBtn.setAttribute('aria-expanded', expanded);
        });

        document.addEventListener('click', function (e) {
            // if dropdown opened & click not in area wrapper
            if (!filterDropdown.classList.contains('hidden') && !filterWrapper.contains(e.target)) {
                filterDropdown.classList.add('hidden');
                filterBtn.setAttribute('aria-expanded', 'false');
            }
        })

        function closeCategoryDropdown() {
            categoryDropdown.classList.add('hidden');
            categoryFilterBtn.setAttribute('aria-expanded', 'false');
        }

        // Setup event listeners
        function setupEventListeners() {
            // Search
            document.getElementById('searchInput').addEventListener('input', debounce(function (e) {
                currentSearch = e.target.value;
                currentPage = 1;
                loadData();
            }, 300));

            // Per page
            document.getElementById('perPageSelect').addEventListener('change', function (e) {
                currentPerPage = parseInt(e.target.value);
                currentPage = 1;
                loadData();
            });

            // Buttons
            document.getElementById('addBtn').addEventListener('click', showAddModal);
            document.getElementById('exportExcelBtn').addEventListener('click', exportExcel);
            document.getElementById('exportPdfBtn').addEventListener('click', exportPdf);

            // Modal
            document.getElementById('closeModal').addEventListener('click', hideModal);
            document.getElementById('cancelBtn').addEventListener('click', hideModal);
            document.getElementById('kbliForm').addEventListener('submit', handleSubmit);

            // View Modal
            document.getElementById('closeViewModal').addEventListener('click', hideViewModal);
            document.getElementById('closeViewBtn').addEventListener('click', hideViewModal);
        }

        // Load data
        async function loadData() {
            document.getElementById('loadingState').classList.remove('hidden');
            document.getElementById('emptyState').classList.add('hidden');

            try {
                const params = new URLSearchParams({
                    page: currentPage,
                    per_page: currentPerPage,
                    sort_by: currentSort,
                    sort_direction: currentSortDirection,
                    search: currentSearch,
                    categories: selectedCategories.join(',')
                });

                const response = await fetch(`/admin/kbli/data?${params}`);
                const data = await response.json();

                renderTable(data.data);
                renderPagination(data);
                updateShowingInfo(data);

            } catch (error) {
                console.error('Error loading data:', error);
                showNotification('Error loading data', 'error');
            } finally {
                document.getElementById('loadingState').classList.add('hidden');
            }
        }

        // load perusahaan
        // async function loadPerusahaanOptions() {
        //     try {
        //         const response = await fetch('/admin/kbli/options');
        //         if (!response.ok) throw new Error('Gagal mengambil data perusahaan');

        //         const perusahaanList = await response.json();

        //         const select = document.getElementById('perusahaan_id');
        //         select.innerHTML = '<option value="" disabled selected>Pilih perusahaan</option>' +
        //             perusahaanList.map(p => `
        //         <option value="${p.id}">${p.nama_perusahaan}</option>
        //     `).join('');

        //         initSlimSelect();

        //     } catch (error) {
        //         console.error('Gagal load perusahaan:', error);
        //         showNotification('Gagal load perusahaan', 'error');
        //     }
        // }

        // Render table
        function renderTable(data) {
            const tbody = document.getElementById('dataTable');

            if (data.length === 0) {
                tbody.innerHTML = '';
                document.getElementById('emptyState').classList.remove('hidden');
                return;
            }

            const startNumber = (currentPage - 1) * currentPerPage;

            tbody.innerHTML = data.map((item, index) => `
                                                                                                                                                                                                <tr class="hover:bg-gray-50 font-opensans">
                                                                                                                                                                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${startNumber + index + 1}</td>
                                                                                                                                                                                                    <td class="px-6 py-4 column-data" data-column="kode_kbli">
                                                                                                                                                                                                        <div class="text-sm text-gray-900 max-w-xs truncate" title="${item.kode_kbli}">${item.kode_kbli}</div>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                    <td class="px-6 py-4 whitespace-nowrap column-data" data-column="judul_kbli">
                                                                                                                                                                                                        <div class="text-sm font-medium text-gray-900">${item.judul_kbli}</div>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                                                                                                                                                                        <div class="flex gap-2">
                                                                                                                                                                                                            <button onclick="editItem(${item.id})" class="text-indigo-600 hover:text-indigo-900">
                                                                                                                                                                                                                <i class="fas fa-edit"></i>
                                                                                                                                                                                                            </button>
                                                                                                                                                                                                            <button onclick="deleteItem(${item.id})" class="text-red-600 hover:text-red-900">
                                                                                                                                                                                                                <i class="fas fa-trash"></i>
                                                                                                                                                                                                            </button>
                                                                                                                                                                                                        </div>
                                                                                                                                                                                                    </td>
                                                                                                                                                                                                </tr>
                                                                                                                                                                                            `).join('');
        }

        // Render pagination
        function renderPagination(data) {
            const container = document.getElementById('paginationContainer');
            const totalPages = data.last_page;
            const currentPage = data.current_page;

            let html = '';

            // Previous button
            if (currentPage > 1) {
                html += `<button onclick="goToPage(${currentPage - 1})" class="px-3 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">Previous</button>`;
            }

            // Page numbers
            for (let i = Math.max(1, currentPage - 2); i <= Math.min(totalPages, currentPage + 2); i++) {
                if (i === currentPage) {
                    html += `<button class="px-3 py-1 bg-blue-500 text-white rounded">${i}</button>`;
                } else {
                    html += `<button onclick="goToPage(${i})" class="px-3 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">${i}</button>`;
                }
            }

            // Next button
            if (currentPage < totalPages) {
                html += `<button onclick="goToPage(${currentPage + 1})" class="px-3 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">Next</button>`;
            }

            container.innerHTML = html;
        }

        // Update showing info
        function updateShowingInfo(data) {
            const from = data.from || 0;
            const to = data.to || 0;
            const total = data.total || 0;

            document.getElementById('showingInfo').textContent = `${from}-${to} dari ${total}`;
        }

        async function loadCategoryOptions() {
            try {
                const response = await fetch('/admin/kbli/categories');
                const categories = await response.json();

                const container = document.getElementById('categoryOptions');
                container.innerHTML = Object.entries(categories).map(([nama, kode]) => `
            <label class="flex items-center space-x-2">
                <input type="checkbox" value="${kode}" class="category-checkbox">
                <span>${kode} - ${nama}</span>
            </label>
        `).join('');
                // event listeners checkbox
                document.querySelectorAll('.category-checkbox').forEach(checkbox => {
                    checkbox.addEventListener('change', function () {
                        if (this.checked) {
                            selectedCategories.push(this.value);
                        } else {
                            selectedCategories = selectedCategories.filter((y => y !== this.value));
                        }
                        loadData();
                    })
                })
            } catch (error) {
                console.error('Error loading categories: ', error);
            }
        }

        // Sort data
        function sortData(column) {
            if (currentSort === column) {
                currentSortDirection = currentSortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort = column;
                currentSortDirection = 'asc';
            }

            currentPage = 1;
            loadData();
        }

        // Go to page
        function goToPage(page) {
            currentPage = page;
            loadData();
        }

        // Show add modal
        function showAddModal() {
            editingId = null;
            document.getElementById('modalTitle').textContent = 'Tambah Data KBLI';
            document.getElementById('kbliForm').reset();
            document.getElementById('formModal').classList.remove('hidden');
        }

        // Edit item
        async function editItem(id) {
            try {
                const response = await fetch(`/admin/kbli/${id}`);
                const data = await response.json();
                editingId = id;
                document.getElementById('modalTitle').textContent = 'Edit Data KBLI';

                // Fill form
                document.getElementById('kode_kbli').value = data.kode_kbli;
                document.getElementById('judul_kbli').value = data.judul_kbli;

                document.getElementById('formModal').classList.remove('hidden');

            } catch (error) {
                console.error('Error loading item:', error);
                showNotification('Error loading data', 'error');
            }
        }

        // Delete item
        async function deleteItem(id) {
            if (!confirm('Yakin ingin menghapus data ini?')) return;

            try {
                const response = await fetch(`/admin/kbli/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showNotification(result.message, 'success');
                    loadData();
                } else {
                    showNotification('Error deleting data', 'error');
                }

            } catch (error) {
                console.error('Error deleting item:', error);
                showNotification('Error deleting data', 'error');
            }
        }

        // Handle form submit
        async function handleSubmit(e) {
            e.preventDefault();

            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);

            try {
                const url = editingId ? `/admin/kbli/${editingId}` : '/admin/kbli';
                const method = editingId ? 'PUT' : 'POST';

                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (result.success) {
                    showNotification(result.message, 'success');
                    hideModal();
                    loadData();
                } else {
                    showNotification('Error saving data', 'error');
                }

            } catch (error) {
                console.error('Error saving item:', error);
                showNotification('Error saving data', 'error');
            }
        }

        // Hide modal
        function hideModal() {
            document.getElementById('formModal').classList.add('hidden');
            document.getElementById('kbliForm').reset();
            editingId = null;
        }

        // Hide view modal
        function hideViewModal() {
            document.getElementById('viewModal').classList.add('hidden');
        }

        // Export Excel
        function exportExcel() {
            const params = new URLSearchParams({
                search: currentSearch,
                categories: selectedCategories.join(','),
                sort_by: currentSort,
                sort_direction: currentSortDirection,
            });

            window.location.href = `/admin/kbli/export/excel?${params}`;
        }

        // Export PDF
        function exportPdf() {
            const params = new URLSearchParams({
                search: currentSearch,
                categories: selectedCategories.join(','),
                sort_by: currentSort,
                sort_direction: currentSortDirection,
            });

            window.location.href = `/admin/kbli/export/pdf?${params}`;
        }

        // Show notification
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg ${type === 'success' ? 'bg-green-500' :
                type === 'error' ? 'bg-red-500' : 'bg-blue-500'
                } text-white`;
            notification.textContent = message;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        // Format date
        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID');
        }

        // Debounce
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }
    </script>
</body>

</html>