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
                    <p class="text-gray-600 mt-2">Perbarui data pelaku usaha</p>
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
                            <input type="text" id="nib" name="nib" required value="{{ $pelaku_usaha->nib }}"
                                class="w-full px-4 py-3 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">No Telepon</label>
                            <input type="text" id="no_telp" name="no_telp" value="{{ $pelaku_usaha->no_telp }}"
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
                        <button type="submit" id="submitForm"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                            Update Data
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                                <path fill="white" stroke="none" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M5 12h14m-6 6l6-6m-6-6l6 6" />
                            </svg>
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
                <path d="M8.5 11.5 11 14l4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke="currentColor"
                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2" fill="none" />
            </svg>
            <span id="notificationMessage">Data berhasil diperbarui!</span>
        </div>
    </div>

    <script>
        let currentStep = 1;
        let editingId = "{{ $pelaku_usaha->id }}";

        document.getElementById('wizardForm').addEventListener('submit', function (e) {
            e.preventDefault();
            if (validateStep1()) submitForm();
        });

        function goToStep(step) {
            document.getElementById('step1').classList.toggle('hidden', step !== 1);
            updateStepIndicators(step);
            currentStep = step;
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

        async function submitForm() {
            document.getElementById('loadingOverlay').classList.remove('hidden');
            try {

                const formData = {
                    nama_pelaku_usaha: document.getElementById('nama_pelaku_usaha').value.trim(),
                    alamat_usaha: document.getElementById('alamat_usaha').value.trim(),
                    nib: document.getElementById('nib').value.trim(),
                    no_telp: document.getElementById('no_telp').value.trim(),
                    tanggal_terbit_oss: document.getElementById('tanggal_terbit_oss').value,
                    _method: 'PUT'
                };

                const response = await fetch(`/admin/pelaku-usaha/${editingId}`, {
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
                    window.location.href = "/admin/pelaku-usaha/";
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
    </script>
</body>

</html>