<x-app-layout>
    <x-slot name="breadcrumb">
        <a href="{{ route('barang.index') }}" class="hover:text-gray-700">Data Barang</a>
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-800 font-medium">Edit Barang</span>
    </x-slot>

    <div class="max-w-2xl">
        <a href="{{ route('barang.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Barang
        </a>

        <h1 class="text-xl font-bold text-gray-800 mb-6">Edit Barang: {{ $barang->nama }}</h1>

        <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Informasi Barang -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-4">
                <h2 class="text-sm font-semibold text-gray-700 mb-4">Informasi Barang</h2>

                <div class="space-y-4">
                    <div>
                        <label for="id_barang" class="block text-sm font-medium text-gray-700 mb-1">ID Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="id_barang" id="id_barang" value="{{ old('id_barang', $barang->id_barang) }}" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        @error('id_barang') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $barang->nama) }}" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                        @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="kategori_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                        <select name="kategori_id" id="kategori_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="spesifikasi" class="block text-sm font-medium text-gray-700 mb-1">Spesifikasi <span class="text-red-500">*</span></label>
                        <textarea name="spesifikasi" id="spesifikasi" rows="3" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>
                        @error('spesifikasi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" rows="2" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">{{ old('keterangan', $barang->keterangan) }}</textarea>
                        @error('keterangan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="kondisi" class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span class="text-red-500">*</span></label>
                        <select name="kondisi" id="kondisi" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>
                            <option value="Baik" {{ old('kondisi', $barang->kondisi) == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Rusak Ringan" {{ old('kondisi', $barang->kondisi) == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            <option value="Rusak Berat" {{ old('kondisi', $barang->kondisi) == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                        @error('kondisi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Gambar -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-6" x-data="{ preview: null }">
                <h2 class="text-sm font-semibold text-gray-700 mb-4">Gambar</h2>

                @if($barang->gambar)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-2">Gambar saat ini:</p>
                        <img src="{{ Storage::url($barang->gambar) }}" class="w-40 h-40 object-cover rounded-lg border border-gray-200" alt="{{ $barang->nama }}">
                    </div>
                @endif

                <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                       @change="preview = URL.createObjectURL($event.target.files[0])">
                <p class="mt-1 text-xs text-gray-500">{{ $barang->gambar ? 'Pilih file untuk mengganti gambar, atau biarkan kosong.' : 'Max 2MB, format JPG/PNG' }}</p>
                @error('gambar') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                <div x-show="preview" class="mt-3" x-cloak>
                    <p class="text-xs text-gray-500 mb-1">Gambar baru:</p>
                    <img :src="preview" class="w-40 h-40 object-cover rounded-lg border border-gray-200" alt="Preview">
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-3">
                <a href="{{ route('barang.index') }}" class="px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors">Batal</a>
                <x-primary-button
                    type="button"
                    class="gap-2"
                    onclick="window.location='{{ route('barang.edit', $barang) }}'"
                >
                    <span class="material-symbols-outlined text-[18px]">file_save</span>
                    Simpan Perubahan
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
