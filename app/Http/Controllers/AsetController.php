<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\AsetFoto;
use App\Models\RiwayatAset;
use App\Models\MasterKecamatan;
use App\Exports\AsetExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class AsetController extends Controller
{
    /**
     * ================= LIST ASET =================
     */
    public function index(Request $request)
    {
        $query = Aset::query();

        if ($request->status === 'trash') {
            if (Auth::user()->role !== 'admin') {
                abort(403);
            }
            $query->onlyTrashed();
        }

        if ($request->search) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw("nama_barang ILIKE ?", ["%{$search}%"])
                    ->orWhereRaw("kode_barang ILIKE ?", ["%{$search}%"])
                    ->orWhereRaw("merk_tipe ILIKE ?", ["%{$search}%"])
                    ->orWhereRaw("nup::text ILIKE ?", ["%{$search}%"])
                    ->orWhereRaw("COALESCE(kode_sku,'') ILIKE ?", ["%{$search}%"])
                    ->orWhereRaw("COALESCE(jenis_barang,'') ILIKE ?", ["%{$search}%"]);
            });
        }

        if ($request->merk_tipe) {
            $query->where('merk_tipe', $request->merk_tipe);
        }

        if ($request->kecamatan) {
            $query->where('kecamatan', $request->kecamatan);
        }

        if ($request->jenis_barang) {
            $query->where('jenis_barang', $request->jenis_barang);
        }

        if ($request->kondisi) {
            $query->where('kondisi', $request->kondisi);
        }

        $pilihanPerPage = [10, 15, 25, 50, 100];
        $perPage = (int) $request->input('per_page', 15);

        if (!in_array($perPage, $pilihanPerPage, true)) {
            $perPage = 15;
        }

        $asets = $query->with('fotos')
            ->orderBy('id', 'asc')
            ->paginate($perPage)
            ->withQueryString();

        $jenisList = Aset::select('jenis_barang')
            ->whereNotNull('jenis_barang')
            ->distinct()
            ->pluck('jenis_barang')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($jenisList->contains('Lainnya')) {
            $jenisList = $jenisList
                ->reject(fn ($j) => $j === 'Lainnya')
                ->values()
                ->push('Lainnya');
        }

        $merks = Aset::select('merk_tipe')
            ->whereNotNull('merk_tipe')
            ->distinct()
            ->orderBy('merk_tipe')
            ->pluck('merk_tipe');

        return view('aset.index', compact('asets', 'merks', 'jenisList'));
    }

    /**
     * ================= SHOW =================
     */
    public function show(Aset $aset)
    {
        $aset->load('fotos');

        $riwayats = RiwayatAset::with('user')
            ->where('aset_id', $aset->id)
            ->latest()
            ->get();

        return view('aset.show', compact('aset', 'riwayats'));
    }

    /**
     * ================= SHOW BY SKU =================
     */
    public function showBySku($sku)
    {
        $aset = Aset::where('kode_sku', $sku)->firstOrFail();
        $aset->load('fotos');

        $riwayats = RiwayatAset::with('user')
            ->where('aset_id', $aset->id)
            ->latest()
            ->get();

        return view('aset.show', compact('aset', 'riwayats'));
    }

    /**
     * ================= CREATE =================
     */
    public function create()
    {
        if (!in_array(Auth::user()->role, ['admin', 'staff'])) {
            abort(403);
        }

        $jenisList = Aset::select('jenis_barang')
            ->whereNotNull('jenis_barang')
            ->distinct()
            ->orderBy('jenis_barang')
            ->pluck('jenis_barang');

        $kecamatans = MasterKecamatan::where('kode_kabupatenkota', '3312')
            ->orderBy('nama')
            ->get();

        return view('aset.create', compact('jenisList', 'kecamatans'));
    }

    /**
     * ================= STORE =================
     */
    public function store(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'staff'])) {
            abort(403);
        }

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'jumlah'      => 'nullable|integer|min:0',
            'bahan'       => 'nullable|string|max:100',
            'warna'       => 'nullable|string|max:50',
            'foto.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $aset = Aset::create($request->all());

        RiwayatAset::create([
            'aset_id' => $aset->id,
            'user_id' => Auth::id(),
            'aksi' => 'Tambah',
            'keterangan' => 'Menambahkan aset: ' . $aset->nama_barang,
        ]);

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $path = $file->store('aset', 'public');

                AsetFoto::create([
                    'aset_id' => $aset->id,
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    /**
     * ================= EDIT =================
     */
    public function edit(Aset $aset)
    {
        if (!in_array(Auth::user()->role, ['admin', 'staff'])) {
            abort(403);
        }

        $aset->load('fotos');

        $jenisList = Aset::select('jenis_barang')
            ->whereNotNull('jenis_barang')
            ->distinct()
            ->orderBy('jenis_barang')
            ->pluck('jenis_barang');

        $kecamatans = MasterKecamatan::where('kode_kabupatenkota', '3312')
            ->orderBy('nama')
            ->get();

        return view('aset.edit', compact('aset', 'jenisList', 'kecamatans'));
    }

    /**
     * ================= UPDATE =================
     */
    public function update(Request $request, Aset $aset)
    {
        if (!in_array(Auth::user()->role, ['admin', 'staff'])) {
            abort(403);
        }

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kode_barang' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'bahan'       => 'nullable|string|max:100',
            'warna'       => 'nullable|string|max:50',
            'foto.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $dataLama = $aset->getOriginal();

        $aset->update($request->except('foto'));

        foreach ($aset->getChanges() as $field => $nilaiBaru) {
            if ($field === 'updated_at') {
                continue;
            }

            RiwayatAset::create([
                'aset_id' => $aset->id,
                'user_id' => Auth::id(),
                'aksi' => 'Update',
                'field' => $field,
                'nilai_lama' => $dataLama[$field] ?? null,
                'nilai_baru' => $nilaiBaru,
                'keterangan' => ucfirst(str_replace('_', ' ', $field)) . ' diperbarui',
            ]);
        }

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $path = $file->store('aset', 'public');

                AsetFoto::create([
                    'aset_id' => $aset->id,
                    'path' => $path,
                ]);

                RiwayatAset::create([
                    'aset_id' => $aset->id,
                    'user_id' => Auth::id(),
                    'aksi' => 'Upload Foto',
                    'field' => 'foto',
                    'nilai_lama' => null,
                    'nilai_baru' => $path,
                    'keterangan' => 'Menambahkan foto aset',
                ]);
            }
        }

        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil diperbarui.');
    }

    /**
     * ================= DELETE =================
     */
    public function destroy(Request $request, Aset $aset)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        // Validate SK input
        $request->validate([
            'sk_nomor' => ['required', 'string', 'max:255'],
        ]);

        // Record deletion with SK number
        RiwayatAset::create([
            'aset_id'   => $aset->id,
            'user_id'   => Auth::id(),
            'aksi'      => 'Hapus',
            'keterangan'=> 'Menghapus aset ke kotak sampah: ' . $aset->nama_barang,
            'sk_nomor'  => $request->input('sk_nomor'),
        ]);

        $aset->delete();

        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil dipindahkan ke kotak sampah.');
    }

    /**
     * ================= RESTORE =================
     */
    public function restore(Aset $aset)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $aset->restore();

        RiwayatAset::create([
            'aset_id' => $aset->id,
            'user_id' => Auth::id(),
            'aksi' => 'Restore',
            'keterangan' => 'Memulihkan aset dari kotak sampah: ' . $aset->nama_barang,
        ]);

        return redirect()->route('aset.index', ['status' => 'trash'])
            ->with('success', 'Aset berhasil dipulihkan.');
    }

    /**
     * ================= FORCE DELETE =================
     */
    public function forceDelete(Aset $aset)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        // Hapus file fisik foto aset terlebih dahulu
        foreach ($aset->fotos as $foto) {
            if (Storage::disk('public')->exists($foto->path)) {
                Storage::disk('public')->delete($foto->path);
            }
        }

        $aset->forceDelete();

        return redirect()->route('aset.index', ['status' => 'trash'])
            ->with('success', 'Aset berhasil dihapus secara permanen.');
    }

    /**
     * ================= PRINT PDF DETAIL PER 100 =================
     */
    public function printPdf(Request $request)
    {
        $limit = 100;
        $bagian = (int) $request->input('bagian', 1);

        if ($bagian < 1) {
            $bagian = 1;
        }

        $offset = ($bagian - 1) * $limit;

        $asets = Aset::orderBy('id', 'asc')
            ->skip($offset)
            ->take($limit)
            ->get();

        $totalAset = Aset::count();

        $totalNilai = Aset::all()->sum(function ($item) {
            return $item->harga * ($item->jumlah ?? 1);
        });

        $kondisi = [
            'Baik' => Aset::where('kondisi', 'Baik')->count(),
            'Rusak' => Aset::where('kondisi', 'Rusak')->count(),
            'Perbaikan' => Aset::where('kondisi', 'Perbaikan')->count(),
        ];

        $pdf = Pdf::loadView('aset.print', compact(
            'asets',
            'totalAset',
            'totalNilai',
            'kondisi',
            'bagian'
        ))->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-aset-bagian-' . $bagian . '.pdf');
    }
    public function printRingkasan()
{
    $asets = Aset::all();

    $totalAset = $asets->count();

    $totalNilai = $asets->sum(function ($item) {
        return ($item->harga ?? 0) * ($item->jumlah ?? 1);
    });

    $kondisi = [
        'Baik' => $asets->where('kondisi', 'Baik')->count(),
        'Rusak' => $asets->where('kondisi', 'Rusak')->count(),
        'Perbaikan' => $asets->where('kondisi', 'Perbaikan')->count(),
        'Belum Diisi' => $asets->whereNull('kondisi')->count(),
    ];

    $jenisBarang = Aset::selectRaw('COALESCE(jenis_barang, ?) as jenis_barang, COUNT(*) as jumlah', ['Belum Diisi'])
        ->groupBy('jenis_barang')
        ->orderBy('jumlah', 'desc')
        ->get();

    $kecamatan = Aset::selectRaw('COALESCE(kecamatan, ?) as kecamatan, COUNT(*) as jumlah', ['Belum Diisi'])
        ->groupBy('kecamatan')
        ->orderBy('jumlah', 'desc')
        ->get();

    $pdf = Pdf::loadView('laporan.print-ringkasan', compact(
        'totalAset',
        'totalNilai',
        'kondisi',
        'jenisBarang',
        'kecamatan'
    ))->setPaper('A4', 'portrait');

    return $pdf->stream('laporan-ringkasan-aset.pdf');
}

    /**
     * ================= EXPORT EXCEL =================
     */
    public function exportExcel()
    {
        return Excel::download(
            new AsetExport,
            'laporan_aset.xlsx'
        );
    }
}