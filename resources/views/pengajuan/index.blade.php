<x-app-layout>
    @php
        $title = 'Riwayat Pengajuan';
        $subtitle = 'Pantau status pengajuan Anda';
        $isAdmin = (bool) (Auth::user()->is_admin ?? false);
    @endphp

    <div class="card">
        <div class="card-head">
            <h2>Daftar Pengajuan</h2>
            <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <form method="GET" action="{{ route('pengajuan.index') }}" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                    <select name="status" class="control" style="min-width: 200px;">
                        <option value="">Semua Status</option>
                        <option value="Pending" @selected(request('status')==='Pending')>Pending</option>
                        <option value="Disetujui" @selected(request('status')==='Disetujui')>Disetujui</option>
                        <option value="Ditolak" @selected(request('status')==='Ditolak')>Ditolak</option>
                    </select>
                    <button class="btn btn-ghost" type="submit">Filter</button>
                    @if (request('status'))
                        <a class="btn btn-ghost" href="{{ route('pengajuan.index') }}">Reset</a>
                    @endif
                </form>
            </div>
        </div>
        <div class="card-body">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            @if ($isAdmin)
                                <th>Pegawai</th>
                            @endif
                            <th>Barang</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuan as $item)
                            <tr>
                                @if ($isAdmin)
                                    <td style="white-space:nowrap;">{{ $item->pegawai->nama_pegawai ?? $item->user->name }}</td>
                                @endif
                                <td>
                                    <div style="display:grid; gap:6px;">
                                        @foreach ($item->items as $it)
                                            <div>• {{ $it->barang->nama_barang }} <span style="color:var(--muted);font-weight:800;">(x{{ $it->jumlah }})</span></div>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    @if ($item->status === 'Disetujui')
                                        <span class="badge badge-a">Disetujui</span>
                                    @elseif ($item->status === 'Ditolak')
                                        <span class="badge badge-r">Ditolak</span>
                                    @else
                                        <span class="badge badge-p">Pending</span>
                                    @endif
                                </td>
                                <td>{{ optional($item->tanggal)->format('d/m/Y') }}</td>
                                <td style="text-align:center; white-space:nowrap;">
                                    @if ($item->struk_pdf_path)
                                        <a class="btn btn-primary" href="{{ route('struk.show', $item) }}" target="_blank" rel="noopener">Lihat Struk</a>
                                    @else
                                        <span style="color:var(--muted);font-weight:800;">Menunggu kiriman admin</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? 5 : 4 }}" style="padding:14px; color: var(--muted); font-weight: 800;">Belum ada pengajuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 14px;">
                {{ $pengajuan->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

