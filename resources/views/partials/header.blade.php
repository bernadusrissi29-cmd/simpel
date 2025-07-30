@php
    $pageTitles = [
        'admin.dashboard' => 'Dashboard',
        'admin.perusahaan.index' => 'Data Perusahaan',
        'admin.kbli.index' => 'Data KBLI',
    ];

    $currentRoute = request()->route()->getName();
    $content = $pageTitles[$currentRoute] ?? 'Data Perdagangan';
@endphp
<!-- Header -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <div class="title">
        <h1 class="text-2xl font-bold text-gray-800 mb-1">{{ $content }}</h1>
        <p class="text-gray-600">Dinas Perindustrian dan Perdagangan Kota Kupang</p>
    </div>
</div>
