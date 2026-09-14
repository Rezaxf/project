<x-admin-layout>

<style>
@media print {
    body * {
        visibility: hidden;
    }

    body.print-qr #printQrArea,
    body.print-qr #printQrArea * {
        visibility: visible;
    }

    body.print-sticker #printStickerArea,
    body.print-sticker #printStickerArea * {
        visibility: visible;
    }

    body.print-qr #printQrArea,
    body.print-sticker #printStickerArea {
        position: absolute;
        left: 0;
        top: 0;
        margin: 0;
        box-shadow: none !important;
    }

    body.print-qr #printQrArea {
        width: 80mm;
        padding: 8mm;
    }

    body.print-sticker #printStickerArea {
        width: 35mm;
        height: 35mm;
        padding: 2mm;
    }

    .no-print {
        display: none !important;
    }

    @page {
        margin: 5mm;
    }
}

.qr-box {
    position: relative;
    width: 180px;
    height: 180px;
    margin: 0 auto;
}

.qr-box svg {
    width: 180px;
    height: 180px;
    display: block;
}

.qr-logo {
    position: absolute;
    left: 50%;
    top: 50%;
    width: 30px;
    height: 30px;
    transform: translate(-50%, -50%);
    background: #ffffff;
    padding: 3px;
    border-radius: 4px;
}

.sticker-qr-box {
    position: relative;
    width: 32mm;
    height: 32mm;
}

.sticker-qr-box svg {
    width: 32mm;
    height: 32mm;
    display: block;
}

.sticker-qr-logo {
    position: absolute;
    left: 50%;
    top: 50%;
    width: 6mm;
    height: 6mm;
    transform: translate(-50%, -50%);
    background: #ffffff;
    padding: 1mm;
    border-radius: 1mm;
}
</style>

@php
    $qrUrl = $aset->kode_sku
        ? route('aset.show.sku', $aset->kode_sku)
        : route('aset.show', $aset->id);

    $logoQr = asset('images/logo-wonogiri.png');
@endphp

<div class="py-6">
<div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

<div class="bg-white shadow-sm rounded-xl p-8">

