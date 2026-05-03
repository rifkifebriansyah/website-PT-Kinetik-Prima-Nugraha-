<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengajuanRequest;
use App\Http\Requests\UpdatePengajuanRequest;
use App\Models\Barang;
use App\Models\Pegawai;
use App\Models\Pengajuan;
use App\Models\PengajuanItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Pengajuan::with(['items.barang', 'user', 'pegawai'])->latest();

        if (! $user?->is_admin) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuan = $query->paginate(10);

        return view('pengajuan.index', [
            'pengajuan' => $pengajuan,
            'status' => $request->status,
        ]);
    }

    public function create()
    {
        $barang = Barang::orderBy('nama_barang')->get();
        $pegawai = Pegawai::orderBy('nama_pegawai')->get();
        return view('pengajuan.create', compact('barang', 'pegawai'));
    }

    public function store(StorePengajuanRequest $request)
    {
        $pengajuan = Pengajuan::create([
            'user_id' => Auth::id(),
            'pegawai_id' => $request->pegawai_id,
            'alasan' => $request->alasan,
            'tanggal' => $request->tanggal,
            'status' => 'Pending',
        ]);

        $barangIds = $request->input('barang_id', []);
        $jumlahs = $request->input('jumlah', []);

        foreach ($barangIds as $i => $barangId) {
            $qty = (int) ($jumlahs[$i] ?? 0);
            if ($qty <= 0) {
                continue;
            }

            PengajuanItem::create([
                'pengajuan_id' => $pengajuan->id,
                'barang_id' => $barangId,
                'jumlah' => $qty,
            ]);
        }

        $redirect = redirect()
            ->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil dikirim.');

        if (Auth::user()?->is_admin) {
            $redirect->with('offer_admin_switch', true);
        }

        return $redirect;
    }

    public function show(Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);
        $pengajuan->load(['items.barang', 'user', 'pegawai']);

        return view('pengajuan.show', compact('pengajuan'));
    }

    public function update(UpdatePengajuanRequest $request, Pengajuan $pengajuan)
    {
        $pengajuan->update($request->validated());
        return back()->with('success', 'Status pengajuan diperbarui.');
    }

    public function destroy(Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);
        $pengajuan->delete();

        return redirect()
            ->route('pengajuan.index')
            ->with('success', 'Pengajuan dihapus.');
    }

    public function cetak(Pengajuan $pengajuan)
    {
        $this->authorizeOwner($pengajuan);
        $pengajuan->load(['items.barang', 'user', 'pegawai']);

        $pdf = Pdf::loadView('pengajuan.invoice', compact('pengajuan'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('pengajuan-' . $pengajuan->id . '.pdf');
    }

    protected function authorizeOwner(Pengajuan $pengajuan): void
    {
        if ($pengajuan->user_id !== Auth::id()) {
            abort(403);
        }
    }
}

