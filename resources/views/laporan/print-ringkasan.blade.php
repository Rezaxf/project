<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Ringkasan Aset</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111827;
        }

        .header {
            text-align: center;
            margin-bottom: 24px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .header h3 {
            margin: 4px 0 0;
            font-size: 16px;
            text-transform: uppercase;
        }

        .tanggal {
            margin-top: 8px;
            font-size: 11px;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #111827;
            padding: 10px;
            width: 50%;
        }

        .summary .label {
            font-weight: bold;
            background: #f3f4f6;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        table.data th,
        table.data td {
            border: 1px solid #111827;
            padding: 7px;
        }

        table.data th {
            background: #e5e7eb;
            text-align: center;
        }

        .section-title {
            font-weight: bold;
            margin: 18px 0 8px;
            font-size: 13px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .ttd {
            width: 100%;
            margin-top: 40px;
        }

        .ttd td {
            width: 50%;
            text-align: center;
            vertical-align: top;
        }

        .space {
            height: 70px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Dinas Kominfo Kabupaten Wonogiri</h2>
    <h3>Laporan Ringkasan Data Aset</h3>

    <div class="tanggal">
        Tanggal Cetak: {{ now()->timezone('Asia/Jakarta')->format('d-m-Y H:i') }}
    </div>
</div>

<table class="summary">
    <tr>
        <td>
            <div class="label">Total Aset</div>
            <div>{{ number_format($totalAset) }} aset</div>
        </td>

        <td>
            <div class="label">Total Nilai Aset</div>
            <div>Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
        </td>
    </tr>

    <tr>
        <td>
            <div class="label">Aset Kondisi Baik</div>
            <div>{{ number_format($kondisi['Baik']) }} aset</div>
        </td>

        <td>
            <div class="label">Aset Kondisi Rusak</div>
            <div>{{ number_format($kondisi['Rusak']) }} aset</div>
        </td>
    </tr>

    <tr>
        <td>
            <div class="label">Aset Perbaikan</div>
            <div>{{ number_format($kondisi['Perbaikan']) }} aset</div>
        </td>

        <td>
            <div class="label">Kondisi Belum Diisi</div>
            <div>{{ number_format($kondisi['Belum Diisi']) }} aset</div>
        </td>
    </tr>
</table>

<div class="section-title">
    Ringkasan Aset Berdasarkan Jenis Barang
</div>

<table class="data">
    <thead>
        <tr>
            <th style="width: 8%;">No</th>
            <th>Jenis Barang</th>
            <th style="width: 25%;">Jumlah Aset</th>
        </tr>
    </thead>
    <tbody>
        @foreach($jenisBarang as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->jenis_barang ?: 'Belum Diisi' }}</td>
                <td class="text-center">{{ number_format($item->jumlah) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="section-title">
    Ringkasan Aset Berdasarkan Ruangan
</div>

<table class="data">
    <thead>
        <tr>
            <th style="width: 8%;">No</th>
            <th>Ruangan / Lokasi</th>
            <th style="width: 25%;">Jumlah Aset</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ruangan as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->ruangan ?: 'Belum Diisi' }}</td>
                <td class="text-center">{{ number_format($item->jumlah) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table class="ttd">
    <tr>
        <td></td>
        <td>
            Wonogiri, {{ now()->timezone('Asia/Jakarta')->format('d-m-Y') }}<br>
            Mengetahui,
            <div class="space"></div>
            <strong>________________________</strong>
        </td>
    </tr>
</table>

</body>
</html>