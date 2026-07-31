<x-app-layout>
    <x-slot name="breadcrumb">
        <a href="{{ route('barang.index') }}" class="hover:text-gray-700"
            >Data Barang</a
        >
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-800 font-medium">{{ $barang->nama }}</span>
    </x-slot>

    <a
        href="{{ route('barang.index') }}"
        class="mb-6 inline-flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700"
    >
        <svg
            class="w-4 h-4"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15 19l-7-7 7-7"
            />
        </svg>
        Kembali ke Daftar
    </a>
    {{--
    <div class="max-w-3xl">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
            <div class="flex flex-col sm:flex-row gap-6">
                <!-- Gambar -->
                <div class="flex-shrink-0">
                    @if($barang->gambar)
                    <img
                        src="{{ asset('storage/' . $barang->gambar) }}"
                        class="w-48 h-48 object-cover rounded-lg border border-gray-200"
                        alt="{{ $barang->nama }}"
                    />
                    @else
                    <div
                        class="w-48 h-48 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center"
                    >
                        <svg
                            class="w-16 h-16 text-gray-300"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                        </svg>
                    </div>
                    @endif
                </div>

                <!-- Info -->
                <div class="flex-1 space-y-3">
                    <div
                        class="grid grid-cols-1 sm:grid-cols-[140px_1fr] gap-y-3 gap-x-4"
                    >
                        <span class="text-sm font-medium text-gray-500"
                            >ID Barang</span
                        >
                        <span class="text-sm text-gray-800 font-mono"
                            >{{ $barang->id_barang }}</span
                        >

                        <span class="text-sm font-medium text-gray-500"
                            >Nama</span
                        >
                        <span class="text-sm text-gray-800"
                            >{{ $barang->nama }}</span
                        >

                        <span class="text-sm font-medium text-gray-500"
                            >Kategori</span
                        >
                        <span class="text-sm text-gray-800"
                            >{{ $barang->kategori->nama }}</span
                        >

                        <span class="text-sm font-medium text-gray-500"
                            >Spesifikasi</span
                        >
                        <span class="text-sm text-gray-800 whitespace-pre-line"
                            >{{ $barang->spesifikasi }}</span
                        >

                        <span class="text-sm font-medium text-gray-500"
                            >Keterangan</span
                        >
                        <span class="text-sm text-gray-800"
                            >{{ $barang->keterangan ?? '-' }}</span
                        >

                        <span class="text-sm font-medium text-gray-500"
                            >Kondisi</span
                        >
                        <span
                            ><x-badge-kondisi :kondisi="$barang->kondisi"
                        /></span>

                        <span class="text-sm font-medium text-gray-500"
                            >Ditambahkan</span
                        >
                        <span class="text-sm text-gray-800"
                            >{{ $barang->created_at->format('d M Y, H:i')
                            }}</span
                        >

                        <span class="text-sm font-medium text-gray-500"
                            >Terakhir diupdate</span
                        >
                        <span class="text-sm text-gray-800"
                            >{{ $barang->updated_at->format('d M Y, H:i')
                            }}</span
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
    --}}

        <!-- Item Detail Header -->
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left: Image -->
            <div class="w-full lg:w-2/5 flex-shrink-0">
                <div
                    class="relative aspect-[4/3] rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm group"
                >
                    @if($barang->gambar)
                        <button
                            type="button"
                            class="absolute inset-0 w-full h-full"
                            @click="$dispatch('open-modal', 'image-preview')"
                            aria-label="Lihat gambar {{ $barang->nama }}"
                        >
                            <img
                                src="{{ asset('storage/' . $barang->gambar) }}"
                                alt="{{ $barang->nama }}"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />
                        </button>
                    @else
                        <div
                            class="absolute inset-0 flex items-center justify-center bg-gray-100"
                        >
                            <svg
                                class="w-16 h-16 text-gray-300"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                />
                            </svg>
                        </div>
                    @endif
                </div>
                @if($barang->gambar)
                    <x-modal name="image-preview" :show="false" maxWidth="2xl" focusable>
                        <div class="p-4 sm:p-6">
                            <div class="flex items-center justify-end mb-4">
                                <button
                                    type="button"
                                    class="text-gray-500 hover:text-gray-700"
                                    @click="$dispatch('close-modal', 'image-preview')"
                                    aria-label="Tutup"
                                >
                                    <span class="material-symbols-outlined text-[20px]">close</span>
                                </button>
                            </div>
                            <img
                                src="{{ asset('storage/' . $barang->gambar) }}"
                                alt="{{ $barang->nama }}"
                                class="w-full h-auto max-h-[75vh] object-contain rounded-lg"
                            />
                        </div>
                    </x-modal>
                @endif
            </div>
            <!-- Right: Details -->
            <div class="flex-1 flex flex-col justify-center">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2
                            class="text-3xl font-bold text-slate-900 dark:text-white leading-tight mb-2"
                        >
                            {{ $barang->nama }}
                        </h2>
                        <div
                            class="flex items-center gap-3 text-sm text-slate-500 dark:text-slate-400"
                        >
                            <span
                                class="flex items-center gap-1 bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded"
                            >
                                <span
                                    class="material-symbols-outlined text-[16px]"
                                    >qr_code_2</span
                                >
                                ID: #{{ $barang->id_barang }}
                            </span>
                            <span class="flex items-center gap-1">
                                <span
                                    class="material-symbols-outlined text-[16px]"
                                    >category</span
                                >
                                {{ $barang->kategori->nama }}
                            </span>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <x-primary-button
                            type="button"
                            class="gap-2"
                            onclick="window.location='{{ route('barang.edit', $barang) }}'"
                        >
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                            Edit
                        </x-primary-button>
                        <form
                            action="{{ route('barang.destroy', $barang) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin hapus barang {{ $barang->nama }}?')"
                        >
                            @csrf
                            @method('DELETE')
                            <x-danger-button class="gap-2">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                Hapus
                            </x-danger-button>
                        </form>
                    </div>
                </div>
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden"
                >
                    <div
                        class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-200 dark:divide-slate-700"
                    >
                        <!-- Column 1 -->
                        <div class="p-6 space-y-6">
                            <div>
                                <dt
                                    class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1"
                                >
                                    Spesifikasi
                                </dt>
                                <dd
                                    class="text-base font-semibold text-slate-900 dark:text-white"
                                >
                                    {{ $barang->spesifikasi }}
                                </dd>
                            </div>
                            <div>
                                <dt
                                    class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1"
                                >
                                    Keterangan
                                </dt>
                                <dd
                                    class="text-base font-semibold text-slate-900 dark:text-white"
                                >
                                    {{ $barang->keterangan }}
                                </dd>
                            </div>
                            <div>
                                <dt
                                    class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1"
                                >
                                    Kondisi
                                </dt>
                                <dd
                                    class="flex items-center text-base font-semibold text-slate-900 dark:text-white"
                                >
                                    <x-badge-kondisi :kondisi="$barang->kondisi" />
                                </dd>
                            </div>
                        </div>
                        <!-- Column 2 -->
                        <div class="p-6 space-y-6">
                            <div>
                                <dt
                                    class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1"
                                >
                                    Ditambahkan
                                </dt>
                                <dd
                                    class="text-base font-semibold text-slate-900 dark:text-white"
                                >
                                    {{ $barang->created_at->format('d M Y, H:i')}}
                                </dd>
                            </div>
                            <div>
                                <dt
                                    class="text-sm font-medium text-slate-500 dark:text-slate-400 mb-1"
                                >
                                    Terakhir diupdate
                                </dt>
                                <dd
                                    class="text-base font-semibold text-slate-900 dark:text-white"
                                >
                                    {{ $barang->updated_at->format('d M Y, H:i')}}
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</x-app-layout>
