<x-app-layout>
    <x-slot name="breadcrumb">
        <span class="text-gray-800 font-medium">Dashboard</span>
    </x-slot>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
            <div class="text-sm font-medium text-gray-500">Total Barang</div>
            <div class="mt-1 text-3xl font-bold text-gray-800">{{ $totalBarang }}</div>
        </div>
        <a href="{{ route('barang.index', ['kondisi' => 'Baik']) }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 hover:border-green-300 transition-colors">
            <div class="text-sm font-medium text-green-600">Baik</div>
            <div class="mt-1 text-3xl font-bold text-green-600">{{ $kondisiCounts['Baik'] }}</div>
        </a>
        <a href="{{ route('barang.index', ['kondisi' => 'Rusak Ringan']) }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 hover:border-amber-300 transition-colors">
            <div class="text-sm font-medium text-amber-600">Rusak Ringan</div>
            <div class="mt-1 text-3xl font-bold text-amber-600">{{ $kondisiCounts['Rusak Ringan'] }}</div>
        </a>
        <a href="{{ route('barang.index', ['kondisi' => 'Rusak Berat']) }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 hover:border-red-300 transition-colors">
            <div class="text-sm font-medium text-red-600">Rusak Berat</div>
            <div class="mt-1 text-3xl font-bold text-red-600">{{ $kondisiCounts['Rusak Berat'] }}</div>
        </a>
    </div>

    <!-- Barang per Kategori -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-6">
        <h2 class="text-sm font-semibold text-gray-800 mb-4">Barang per Kategori</h2>
        @forelse($kategoriCounts as $kategori)
            <div class="flex items-center gap-3 mb-3 last:mb-0">
                <span class="text-sm text-gray-600 w-36 truncate">{{ $kategori->nama }}</span>
                <div class="flex-1 bg-gray-100 rounded-full h-5 overflow-hidden">
                    @if($totalBarang > 0)
                        <div class="bg-blue-500 h-5 rounded-full transition-all" style="width: {{ ($kategori->barangs_count / $totalBarang) * 100 }}%"></div>
                    @endif
                </div>
                <span class="text-sm font-medium text-gray-800 w-8 text-right">{{ $kategori->barangs_count }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-500">Belum ada kategori.</p>
        @endforelse
    </div>

    <!-- Quick Actions -->
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('barang.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Barang
        </a>
        <a href="{{ route('export.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export Excel
        </a>
    </div>
</x-app-layout>
