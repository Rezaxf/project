<x-admin-layout>

<x-slot name="header">
    <h2 class="text-xl font-semibold text-gray-700">
        Data Aset
    </h2>
</x-slot>

<div class="py-6">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

<div class="bg-white shadow-sm rounded-xl p-6">

{{-- HEADER --}}
<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">

    <h3 class="text-xl font-bold text-gray-800">
        Data Aset {{ request('status') === 'trash' ? '(Kotak Sampah)' : '' }}
    </h3>

    <div class="flex flex-wrap gap-2 justify-end">
        @if(auth()->user()->role == 'admin')
            @if(request('status') === 'trash')
                <a href="{{ route('aset.index') }}"
                   class="px-5 py-2 bg-gray-600 text-white rounded-xl
                          hover:bg-gray-700 transition font-bold text-sm
                          shadow text-center">
                    📋 Kembali ke Daftar Aset
                </a>
            @else
                <a href="{{ route('aset.index', ['status' => 'trash']) }}"
                   class="px-5 py-2 bg-red-600 text-white rounded-xl
                          hover:bg-red-700 transition font-bold text-sm
                          shadow text-center">
                    🗑️ Kotak Sampah
                </a>
            @endif
        @endif

        @if(in_array(auth()->user()->role, ['admin','staff']) && request('status') !== 'trash')
            <a href="{{ route('aset.create') }}"
               class="px-5 py-2 bg-blue-600 text-white rounded-xl
                      hover:bg-blue-700 transition font-bold text-sm
                      shadow text-center">
                + Tambah Aset
            </a>
        @endif
    </div>

</div>

{{-- ICON FUNCTION --}}
@php
function getIcon($jenis) {
    return match($jenis) {
        'Laptop' => '💻',
        'PC' => '🖥️',
        'Server' => '🗄️',
        'Router' => '📡',
        'Switch' => '🔀',
        'Access Point' => '📶',
        'Hub' => '🔌',
        'Repeater' => '📡',
        'Printer' => '🖨️',
        'Scanner' => '📠',
        'Storage' => '💾',
        'Kabel' => '🔗',
        'Lainnya' => '📦',
        default => '📁'
    };
}
@endphp

