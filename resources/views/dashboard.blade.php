<x-admin-layout>

<x-slot name="header">
    <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
        Dashboard SIMANTIK
    </h2>
</x-slot>

<div class="py-6">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

{{-- ================= HEADER + IMPORT CSV ================= --}}
<div class="bg-white rounded-2xl shadow-sm p-5 mb-6 border border-gray-100">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-1">
                Dashboard SIMANTIK
            </div>

            <h2 class="text-2xl font-bold text-gray-800">
                Ringkasan Manajemen Aset Teknik Informatika
            </h2>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="text-sm text-gray-500 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2">
                {{ now()->translatedFormat('d F Y') }}
            </div>

            @if(in_array(auth()->user()->role, ['admin', 'staff']))
                <button type="button"
                        onclick="openImportModal()"
                        class="px-5 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition font-bold text-sm shadow">
                    Import CSV
                </button>
            @endif
        </div>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg font-semibold text-sm">
        {{ session('success') }}
    </div>
@endif

{{-- ================= STATISTIK ================= --}}
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5 mb-6">

    {{-- TOTAL ASET --}}
    <a href="{{ route('aset.index') }}"
       class="bg-white rounded-2xl shadow-md p-5 flex items-center
       justify-between hover:shadow-lg hover:-translate-y-1 transition">
        <div>
            <div class="text-sm text-gray-500">Total Aset</div>
            <div class="text-2xl font-bold text-gray-800">
                {{ number_format($totalAset) }}
            </div>
        </div>

        <div class="text-2xl">📦</div>
    </a>

    {{-- BAIK --}}
    <a href="{{ route('aset.index', ['kondisi' => 'Baik']) }}"
       class="bg-white rounded-2xl shadow-md p-5 flex items-center
       justify-between hover:shadow-lg hover:-translate-y-1 transition">
        <div>
            <div class="text-sm text-gray-500">Baik</div>
            <div class="text-2xl font-bold text-gray-800">
                {{ number_format($asetBaik) }}
            </div>
        </div>

        <div class="text-2xl text-green-500">✔</div>
    </a>

    {{-- PERBAIKAN --}}
    <a href="{{ route('aset.index', ['kondisi' => 'Perbaikan']) }}"
       class="bg-white rounded-2xl shadow-md p-5 flex items-center
       justify-between hover:shadow-lg hover:-translate-y-1 transition">
        <div>
            <div class="text-sm text-gray-500">Perbaikan</div>
            <div class="text-2xl font-bold text-gray-800">
                {{ number_format($asetPerbaikan) }}
            </div>
        </div>

        <div class="text-2xl text-yellow-500">⚠</div>
    </a>

    {{-- RUSAK --}}
    <a href="{{ route('aset.index', ['kondisi' => 'Rusak']) }}"
       class="bg-white rounded-2xl shadow-md p-5 flex items-center
       justify-between hover:shadow-lg hover:-translate-y-1 transition">
        <div>
            <div class="text-sm text-gray-500">Rusak</div>
            <div class="text-2xl font-bold text-gray-800">
                {{ number_format($asetRusak) }}
            </div>
        </div>

        <div class="text-2xl text-red-500">✖</div>
    </a>

</div>

{{-- ================= NILAI ASET ================= --}}
<div class="bg-white shadow-sm rounded-xl p-4 mb-6 border-l-4 border-green-600">
    <div class="text-sm text-gray-500">Total Nilai Aset TI</div>

    <div class="text-lg font-bold text-gray-800">
        Rp {{ number_format($totalHarga, 0, ',', '.') }}
    </div>
</div>

