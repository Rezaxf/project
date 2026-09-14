<x-admin-layout>

<x-slot name="header">
    <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
        Dashboard Manajemen Aset Kominfo
    </h2>
</x-slot>

<div class="py-6">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

{{-- ================= HEADER + IMPORT CSV ================= --}}
<div class="bg-white rounded-2xl shadow-sm p-5 mb-6 border border-gray-100">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-1">
                Dashboard Aset
            </div>

            <h2 class="text-2xl font-bold text-gray-800">
                Ringkasan Manajemen Aset
            </h2>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="text-sm text-gray-500 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2">
                {{ now()->translatedFormat('d F Y') }}
            </div>

            <button type="button"
                    onclick="openImportModal()"
                    class="px-5 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition font-bold text-sm shadow">
                Import CSV
            </button>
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
    <div class="text-sm text-gray-500">Total Nilai Aset</div>

    <div class="text-lg font-bold text-gray-800">
        Rp {{ number_format($totalHarga, 0, ',', '.') }}
    </div>
</div>

{{-- ================= CHART ================= --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    {{-- JENIS BARANG --}}
    <div class="bg-white shadow-sm rounded-xl p-4 md:col-span-3">
        <h3 class="text-lg font-bold text-gray-700 mb-4">
            Statistik Aset per Jenis Barang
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
            Grafik Kondisi Aset
        </h3>

        <div style="height: 300px;">
            <canvas id="chartKondisi"></canvas>
        </div>
    </div>

    {{-- KECAMATAN --}}
    <div class="bg-white shadow-sm rounded-xl p-4 md:col-span-2">
        <div class="flex flex-col sm:flex-row sm:items-start
                    sm:justify-between gap-3 mb-4">

            <h3 class="text-lg font-bold text-gray-700">
                Aset per Kecamatan
            </h3>

            <div class="bg-amber-50 border border-amber-200
                        rounded-lg px-4 py-2 sm:text-right">
                <div class="text-xs text-gray-500">
                    Kecamatan belum diisi
                </div>

                <div id="jumlahKecamatanKosong"
                     class="text-xl font-bold text-amber-600">
                    0
                </div>
            </div>
        </div>

        <div style="height: 300px;">
            <canvas id="chartKecamatan"></canvas>
        </div>

        <p id="pesanKecamatanKosong"
           class="hidden mt-3 text-sm text-gray-500 text-center">
            Belum ada aset dengan data kecamatan.
        </p>
    </div>

</div>

{{-- ================= MAP ================= --}}
<div class="bg-white shadow-sm rounded-xl p-4">
    <h3 class="text-lg font-bold text-gray-700 mb-4">
        Statistik Aset per Kecamatan
    </h3>

    <div id="map-kecamatan"
         class="w-full h-[350px] md:h-[650px]">
    </div>
</div>

</div>
</div>

{{-- ================= MODAL IMPORT CSV ================= --}}
<div id="importModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex justify-between items-start mb-5">
            <div>
                <h3 class="text-xl font-bold text-gray-800">
                    Import Data Aset
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Upload file CSV untuk menambahkan data aset secara massal.
                </p>
            </div>

            <button type="button"
                    onclick="closeImportModal()"
                    class="text-gray-400 hover:text-gray-700 text-2xl leading-none">
                ×
            </button>
        </div>

        <form action="{{ route('aset.import') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    File CSV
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

            <div class="text-xs text-gray-500 bg-gray-50 rounded-lg p-3 leading-relaxed">
                Pastikan file menggunakan format CSV yang sesuai dengan template data aset.
            </div>

            <div class="flex justify-end gap-3 pt-2">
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
        </form>
    </div>
</div>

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
                    '#3B82F6',
                    '#10B981',
                    '#F59E0B',
                    '#EF4444',
                    '#8B5CF6',
                    '#14B8A6',
                    '#F97316',
                    '#6366F1',
                    '#22C55E'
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
    | Grafik Kecamatan
    |--------------------------------------------------------------------------
    */
    const kecamatanChartRaw = @json($chartKecamatan);

    let jumlahBelumDiisi = 0;
    const kecamatanValid = [];

    Object.entries(kecamatanChartRaw).forEach(function ([nama, jumlah]) {
        const namaKecamatan = String(nama ?? '').trim();
        const namaKecamatanKecil = namaKecamatan.toLowerCase();
        const jumlahAset = Number(jumlah) || 0;

        const kecamatanKosong =
            namaKecamatan === '' ||
            namaKecamatanKecil === 'null' ||
            namaKecamatanKecil === 'undefined' ||
            namaKecamatanKecil === 'belum diisi';

        if (kecamatanKosong) {
            jumlahBelumDiisi += jumlahAset;
        } else {
            kecamatanValid.push({
                nama: namaKecamatan,
                jumlah: jumlahAset
            });
        }
    });

    kecamatanValid.sort(function (a, b) {
        return b.jumlah - a.jumlah;
    });

    document.getElementById('jumlahKecamatanKosong').textContent =
        jumlahBelumDiisi.toLocaleString('id-ID');

    if (kecamatanValid.length === 0) {
        document.getElementById('chartKecamatan').classList.add('hidden');
        document.getElementById('pesanKecamatanKosong')
            .classList.remove('hidden');
    } else {
        new Chart(document.getElementById('chartKecamatan'), {
            type: 'bar',
            plugins: [ChartDataLabels],
            data: {
                labels: kecamatanValid.map(function (item) {
                    return item.nama;
                }),
                datasets: [{
                    label: 'Jumlah Aset',
                    data: kecamatanValid.map(function (item) {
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
                                    Number(context.raw)
                                        .toLocaleString('id-ID');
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
                            return Number(value)
                                .toLocaleString('id-ID');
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

{{-- ================= HIGHCHARTS MAP ================= --}}
<script src="https://code.highcharts.com/maps/highmaps.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dataAset = @json($asetPerKecamatan);

    fetch('{{ asset('geojson/kecamatan.geojson') }}')
        .then(function (response) {
            if (!response.ok) {
                throw new Error('File GeoJSON tidak dapat dibaca.');
            }

            return response.json();
        })
        .then(function (geojson) {
            const data = dataAset
                .filter(function (item) {
                    return item.kecamatan &&
                        String(item.kecamatan).trim() !== '';
                })
                .map(function (item) {
                    return {
                        kecamatan: String(item.kecamatan).trim(),
                        value: Number(item.jumlah) || 0
                    };
                });

            Highcharts.mapChart('map-kecamatan', {
                chart: {
                    map: geojson
                },

                title: {
                    text: 'Jumlah Aset per Kecamatan'
                },

                subtitle: {
                    text: 'Kabupaten Wonogiri'
                },

                colorAxis: {
                    min: 0,
                    minColor: '#E6EFFF',
                    maxColor: '#0033CC'
                },

                tooltip: {
                    pointFormat:
                        '{point.properties.kecamatan}<br>' +
                        'Jumlah aset: <b>{point.value}</b>'
                },

                series: [{
                    data: data,
                    name: 'Jumlah Aset',
                    joinBy: ['kecamatan', 'kecamatan'],
                    nullColor: '#F3F4F6',
                    borderColor: '#FFFFFF',
                    borderWidth: 1,
                    dataLabels: {
                        enabled: true,
                        format: '{point.properties.kecamatan}',
                        style: {
                            fontSize: '10px',
                            textOutline: 'none'
                        }
                    }
                }]
            });
        })
        .catch(function (error) {
            console.error('Gagal menampilkan peta:', error);

            document.getElementById('map-kecamatan').innerHTML =
                '<div class="flex items-center justify-center h-full ' +
                'text-sm text-red-600">' +
                'Peta kecamatan gagal dimuat.' +
                '</div>';
        });
});
</script>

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

</x-admin-layout>