<h2 class="text-2xl font-bold text-gray-800 mb-6">
    Detail Aset
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">

    {{-- DETAIL ASET --}}
    <div>
        <h3 class="font-bold text-gray-700 mb-4">
            Informasi Aset
        </h3>

        <div class="space-y-3 text-sm text-gray-700">

            <p>
                <span class="font-semibold">Nama Barang:</span>
                {{ $aset->nama_barang }}
            </p>

            <p>
                <span class="font-semibold">Kode Barang:</span>
                {{ $aset->kode_barang }}
            </p>

            <p>
                <span class="font-semibold">NUP:</span>
                {{ $aset->nup ?? '-' }}
            </p>

            <p>
                <span class="font-semibold">SKU:</span>
                <span class="text-blue-600 font-bold">
                    {{ $aset->kode_sku ?? '-' }}
                </span>
            </p>

            <p>
                <span class="font-semibold">Jenis Barang:</span>
                {{ $aset->jenis_barang ?? '-' }}
            </p>

            <p>
                <span class="font-semibold">Merk/Tipe:</span>
                {{ $aset->merk_tipe ?? '-' }}
            </p>

            <p>
                <span class="font-semibold">Harga:</span>
                Rp {{ number_format($aset->harga ?? 0, 0, ',', '.') }}
            </p>

            <p>
                <span class="font-semibold">Jumlah:</span>
                {{ $aset->jumlah ?? '-' }}
            </p>

            <p>
                <span class="font-semibold">Tanggal Perolehan:</span>
                {{ $aset->tanggal_perolehan
                    ? \Carbon\Carbon::parse($aset->tanggal_perolehan)->format('d-m-Y')
                    : '-' }}
            </p>

            <p>
                <span class="font-semibold">Tahun Perolehan:</span>
                {{ $aset->tanggal_perolehan
                    ? \Carbon\Carbon::parse($aset->tanggal_perolehan)->format('Y')
                    : '-' }}
            </p>

            <p>
                <span class="font-semibold">Cara Perolehan:</span>
                {{ $aset->cara_perolehan ?? '-' }}
            </p>

            <p>
                <span class="font-semibold">Kondisi:</span>

                @if($aset->kondisi == 'Baik')
                    <span class="px-2 py-1 text-xs rounded font-bold bg-green-100 text-green-700">
                        Baik
                    </span>
                @elseif($aset->kondisi == 'Rusak')
                    <span class="px-2 py-1 text-xs rounded font-bold bg-red-100 text-red-700">
                        Rusak
                    </span>
                @elseif($aset->kondisi == 'Perbaikan')
                    <span class="px-2 py-1 text-xs rounded font-bold bg-yellow-100 text-yellow-700">
                        Perbaikan
                    </span>
                @else
                    -
                @endif
            </p>

            <p>
                <span class="font-semibold">Kecamatan:</span>
                {{ $aset->kecamatan ?? '-' }}
            </p>

            <p>
                <span class="font-semibold">Desa:</span>
                {{ $aset->desa ?? '-' }}
            </p>

            <p>
                <span class="font-semibold">Latitude:</span>
                {{ $aset->latitude ?? '-' }}
            </p>

            <p>
                <span class="font-semibold">Longitude:</span>
                {{ $aset->longitude ?? '-' }}
            </p>

            @if($aset->spesifikasi)
                <p>
                    <span class="font-semibold">Spesifikasi:</span>
                    {{ $aset->spesifikasi }}
                </p>
            @endif

        </div>
    </div>

    {{-- QR CODE --}}
    <div class="text-center">

        <h3 class="font-semibold mb-3">
            QR Code Aset
        </h3>

        {{-- AREA CETAK QR LABEL --}}
        <div id="printQrArea"
             class="border rounded-xl p-6 inline-block bg-white">

            <h4 class="text-sm font-bold mb-3">
                LABEL ASET
            </h4>

            <div class="qr-box mb-3">
                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                    ->size(180)
                    ->errorCorrection('H')
                    ->generate($qrUrl) !!}

                <img src="{{ $logoQr }}"
                     alt="Logo Wonogiri"
                     class="qr-logo">
            </div>

            <div class="text-xs space-y-1">
                <p class="font-semibold">
                    {{ $aset->nama_barang }}
                </p>

                <p class="font-bold text-blue-600">
                    SKU: {{ $aset->kode_sku ?? '-' }}
                </p>

                <p>
                    Kode: {{ $aset->kode_barang }}
                </p>

                @if($aset->merk_tipe)
                    <p>{{ $aset->merk_tipe }}</p>
                @endif
            </div>

        </div>

        <p class="text-xs text-gray-500 mt-3 no-print">
            Scan QR untuk membuka detail aset
        </p>

    </div>

</div>

{{-- AREA CETAK STICKER QR SAJA --}}
<div id="printStickerArea" class="hidden">
    <div class="sticker-qr-box">
        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
            ->size(180)
            ->errorCorrection('H')
            ->generate($qrUrl) !!}

        <img src="{{ $logoQr }}"
             alt="Logo Wonogiri"
             class="sticker-qr-logo">
    </div>
</div>

{{-- FOTO --}}
<div class="mt-10 no-print">
    <h3 class="font-semibold mb-4">
        Foto Aset
    </h3>

    @if($aset->fotos->count())
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            @foreach($aset->fotos as $foto)
                <img src="{{ asset('storage/'.$foto->path) }}"
                     alt="Foto {{ $aset->nama_barang }}"
                     class="rounded shadow object-cover h-32 w-full">
            @endforeach
        </div>
    @else
        <p class="text-sm text-gray-500">
            Belum ada foto aset.
        </p>
    @endif
</div>

