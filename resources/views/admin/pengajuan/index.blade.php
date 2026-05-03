<x-app-layout>
    @php
        $title = 'Approval Pengajuan';
        $subtitle = 'Setujui atau tolak pengajuan';
    @endphp

    <div class="card">
        <div class="card-head">
            <h2>Daftar Pengajuan (Admin)</h2>
            <form method="GET" action="{{ route('admin.pengajuan.index') }}" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                <select name="status" class="control" style="min-width: 200px;">
                    <option value="">Semua Status</option>
                    <option value="Pending" @selected(request('status')==='Pending')>Pending</option>
                    <option value="Disetujui" @selected(request('status')==='Disetujui')>Disetujui</option>
                    <option value="Ditolak" @selected(request('status')==='Ditolak')>Ditolak</option>
                </select>
                <button class="btn btn-ghost" type="submit">Filter</button>
                @if (request('status'))
                    <a class="btn btn-ghost" href="{{ route('admin.pengajuan.index') }}">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:70px;">ID</th>
                            <th>Pegawai</th>
                            <th>Barang (Jumlah)</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Struk</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuan as $p)
                            <tr>
                                <td>#{{ $p->id }}</td>
                                <td>{{ $p->pegawai->nama_pegawai ?? $p->user->name }}</td>
                                <td>
                                    <div style="display:grid; gap:6px;">
                                        @foreach ($p->items as $it)
                                            <div>• {{ $it->barang->nama_barang }} <span style="color:var(--muted);font-weight:800;">(x{{ $it->jumlah }})</span></div>
                                        @endforeach
                                    </div>
                                </td>
                                <td>{{ optional($p->tanggal)->format('d/m/Y') }}</td>
                                <td>
                                    @if ($p->status === 'Disetujui')
                                        <span class="badge badge-a">Disetujui</span>
                                    @elseif ($p->status === 'Ditolak')
                                        <span class="badge badge-r">Ditolak</span>
                                    @else
                                        <span class="badge badge-p">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($p->struk_pdf_path)
                                        <div style="display:grid; gap:6px;">
                                            <span class="badge badge-a">Terkirim</span>
                                            <span style="color:var(--muted);font-size:12px;">{{ optional($p->struk_sent_at)->format('d/m/Y H:i') }}</span>
                                        </div>
                                    @else
                                        <span style="color:var(--muted);font-weight:800;">Belum dikirim</span>
                                    @endif
                                </td>
                                <td style="text-align:center; white-space:nowrap;">
                                    @if ($p->status === 'Pending')
                                        <form style="display:inline;" method="POST" action="{{ route('admin.pengajuan.approve', $p) }}"
                                            data-swal-confirm
                                            data-swal-title="Setujui pengajuan ini?"
                                            data-swal-text="Status pengajuan akan diubah menjadi Disetujui."
                                            data-swal-confirm-text="Ya, setujui">
                                            @csrf
                                            <button class="btn btn-primary" type="submit">Setujui</button>
                                        </form>
                                        <form style="display:inline;" method="POST" action="{{ route('admin.pengajuan.reject', $p) }}"
                                            data-swal-confirm
                                            data-swal-title="Tolak pengajuan ini?"
                                            data-swal-text="Status pengajuan akan diubah menjadi Ditolak."
                                            data-swal-confirm-text="Ya, tolak">
                                            @csrf
                                            <button class="btn btn-danger" type="submit">Tolak</button>
                                        </form>
                                    @else
                                        <form style="display:inline;" method="POST" action="{{ route('admin.pengajuan.kirim-struk', $p) }}"
                                            data-swal-confirm
                                            data-swal-title="Kirim struk ke pegawai?"
                                            data-swal-text="Sistem akan membuat PDF struk dan mengirimnya ke menu pegawai."
                                            data-swal-confirm-text="Ya, kirim struk">
                                            @csrf
                                            <button class="btn btn-primary" type="submit">{{ $p->struk_pdf_path ? 'Kirim Ulang Struk' : 'Kirim Struk' }}</button>
                                        </form>
                                        @if ($p->struk_pdf_path)
                                            <a class="btn btn-ghost" href="{{ route('admin.pengajuan.download-struk', $p) }}">Unduh Struk</a>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:14px; color: var(--muted); font-weight: 800;">Belum ada pengajuan.</td>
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

