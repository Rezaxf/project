<x-admin-layout>

<x-slot name="header">
    <h2 class="text-xl font-semibold text-gray-700">
        Edit Aset
    </h2>
</x-slot>

{{-- LEAFLET --}}
<link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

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
        <!-- BAHAN -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Bahan
            </label>
            <input type="text"
                   name="bahan"
                   value="{{ old('bahan', $aset->bahan) }}"
                   class="w-full border rounded-lg px-4 py-2"
                   >
        </div>

        <!-- WARNA -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Warna
            </label>
            <input type="text"
                   name="warna"
                   value="{{ old('warna', $aset->warna) }}"
                   class="w-full border rounded-lg px-4 py-2"
                   >
        </div>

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

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        {{-- JENIS BARANG --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Jenis Barang
            </label>

            <select name="jenis_barang"
                    class="w-full border rounded-lg px-4 py-2">
                <option value="">-- Pilih Jenis Barang --</option>

                @foreach($jenisList as $jenis)
                    <option value="{{ $jenis }}"
                        {{ old('jenis_barang', $aset->jenis_barang) == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                @endforeach

                <option value="Lainnya"
                    {{ old('jenis_barang', $aset->jenis_barang) == 'Lainnya' ? 'selected' : '' }}>
                    Lainnya
                </option>
            </select>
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

        {{-- KECAMATAN --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Kecamatan
            </label>

            <select name="kecamatan"
                    id="kecamatan"
                    class="w-full border rounded-lg px-4 py-2">
                <option value="">-- Pilih Kecamatan --</option>

                @foreach($kecamatans as $kecamatan)
                    <option value="{{ $kecamatan->nama }}"
                        {{ old('kecamatan', $aset->kecamatan) == $kecamatan->nama ? 'selected' : '' }}>
                        {{ $kecamatan->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- DESA --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Desa
            </label>

            <select name="desa"
                    id="desa"
                    data-selected="{{ old('desa', $aset->desa) }}"
                    class="w-full border rounded-lg px-4 py-2">
                <option value="">-- Pilih Desa --</option>
            </select>
        </div>

        {{-- KONDISI --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Kondisi
            </label>

            <select name="kondisi"
                    class="w-full border rounded-lg px-4 py-2">
                <option value="">-- Pilih Kondisi --</option>
                <option value="Baik" {{ old('kondisi', $aset->kondisi) == 'Baik' ? 'selected' : '' }}>
                    Baik
                </option>
                <option value="Perbaikan" {{ old('kondisi', $aset->kondisi) == 'Perbaikan' ? 'selected' : '' }}>
                    Perbaikan
                </option>
                <option value="Rusak" {{ old('kondisi', $aset->kondisi) == 'Rusak' ? 'selected' : '' }}>
                    Rusak
                </option>
            </select>
        </div>

    </div>

    {{-- FOTO LAMA --}}
    <div>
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
               class="w-full border rounded-lg px-4 py-2">
    </div>

    {{-- LOKASI --}}
    <div class="mt-8">
        <h3 class="text-lg font-bold text-gray-700 mb-3">
            Lokasi Aset
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Latitude
                </label>

                <input type="text"
                       id="latitude"
                       name="latitude"
                       value="{{ old('latitude', $aset->latitude) }}"
                       class="w-full border rounded-lg px-4 py-2"
                       readonly>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Longitude
                </label>

                <input type="text"
                       id="longitude"
                       name="longitude"
                       value="{{ old('longitude', $aset->longitude) }}"
                       class="w-full border rounded-lg px-4 py-2"
                       readonly>
            </div>

        </div>

        <div class="flex flex-col md:flex-row gap-3 mb-3">
            <button type="button"
                    id="btnLokasiSaya"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold text-sm">
                📍 Ambil Lokasi Saya
            </button>

            <div class="flex flex-1 gap-2">
                <input type="text"
                       id="searchLokasi"
                       placeholder="Cari lokasi, contoh: Ngadirojo atau Pasar Ngadirojo"
                       class="w-full border rounded-lg px-4 py-2 text-sm">

                <button type="button"
                        id="btnSearchLokasi"
                        class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 text-sm font-semibold whitespace-nowrap">
                    Cari
                </button>
            </div>
        </div>

        <p id="lokasiStatus"
           class="text-sm text-gray-500 mb-3">
            Klik tombol untuk mengambil lokasi, cari lokasi, atau klik titik pada peta.
        </p>

        <div id="hasilSearchLokasi"
             class="hidden mb-3 bg-white border rounded-lg divide-y text-sm max-h-64 overflow-y-auto">
        </div>

        <div id="map"
             class="w-full h-[350px] rounded-lg border">
        </div>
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

{{-- SCRIPT DROPDOWN DESA --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const kecamatanSelect = document.getElementById('kecamatan');
    const desaSelect = document.getElementById('desa');

    if (!kecamatanSelect || !desaSelect) {
        return;
    }

    function loadDesa() {
        const kecamatan = kecamatanSelect.value;
        const selectedDesa = desaSelect.dataset.selected || '';

        desaSelect.innerHTML = '<option value="">-- Pilih Desa --</option>';

        if (!kecamatan) {
            return;
        }

        fetch('{{ route('desa.by.kecamatan') }}?kecamatan=' + encodeURIComponent(kecamatan))
            .then(response => response.json())
            .then(data => {
                data.forEach(function (desa) {
                    const option = document.createElement('option');
                    option.value = desa;
                    option.textContent = desa;

                    if (desa === selectedDesa) {
                        option.selected = true;
                    }

                    desaSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Gagal memuat desa:', error);
            });
    }

    kecamatanSelect.addEventListener('change', function () {
        desaSelect.dataset.selected = '';
        loadDesa();
    });

    loadDesa();
});
</script>

{{-- SCRIPT MAP --}}
<script>
window.addEventListener('load', function () {
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const btnLokasiSaya = document.getElementById('btnLokasiSaya');
    const lokasiStatus = document.getElementById('lokasiStatus');

    const searchInput = document.getElementById('searchLokasi');
    const btnSearchLokasi = document.getElementById('btnSearchLokasi');
    const hasilSearchLokasi = document.getElementById('hasilSearchLokasi');

    const defaultLat = latitudeInput.value ? parseFloat(latitudeInput.value) : -7.8153109;
    const defaultLng = longitudeInput.value ? parseFloat(longitudeInput.value) : 110.9252558;

    const map = L.map('map').setView([defaultLat, defaultLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;

    function setMarker(lat, lng, zoom = 17) {
        if (marker === null) {
            marker = L.marker([lat, lng], {
                draggable: true
            }).addTo(map);

            marker.on('dragend', function () {
                const pos = marker.getLatLng();

                latitudeInput.value = pos.lat;
                longitudeInput.value = pos.lng;
                lokasiStatus.innerText = 'Lokasi diperbarui dari marker.';
            });
        } else {
            marker.setLatLng([lat, lng]);
        }

        map.setView([lat, lng], zoom);
        latitudeInput.value = lat;
        longitudeInput.value = lng;
    }

    function updateLatLng(lat, lng, message, zoom = 17) {
        setMarker(lat, lng, zoom);

        if (message) {
            lokasiStatus.innerText = message;
        }
    }

    if (latitudeInput.value && longitudeInput.value) {
        setMarker(
            parseFloat(latitudeInput.value),
            parseFloat(longitudeInput.value),
            17
        );
    }

    map.on('click', function (e) {
        updateLatLng(
            e.latlng.lat,
            e.latlng.lng,
            'Lokasi dipilih dari peta.',
            17
        );
    });

    async function cariLokasiManual() {
        const keyword = searchInput.value.trim();

        if (!keyword) {
            alert('Masukkan nama lokasi terlebih dahulu.');
            return;
        }

        btnSearchLokasi.disabled = true;
        btnSearchLokasi.innerText = 'Mencari...';

        lokasiStatus.innerText = 'Mencari lokasi sekitar Wonogiri...';

        hasilSearchLokasi.innerHTML = '';
        hasilSearchLokasi.classList.add('hidden');

        const query = keyword.toLowerCase().includes('wonogiri')
            ? keyword
            : keyword + ', Wonogiri, Jawa Tengah, Indonesia';

        const url = 'https://nominatim.openstreetmap.org/search?' +
            new URLSearchParams({
                q: query,
                format: 'json',
                addressdetails: '1',
                limit: '8',
                countrycodes: 'id',
                viewbox: '110.70,-7.65,111.25,-8.25'
            });

        try {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            btnSearchLokasi.disabled = false;
            btnSearchLokasi.innerText = 'Cari';

            if (!data || data.length === 0) {
                lokasiStatus.innerText = 'Lokasi tidak ditemukan. Coba tulis lebih lengkap, misalnya Ngadirojo Wonogiri.';
                alert('Lokasi tidak ditemukan. Coba tulis lebih lengkap.');
                return;
            }

            hasilSearchLokasi.classList.remove('hidden');

            data.forEach(function (item) {
                const lat = parseFloat(item.lat);
                const lon = parseFloat(item.lon);

                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'block w-full text-left px-4 py-3 hover:bg-blue-50';

                button.innerHTML =
                    '<div class="font-semibold text-gray-800">' +
                    (item.name || keyword) +
                    '</div>' +
                    '<div class="text-xs text-gray-500">' +
                    item.display_name +
                    '</div>';

                button.addEventListener('click', function () {
                    updateLatLng(
                        lat,
                        lon,
                        'Lokasi dipilih dari hasil pencarian.',
                        17
                    );

                    hasilSearchLokasi.classList.add('hidden');
                });

                hasilSearchLokasi.appendChild(button);
            });

            lokasiStatus.innerText = 'Pilih salah satu hasil pencarian.';

        } catch (error) {
            console.error('Gagal mencari lokasi:', error);

            btnSearchLokasi.disabled = false;
            btnSearchLokasi.innerText = 'Cari';

            lokasiStatus.innerText = 'Pencarian gagal. Periksa koneksi internet atau coba lagi.';
            alert('Pencarian gagal. Periksa koneksi internet atau coba lagi.');
        }
    }

    btnSearchLokasi.addEventListener('click', cariLokasiManual);

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            cariLokasiManual();
        }
    });

    async function fallbackLokasiIP() {
        lokasiStatus.innerText = 'GPS lambat. Mengambil lokasi perkiraan dari jaringan...';

        try {
            const response = await fetch('https://ipapi.co/json/');
            const data = await response.json();

            if (data.latitude && data.longitude) {
                updateLatLng(
                    data.latitude,
                    data.longitude,
                    'Lokasi perkiraan berhasil diambil. Geser marker jika belum tepat.',
                    14
                );
            } else {
                lokasiStatus.innerText = 'Lokasi otomatis gagal. Silakan klik titik lokasi langsung di peta.';
                alert('Lokasi otomatis gagal. Silakan klik titik lokasi langsung di peta.');
            }
        } catch (e) {
            lokasiStatus.innerText = 'Lokasi otomatis gagal. Silakan klik titik lokasi langsung di peta.';
            alert('Lokasi otomatis gagal. Silakan klik titik lokasi langsung di peta.');
        }
    }

    btnLokasiSaya.addEventListener('click', function () {
        lokasiStatus.innerText = 'Meminta lokasi dari browser...';

        if (!window.isSecureContext) {
            lokasiStatus.innerText = 'Geolocation butuh HTTPS. Buka lewat URL ngrok HTTPS.';
            alert('Website belum HTTPS. Buka lewat URL ngrok HTTPS.');
            return;
        }

        if (!navigator.geolocation) {
            fallbackLokasiIP();
            return;
        }

        btnLokasiSaya.disabled = true;
        btnLokasiSaya.innerText = 'Mengambil lokasi...';

        navigator.geolocation.getCurrentPosition(
            function (pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                const accuracy = Math.round(pos.coords.accuracy);

                updateLatLng(
                    lat,
                    lng,
                    'Lokasi berhasil diambil dari browser. Akurasi sekitar ' + accuracy + ' meter.',
                    17
                );

                btnLokasiSaya.disabled = false;
                btnLokasiSaya.innerText = '📍 Ambil Lokasi Saya';
            },
            async function (error) {
                console.log('Geolocation error:', error);

                btnLokasiSaya.disabled = false;
                btnLokasiSaya.innerText = '📍 Ambil Lokasi Saya';

                if (error.code === 1) {
                    lokasiStatus.innerText = 'Izin lokasi ditolak. Klik ikon lokasi di address bar lalu pilih Allow.';
                    alert('Izin lokasi ditolak. Klik ikon lokasi di address bar lalu pilih Allow.');
                    return;
                }

                await fallbackLokasiIP();
            },
            {
                enableHighAccuracy: false,
                timeout: 15000,
                maximumAge: 600000
            }
        );
    });

    setTimeout(function () {
        map.invalidateSize();
    }, 500);
});
</script>

</x-admin-layout>