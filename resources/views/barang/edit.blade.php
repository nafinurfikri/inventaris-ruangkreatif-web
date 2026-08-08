<x-app-layout>
    <x-slot name="breadcrumb">
        <a href="{{ route('barang.index') }}" class="hover:text-gray-700">Data Barang</a>
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-800 font-medium">Edit Barang</span>
    </x-slot>

    <div class="w-full">
        <a href="{{ route('barang.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Barang
        </a>

        <h1 class="text-xl font-bold text-gray-800 mb-6">Edit Barang: {{ $barang->nama }}</h1>

        <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Left: Image upload with existing preview -->
                <div class="md:col-span-1" x-data='{ preview: {!! $barang->gambar ? json_encode(Storage::url($barang->gambar)) : 'null' !!} }'>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                        <h2 class="text-sm font-semibold text-gray-700 mb-4">Gambar Barang</h2>

                        <div class="mb-3">
                            <div x-show="!preview" class="w-full h-56 bg-gray-50 border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                                <div class="text-center">
                                    <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V7a2 2 0 012-2h6a2 2 0 012 2v9"/></svg>
                                    <p class="text-xs">Klik untuk mengunggah</p>
                                </div>
                            </div>

                            <div x-show="preview" class="mb-3" x-cloak>
                                <img :src="preview" class="w-full h-56 object-cover rounded-lg border border-gray-200" alt="{{ $barang->nama }}">
                            </div>

                            <input type="file" name="gambar" id="gambar" x-ref="gambar" accept="image/jpeg,image/png,image/jpg" class="hidden" @change="preview = URL.createObjectURL($event.target.files[0])">

                            <div class="flex items-center gap-2 mt-3">
                                <button type="button" @click="$refs.gambar.click()" class="px-3 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">Unggah Gambar</button>
                                <button type="button" @click="preview = null; $refs.gambar.value = null; $refs.removeGambar.value = '1';" class="px-3 py-2 bg-white border border-gray-300 text-sm rounded-lg hover:bg-gray-50">Hapus</button>
                            </div>

                            <input type="hidden" name="remove_gambar" value="0" x-ref="removeGambar">

                            <p class="mt-2 text-xs text-gray-500">{{ $barang->gambar ? 'Pilih file untuk mengganti gambar, atau biarkan kosong.' : 'Max 2MB, format JPG/PNG' }}</p>
                            @error('gambar') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Right: Fields -->
                <div class="md:col-span-2">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-4">
                        <h2 class="text-sm font-semibold text-gray-700 mb-4">Informasi Barang</h2>

                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                                <textarea name="spesifikasi" id="spesifikasi" rows="4" class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>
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

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('barang.index') }}" class="px-4 py-2 bg-white text-gray-700 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors">Batal</a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">file_save</span>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
