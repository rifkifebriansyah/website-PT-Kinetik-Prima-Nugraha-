<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $activeRole = session('active_role', $user?->is_admin ? 'admin' : 'pegawai');
        $isAdminView = (bool) ($user?->is_admin && $activeRole === 'admin');
        $query = Pengajuan::query();

        if (! $isAdminView) {
            $query->where('user_id', $user?->id);
        }

        $totalPengajuan = (clone $query)->count();
        $pending = (clone $query)->where('status', 'Pending')->count();
        $disetujui = (clone $query)->where('status', 'Disetujui')->count();
        $ditolak = (clone $query)->where('status', 'Ditolak')->count();

        $riwayatTerbaru = (clone $query)
            ->with(['items.barang', 'pegawai'])
            ->latest()
            ->take(5)
            ->get();

        $barang = Barang::orderBy('nama_barang')->get();

        return view('dashboard', compact('totalPengajuan', 'pending', 'disetujui', 'ditolak', 'riwayatTerbaru', 'barang', 'user', 'isAdminView'));
    }
}

