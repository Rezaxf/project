<?php

namespace App\Http\Controllers;

use App\Models\RiwayatAset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatAsetController extends Controller
{
    public function index(Request $request)
    {
        $pilihanPerPage = [10, 15, 25, 50, 100];
        $perPage = (int) $request->input('per_page', 15);

        if (!in_array($perPage, $pilihanPerPage, true)) {
            $perPage = 15;
        }

        $riwayats = RiwayatAset::with(['aset', 'user'])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('riwayat.index', compact('riwayats'));
    }

    public function destroy(RiwayatAset $riwayatAset)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        $riwayatAset->delete();

        return redirect()
            ->route('riwayat.index')
            ->with('success', 'Riwayat aset berhasil dihapus.');
    }
}