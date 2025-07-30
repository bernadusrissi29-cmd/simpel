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
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">Data KBLI</h2>
                        <button type="button" id="addKbli"
                            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                            <i class="fas fa-plus"></i>
                            Tambah KBLI
                        </button>
                    </div>

                    <div id="kbliContainer">
                        <!-- KBLI items will be added here -->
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

    <script>
        let currentStep = 1;
        let kbliCount = 0;

        // Initialize form - add first KBLI input
        addKbliInput();

        // Step navigation
        document.getElementById('nextStep1').addEventListener('click', function () {
            if (validateStep1()) {
                goToStep(2);
            }
        });

        document.getElementById('prevStep2').addEventListener('click', function () {
            goToStep(1);
        });

        // Add KBLI input
        document.getElementById('addKbli').addEventListener('click', function () {
            addKbliInput();
        });

        // Form submission
        document.getElementById('wizardForm').addEventListener('submit', function (e) {
            e.preventDefault();
            if (validateStep2()) {
                submitForm();
            }
        });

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
            const kbliInputs = document.querySelectorAll('.kbli-input');
            let isValid = true;

            if (kbliInputs.length === 0) {
                showNotification('Minimal harus ada satu KBLI', 'error');
                return false;
            }

            kbliInputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('border-red-500');
                    isValid = false;
                } else {
                    input.classList.remove('border-red-500');
                }
            });

            if (!isValid) {
                showNotification('Mohon lengkapi semua field KBLI', 'error');
            }

            return isValid;
        }

        function addKbliInput(value = '') {
            kbliCount++;
            const container = document.getElementById('kbliContainer');

            const kbliDiv = document.createElement('div');
            kbliDiv.className = 'kbli-item bg-gray-50 p-4 rounded-lg mb-4';
            kbliDiv.innerHTML = `
                <div class="flex items-start gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Judul KBLI ${kbliCount}</label>
                        <textarea class="kbli-input w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                rows="2" placeholder="Masukkan judul KBLI...">${value}</textarea>
                    </div>
                    <button type="button" class="remove-kbli mt-8 text-red-500 hover:text-red-700 p-2">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;

            container.appendChild(kbliDiv);

            // Add remove functionality
            kbliDiv.querySelector('.remove-kbli').addEventListener('click', function () {
                if (container.children.length > 1) {
                    kbliDiv.remove();
                    updateKbliLabels();
                } else {
                    showNotification('Minimal harus ada satu KBLI', 'error');
                }
            });
        }

        function updateKbliLabels() {
            const kbliItems = document.querySelectorAll('.kbli-item');
            kbliItems.forEach((item, index) => {
                const label = item.querySelector('label');
                label.textContent = `Judul KBLI ${index + 1}`;
            });
            kbliCount = kbliItems.length;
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

                // Add KBLI data
                const kbliInputs = document.querySelectorAll('.kbli-input');
                const kbliData = [];
                kbliInputs.forEach(input => {
                    if (input.value.trim()) {
                        kbliData.push(input.value.trim());
                    }
                });
                formData.append('kbli_data', JSON.stringify(kbliData));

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
