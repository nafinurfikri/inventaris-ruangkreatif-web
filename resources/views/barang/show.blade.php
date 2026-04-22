<x-app-layout>
    <x-slot name="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-2 text-gray-400">/</span>
        <a href="{{ route('barang.index') }}" class="hover:text-gray-700">Data Barang</a>
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-800 font-medium">{{ $barang->nama }}</span>
    </x-slot>

    <div class="max-w-3xl">
            <a href="{{ route('barang.index') }}" class="mb-6 inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke Daftar
            </a>

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-xl font-bold text-gray-800 mb-6">Detail Barang</h1>

            <div class="flex items-center gap-2">
                <a href="{{ route('barang.edit', $barang) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <form action="{{ route('barang.destroy', $barang) }}" method="POST" onsubmit="return confirm('Yakin hapus barang {{ $barang->nama }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Hapus
                    </button>
                </form>
            </div>
        </div>


        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
            <div class="flex flex-col sm:flex-row gap-6">
                <!-- Gambar -->
                <div class="flex-shrink-0">
                    @if($barang->gambar)
                        <img src="{{ asset('storage/' . $barang->gambar) }}" class="w-48 h-48 object-cover rounded-lg border border-gray-200" alt="{{ $barang->nama }}">
                    @else
                        <div class="w-48 h-48 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                </div>

                <!-- Info -->
                <div class="flex-1 space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-[140px_1fr] gap-y-3 gap-x-4">
                        <span class="text-sm font-medium text-gray-500">ID Barang</span>
                        <span class="text-sm text-gray-800 font-mono">{{ $barang->id_barang }}</span>

                        <span class="text-sm font-medium text-gray-500">Nama</span>
                        <span class="text-sm text-gray-800">{{ $barang->nama }}</span>

                        <span class="text-sm font-medium text-gray-500">Kategori</span>
                        <span class="text-sm text-gray-800">{{ $barang->kategori->nama }}</span>

                        <span class="text-sm font-medium text-gray-500">Spesifikasi</span>
                        <span class="text-sm text-gray-800 whitespace-pre-line">{{ $barang->spesifikasi }}</span>

                        <span class="text-sm font-medium text-gray-500">Keterangan</span>
                        <span class="text-sm text-gray-800">{{ $barang->keterangan ?? '-' }}</span>

                        <span class="text-sm font-medium text-gray-500">Kondisi</span>
                        <span><x-badge-kondisi :kondisi="$barang->kondisi" /></span>

                        <span class="text-sm font-medium text-gray-500">Ditambahkan</span>
                        <span class="text-sm text-gray-800">{{ $barang->created_at->format('d M Y, H:i') }}</span>

                        <span class="text-sm font-medium text-gray-500">Terakhir diupdate</span>
                        <span class="text-sm text-gray-800">{{ $barang->updated_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
