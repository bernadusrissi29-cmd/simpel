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
                    <h1 class="text-3xl font-bold text-gray-900">Tambah Data Pelaku Usaha</h1>
                    <p class="text-gray-600 mt-2">Lengkapi data pelaku_usaha dan KBLI yang terkait</p>
                </div>
                <a id="berandaBtn" href="/"
                    class="bg-gray-500 hidden hover:bg-gray-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-gray-100" viewBox="0 0 24 24"
                        fill="#f0f0f0">
                        <g fill="none" stroke="#f0f0f0" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                            <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                            <path
                                d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        </g>
                    </svg>
                    Beranda
                </a>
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
                        <span class="ml-2 text-sm font-medium text-blue-600">Data Pelaku Usaha</span>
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
                <!-- Step 1: Data Pelaku Usaha -->
                <div id="step1" class="p-8">

                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Data Pelaku Usaha</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pelaku Usaha *</label>
                            <input type="text" id="nama_pelaku_usaha" name="nama_pelaku_usaha" required
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Usaha *</label>
                            <textarea id="alamat_usaha" name="alamat_usaha" autocomplete required rows="3"
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">NIB *</label>
                            <input type="number" id="nib" name="nib" required
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">No Telepon</label>
                            <input type="number" id="no_telp" name="no_telp"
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
                            <svg class="w-4 h-4 fill-gray-100" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                <path class="fill-gray-100"
                                    d="M7.78 12.53a.75.75 0 0 1-1.06 0L2.47 8.28a.75.75 0 0 1 0-1.06l4.25-4.25a.751.751 0 0 1 1.042.018a.751.751 0 0 1 .018 1.042L4.81 7h7.44a.75.75 0 0 1 0 1.5H4.81l2.97 2.97a.75.75 0 0 1 0 1.06Z" />
                            </svg>
                            Kembali
                        </a>
                        <button type="button" id="nextStep1"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                            Selanjutnya
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="#f0f0f0">
                                <path fill="none" stroke="#f0f0f0" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M5 12h14m-6 6l6-6m-6-6l6 6" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Data KBLI -->
                <div id="step2" class="p-8 hidden">
                    <div class="absolute top-10 right-32">

                    </div>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">Data KBLI</h2>

                    </div>

                    <div id="kbliContainer">
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih KBLI *</label>

                            <!-- Dropdown Checkbox -->
                            <div class="relative">
                                <button type="button" id="kbliDropdownButton"
                                    class="w-full px-4 py-3 text-left bg-white border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    Pilih KBLI (Klik untuk memilih)
                                </button>

                                <!-- Dropdown Content -->
                                <div id="kbliDropdown"
                                    class="hidden absolute z-10 mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg">
                                    <input type="text" id="kbliSearch" placeholder="Cari KBLI..."
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md mb-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <div class="p-2 max-h-60 overflow-scroll">
                                        <div id="kbliOptions" class="space-y-1">
                                            @foreach($kbliOptions as $kbli)
                                                <label
                                                    class="flex items-center px-3 py-2 hover:bg-gray-100 rounded cursor-pointer">
                                                    <input type="checkbox" name="kbli_ids[]" value="{{ $kbli->id }}"
                                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                    <span class="ml-2 text-gray-700">
                                                        <span class="font-semibold">{{ $kbli->kode_kbli }}</span> -
                                                        {{ $kbli->judul_kbli }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Selected KBLI -->
                            <div id="selectedKbli" class="mt-3 space-y-2"></div>
                        </div>
                    </div>

                    <div class="flex justify-between mt-8">
                        <button type="button" id="prevStep2"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="#000000">
                                <path fill="#000000"
                                    d="M7.78 12.53a.75.75 0 0 1-1.06 0L2.47 8.28a.75.75 0 0 1 0-1.06l4.25-4.25a.751.751 0 0 1 1.042.018a.751.751 0 0 1 .018 1.042L4.81 7h7.44a.75.75 0 0 1 0 1.5H4.81l2.97 2.97a.75.75 0 0 1 0 1.06Z" />
                            </svg>
                            Sebelumnya
                        </button>
                        <button type="submit" id="submitForm"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-gray-100" viewBox="0 0 24 24"
                                fill="#f0f0f0">
                                <path fill="#f0f0f0"
                                    d="M21 7v12q0 .825-.588 1.413T19 21H5q-.825 0-1.413-.588T3 19V5q0-.825.588-1.413T5 3h12l4 4Zm-9 11q1.25 0 2.125-.875T15 15q0-1.25-.875-2.125T12 12q-1.25 0-2.125.875T9 15q0 1.25.875 2.125T12 18Zm-6-8h9V6H6v4Z" />
                            </svg>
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
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="#f00038">
                <path fill="#f00038"
                    d="M15.71 8.29a1 1 0 0 0-1.42 0L12 10.59l-2.29-2.3a1 1 0 0 0-1.42 1.42l2.3 2.29l-2.3 2.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l2.29-2.3l2.29 2.3a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.42L13.41 12l2.3-2.29a1 1 0 0 0 0-1.42Zm3.36-3.36A10 10 0 1 0 4.93 19.07A10 10 0 1 0 19.07 4.93Zm-1.41 12.73A8 8 0 1 1 20 12a7.95 7.95 0 0 1-2.34 5.66Z" />
            </svg>
            <span id="notificationMessage">Data berhasil disimpan!</span>
        </div>
    </div>

    <script>
        let currentStep = 1;
        let kbliCount = 0;

        // Step navigation
        document.getElementById('nextStep1').addEventListener('click', function () {
            if (validateStep1()) {
                goToStep(2);
            }
        });

        document.getElementById('prevStep2').addEventListener('click', function () {
            goToStep(1);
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

        // KBLI Dropdown Functionality
        const kbliDropdownButton = document.getElementById('kbliDropdownButton');
        const kbliDropdown = document.getElementById('kbliDropdown');
        const kbliSearch = document.getElementById('kbliSearch');
        const kbliOptions = document.getElementById('kbliOptions');
        const selectedKbli = document.getElementById('selectedKbli');

        // Toggle dropdown
        kbliDropdownButton.addEventListener('click', function () {
            kbliDropdown.classList.toggle('hidden');
            if (!kbliDropdown.classList.contains('hidden')) {
                kbliSearch.focus();
            }
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (event) {
            if (!kbliDropdownButton.contains(event.target) && !kbliDropdown.contains(event.target)) {
                kbliDropdown.classList.add('hidden');
            }
        });

        // Search functionality
        kbliSearch.addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            const labels = kbliOptions.querySelectorAll('label');

            labels.forEach(label => {
                const text = label.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    label.classList.remove('hidden');
                } else {
                    label.classList.add('hidden');
                }
            });
        });

        // Update selected KBLI display
        document.querySelectorAll('input[name="kbli_ids[]"]').forEach(checkbox => {
            checkbox.addEventListener('change', updateSelectedKbli);
        });

        function updateSelectedKbli() {
            const selected = [];
            document.querySelectorAll('input[name="kbli_ids[]"]:checked').forEach(checkbox => {
                const parentLabel = checkbox.closest('label');
                selected.push(parentLabel.textContent.trim());
            });

            if (selected.length > 0) {
                selectedKbli.innerHTML = selected.map(item => `
            <div class="bg-blue-50 border border-blue-200 rounded px-3 py-2 text-sm flex justify-between items-center">
                <span>${item}</span>
                <button type="button" class="text-red-500 hover:text-red-700"
                    data-id="${item}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="#f00038">
                        <path fill="#f00038"
                            d="M15.71 8.29a1 1 0 0 0-1.42 0L12 10.59l-2.29-2.3a1 1 0 0 0-1.42 1.42l2.3 2.29l-2.3 2.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l2.29-2.3l2.29 2.3a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.42L13.41 12l2.3-2.29a1 1 0 0 0 0-1.42Zm3.36-3.36A10 10 0 1 0 4.93 19.07A10 10 0 1 0 19.07 4.93Zm-1.41 12.73A8 8 0 1 1 20 12a7.95 7.95 0 0 1-2.34 5.66Z" />
                    </svg>
                </button>
            </div>
        `).join('');

                // Add remove functionality
                selectedKbli.querySelectorAll('button').forEach(button => {
                    button.addEventListener('click', function () {
                        const itemText = this.getAttribute('data-id');
                        document.querySelectorAll('input[name="kbli_ids[]"]').forEach(checkbox => {
                            const parentLabel = checkbox.closest('label');
                            if (parentLabel.textContent.trim() === itemText) {
                                checkbox.checked = false;
                            }
                        });
                        updateSelectedKbli();
                    });
                });
            } else {
                selectedKbli.innerHTML = '<p class="text-gray-500 text-sm">Belum ada KBLI yang dipilih</p>';
            }
        }

        function updateStepIndicators(step) {
            const step1Indicator = document.getElementById('step1-indicator');
            const step2Indicator = document.getElementById('step2-indicator');
            const connector = document.getElementById('connector');
            const berandaBtn = document.getElementById('berandaBtn');

            if (step === 1) {
                step1Indicator.className = 'w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center font-semibold';
                step2Indicator.className = 'w-10 h-10 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-semibold';
                connector.style.width = '0%';
                berandaBtn.classList.add('hidden');
            } else {
                berandaBtn.classList.remove('hidden');
                step1Indicator.className = 'w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-semibold';
                step1Indicator.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="#f0f0f0"><path fill="#f0f0f0" d="M18.7 7.2c-.4-.4-1-.4-1.4 0l-7.5 7.5l-3.1-3.1c-.4-.4-1-.4-1.4 0c-.4.4-.4 1 0 1.4l3.8 3.8c.2.2.4.3.7.3c.3 0 .5-.1.7-.3l8.2-8.2c.4-.4.4-1 0-1.4z"/></svg>';
                step2Indicator.className = 'w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center font-semibold';
                connector.style.width = '100%';
            }
        }

        function validateStep1() {
            const requiredFields = ['nama_pelaku_usaha', 'alamat_usaha', 'nib', 'tanggal_terbit_oss'];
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
            const checkedKbli = document.querySelectorAll('input[name="kbli_ids[]"]:checked').length;

            if (checkedKbli === 0) {
                showNotification('Mohon pilih minimal satu KBLI', 'error');
                kbliDropdownButton.classList.add('border-red-500');
                return false;
            }

            kbliDropdownButton.classList.remove('border-red-500');
            return true;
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
                // Get all selected KBLI IDs
                const kbliIds = Array.from(document.querySelectorAll('input[name="kbli_ids[]"]:checked'))
                    .map(checkbox => checkbox.value);

                const formData = {
                    nama_pelaku_usaha: document.getElementById('nama_pelaku_usaha').value.trim(),
                    alamat_usaha: document.getElementById('alamat_usaha').value.trim(),
                    nib: document.getElementById('nib').value.trim(),
                    no_telp: document.getElementById('no_telp').value.trim(),
                    tanggal_terbit_oss: document.getElementById('tanggal_terbit_oss').value,
                    kbli_ids: kbliIds
                };

                const response = await fetch('/admin/pelaku-usaha', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Terjadi kesalahan');
                }

                showNotification(data.message || 'Data berhasil disimpan!', 'success');

                // Redirect after 2 seconds
                setTimeout(() => {
                    window.location.href = "/admin/pelaku-usaha";
                }, 2000);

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