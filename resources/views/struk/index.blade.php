<x-app-layout>
    @php
        $title = 'Struk dari Admin';
        $subtitle = 'Lihat struk pengajuan yang sudah dikirim';
    @endphp

    <div class="card">
        <div class="card-head">
            <h2>Daftar Struk Pengajuan</h2>
            <form method="GET" action="{{ route('struk.index') }}" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <select name="status" class="control" style="min-width: 200px;">
                    <option value="">Semua Status</option>
                    <option value="Disetujui" @selected(request('status')==='Disetujui')>Disetujui</option>
                    <option value="Ditolak" @selected(request('status')==='Ditolak')>Ditolak</option>
                </select>
                <button class="btn btn-ghost" type="submit">Filter</button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID Pengajuan</th>
                            <th>Barang</th>
                            <th>Status</th>
                            <th>Dikirim Admin</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($struk as $item)
                            <tr>
                                <td>#{{ $item->id }}</td>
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
                                <td>{{ optional($item->struk_sent_at)->format('d/m/Y H:i') }}</td>
                                <td style="text-align:center;">
                                    <a class="btn btn-primary" href="{{ route('struk.show', $item) }}" target="_blank" rel="noopener">Lihat Struk</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:14px; color: var(--muted); font-weight: 800;">
                                    Belum ada struk dari admin.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 14px;">
                {{ $struk->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
