<x-app-layout>
    <x-slot name="breadcrumb">
        <span class="text-gray-800 font-medium">Dashboard</span>
    </x-slot>

    <!-- Stats Card -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
              <!-- Stat 1: Total Items -->
              <div class="bg-surface-light rounded-xl p-6 border border-slate-200 shadow-sm relative overflow-hidden group hover:border-primary/30 transition-colors">
                <div
                  class="absolute right-0 top-0 h-24 w-24 bg-primary/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                <div class="relative z-10">
                  <div class="flex items-center gap-2 text-slate-500 text-sm font-medium mb-2">
                    <span class="material-symbols-outlined text-[20px]">dataset</span>
                    Total Barang
                  </div>
                  <div class="flex items-end gap-3">
                    <span class="text-3xl font-bold text-slate-900">{{ $totalBarang }}</span>
                  </div>
                </div>
              </div>
              <!-- Stat 2: Baik -->
              <a href="{{ route('barang.index', ['kondisi' => 'Baik']) }}" class="bg-surface-light rounded-xl p-6 border border-slate-200 shadow-sm relative overflow-hidden group hover:border-green-500/30 transition-colors">
                <div class="absolute right-0 top-0 h-24 w-24 bg-green-500/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                <div class="relative z-10">
                  <div class="flex items-center gap-2 text-slate-500 text-sm font-medium mb-2">
                    <span class="material-symbols-outlined text-[20px] text-green-600">check_circle</span>
                    Baik
                  </div>
                  <div class="flex items-end gap-3">
                    <span class="text-3xl font-bold text-slate-900">{{ $kondisiCounts['Baik'] }}</span>
                  </div>
                </div>
              </a>
              <!-- Stat 3: Rusak Ringan -->
              <a href="{{ route('barang.index', ['kondisi' => 'Rusak Ringan']) }}" class="bg-surface-light rounded-xl p-6 border border-slate-200 shadow-sm relative overflow-hidden group hover:border-amber-500/30 transition-colors">
                <div class="absolute right-0 top-0 h-24 w-24 bg-amber-500/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                <div class="relative z-10">
                  <div class="flex items-center gap-2 text-slate-500 text-sm font-medium mb-2">
                    <span class="material-symbols-outlined text-[20px] text-amber-500">warning</span>
                    Rusak Ringan
                  </div>
                  <div class="flex items-end gap-3">
                    <span class="text-3xl font-bold text-slate-900">{{ $kondisiCounts['Rusak Ringan'] }}</span>
                  </div>
                </div>
              </a>
              <!-- Stat 4: Rusak Berat -->
              <a href="{{ route('barang.index', ['kondisi' => 'Rusak Berat']) }}" class="bg-surface-light rounded-xl p-6 border border-slate-200 shadow-sm relative overflow-hidden group hover:border-red-500/30 transition-colors">
                <div
                  class="absolute right-0 top-0 h-24 w-24 bg-red-500/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
                <div class="relative z-10">
                  <div class="flex items-center gap-2 text-slate-500 text-sm font-medium mb-2">
                    <span class="material-symbols-outlined text-[20px] text-red-500">error</span>
                    Rusak Berat
                  </div>
                  <div class="flex items-end gap-3">
                    <span class="text-3xl font-bold text-slate-900">{{ $kondisiCounts['Rusak Berat'] }}</span>
                  </div>
                </div>
              </a>
            </div>

    <!-- Barang per Kategori -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-6">

    <div class="flex justify-between items-center mb-5">
        <h2 class="text-sm font-semibold text-gray-800">
        Barang per Kategori
        </h2>
        <span class="text-xs font-medium bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full">
        Total: {{ $totalBarang }} barang
        </span>
    </div>

    <div class="space-y-4">
        @forelse($kategoriCounts as $kategori)
        @php
            // Menghindari error division by zero
            $percentage = $totalBarang > 0 ? ($kategori->barangs_count / $totalBarang) * 100 : 0;

            // Hierarki Visual: Top 3 menggunakan biru gelap, sisanya biru pudar
            $barColor = $loop->index < 3 ? 'bg-blue-600' : 'bg-blue-300';
        @endphp

        <div>
            <div class="flex justify-between items-center mb-1.5">
            <span class="text-sm font-medium text-gray-700 truncate pr-4">
                {{ $kategori->nama }}
            </span>
            <span class="text-sm font-bold text-gray-900">
                {{ $kategori->barangs_count }}
            </span>
            </div>

            <div class="w-full bg-gray-100 rounded-full h-2">
            <div
                class="{{ $barColor }} h-2 rounded-full transition-all duration-500 ease-out"
                style="width: {{ $percentage }}%"
            ></div>
            </div>
        </div>

        @empty
        <div class="text-center py-6">
            <p class="text-sm text-gray-500">Belum ada data barang di kategori apa pun.</p>
        </div>
        @endforelse
    </div>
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