{{-- RIWAYAT PERUBAHAN ASET --}}
<div class="mt-10 no-print">
    <h3 class="font-semibold mb-4 text-gray-800">
        Riwayat Perubahan Aset
    </h3>

    @forelse($riwayats as $riwayat)
        <div class="border-l-4 border-blue-600 bg-gray-50 rounded-lg p-4 mb-4">

            <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-2">

                <span class="inline-block px-3 py-1 rounded-lg text-xs font-bold
                    {{ $riwayat->aksi == 'Tambah' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $riwayat->aksi == 'Update' ? 'bg-yellow-100 text-yellow-700' : '' }}
                    {{ $riwayat->aksi == 'Hapus' ? 'bg-red-100 text-red-700' : '' }}
                    {{ $riwayat->aksi == 'Upload Foto' ? 'bg-blue-100 text-blue-700' : '' }}">
                    {{ $riwayat->aksi }}
                </span>

                <span class="text-xs text-gray-500 mt-2 md:mt-0">
                    {{ $riwayat->created_at
                        ? $riwayat->created_at->timezone('Asia/Jakarta')->format('d M Y • H:i')
                        : '-' }}
                </span>

            </div>

            <p class="text-sm text-gray-600 mb-2">
                Oleh:
                <span class="font-semibold text-gray-800">
                    {{ $riwayat->user->name ?? 'User lama / tidak tercatat' }}
                </span>
            </p>

            <p class="text-sm text-gray-700">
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
                            <div class="text-xs text-gray-500 mb-1">
                                Nilai Lama
                            </div>

                            <div class="px-3 py-2 bg-red-50 text-red-700 rounded">
                                {{ $riwayat->nilai_lama ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <div class="text-xs text-gray-500 mb-1">
                                Nilai Baru
                            </div>

                            <div class="px-3 py-2 bg-green-50 text-green-700 rounded">
                                {{ $riwayat->nilai_baru ?? '-' }}
                            </div>
                        </div>

                    </div>
                </div>
            @endif

        </div>
    @empty
        <p class="text-sm text-gray-500">
            Belum ada riwayat perubahan untuk aset ini.
        </p>
    @endforelse
</div>

{{-- BUTTON --}}
<div class="mt-10 flex flex-wrap gap-4 no-print">

    <a href="{{ route('aset.index') }}"
       class="px-5 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition font-semibold text-sm shadow">
        Kembali
    </a>

    @if(in_array(auth()->user()->role, ['admin','staff']))
        <a href="{{ route('aset.edit', $aset->id) }}"
           class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold text-sm shadow">
            Edit Aset
        </a>
    @endif

    <div class="relative inline-block">

        <button type="button"
                onclick="togglePrintMenu()"
                class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold text-sm shadow flex items-center gap-2">
            Cetak QR
            <span class="text-xs">▼</span>
        </button>

        <div id="printMenu"
             class="hidden absolute left-0 bottom-full mb-2 w-44 bg-white border rounded-lg shadow-lg overflow-hidden z-50">

            <button type="button"
                    onclick="printQr()"
                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Cetak QR Label
            </button>

            <button type="button"
                    onclick="printSticker()"
                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Cetak Sticker
            </button>

        </div>

    </div>

</div>

</div>
</div>
</div>

<script>
function togglePrintMenu() {
    const menu = document.getElementById('printMenu');

    if (menu) {
        menu.classList.toggle('hidden');
    }
}

function printQr() {
    const menu = document.getElementById('printMenu');

    if (menu) {
        menu.classList.add('hidden');
    }

    document.body.classList.remove('print-sticker');
    document.body.classList.add('print-qr');

    window.print();
}

function printSticker() {
    const menu = document.getElementById('printMenu');
    const sticker = document.getElementById('printStickerArea');

    if (menu) {
        menu.classList.add('hidden');
    }

    if (sticker) {
        sticker.classList.remove('hidden');
    }

    document.body.classList.remove('print-qr');
    document.body.classList.add('print-sticker');

    window.print();

    setTimeout(function () {
        if (sticker) {
            sticker.classList.add('hidden');
        }

        document.body.classList.remove('print-sticker');
    }, 500);
}

window.addEventListener('afterprint', function () {
    document.body.classList.remove('print-qr');
    document.body.classList.remove('print-sticker');

    const sticker = document.getElementById('printStickerArea');

    if (sticker) {
        sticker.classList.add('hidden');
    }
});

document.addEventListener('click', function (event) {
    const menu = document.getElementById('printMenu');

    if (!menu) {
        return;
    }

    const tombolCetak = event.target.closest('button[onclick="togglePrintMenu()"]');
    const areaMenu = event.target.closest('#printMenu');

    if (!tombolCetak && !areaMenu) {
        menu.classList.add('hidden');
    }
});
</script>

</x-admin-layout>