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

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2 .select2-container .select2-container--default .select2-container--focus .select2-container--below .select2-container--open {
            width: 100%;
        }

        .select2-container--default .select2-selection--multiple {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            min-height: 3rem;
            padding: 0.5rem;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #3b82f6;
            border: 1px solid #3b82f6;
            color: white;
            border-radius: 0.375rem;
            padding: 0.25rem 0.5rem;
            margin: 0.125rem;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: white;
            margin-right: 0.5rem;
        }

        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <div class="container max-w-screen-md font-tiktoksans mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Tambah Data Perusahaan</h1>
                    <p class="text-gray-600 mt-2">Lengkapi data perusahaan dan KBLI yang terkait</p>
                </div>
            </div>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-center">
                <div class="flex items-center space-x-4">
                    <!-- Step 1 -->
                    <div class="flex items-center">
                        <div id="step1-indicator"
                            class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center font-semibold">
                            1
                        </div>
                        <span class="ml-2 text-sm font-medium text-blue-600">Data Perusahaan</span>
                    </div>

                    <!-- Connector -->
                    <div class="w-16 h-1 bg-gray-300 rounded">
                        <div id="connector" class="h-full bg-blue-500 rounded transition-all duration-300"
                            style="width: 0%"></div>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex items-center">
                        <div id="step2-indicator"
                            class="w-10 h-10 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-semibold">
                            2
                        </div>
                        <span class="ml-2 text-sm font-medium text-gray-500">Data KBLI</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Container -->
        <div class="bg-white rounded-lg shadow-lg">
            <form id="wizardForm">
                <!-- Step 1: Data Perusahaan -->
                <div id="step1" class="p-8">

                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Data Perusahaan</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Perusahaan *</label>
                            <input type="text" id="nama_perusahaan" name="nama_perusahaan" required
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Usaha *</label>
                            <textarea id="alamat_usaha" name="alamat_usaha" autocomplete required rows="3"
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">NIB *</label>
                            <input type="text" id="nib" name="nib" required
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">No Telepon</label>
                            <input type="text" id="no_telp" name="no_telp"
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Terbit OSS *</label>
                            <input type="date" id="tanggal_terbit_oss" name="tanggal_terbit_oss" required
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <div class="flex justify-between mt-8">
                        <a href="/"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>
                        <button type="button" id="nextStep1"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                            Selanjutnya
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Data KBLI -->
                <div id="step2" class="p-8 hidden">
                    <div class="absolute top-10 right-32">
                        <a href="/"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                            <i class="fas fa-house"></i>
                            Beranda
                        </a>
                    </div>

                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-4">Data KBLI</h2>
                        <p class="text-gray-600 text-sm mb-4">Pilih KBLI yang sesuai dengan bidang usaha perusahaan.
                            Anda dapat memilih lebih dari satu KBLI.</p>

                        <div class="w-full">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih KBLI *</label>
                            <div class="grid">
                                <select id="kbliSelect" name="kbli_ids[]" multiple="multiple" required class="w-full">
                                    <!-- Options will be loaded via AJAX -->
                                </select>
                            </div>
                            <div id="kbliError" class="text-red-500 text-sm mt-1 hidden">
                                Minimal harus memilih satu KBLI
                            </div>
                        </div>

                        <!-- Search and Add New KBLI -->
                        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                            <h3 class="text-sm font-medium text-blue-900 mb-2">Tidak menemukan KBLI yang sesuai?</h3>
                            <p class="text-sm text-blue-700 mb-3">Anda dapat menambahkan KBLI baru ke dalam sistem.</p>
                            <button type="button" id="addNewKbli"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                                <i class="fas fa-plus"></i>
                                Tambah KBLI Baru
                            </button>
                        </div>

                        <!-- Selected KBLI Preview -->
                        <div id="selectedKbliPreview" class="mt-6 hidden">
                            <h3 class="text-sm font-medium text-gray-700 mb-3">KBLI Terpilih:</h3>
                            <div id="selectedKbliList" class="space-y-2">
                                <!-- Selected KBLI will be displayed here -->
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between mt-8">
                        <button type="button" id="prevStep2"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                            <i class="fas fa-arrow-left"></i>
                            Sebelumnya
                        </button>
                        <button type="submit" id="submitForm"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                            <i class="fas fa-save"></i>
                            Simpan Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for Adding New KBLI -->
    <div id="addKbliModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Tambah KBLI Baru</h3>
                <button type="button" id="closeModal" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kode KBLI *</label>
                    <input type="text" id="newKodeKbli"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Contoh: 12345">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul KBLI *</label>
                    <textarea id="newJudulKbli" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Masukkan judul/deskripsi KBLI..."></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button type="button" id="cancelAddKbli"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    Batal
                </button>
                <button type="button" id="saveNewKbli"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                    <i class="fas fa-save"></i>
                    Simpan
                </button>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 flex items-center gap-4">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
            <span class="text-gray-700">Menyimpan data...</span>
        </div>
    </div>

    <!-- Notification -->
    <div id="notification" class="hidden fixed top-4 right-4 z-50">
        <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3">
            <i class="fas fa-check-circle"></i>
            <span id="notificationMessage">Data berhasil disimpan!</span>
        </div>
    </div>

    <!-- jQuery and Select2 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        let currentStep = 1;
        let kbliData = [];

        // Initialize when document is ready
        $(document).ready(function () {
            loadKbliData();
        });

        // Step navigation
        document.getElementById('nextStep1').addEventListener('click', function () {
            if (validateStep1()) {
                goToStep(2);
            }
        });

        document.getElementById('prevStep2').addEventListener('click', function () {
            goToStep(1);
        });

        // Modal events
        document.getElementById('addNewKbli').addEventListener('click', function () {
            document.getElementById('addKbliModal').classList.remove('hidden');
        });

        document.getElementById('closeModal').addEventListener('click', closeModal);
        document.getElementById('cancelAddKbli').addEventListener('click', closeModal);

        document.getElementById('saveNewKbli').addEventListener('click', function () {
            saveNewKbli();
        });

        // Form submission
        document.getElementById('wizardForm').addEventListener('submit', function (e) {
            e.preventDefault();
            if (validateStep2()) {
                submitForm();
            }
        });

        async function loadKbliData() {
            try {
                const response = await fetch('/api/kbli'); // Sesuaikan dengan endpoint API Anda
                const data = await response.json();

                kbliData = data;
                initializeSelect2();
            } catch (error) {
                console.error('Error loading KBLI data:', error);
                // Fallback data for demo
                kbliData = [
                    { id: 1, kode_kbli: '01111', judul_kbli: 'Pertanian padi' },
                    { id: 2, kode_kbli: '01120', judul_kbli: 'Pertanian jagung' },
                    { id: 3, kode_kbli: '10791', judul_kbli: 'Industri roti dan kue kering' },
                    { id: 4, kode_kbli: '47911', judul_kbli: 'Perdagangan eceran melalui internet' },
                    { id: 5, kode_kbli: '62010', judul_kbli: 'Aktivitas pemrograman komputer' }
                ];
                initializeSelect2();
            }
        }

        function initializeSelect2() {
            $('#kbliSelect').select2({
                placeholder: 'Cari dan pilih KBLI...',
                allowClear: true,
                data: kbliData.map(item => ({
                    id: item.id,
                    text: `${item.kode_kbli} - ${item.judul_kbli}`
                }))
            });

            // Handle selection change
            $('#kbliSelect').on('change', function () {
                updateSelectedKbliPreview();
                document.getElementById('kbliError').classList.add('hidden');
            });
        }

        function updateSelectedKbliPreview() {
            const selectedIds = $('#kbliSelect').val();
            const previewContainer = document.getElementById('selectedKbliPreview');
            const listContainer = document.getElementById('selectedKbliList');

            if (selectedIds && selectedIds.length > 0) {
                previewContainer.classList.remove('hidden');

                listContainer.innerHTML = '';
                selectedIds.forEach(id => {
                    const kbli = kbliData.find(item => item.id == id);
                    if (kbli) {
                        const item = document.createElement('div');
                        item.className = 'bg-blue-50 border border-blue-200 rounded-lg p-3';
                        item.innerHTML = `
                            <div class="text-sm font-medium text-blue-900">${kbli.kode_kbli}</div>
                            <div class="text-sm text-blue-700">${kbli.judul_kbli}</div>
                        `;
                        listContainer.appendChild(item);
                    }
                });
            } else {
                previewContainer.classList.add('hidden');
            }
        }

        async function saveNewKbli() {
            const kodeKbli = document.getElementById('newKodeKbli').value.trim();
            const judulKbli = document.getElementById('newJudulKbli').value.trim();

            if (!kodeKbli || !judulKbli) {
                showNotification('Mohon lengkapi kode dan judul KBLI', 'error');
                return;
            }

            try {
                const response = await fetch('/api/kbli', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        kode_kbli: kodeKbli,
                        judul_kbli: judulKbli
                    })
                });

                const result = await response.json();

                if (response.ok) {
                    // Add new KBLI to local data
                    kbliData.push(result.data);

                    // Refresh Select2
                    $('#kbliSelect').empty();
                    $('#kbliSelect').select2({
                        placeholder: 'Cari dan pilih KBLI...',
                        allowClear: true,
                        data: kbliData.map(item => ({
                            id: item.id,
                            text: `${item.kode_kbli} - ${item.judul_kbli}`
                        }))
                    });

                    // Auto-select the new KBLI
                    const currentValues = $('#kbliSelect').val() || [];
                    currentValues.push(result.data.id.toString());
                    $('#kbliSelect').val(currentValues).trigger('change');

                    closeModal();
                    showNotification('KBLI baru berhasil ditambahkan', 'success');
                } else {
                    throw new Error(result.message || 'Gagal menambahkan KBLI');
                }
            } catch (error) {
                console.error('Error saving new KBLI:', error);
                showNotification(error.message || 'Terjadi kesalahan saat menambah KBLI', 'error');
            }
        }

        function closeModal() {
            document.getElementById('addKbliModal').classList.add('hidden');
            document.getElementById('newKodeKbli').value = '';
            document.getElementById('newJudulKbli').value = '';
        }

        function goToStep(step) {
            // Hide all steps
            document.getElementById('step1').classList.add('hidden');
            document.getElementById('step2').classList.add('hidden');

            // Show target step
            document.getElementById('step' + step).classList.remove('hidden');

            // Update indicators
            updateStepIndicators(step);
            currentStep = step;
        }

        function updateStepIndicators(step) {
            const step1Indicator = document.getElementById('step1-indicator');
            const step2Indicator = document.getElementById('step2-indicator');
            const connector = document.getElementById('connector');

            if (step === 1) {
                step1Indicator.className = 'w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center font-semibold';
                step2Indicator.className = 'w-10 h-10 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-semibold';
                connector.style.width = '0%';
            } else {
                step1Indicator.className = 'w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-semibold';
                step1Indicator.innerHTML = '<i class="fas fa-check"></i>';
                step2Indicator.className = 'w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center font-semibold';
                connector.style.width = '100%';
            }
        }

        function validateStep1() {
            const requiredFields = ['nama_perusahaan', 'alamat_usaha', 'nib', 'tanggal_terbit_oss'];
            let isValid = true;

            requiredFields.forEach(field => {
                const element = document.getElementById(field);
                if (!element.value.trim()) {
                    element.classList.add('border-red-500');
                    isValid = false;
                } else {
                    element.classList.remove('border-red-500');
                }
            });

            if (!isValid) {
                showNotification('Mohon lengkapi semua field yang wajib diisi', 'error');
            }

            return isValid;
        }

        function validateStep2() {
            const selectedKbli = $('#kbliSelect').val();

            if (!selectedKbli || selectedKbli.length === 0) {
                document.getElementById('kbliError').classList.remove('hidden');
                showNotification('Minimal harus memilih satu KBLI', 'error');
                return false;
            }

            document.getElementById('kbliError').classList.add('hidden');
            return true;
        }

        async function submitForm() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            loadingOverlay.classList.remove('hidden');

            try {
                const formData = new FormData();

                // Add perusahaan data
                formData.append('nama_perusahaan', document.getElementById('nama_perusahaan').value);
                formData.append('alamat_usaha', document.getElementById('alamat_usaha').value);
                formData.append('nib', document.getElementById('nib').value);
                formData.append('no_telp', document.getElementById('no_telp').value);
                formData.append('tanggal_terbit_oss', document.getElementById('tanggal_terbit_oss').value);

                // Add selected KBLI IDs
                const selectedKbliIds = $('#kbliSelect').val();
                formData.append('kbli_ids', JSON.stringify(selectedKbliIds));

                const response = await fetch('/admin/perusahaan/', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const result = await response.json();

                if (response.ok) {
                    showNotification('Data berhasil disimpan!', 'success');
                    setTimeout(() => {
                        window.location.href = '/admin/perusahaan/';
                    }, 2000);
                } else {
                    throw new Error(result.message || 'Terjadi kesalahan');
                }

            } catch (error) {
                console.error('Error:', error);
                showNotification(error.message || 'Terjadi kesalahan saat menyimpan data', 'error');
            } finally {
                loadingOverlay.classList.add('hidden');
            }
        }

        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const messageElement = document.getElementById('notificationMessage');

            messageElement.textContent = message;

            if (type === 'error') {
                notification.querySelector('div').className = 'bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3';
                notification.querySelector('i').className = 'fas fa-exclamation-circle';
            } else {
                notification.querySelector('div').className = 'bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3';
                notification.querySelector('i').className = 'fas fa-check-circle';
            }

            notification.classList.remove('hidden');

            setTimeout(() => {
                notification.classList.add('hidden');
            }, 5000);
        }
    </script>
</body>

</html>
