<x-admin-layout>

<x-slot name="header">
    <h2 class="text-xl font-semibold text-gray-700">
        Edit Aset
    </h2>
</x-slot>

<div class="py-6">
<div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

<div class="bg-white shadow-sm rounded-xl p-6">

<div class="flex items-center justify-between mb-6">
    <h3 class="text-xl font-bold text-gray-800">
        Edit Data Aset
    </h3>

    <a href="{{ route('aset.index') }}"
       class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition text-sm font-semibold">
        Kembali
    </a>
</div>

{{-- ERROR VALIDATION --}}
@if ($errors->any())
    <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg text-sm">
        <div class="font-bold mb-2">Terjadi kesalahan:</div>
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('aset.update', $aset->id) }}"
      method="POST"
      enctype="multipart/form-data"
      class="space-y-5">
    @csrf
    @method('PUT')

    {{-- NAMA BARANG --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Nama Barang
        </label>
        <input type="text"
               name="nama_barang"
               value="{{ old('nama_barang', $aset->nama_barang) }}"
               class="w-full border rounded-lg px-4 py-2"
               required>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        {{-- KODE BARANG --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Kode Barang
            </label>
            <input type="text"
                   name="kode_barang"
                   value="{{ old('kode_barang', $aset->kode_barang) }}"
                   class="w-full border rounded-lg px-4 py-2"
                   required>
        </div>

        {{-- KODE SKU --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Kode SKU
            </label>
            <input type="text"
                   name="kode_sku"
                   value="{{ old('kode_sku', $aset->kode_sku) }}"
                   class="w-full border rounded-lg px-4 py-2">
        </div>

        {{-- NUP --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                NUP
            </label>
            <input type="text"
                   name="nup"
                   value="{{ old('nup', $aset->nup) }}"
                   class="w-full border rounded-lg px-4 py-2">
        </div>

        {{-- MERK --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Merk / Tipe
            </label>
            <input type="text"
                   name="merk_tipe"
                   value="{{ old('merk_tipe', $aset->merk_tipe) }}"
                   class="w-full border rounded-lg px-4 py-2">
        </div>

        {{-- JUMLAH --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Jumlah
            </label>
            <input type="number"
                   name="jumlah"
                   value="{{ old('jumlah', $aset->jumlah ?? 1) }}"
                   class="w-full border rounded-lg px-4 py-2">
        </div>

        {{-- HARGA --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Harga
            </label>
            <input type="number"
                   name="harga"
                   value="{{ old('harga', $aset->harga) }}"
                   class="w-full border rounded-lg px-4 py-2"
                   required>
        </div>
    </div>

    {{-- SPESIFIKASI --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Spesifikasi
        </label>
        <input type="text"
               name="spesifikasi"
               value="{{ old('spesifikasi', $aset->spesifikasi) }}"
               class="w-full border rounded-lg px-4 py-2">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        
        {{-- CARA PEROLEHAN --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Cara Perolehan
            </label>
            <input type="text"
                   name="cara_perolehan"
                   value="{{ old('cara_perolehan', $aset->cara_perolehan) }}"
                   class="w-full border rounded-lg px-4 py-2">
        </div>

        {{-- TANGGAL PEROLEHAN --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Tanggal Perolehan
            </label>
            <input type="date"
                   name="tanggal_perolehan"
                   value="{{ old('tanggal_perolehan', $aset->tanggal_perolehan) }}"
                   class="w-full border rounded-lg px-4 py-2">
        </div>

        {{-- JENIS BARANG --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Jenis Barang
            </label>
            <select name="jenis_barang" class="w-full border rounded-lg px-4 py-2">
                <option value="">-- Pilih Jenis Barang --</option>
                @foreach($jenisList as $jenis)
                    <option value="{{ $jenis }}" {{ old('jenis_barang', $aset->jenis_barang) == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                @endforeach
                <option value="Lainnya" {{ old('jenis_barang', $aset->jenis_barang) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>

        {{-- KONDISI --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Kondisi
            </label>
            <select name="kondisi" class="w-full border rounded-lg px-4 py-2">
                <option value="">-- Pilih Kondisi --</option>
                <option value="Baik" {{ old('kondisi', $aset->kondisi) == 'Baik' ? 'selected' : '' }}>Baik</option>
                <option value="Perbaikan" {{ old('kondisi', $aset->kondisi) == 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                <option value="Rusak" {{ old('kondisi', $aset->kondisi) == 'Rusak' ? 'selected' : '' }}>Rusak</option>
            </select>
        </div>
    </div>

    {{-- LOKASI KAMPUS (PENGGANTI KECAMATAN & MAPS) --}}
    <div class="mt-8 pt-4 border-t">
        <h3 class="text-lg font-bold text-gray-700 mb-4">
            Lokasi Aset Kampus
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-4">
            {{-- GEDUNG --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Gedung
                </label>
                <input type="text"
                       name="gedung"
                       value="{{ old('gedung', $aset->gedung ?? 'Gedung A10') }}"
                       class="w-full border rounded-lg px-4 py-2 bg-gray-50"
                       required>
            </div>

            {{-- LANTAI --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Lantai
                </label>
                <select name="lantai" class="w-full border rounded-lg px-4 py-2" required>
                    <option value="">-- Pilih Lantai --</option>
                    <option value="Lantai 1" {{ old('lantai', $aset->lantai) == 'Lantai 1' ? 'selected' : '' }}>Lantai 1</option>
                    <option value="Lantai 2" {{ old('lantai', $aset->lantai) == 'Lantai 2' ? 'selected' : '' }}>Lantai 2</option>
                    <option value="Lantai 3" {{ old('lantai', $aset->lantai) == 'Lantai 3' ? 'selected' : '' }}>Lantai 3</option>
                </select>
            </div>

            {{-- RUANGAN --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Ruangan / Lab
                </label>
                <input type="text"
                       name="ruangan"
                       value="{{ old('ruangan', $aset->ruangan) }}"
                       placeholder="Contoh: Lab Komputasi"
                       class="w-full border rounded-lg px-4 py-2"
                       required>
            </div>

            {{-- PJ RUANGAN --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Penanggung Jawab / Laboran
                </label>
                <input type="text"
                       name="pj_ruangan"
                       value="{{ old('pj_ruangan', $aset->pj_ruangan) }}"
                       placeholder="Contoh: Pak Budi"
                       class="w-full border rounded-lg px-4 py-2">
            </div>
        </div>
    </div>

    {{-- FOTO LAMA --}}
    <div class="mt-8 pt-4 border-t">
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Foto Saat Ini
        </label>
        @if($aset->fotos->count())
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-4">
                @foreach($aset->fotos as $foto)
                    <img src="{{ asset('storage/'.$foto->path) }}"
                         alt="Foto {{ $aset->nama_barang }}"
                         class="rounded shadow object-cover h-32 w-full">
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-500 mb-4">
                Belum ada foto aset.
            </p>
        @endif
    </div>

    {{-- FOTO BARU --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Tambah Foto Baru
        </label>
        <input type="file"
               name="foto[]"
               multiple
               accept="image/*"
               class="w-full border rounded-lg px-4 py-2 bg-white">
    </div>

    {{-- BUTTON --}}
    <div class="pt-4">
        <button type="submit"
                class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-bold">
            Simpan Perubahan
        </button>
    </div>

</form>

</div>
</div>
</div>

</x-admin-layout>