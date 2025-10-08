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
    <div class="container font-tiktoksans max-w-screen-md mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Data Pelaku Usaha</h1>
                    <p class="text-gray-600 mt-2">Perbarui data pelaku usaha dan KBLI yang terkait</p>
                </div>
            </div>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-center">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center">
                        <div id="step1-indicator"
                            class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center font-semibold">
                            1</div>
                        <span class="ml-2 text-sm font-medium text-blue-600">Data Pelaku Usaha</span>
                    </div>
                    <div class="w-16 h-1 bg-gray-300 rounded">
                        <div id="connector" class="h-full bg-blue-500 rounded transition-all duration-300"
                            style="width: 0%"></div>
                    </div>
                    <div class="flex items-center">
                        <div id="step2-indicator"
                            class="w-10 h-10 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-semibold">
                            2</div>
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
                            <input type="hidden" name="id_perusahaan" value="{{ $pelaku_usaha->id }}">
                            <input type="text" id="nama_pelaku_usaha" name="nama_pelaku_usaha" required
                                value="{{ $pelaku_usaha->nama_pelaku_usaha }}"
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Usaha *</label>
                            <textarea id="alamat_usaha" name="alamat_usaha" required rows="3"
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ $pelaku_usaha->alamat_usaha }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">NIB *</label>
                            <input type="text" id="nib" name="nib" required
                                value="{{ $pelaku_usaha->nib }}"
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">No Telepon</label>
                            <input type="text" id="no_telp" name="no_telp"
                                value="{{ $pelaku_usaha->no_telp }}"
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Terbit OSS *</label>
                            <input type="date" id="tanggal_terbit_oss" name="tanggal_terbit_oss" required
                                value="{{ date('Y-m-d', strtotime($pelaku_usaha->tanggal_terbit_oss)) }}"
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <div class="flex justify-between mt-8">

                <a href="/admin/pelaku-usaha"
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
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path fill="white" stroke="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6 6l6-6m-6-6l6 6"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Data KBLI -->
                <div id="step2" class="p-8 hidden">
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
                                                        {{ in_array($kbli->id, $selectedKbliIds) ? 'checked' : '' }}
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
                            <div id="selectedKbli" class="mt-3 space-y-2">
                                @foreach($selectedKbliOptions as $kbli)
                                    <div class="bg-blue-50 border border-blue-200 rounded px-3 py-2 text-sm flex justify-between items-center">
                                        <span>
                                            <span class="font-semibold">{{ $kbli->kode_kbli }}</span> - {{ $kbli->judul_kbli }}
                                        </span>
                                        <button type="button" class="text-red-500 hover:text-red-700"
                                            data-id="{{ $kbli->id }}">
                                                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="#f00038">
        <path fill="#f00038" d="M15.71 8.29a1 1 0 0 0-1.42 0L12 10.59l-2.29-2.3a1 1 0 0 0-1.42 1.42l2.3 2.29l-2.3 2.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l2.29-2.3l2.29 2.3a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.42L13.41 12l2.3-2.29a1 1 0 0 0 0-1.42Zm3.36-3.36A10 10 0 1 0 4.93 19.07A10 10 0 1 0 19.07 4.93Zm-1.41 12.73A8 8 0 1 1 20 12a7.95 7.95 0 0 1-2.34 5.66Z" />
      </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between mt-8">
                        <button type="button" id="prevStep2"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                            <svg class="w-4 h-4 fill-gray-100" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                <path class="fill-gray-100"
                                    d="M7.78 12.53a.75.75 0 0 1-1.06 0L2.47 8.28a.75.75 0 0 1 0-1.06l4.25-4.25a.751.751 0 0 1 1.042.018a.751.751 0 0 1 .018 1.042L4.81 7h7.44a.75.75 0 0 1 0 1.5H4.81l2.97 2.97a.75.75 0 0 1 0 1.06Z" />
                            </svg> Sebelumnya
                        </button>
                        <button type="submit" id="submitForm"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-gray-100" viewBox="0 0 24 24" fill="#f0f0f0"><path fill="#f0f0f0" d="M21 7v12q0 .825-.588 1.413T19 21H5q-.825 0-1.413-.588T3 19V5q0-.825.588-1.413T5 3h12l4 4Zm-9 11q1.25 0 2.125-.875T15 15q0-1.25-.875-2.125T12 12q-1.25 0-2.125.875T9 15q0 1.25.875 2.125T12 18Zm-6-8h9V6H6v4Z"/></svg> Update Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Loading & Notification -->
    <div id="loadingOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 flex items-center gap-4">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
            <span class="text-gray-700">Memperbarui data...</span>
        </div>
    </div>

    <div id="notification" class="hidden fixed top-4 right-4 z-50">
        <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M8.5 11.5 11 14l4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" fill="none"/>
            </svg>
            <span id="notificationMessage">Data berhasil diperbarui!</span>
        </div>
    </div>

    <script>
        let currentStep = 1;
        let editingId = "{{ $pelaku_usaha->id }}";

        // Step navigation
        document.getElementById('nextStep1').addEventListener('click', () => {
            if (validateStep1()) goToStep(2);
        });
        document.getElementById('prevStep2').addEventListener('click', () => goToStep(1));
        document.getElementById('wizardForm').addEventListener('submit', function (e) {
            e.preventDefault();
            if (validateStep2()) submitForm();
        });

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
        selected.push({
            id: checkbox.value,
            text: parentLabel.textContent.trim()
        });
    });

    if (selected.length > 0) {
        selectedKbli.innerHTML = selected.map(item => `
            <div class="bg-blue-50 border border-blue-200 rounded px-3 py-2 text-sm flex justify-between items-center">
                <span>${item.text}</span>
                <button type="button" class="remove-kbli text-red-500 hover:text-red-700 p-1"
                    data-id="${item.id}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="#f00038">
                        <path fill="#f00038"
                            d="M15.71 8.29a1 1 0 0 0-1.42 0L12 10.59l-2.29-2.3a1 1 0 0 0-1.42 1.42l2.3 2.29l-2.3 2.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l2.29-2.3l2.29 2.3a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.42L13.41 12l2.3-2.29a1 1 0 0 0 0-1.42Zm3.36-3.36A10 10 0 1 0 4.93 19.07A10 10 0 1 0 19.07 4.93Zm-1.41 12.73A8 8 0 1 1 20 12a7.95 7.95 0 0 1-2.34 5.66Z" />
                    </svg>
                </button>
            </div>
        `).join('');

        // Add event listeners for remove buttons
        document.querySelectorAll('.remove-kbli').forEach(button => {
            button.addEventListener('click', function() {
                const kbliId = this.getAttribute('data-id');
                const checkbox = document.querySelector(`input[name="kbli_ids[]"][value="${kbliId}"]`);
                if (checkbox) {
                    checkbox.checked = false;
                    updateSelectedKbli();
                }
            });
        });
    } else {
        selectedKbli.innerHTML = '<p class="text-gray-500 text-sm">Belum ada KBLI yang dipilih</p>';
    }
}
        function goToStep(step) {
            document.getElementById('step1').classList.toggle('hidden', step !== 1);
            document.getElementById('step2').classList.toggle('hidden', step !== 2);
            updateStepIndicators(step);
            currentStep = step;
        }

        function updateStepIndicators(step) {
            const step1 = document.getElementById('step1-indicator');
            const step2 = document.getElementById('step2-indicator');
            const connector = document.getElementById('connector');

            if (step === 1) {
                step1.className = 'w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center font-semibold';
                step1.textContent = '1';
                step2.className = 'w-10 h-10 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-semibold';
                connector.style.width = '0%';
            } else {
                step1.className = 'w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-semibold';
                step1.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="#f0f0f0"><path fill="#f0f0f0" d="M18.7 7.2c-.4-.4-1-.4-1.4 0l-7.5 7.5l-3.1-3.1c-.4-.4-1-.4-1.4 0c-.4.4-.4 1 0 1.4l3.8 3.8c.2.2.4.3.7.3c.3 0 .5-.1.7-.3l8.2-8.2c.4-.4.4-1 0-1.4z"/></svg>';
                step2.className = 'w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center font-semibold';
                connector.style.width = '100%';
            }
        }

        function validateStep1() {
            const fields = ['nama_pelaku_usaha', 'alamat_usaha', 'nib', 'tanggal_terbit_oss'];
            let isValid = true;
            fields.forEach(field => {
                const el = document.getElementById(field);
                if (!el.value.trim()) {
                    el.classList.add('border-red-500');
                    isValid = false;
                } else {
                    el.classList.remove('border-red-500');
                }
            });
            if (!isValid) showNotification('Mohon lengkapi semua field yang wajib diisi', 'error');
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

async function submitForm() {
    document.getElementById('loadingOverlay').classList.remove('hidden');
    try {
        // Get all selected KBLI IDs
        const kbliIds = Array.from(document.querySelectorAll('input[name="kbli_ids[]"]:checked'))
            .map(checkbox => checkbox.value);

        // Pastikan ada minimal satu KBLI terpilih
        if (kbliIds.length === 0) {
            throw new Error('Mohon pilih minimal satu KBLI');
        }

        const formData = {
            nama_pelaku_usaha: document.getElementById('nama_pelaku_usaha').value.trim(),
            alamat_usaha: document.getElementById('alamat_usaha').value.trim(),
            nib: document.getElementById('nib').value.trim(),
            no_telp: document.getElementById('no_telp').value.trim(),
            tanggal_terbit_oss: document.getElementById('tanggal_terbit_oss').value,
            kbli_ids: kbliIds,
            _method: 'PUT'
        };

        const response = await fetch(`/admin/data-usaha/${editingId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Terjadi kesalahan saat menyimpan data');
        }

        showNotification(data.message || 'Data berhasil diperbarui!', 'success');

        // Redirect after 2 seconds
        setTimeout(() => {
            window.location.href = "/admin/data-usaha";
        }, 2000);

    } catch (error) {
        console.error('Error:', error);
        showNotification(error.message || 'Terjadi kesalahan saat memperbarui data', 'error');
    } finally {
        document.getElementById('loadingOverlay').classList.add('hidden');
    }
}
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const messageElement = document.getElementById('notificationMessage');
            messageElement.textContent = message;

            const notifDiv = notification.querySelector('div');
            const iconSvg = notification.querySelector('svg');

            if (type === 'error') {
                notifDiv.className = 'bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3';
                iconSvg.innerHTML = '<path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10s10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5l1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/><path fill="currentColor" d="M12 7c.55 0 1 .45 1 1v4c0 .55-.45 1-1 1s-1-.45-1-1V8c0-.55.45-1 1-1zm0 8c.55 0 1 .45 1 1s-.45 1-1 1s-1-.45-1-1s.45-1 1-1z"/>';
            } else {
                notifDiv.className = 'bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3';
                iconSvg.innerHTML = '<path d="M8.5 11.5 11 14l4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" fill="none"/>';
            }

            notification.classList.remove('hidden');
            setTimeout(() => notification.classList.add('hidden'), 5000);
        }

        // Initialize selected KBLIs
        document.addEventListener('DOMContentLoaded', function() {
            updateSelectedKbli();
        });
    </script>
</body>
</html>
