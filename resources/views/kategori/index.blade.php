<x-app-layout>
    <x-slot name="breadcrumb">
        <span class="text-gray-800 font-medium">Kategori</span>
    </x-slot>

    <div class="w-full">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h1 class="text-xl font-bold text-gray-800">Kelola Kategori</h1>
            <button type="button" @click="$dispatch('open-modal', 'add-kategori')" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Kategori
            </button>
        </div>

        <!-- Modal untuk tambah kategori -->
        <x-modal name="add-kategori" :show="false" maxWidth="md" focusable>
            <div class="px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-900">Tambah Kategori</h2>
            </div>
            <form action="{{ route('kategori.store') }}" method="POST" class="px-6 pb-6">
                @csrf
                <div>
                    <x-input-label for="nama_kategori" value="Nama Kategori" />
                    <x-text-input id="nama_kategori" name="nama" type="text" class="mt-2 block w-full" placeholder="Tambah Kategori..." required />
                </div>
                <div class="mt-5 flex items-center justify-end gap-2">
                    <x-secondary-button type="button" @click="$dispatch('close-modal', 'add-kategori')">Batal</x-secondary-button>
                    <x-primary-button>Simpan</x-primary-button>
                </div>
            </form>
        </x-modal>

       <!-- Search & Filter -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-4">
            <form action="{{ route('kategori.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Kategori..." class="w-full pl-10 pr-4 py-2 rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">Cari</button>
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
                        <tr>
                            <td class="px-5 py-3 text-gray-600">{{ $index + 1 }}</td>
                            <td class="px-5 py-3">
                                <span class="text-gray-800">{{ $kategori->nama }}</span>
                            </td>
                            <td class="px-5 py-3 text-center text-gray-600">{{ $kategori->barangs_count }}</td>
                            <td class="px-5 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" @click="$dispatch('open-modal', 'edit-kategori-{{ $kategori->id }}')" class="text-blue-600 hover:text-blue-800" title="Edit">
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

                                <!-- Modal untuk edit kategori -->
                                <x-modal name="edit-kategori-{{ $kategori->id }}" :show="false" maxWidth="md" focusable>
                                    <div class="px-6 py-4 text-left">
                                        <h2 class="text-lg font-semibold text-gray-900">Edit Kategori</h2>
                                    </div>
                                    <form action="{{ route('kategori.update', $kategori) }}" method="POST" class="px-6 pb-6 text-left">
                                        @csrf
                                        @method('PUT')
                                        <div>
                                            <x-input-label for="nama_kategori_{{ $kategori->id }}" value="Nama Kategori" />
                                            <x-text-input id="nama_kategori_{{ $kategori->id }}" name="nama" type="text" class="mt-2 block w-full" value="{{ $kategori->nama }}" x-on:open-modal.window="$event.detail == 'edit-kategori-{{ $kategori->id }}' ? setTimeout(() => $el.select(), 50) : null" required />
                                        </div>
                                        <div class="mt-5 flex items-center justify-end gap-2">
                                            <x-secondary-button type="button" @click="$dispatch('close-modal', 'edit-kategori-{{ $kategori->id }}')">Batal</x-secondary-button>
                                            <x-primary-button>Simpan</x-primary-button>
                                        </div>
                                    </form>
                                </x-modal>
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
