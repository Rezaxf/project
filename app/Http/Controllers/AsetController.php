<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\AsetFoto;
use App\Models\RiwayatAset;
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

        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $like = '%' . $search . '%';
            $driver = $query->getConnection()->getDriverName();
            $operator = $driver === 'pgsql' ? 'ILIKE' : 'LIKE';
            $nupExpr = $driver === 'pgsql' ? 'nup::text' : 'CAST(nup AS CHAR)';

            $query->where(function ($q) use ($like, $operator, $nupExpr) {
                $q->where('nama_barang', $operator, $like)
                    ->orWhere('kode_barang', $operator, $like)
                    ->orWhere('merk_tipe', $operator, $like)
                    ->orWhereRaw("{$nupExpr} {$operator} ?", [$like])
                    ->orWhereRaw("COALESCE(kode_sku, '') {$operator} ?", [$like])
                    ->orWhereRaw("COALESCE(jenis_barang, '') {$operator} ?", [$like]);
            });
        }

        if ($request->merk_tipe) {
            $query->where('merk_tipe', $request->merk_tipe);
        }

        if ($request->ruangan) {
            $query->where('ruangan', $request->ruangan);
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

        return view('aset.create', compact('jenisList'));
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
            'gedung'      => 'nullable|string|max:255',
            'lantai'      => 'nullable|string|max:255',
            'ruangan'     => 'nullable|string|max:255',
            'pj_ruangan'  => 'nullable|string|max:255',
            'foto.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $aset = Aset::create($request->all());

        RiwayatAset::create([
            'aset_id'    => $aset->id,
            'user_id'    => Auth::id(),
            'aksi'       => 'Tambah',
            'keterangan' => 'Menambahkan aset: ' . $aset->nama_barang,
        ]);

        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                $path = $file->store('aset', 'public');

                AsetFoto::create([
                    'aset_id' => $aset->id,
                    'path'    => $path,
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

        return view('aset.edit', compact('aset', 'jenisList'));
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
            'gedung'      => 'nullable|string|max:255',
            'lantai'      => 'nullable|string|max:255',
            'ruangan'     => 'nullable|string|max:255',
            'pj_ruangan'  => 'nullable|string|max:255',
            'foto.*'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $dataLama = $aset->getOriginal();

        $aset->update($request->except('foto'));

        foreach ($aset->getChanges() as $field => $nilaiBaru) {
            if ($field === 'updated_at') {
                continue;
            }

            RiwayatAset::create([
                'aset_id'    => $aset->id,
                'user_id'    => Auth::id(),
                'aksi'       => 'Update',
                'field'      => $field,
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
                    'path'    => $path,
                ]);

                RiwayatAset::create([
                    'aset_id'    => $aset->id,
                    'user_id'    => Auth::id(),
                    'aksi'       => 'Upload Foto',
                    'field'      => 'foto',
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

        $request->validate([
            'sk_nomor' => ['required', 'string', 'max:255'],
        ]);

        RiwayatAset::create([
            'aset_id'    => $aset->id,
            'user_id'    => Auth::id(),
            'aksi'       => 'Hapus',
            'keterangan' => 'Menghapus aset ke kotak sampah: ' . $aset->nama_barang,
            'sk_nomor'   => $request->input('sk_nomor'),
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
            'aset_id'    => $aset->id,
            'user_id'    => Auth::id(),
            'aksi'       => 'Restore',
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
     * ================= IMPORT CSV =================
     */
    public function import(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'staff'])) {
            abort(403);
        }

        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        $content = file_get_contents($path);
        // Bersihkan BOM UTF-8 Excel
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);
        $lines = explode(PHP_EOL, $content);

        if (empty($lines) || count($lines) <= 1) {
            return back()->with('error', 'File CSV kosong.');
        }

        // Hapus baris pertama (Header)
        array_shift($lines);

        $successCount = 0;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) {
                continue;
            }

            // Pecah kolom berdasarkan titik koma (;)
            $row = explode(';', $line);

            // Jika gagal, coba pecah dengan koma (,)
            if (count($row) < 16) {
                $row = str_getcsv($line, ',');
            }

            if (count($row) < 16) {
                continue;
            }

            // Bersihkan spasi dan tanda kutip ganda
            $row = array_map(function ($val) {
                return trim($val, " \t\n\r\0\x0B\"");
            }, $row);

            // Konversi format tanggal DD/MM/YYYY ke YYYY-MM-DD
            $tanggal = null;
            if (!empty($row[9])) {
                $rawDate = str_replace(['/', '.'], '-', $row[9]);
                $time = strtotime($rawDate);
                $tanggal = $time !== false ? date('Y-m-d', $time) : null;
            }

            // Simpan ke database dengan mapping indeks kolom yang presisi
            $aset = Aset::create([
                'nama_barang'       => $row[0] ?? null,
                'kode_barang'       => $row[1] ?? null,
                'kode_sku'          => $row[2] ?? null,
                'nup'               => $row[3] ?? null,
                'merk_tipe'         => $row[4] ?? null,
                'jumlah'            => is_numeric($row[5]) ? (int) $row[5] : 1,
                'harga'             => is_numeric($row[6]) ? (float) $row[6] : 0,
                'spesifikasi'       => $row[7] ?? null,
                'cara_perolehan'    => $row[8] ?? null,
                'tanggal_perolehan' => $tanggal,
                'jenis_barang'      => $row[10] ?? null,
                'kondisi'           => $row[11] ?? null,
                'gedung'            => !empty($row[12]) ? $row[12] : 'Gedung A10',
                'lantai'            => $row[13] ?? null,
                'ruangan'           => $row[14] ?? null,
                'pj_ruangan'        => $row[15] ?? null,
            ]);

            RiwayatAset::create([
                'aset_id'    => $aset->id,
                'user_id'    => Auth::id(),
                'aksi'       => 'Tambah',
                'keterangan' => 'Import CSV: Menambahkan aset ' . $aset->nama_barang,
            ]);

            $successCount++;
        }

        return redirect()->route('aset.index')
            ->with('success', "Berhasil mengimpor $successCount data aset baru secara lengkap!");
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

        // Perbaikan typo offset
        $offset = ($bagian - 1) * $limit;

        $asets = Aset::orderBy('id', 'asc')
            ->skip($offset)
            ->take($limit)
            ->get();

        $totalAset = Aset::count();

        $totalNilai = Aset::all()->sum(function ($item) {
            return ($item->harga ?? 0) * ($item->jumlah ?? 1);
        });

        $kondisi = [
            'Baik'      => Aset::where('kondisi', 'Baik')->count(),
            'Rusak'     => Aset::where('kondisi', 'Rusak')->count(),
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
            'Baik'        => $asets->where('kondisi', 'Baik')->count(),
            'Rusak'       => $asets->where('kondisi', 'Rusak')->count(),
            'Perbaikan'   => $asets->where('kondisi', 'Perbaikan')->count(),
            'Belum Diisi' => $asets->whereNull('kondisi')->count(),
        ];

        $jenisBarang = Aset::selectRaw('COALESCE(jenis_barang, ?) as jenis_barang, COUNT(*) as jumlah', ['Belum Diisi'])
            ->groupBy('jenis_barang')
            ->orderBy('jumlah', 'desc')
            ->get();

        $ruangan = Aset::selectRaw('COALESCE(ruangan, ?) as ruangan, COUNT(*) as jumlah', ['Belum Diisi'])
            ->groupBy('ruangan')
            ->orderBy('jumlah', 'desc')
            ->get();

        $pdf = Pdf::loadView('laporan.print-ringkasan', compact(
            'totalAset',
            'totalNilai',
            'kondisi',
            'jenisBarang',
            'ruangan'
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
            'laporan_aset_kampus.xlsx'
        );
    }
}