{{-- KATEGORI --}}
<div class="flex flex-wrap gap-2 mb-6">

    @foreach($jenisList as $jenis)
        <a href="{{ route('aset.index', array_merge(
            request()->except('page'),
            ['jenis_barang' => $jenis]
        )) }}"
           class="flex items-center gap-2 px-3 py-2 rounded-lg
                  text-xs md:text-sm font-semibold shadow transition
                  {{ request('jenis_barang') == $jenis
                        ? 'bg-blue-600 text-white'
                        : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">

            <span>{{ getIcon($jenis) }}</span>
            <span>{{ $jenis }}</span>
        </a>
    @endforeach

</div>

{{-- FILTER --}}
<form method="GET"
      action="{{ route('aset.index') }}"
      class="mb-6">

    <div class="grid grid-cols-1 md:grid-cols-5 gap-3">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama, kode, SKU..."
               class="border rounded-lg px-4 py-2 text-sm">

        <select name="merk_tipe"
                class="border rounded-lg px-4 py-2 text-sm">

            <option value="">Semua Merk</option>

            @foreach($merks as $merk)
                <option value="{{ $merk }}"
                    {{ request('merk_tipe') == $merk ? 'selected' : '' }}>
                    {{ $merk }}
                </option>
            @endforeach

        </select>

        {{-- FILTER RUANGAN --}}
        <select name="ruangan"
                class="border rounded-lg px-4 py-2 text-sm">

            <option value="">Semua Ruangan</option>

            @foreach(
                \App\Models\Aset::select('ruangan')
                    ->whereNotNull('ruangan')
                    ->where('ruangan', '<>', '')
                    ->distinct()
                    ->orderBy('ruangan')
                    ->pluck('ruangan')
                as $ruang
            )
                <option value="{{ $ruang }}"
                    {{ request('ruangan') == $ruang ? 'selected' : '' }}>
                    {{ $ruang }}
                </option>
            @endforeach

        </select>

        <input type="hidden"
               name="jenis_barang"
               value="{{ request('jenis_barang') }}">

        <input type="hidden"
               name="per_page"
               value="{{ request('per_page', 15) }}">

        <input type="hidden"
               name="status"
               value="{{ request('status') }}">

        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white
                       rounded-lg px-4 py-2 text-sm font-semibold">
            Filter
        </button>

        <a href="{{ request('status') === 'trash' ? route('aset.index', ['status' => 'trash']) : route('aset.index') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white
                  rounded-lg px-4 py-2 text-sm text-center font-semibold">
            Reset
        </a>

    </div>
</form>

{{-- SUCCESS --}}
@if(session('success'))
    <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
@endif

{{-- SHOW ENTRIES --}}
<div class="flex justify-start items-center mb-4">

    <form method="GET"
          action="{{ route('aset.index') }}"
          class="flex items-center gap-2">

        @foreach(request()->except(['per_page', 'page']) as $key => $value)
            @if(is_scalar($value) && $value !== '')
                <input type="hidden"
                       name="{{ $key }}"
                       value="{{ $value }}">
            @endif
        @endforeach

        <label for="per_page"
               class="text-sm text-gray-600 whitespace-nowrap">
            Show
        </label>

        <select id="per_page"
                name="per_page"
                onchange="this.form.submit()"
                class="border border-gray-300 rounded-lg text-sm bg-white"
                style="width: 76px; padding: 8px 32px 8px 12px;">

            @foreach([10, 15, 25, 50, 100] as $jumlah)
                <option value="{{ $jumlah }}"
                    {{ (int) request('per_page', 15) === $jumlah
                        ? 'selected'
                        : '' }}>
                    {{ $jumlah }}
                </option>
            @endforeach

        </select>

        <span class="text-sm text-gray-600 whitespace-nowrap">
            entries
        </span>

    </form>

</div>

{{-- TABLE --}}
<div class="overflow-x-auto">

<table class="min-w-[1500px] w-full text-sm border-collapse">

<thead class="bg-gray-50">

<tr class="text-left text-gray-600">
    <th class="py-3 px-4 whitespace-nowrap">Nama</th>
    <th class="py-3 px-4 whitespace-nowrap">Kode</th>
    <th class="py-3 px-4 whitespace-nowrap">SKU</th>
    <th class="py-3 px-4 whitespace-nowrap">Jenis</th>
    <th class="py-3 px-4 whitespace-nowrap">Merk</th>
    <th class="py-3 px-4 whitespace-nowrap">Harga</th>
    <th class="py-3 px-4 whitespace-nowrap">Tanggal Perolehan</th>
    <th class="py-3 px-4 whitespace-nowrap">Tahun Perolehan</th>
    <th class="py-3 px-4 whitespace-nowrap">Ruangan / Lokasi</th>
    <th class="py-3 px-4 whitespace-nowrap">Kondisi</th>
    <th class="py-3 px-4 text-center whitespace-nowrap">Foto</th>
    <th class="py-3 px-4 text-center whitespace-nowrap">Aksi</th>
</tr>

</thead>

<tbody class="divide-y">

@forelse($asets as $aset)

<tr class="hover:bg-gray-50">

    <td class="px-4 py-3 font-medium text-gray-900">
        {{ $aset->nama_barang }}
    </td>

    <td class="px-4 py-3 whitespace-nowrap">
        {{ $aset->kode_barang }}
    </td>

    <td class="px-4 py-3 text-blue-600 font-bold whitespace-nowrap">
        {{ $aset->kode_sku ?? '-' }}
    </td>

    <td class="px-4 py-3 whitespace-nowrap">
        <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-xs font-semibold">
            {{ $aset->jenis_barang ?? '-' }}
        </span>
    </td>

    <td class="px-4 py-3">
        {{ $aset->merk_tipe ?? '-' }}
    </td>

    <td class="px-4 py-3 font-semibold whitespace-nowrap">
        Rp {{ number_format($aset->harga ?? 0, 0, ',', '.') }}
    </td>

    <td class="px-4 py-3 whitespace-nowrap">
        {{ $aset->tanggal_perolehan
            ? \Carbon\Carbon::parse($aset->tanggal_perolehan)->format('d-m-Y')
            : '-'
        }}
    </td>

    <td class="px-4 py-3 whitespace-nowrap">
        {{ $aset->tanggal_perolehan
            ? \Carbon\Carbon::parse($aset->tanggal_perolehan)->format('Y')
            : '-'
        }}
    </td>

    {{-- 🔥 TAMPILAN RUANGAN, GEDUNG, LANTAI, DAN PJ YANG BENAR --}}
    <td class="px-4 py-3 whitespace-nowrap">
        <div class="font-bold text-gray-800">{{ $aset->ruangan ?? '-' }}</div>
        <div class="text-xs text-gray-500 mt-0.5">
            {{ $aset->gedung ?? 'Gedung A10' }} - {{ $aset->lantai ?? '-' }}
        </div>
        @if($aset->pj_ruangan)
            <div class="text-[10px] text-gray-400 mt-1 uppercase font-semibold">
                👤 PJ: {{ $aset->pj_ruangan }}
            </div>
        @endif
    </td>

    <td class="px-4 py-3 whitespace-nowrap">
        <span class="px-2 py-1 text-xs rounded font-bold
            {{ $aset->kondisi == 'Baik' ? 'bg-green-100 text-green-700' : '' }}
            {{ $aset->kondisi == 'Rusak' ? 'bg-red-100 text-red-700' : '' }}
            {{ $aset->kondisi == 'Perbaikan' ? 'bg-yellow-100 text-yellow-700' : '' }}">
            {{ $aset->kondisi ?? '-' }}
        </span>
    </td>

    <td class="px-4 py-3 text-center">
        @if($aset->fotos->count())
            <img src="{{ asset('storage/' . $aset->fotos->first()->path) }}"
                 alt="Foto {{ $aset->nama_barang }}"
                 class="w-10 h-10 rounded object-cover mx-auto shadow-sm"
                 loading="lazy">
        @else
            <span class="text-gray-400">-</span>
        @endif
    </td>

    <td class="px-4 py-3 text-center whitespace-nowrap">
        <div class="flex justify-center gap-2">
            @if(request('status') === 'trash')
                @if(auth()->user()->role == 'admin')
                    <form action="{{ route('aset.restore', $aset->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="px-2 py-1 bg-green-600 hover:bg-green-700 text-white rounded text-xs shadow-sm">
                            Pulihkan
                        </button>
                    </form>

                    <form action="{{ route('aset.force-delete', $aset->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus permanen aset ini? Tindakan ini tidak dapat dibatalkan!')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-2 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-xs shadow-sm">
                            Hapus Permanen
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('aset.show', $aset->id) }}"
                   class="px-2 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded text-xs shadow-sm">
                    Detail
                </a>

                @if(in_array(auth()->user()->role, ['admin','staff']))
    <a href="{{ route('aset.edit', $aset->id) }}"
       class="px-2 py-1 bg-green-600 hover:bg-green-700 text-white rounded text-xs shadow-sm">
        Edit
    </a>
