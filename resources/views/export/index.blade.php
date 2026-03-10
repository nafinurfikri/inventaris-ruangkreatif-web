<x-app-layout>
    <x-slot name="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-800 font-medium">Export Excel</span>
    </x-slot>

    <div class="max-w-3xl" x-data="exportPage()">
        <h1 class="text-xl font-bold text-gray-800 mb-6">Export Data Barang</h1>

        <!-- Filter -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-4">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Filter Data</h2>
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <label class="block text-xs text-gray-500 mb-1">Kategori</label>
                    <select x-model="kategoriId" @change="loadPreview()" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-xs text-gray-500 mb-1">Kondisi</label>
                    <select x-model="kondisi" @change="loadPreview()" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Semua Kondisi</option>
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Preview -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-4">
            <div class="px-5 py-3 border-b border-gray-200">
                <h2 class="text-sm font-semibold text-gray-700">Preview Data</h2>
            </div>

            <template x-if="loading">
                <div class="px-5 py-8 text-center text-sm text-gray-500">Memuat data...</div>
            </template>

            <template x-if="!loading && preview.length === 0">
                <div class="px-5 py-8 text-center text-sm text-gray-500">Tidak ada data untuk filter ini.</div>
            </template>

            <template x-if="!loading && preview.length > 0">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="text-left px-5 py-2 font-medium text-gray-600">No</th>
                                <th class="text-left px-5 py-2 font-medium text-gray-600">ID Barang</th>
                                <th class="text-left px-5 py-2 font-medium text-gray-600">Nama</th>
                                <th class="text-left px-5 py-2 font-medium text-gray-600">Kategori</th>
                                <th class="text-left px-5 py-2 font-medium text-gray-600">Kondisi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="(item, idx) in preview" :key="idx">
                                <tr>
                                    <td class="px-5 py-2 text-gray-600" x-text="idx + 1"></td>
                                    <td class="px-5 py-2 font-mono text-gray-800" x-text="item.id_barang"></td>
                                    <td class="px-5 py-2 text-gray-800" x-text="item.nama"></td>
                                    <td class="px-5 py-2 text-gray-600" x-text="item.kategori"></td>
                                    <td class="px-5 py-2 text-gray-600" x-text="item.kondisi"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </template>

            <template x-if="!loading && total > 5">
                <div class="px-5 py-2 text-xs text-gray-500 border-t border-gray-100">
                    ... dan <span x-text="total - 5"></span> barang lainnya
                </div>
            </template>

            <div class="px-5 py-3 border-t border-gray-200 bg-gray-50">
                <span class="text-sm font-medium text-gray-700">Total: <span x-text="total"></span> barang</span>
            </div>
        </div>

        <!-- File Info & Download -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-4">
            <div class="text-sm text-gray-600 mb-4">
                <p class="font-medium text-gray-700 mb-1">📄 File yang akan diunduh:</p>
                <ul class="list-disc list-inside space-y-1 text-xs text-gray-500">
                    <li>Header: Nama aplikasi + tanggal unduh</li>
                    <li>Kolom: No, ID Barang, Nama, Kategori, Spesifikasi, Keterangan, Kondisi</li>
                    <li>Format: .xlsx (Microsoft Excel)</li>
                </ul>
            </div>

            <a :href="downloadUrl" class="inline-flex items-center gap-2 px-6 py-2.5 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors"
               :class="total === 0 ? 'opacity-50 pointer-events-none' : ''">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                📥 Download Excel (.xlsx)
            </a>
        </div>
    </div>

    <script>
        function exportPage() {
            return {
                kategoriId: '',
                kondisi: '',
                preview: [],
                total: 0,
                loading: true,

                init() {
                    this.loadPreview();
                },

                get downloadUrl() {
                    const params = new URLSearchParams();
                    if (this.kategoriId) params.set('kategori_id', this.kategoriId);
                    if (this.kondisi) params.set('kondisi', this.kondisi);
                    return `{{ route('export.download') }}?${params.toString()}`;
                },

                async loadPreview() {
                    this.loading = true;
                    const params = new URLSearchParams();
                    if (this.kategoriId) params.set('kategori_id', this.kategoriId);
                    if (this.kondisi) params.set('kondisi', this.kondisi);

                    try {
                        const res = await fetch(`{{ route('export.preview') }}?${params.toString()}`);
                        const data = await res.json();
                        this.preview = data.preview;
                        this.total = data.total;
                    } catch (e) {
                        this.preview = [];
                        this.total = 0;
                    }
                    this.loading = false;
                }
            };
        }
    </script>
</x-app-layout>
