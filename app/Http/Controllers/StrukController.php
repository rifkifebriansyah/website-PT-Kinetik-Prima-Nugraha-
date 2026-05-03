<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StrukController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $activeRole = session('active_role', $user?->is_admin ? 'admin' : 'pegawai');

        $query = Pengajuan::with(['items.barang', 'pegawai'])
            ->whereNotNull('struk_pdf_path')
            ->latest('struk_sent_at');

        // Pegawai melihat struk milik akun sendiri.
        // Admin yang sedang mode pegawai boleh melihat semua struk untuk pengecekan cepat.
        if (! ($user?->is_admin && $activeRole === 'pegawai')) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $struk = $query->paginate(10);

        return view('struk.index', compact('struk'));
    }

    public function download(Pengajuan $pengajuan)
    {
        if ($pengajuan->user_id !== Auth::id()) {
            abort(403);
        }

        if (! $pengajuan->struk_pdf_path || ! Storage::disk('public')->exists($pengajuan->struk_pdf_path)) {
            return back()->with('success', 'File struk belum tersedia.');
        }

        return Storage::disk('public')->download(
            $pengajuan->struk_pdf_path,
            'struk-pengajuan-' . $pengajuan->id . '.pdf'
        );
    }

    public function show(Pengajuan $pengajuan)
    {
        $user = Auth::user();
        $activeRole = session('active_role', $user?->is_admin ? 'admin' : 'pegawai');
        $canViewAll = (bool) ($user?->is_admin && $activeRole === 'pegawai');

        if (! $canViewAll && $pengajuan->user_id !== Auth::id()) {
            abort(403);
        }

        if (! $pengajuan->struk_pdf_path || ! Storage::disk('public')->exists($pengajuan->struk_pdf_path)) {
            return back()->with('success', 'File struk belum tersedia.');
        }

        $fullPath = Storage::disk('public')->path($pengajuan->struk_pdf_path);
        return response()->file($fullPath, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}
