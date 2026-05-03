<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePengajuanRequest;
use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class PengajuanApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengajuan::with(['user', 'pegawai', 'items.barang'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuan = $query->paginate(10);

        return view('admin.pengajuan.index', [
            'pengajuan' => $pengajuan,
        ]);
    }

    public function approve(Pengajuan $pengajuan)
    {
        $pengajuan->update(['status' => 'Disetujui']);
        return back()->with('success', 'Pengajuan disetujui.');
    }

    public function reject(Pengajuan $pengajuan)
    {
        $pengajuan->update(['status' => 'Ditolak']);
        return back()->with('success', 'Pengajuan ditolak.');
    }

    public function edit(Pengajuan $pengajuan)
    {
        $pengajuan->load(['user', 'pegawai', 'items.barang']);
        return view('admin.pengajuan.edit', compact('pengajuan'));
    }

    public function update(UpdatePengajuanRequest $request, Pengajuan $pengajuan)
    {
        $pengajuan->update($request->validated());
        return redirect()->route('admin.pengajuan.index')->with('success', 'Status pengajuan diperbarui.');
    }

    public function kirimStruk(Pengajuan $pengajuan)
    {
        if ($pengajuan->status === 'Pending') {
            return back()->with('success', 'Pengajuan masih pending, proses status terlebih dahulu.');
        }

        $pengajuan->load(['items.barang', 'user', 'pegawai']);

        $pdf = Pdf::loadView('pengajuan.invoice', compact('pengajuan'))
            ->setPaper('A4', 'portrait');

        if ($pengajuan->struk_pdf_path && Storage::disk('public')->exists($pengajuan->struk_pdf_path)) {
            Storage::disk('public')->delete($pengajuan->struk_pdf_path);
        }

        $path = 'struk/pengajuan-' . $pengajuan->id . '-' . now()->format('YmdHis') . '.pdf';
        Storage::disk('public')->put($path, $pdf->output());

        $pengajuan->update([
            'struk_pdf_path' => $path,
            'struk_sent_at' => now(),
            'struk_sent_by' => Auth::id(),
        ]);

        return back()->with('success', 'Struk PDF berhasil dikirim ke pegawai.');
    }

    public function downloadStruk(Pengajuan $pengajuan)
    {
        if (! $pengajuan->struk_pdf_path || ! Storage::disk('public')->exists($pengajuan->struk_pdf_path)) {
            return back()->with('success', 'File struk belum tersedia.');
        }

        return Storage::disk('public')->download(
            $pengajuan->struk_pdf_path,
            'struk-pengajuan-' . $pengajuan->id . '.pdf'
        );
    }
}

