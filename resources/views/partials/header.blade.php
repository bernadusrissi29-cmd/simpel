@php
    $pageTitles = [
        'admin.dashboard' => 'Dashboard',
        'admin.pelaku-usaha.index' => 'Data Pelaku Usaha',
        'admin.data-usaha.index' => 'Data Usaha',
        'admin.kbli.index' => 'Data KBLI',
        'admin.stok.index' => 'Data Stok',
        'admin.stok.create' => 'Input Data Stok',
    ];

    $currentRoute = request()->route()->getName();
    $content = $pageTitles[$currentRoute] ?? 'Data Perdagangan';
@endphp
<!-- Header -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6 flex justify-between items-center flex-wrap gap-4">
    <div class="title">
        <h1 class="text-2xl font-bold text-gray-800 mb-1">{{ $content }}</h1>
        <p class="text-gray-600">Dinas Perindustrian dan Perdagangan Kota Kupang</p>
    </div>
    @if(request()->routeIs('admin.data-usaha.index'))
        <div class="relative">
            <input type="file" id="importFileInput" accept=".xlsx,.xls" class="hidden">
            <a href="{{ route('admin.download-template') }}"
                class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
                <svg class="w-4 h-4 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                    <path fill="currentColor"
                        d="M64 0C28.7 0 0 28.7 0 64v384c0 35.3 28.7 64 64 64h256c35.3 0 64-28.7 64-64V160H256c-17.7 0-32-14.3-32-32V0H64zm192 0v128h128L256 0zM155.7 250.2l36.3 51.9l36.3-51.9c7.6-10.9 22.6-13.5 33.4-5.9s13.5 22.6 5.9 33.4L221.3 344l46.4 66.2c7.6 10.9 5 25.8-5.9 33.4s-25.8 5-33.4-5.9L192 385.8l-36.3 51.9c-7.6 10.9-22.6 13.5-33.4 5.9s-13.5-22.6-5.9-33.4l46.3-66.2l-46.4-66.2c-7.6-10.9-5-25.8 5.9-33.4s25.8-5 33.4 5.9z" />
                </svg>
                Template Import Excel
            </a>
        </div>
    @endif
</div>