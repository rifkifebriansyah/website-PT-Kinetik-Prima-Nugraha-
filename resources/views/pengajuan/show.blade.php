<x-app-layout>
    @php
        $title = 'Detail Pengajuan';
        $subtitle = 'Informasi pengajuan dan struk';
    @endphp

    <div class="card">
        <div class="card-head">
            <h2>Detail Pengajuan #{{ $pengajuan->id }}</h2>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a class="btn btn-primary" href="{{ route('pengajuan.cetak', $pengajuan) }}">Cetak / PDF</a>
                <a class="btn btn-ghost" href="{{ route('pengajuan.index') }}">Kembali</a>
            </div>
        </div>
        <div class="card-body">
            <div class="grid-2">
                <div class="card" style="box-shadow: var(--shadow-soft);">
                    <div class="card-body">
                        <div style="font-size:12px; color: var(--muted); font-weight:800;">Nama Pegawai</div>
                        <div style="font-weight: 900; font-size: 16px;">{{ $pengajuan->pegawai->nama_pegawai ?? $pengajuan->user->name }}</div>
                        <div style="margin-top: 10px; font-size:12px; color: var(--muted); font-weight:800;">Status</div>
                        <div style="margin-top: 6px;">
                            @if ($pengajuan->status === 'Disetujui')
                                <span class="badge badge-a">Disetujui</span>
                            @elseif ($pengajuan->status === 'Ditolak')
                                <span class="badge badge-r">Ditolak</span>
                            @else
                                <span class="badge badge-p">Pending</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card" style="box-shadow: var(--shadow-soft);">
                    <div class="card-body">
                        <div style="display:grid; gap: 10px;">
                            <div>
                                <div style="font-size:12px; color: var(--muted); font-weight:800;">Daftar Barang</div>
                                <div style="margin-top:6px; display:grid; gap:6px;">
                                    @foreach ($pengajuan->items as $it)
                                        <div style="font-weight:900;">• {{ $it->barang->nama_barang }} <span style="color:var(--muted);font-weight:800;">(x{{ $it->jumlah }})</span></div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="form-row">
                                <div>
                                    <div style="font-size:12px; color: var(--muted); font-weight:800;">Tanggal</div>
                                    <div style="font-weight: 900;">{{ optional($pengajuan->tanggal)->format('d/m/Y') }}</div>
                                </div>
                            </div>
                            <div>
                                <div style="font-size:12px; color: var(--muted); font-weight:800;">Alasan</div>
                                <div style="font-weight: 800; color:#0f172a;">{{ $pengajuan->alasan }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