{{-- ================= CHART ================= --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    {{-- JENIS BARANG --}}
    <div class="bg-white shadow-sm rounded-xl p-4 md:col-span-3">
        <h3 class="text-lg font-bold text-gray-700 mb-4">
            Statistik Aset per Jenis Barang TI
        </h3>

        <div class="overflow-x-auto">
            <div style="min-width: 400px; height: 300px;">
                <canvas id="chartJenis"></canvas>
            </div>
        </div>
    </div>

    {{-- KONDISI ASET --}}
    <div class="bg-white shadow-sm rounded-xl p-4">
        <h3 class="text-lg font-bold text-gray-700 mb-4">
            Grafik Kondisi Aset TI
        </h3>

        <div style="height: 300px;">
            <canvas id="chartKondisi"></canvas>
        </div>
    </div>

    {{-- RUANGAN / LOKASI --}}
    <div class="bg-white shadow-sm rounded-xl p-4 md:col-span-2">
        <div class="flex flex-col sm:flex-row sm:items-start
                    sm:justify-between gap-3 mb-4">

            <h3 class="text-lg font-bold text-gray-700">
                Aset per Ruangan / Lab
            </h3>

            <div class="bg-amber-50 border border-amber-200
                        rounded-lg px-4 py-2 sm:text-right">
                <div class="text-xs text-gray-500">
                    Lokasi belum diisi
                </div>

                <div id="jumlahRuanganKosong"
                     class="text-xl font-bold text-amber-600">
                    0
                </div>
            </div>
        </div>

        <div style="height: 300px;">
            <canvas id="chartRuangan"></canvas>
        </div>

        <p id="pesanRuanganKosong"
           class="hidden mt-3 text-sm text-gray-500 text-center">
            Belum ada aset dengan data lokasi ruangan.
        </p>
    </div>

</div>

</div>
</div>

@if(in_array(auth()->user()->role, ['admin', 'staff']))
{{-- ================= MODAL IMPORT CSV ================= --}}
<div id="importModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg p-6">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-xl font-bold text-gray-800">
                    Import Data Aset SIMANTIK
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Upload file CSV untuk menambahkan data aset TI secara massal.
                </p>
            </div>

            <button type="button"
                    onclick="closeImportModal()"
                    class="text-gray-400 hover:text-gray-700 text-2xl leading-none">
                &times;
            </button>
        </div>

        {{-- PANDUAN FORMAT CSV --}}
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4 text-xs text-gray-600 leading-relaxed">
            <div class="font-bold text-blue-700 mb-1">📋 Format Header CSV (pisahkan dengan titik koma <code>;</code>)</div>
            <code class="block text-[10px] bg-white border border-blue-100 rounded p-2 overflow-x-auto whitespace-nowrap text-gray-700">
                nama_barang;kode_barang;kode_sku;nup;merk_tipe;jumlah;harga;spesifikasi;cara_perolehan;tanggal_perolehan;jenis_barang;kondisi;gedung;lantai;ruangan;pj_ruangan
            </code>
            <ul class="mt-2 space-y-0.5 text-gray-500">
                <li>&bull; <b>tanggal_perolehan</b>: format <code>DD/MM/YYYY</code> atau <code>YYYY-MM-DD</code></li>
                <li>&bull; <b>kondisi</b>: isi <code>Baik</code>, <code>Rusak</code>, atau <code>Perbaikan</code></li>
                <li>&bull; <b>jenis_barang</b>: contoh <code>Laptop</code>, <code>PC</code>, <code>Printer</code></li>
                <li>&bull; <b>gedung</b>: kosongkan = otomatis <code>Gedung A10</code></li>
            </ul>
        </div>

        <form action="{{ route('aset.import') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    File CSV Data Aset
                </label>

                <input type="file"
                       name="file"
                       accept=".csv"
                       required
                       class="block w-full text-sm text-gray-500
                       file:mr-4 file:py-2 file:px-4
                       file:rounded-lg file:border-0
                       file:text-sm file:font-semibold
                       file:bg-blue-50 file:text-blue-700
                       hover:file:bg-blue-100">
            </div>

            <div class="flex justify-between items-center gap-3 pt-2">
                <a href="{{ route('aset.template') }}"
                   class="text-xs text-green-700 font-semibold underline hover:text-green-900">
                    ⬇ Download Template CSV
                </a>

                <div class="flex gap-3">
                    <button type="button"
                            onclick="closeImportModal()"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold text-sm">
                        Batal
                    </button>

                    <button type="submit"
                            class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-bold text-sm">
                        Upload CSV
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

{{-- ================= CHART JS ================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    /*
    |--------------------------------------------------------------------------
    | Grafik Jenis Barang
    |--------------------------------------------------------------------------
    */
    const chartJenis = @json($chartJenis);

    new Chart(document.getElementById('chartJenis'), {
        type: 'bar',
        data: {
            labels: Object.keys(chartJenis),
            datasets: [{
                label: 'Jumlah Aset',
                data: Object.values(chartJenis),
                backgroundColor: [
                    '#3B82F6', '#10B981', '#F59E0B', '#EF4444',
                    '#8B5CF6', '#14B8A6', '#F97316', '#6366F1', '#22C55E'
                ],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Grafik Kondisi
    |--------------------------------------------------------------------------
    */
    const kondisiChart = @json($kondisiChart);

    new Chart(document.getElementById('chartKondisi'), {
        type: 'pie',
        data: {
            labels: Object.keys(kondisiChart),
            datasets: [{
                label: 'Jumlah Aset',
                data: Object.values(kondisiChart),
                backgroundColor: [
                    '#3BA3E3',
                    '#F59E0B',
                    '#FF5C7C'
                ],
                borderColor: '#FFFFFF',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Grafik Ruangan (Menggantikan Kecamatan)
    |--------------------------------------------------------------------------
    */
    const ruanganChartRaw = @json($chartRuangan);

    let jumlahBelumDiisi = 0;
    const ruanganValid = [];

    Object.entries(ruanganChartRaw).forEach(function ([nama, jumlah]) {
        const namaRuangan = String(nama ?? '').trim();
        const namaRuanganKecil = namaRuangan.toLowerCase();
        const jumlahAset = Number(jumlah) || 0;

        const ruanganKosong =
            namaRuangan === '' ||
            namaRuanganKecil === 'null' ||
            namaRuanganKecil === 'undefined' ||
            namaRuanganKecil === 'belum diisi';

        if (ruanganKosong) {
            jumlahBelumDiisi += jumlahAset;
        } else {
            ruanganValid.push({
                nama: namaRuangan,
                jumlah: jumlahAset
            });
        }
    });

    ruanganValid.sort(function (a, b) {
        return b.jumlah - a.jumlah;
    });

    document.getElementById('jumlahRuanganKosong').textContent =
        jumlahBelumDiisi.toLocaleString('id-ID');

    if (ruanganValid.length === 0) {
        document.getElementById('chartRuangan').classList.add('hidden');
        document.getElementById('pesanRuanganKosong').classList.remove('hidden');
    } else {
        new Chart(document.getElementById('chartRuangan'), {
            type: 'bar',
            plugins: [ChartDataLabels],
            data: {
                labels: ruanganValid.map(function (item) {
                    return item.nama;
                }),
                datasets: [{
                    label: 'Jumlah Aset',
                    data: ruanganValid.map(function (item) {
                        return item.jumlah;
                    }),
                    backgroundColor: '#3B82F6',
                    borderColor: '#2563EB',
                    borderWidth: 1,
                    borderRadius: 6,
                    minBarLength: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 25
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return 'Jumlah aset: ' +
                                    Number(context.raw).toLocaleString('id-ID');
                            }
                        }
                    },
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        color: '#374151',
                        font: {
                            weight: 'bold'
                        },
                        formatter: function (value) {
                            return Number(value).toLocaleString('id-ID');
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        title: {
                            display: true,
                            text: 'Jumlah Aset'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
});
</script>

@if(in_array(auth()->user()->role, ['admin', 'staff']))
{{-- ================= MODAL SCRIPT ================= --}}
<script>
function openImportModal() {
    const modal = document.getElementById('importModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeImportModal() {
    const modal = document.getElementById('importModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
@endif

</x-admin-layout>