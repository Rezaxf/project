<x-admin-layout>

<div class="py-6">
<div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

<div class="bg-white shadow-sm rounded-xl p-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                📜 Riwayat Perubahan Aset
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Catatan aktivitas perubahan data aset.
            </p>
        </div>

        <form method="GET"
              action="{{ route('riwayat.index') }}"
              class="flex items-center gap-2">

            <span class="text-sm text-gray-600">Show</span>

            <select name="per_page"
                    onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg text-sm bg-white"
                    style="width: 76px; padding: 8px 32px 8px 12px;">

                @foreach([10, 15, 25, 50, 100] as $jumlah)
                    <option value="{{ $jumlah }}"
                        {{ (int) request('per_page', 15) === $jumlah ? 'selected' : '' }}>
                        {{ $jumlah }}
                    </option>
                @endforeach

            </select>

            <span class="text-sm text-gray-600">entries</span>
        </form>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg font-semibold text-sm">
            {{ session('success') }}
        </div>
    @endif

    @forelse($riwayats as $riwayat)

        <div class="relative pl-8 pb-8 border-l-2 border-gray-200">

            <div class="absolute -left-3 top-0 w-6 h-6 rounded-full
                {{ $riwayat->aksi == 'Tambah' ? 'bg-green-500' : '' }}
                {{ $riwayat->aksi == 'Update' ? 'bg-yellow-500' : '' }}
                {{ $riwayat->aksi == 'Hapus' ? 'bg-red-500' : '' }}
                {{ $riwayat->aksi == 'Upload Foto' ? 'bg-blue-500' : '' }}">
            </div>

            <div class="bg-gray-50 border rounded-xl p-5 shadow-sm">

                <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-3 mb-3">

                    <span class="inline-block px-3 py-1 rounded-lg text-xs font-bold
                        {{ $riwayat->aksi == 'Tambah' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $riwayat->aksi == 'Update' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $riwayat->aksi == 'Hapus' ? 'bg-red-100 text-red-700' : '' }}
                        {{ $riwayat->aksi == 'Upload Foto' ? 'bg-blue-100 text-blue-700' : '' }}">
                        {{ $riwayat->aksi }}
                    </span>

                    <div class="flex items-center gap-3">
                        <span class="text-xs text-gray-500">
                            {{ $riwayat->created_at
                                ? $riwayat->created_at->timezone('Asia/Jakarta')->format('d M Y • H:i')
                                : '-' }}
                        </span>

                        @if(auth()->user()->role === 'admin')
                            <form action="{{ route('riwayat.destroy', $riwayat->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus riwayat ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="px-3 py-1 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-xs font-semibold">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>

                </div>

                <h3 class="font-bold text-gray-800 mb-1">
                    {{ $riwayat->aset->nama_barang ?? 'Aset sudah dihapus' }}
                </h3>

                <p class="text-sm text-gray-600 mb-2">
                    Oleh:
                    <span class="font-semibold text-gray-800">
                        {{ $riwayat->user->name ?? 'User lama / tidak tercatat' }}
                    </span>
                </p>

                <p class="text-sm text-gray-700 mb-3">
                    {{ $riwayat->keterangan ?? '-' }}
                </p>

                @if($riwayat->field)
                    <div class="mt-3 bg-white border rounded-lg p-3 text-sm">

                        <div class="font-semibold text-gray-700 mb-2">
                            Field diubah:
                            <span class="text-blue-700">
                                {{ ucwords(str_replace('_', ' ', $riwayat->field)) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                            <div>
                                <div class="text-xs text-gray-500 mb-1">Nilai Lama</div>
                                <div class="px-3 py-2 bg-red-50 text-red-700 rounded">
                                    {{ $riwayat->nilai_lama ?? '-' }}
                                </div>
                            </div>

                            <div>
                                <div class="text-xs text-gray-500 mb-1">Nilai Baru</div>
                                <div class="px-3 py-2 bg-green-50 text-green-700 rounded">
                                    {{ $riwayat->nilai_baru ?? '-' }}
                                </div>
                            </div>

                        </div>
                    </div>
                @endif

                @if($riwayat->lokasi_lama || $riwayat->lokasi_baru)
                    <p class="text-sm mt-3">
                        📍 Lokasi:
                        <span class="line-through text-gray-400">
                            {{ $riwayat->lokasi_lama ?? '-' }}
                        </span>
                        →
                        <span class="font-semibold">
                            {{ $riwayat->lokasi_baru ?? '-' }}
                        </span>
                    </p>
                @endif

                @if($riwayat->kondisi_lama || $riwayat->kondisi_baru)
                    <p class="text-sm mt-1">
                        ⚙ Kondisi:
                        <span class="line-through text-gray-400">
                            {{ $riwayat->kondisi_lama ?? '-' }}
                        </span>
                        →
                        <span class="font-semibold">
                            {{ $riwayat->kondisi_baru ?? '-' }}
                        </span>
                    </p>
                @endif

            </div>
        </div>

    @empty

        <div class="text-center py-10 text-gray-500">
            Belum ada riwayat aset.
        </div>

    @endforelse

    <div class="mt-6">
        {{ $riwayats->links() }}
    </div>

</div>
</div>
</div>

</x-admin-layout>