<x-app-layout>
    <x-slot name="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-800 font-medium">Kategori</span>
    </x-slot>

    <div class="w-full">
        <h1 class="text-xl font-bold text-gray-800 mb-6">Kelola Kategori</h1>

        <!-- Form Tambah -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">Tambah Kategori Baru</h2>
            <form action="{{ route('kategori.store') }}" method="POST" class="flex gap-3">
                @csrf
                <div class="flex-1">
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama kategori..." class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                    @error('nama')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">Simpan</button>
            </form>
        </div>

        <!-- Daftar Kategori -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">No</th>
                        <th class="text-left px-5 py-3 font-medium text-gray-600">Nama Kategori</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Jumlah Barang</th>
                        <th class="text-center px-5 py-3 font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kategoris as $index => $kategori)
                        <tr x-data="{ editing: false }">
                            <td class="px-5 py-3 text-gray-600">{{ $index + 1 }}</td>
                            <td class="px-5 py-3">
                                <!-- View Mode -->
                                <span x-show="!editing" class="text-gray-800">{{ $kategori->nama }}</span>

                                <!-- Edit Mode -->
                                <form x-show="editing" action="{{ route('kategori.update', $kategori) }}" method="POST" class="flex gap-2" x-cloak>
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="nama" value="{{ $kategori->nama }}" class="flex-1 rounded border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500 py-1 px-2" required>
                                    <button type="submit" class="text-blue-600 hover:text-blue-800 text-xs font-medium">Simpan</button>
                                    <button type="button" @click="editing = false" class="text-gray-500 hover:text-gray-700 text-xs font-medium">Batal</button>
                                </form>
                            </td>
                            <td class="px-5 py-3 text-center text-gray-600">{{ $kategori->barangs_count }}</td>
                            <td class="px-5 py-3 text-center">
                                <div class="flex items-center justify-center gap-2" x-show="!editing">
                                    <button @click="editing = true" class="text-blue-600 hover:text-blue-800" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <form action="{{ route('kategori.destroy', $kategori) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori {{ $kategori->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-gray-500">
                                Belum ada kategori. Tambahkan kategori pertama di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