@endif

                @if(auth()->user()->role == 'admin')
                    <button type="button"
                            onclick="openDeleteModal(
                                '{{ $aset->id }}',
                                '{{ addslashes($aset->nama_barang) }}',
                                '{{ route('aset.destroy', $aset->id) }}'
                            )"
                            class="px-2 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-xs shadow-sm">
                        Hapus
                    </button>
                @endif
            @endif
        </div>
    </td>

</tr>

@empty

<tr>
    <td colspan="12"
        class="text-center py-8 text-gray-500 bg-gray-50/50">
        <div class="flex flex-col items-center justify-center">
            <span class="text-4xl mb-2">📭</span>
            <span class="font-medium text-lg">Belum ada data aset</span>
            <span class="text-sm">Silakan tambah atau import data aset terlebih dahulu.</span>
        </div>
    </td>
</tr>

@endforelse

</tbody>

</table>

</div>

{{-- PAGINATION --}}
<div class="mt-6">
    {{ $asets->links() }}
</div>

</div>
</div>
</div>

{{-- MODAL HAPUS ASET --}}
<div id="modalHapusAset"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 p-6">

        <h3 class="text-lg font-bold text-gray-800 mb-1">⚠️ Konfirmasi Hapus Aset</h3>
        <p class="text-sm text-gray-500 mb-4">
            Anda akan menghapus aset: <strong id="modalNamaAset" class="text-gray-800"></strong>
        </p>

        <form id="formHapusAset" method="POST">
            @csrf
            @method('DELETE')

            <div class="mb-4">
                <label for="sk_nomor"
                       class="block text-sm font-semibold text-gray-700 mb-1">
                    Nomor SK <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="sk_nomor"
                       name="sk_nomor"
                       placeholder="Masukkan nomor SK penghapusan aset"
                       required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2
                              text-sm focus:outline-none focus:ring-2 focus:ring-red-400
                              focus:border-red-400 transition">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button"
                        onclick="closeDeleteModal()"
                        class="px-4 py-2 text-sm font-semibold text-gray-700
                               bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 text-sm font-semibold text-white
                               bg-red-600 hover:bg-red-700 rounded-lg transition">
                    🗑️ Hapus Aset
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    function openDeleteModal(id, nama, actionUrl) {
        document.getElementById('modalNamaAset').textContent = nama;
        document.getElementById('formHapusAset').action = actionUrl;
        document.getElementById('sk_nomor').value = '';
        document.getElementById('modalHapusAset').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('modalHapusAset').classList.add('hidden');
    }

    document.getElementById('modalHapusAset').addEventListener('click', function (e) {
        if (e.target === this) closeDeleteModal();
    });
</script>

</x-admin-layout>