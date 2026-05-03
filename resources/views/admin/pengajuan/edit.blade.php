<x-app-layout>
    @php
        $title = 'Edit Status Pengajuan';
        $subtitle = 'Ubah status pengajuan';
    @endphp

    <div class="card">
        <div class="card-head">
            <h2>Edit Status #{{ $pengajuan->id }}</h2>
            <a class="btn btn-ghost" href="{{ route('admin.pengajuan.index') }}">Kembali</a>
        </div>
        <div class="card-body">
            <div class="grid-2">
                <div class="card" style="box-shadow: var(--shadow-soft);">
                    <div class="card-body">
                        <div style="font-size:12px; color: var(--muted); font-weight:800;">Pegawai</div>
                        <div style="font-weight: 900; font-size: 16px;">{{ $pengajuan->pegawai->nama_pegawai ?? $pengajuan->user->name }}</div>

                        <div style="margin-top: 12px; font-size:12px; color: var(--muted); font-weight:800;">Tanggal</div>
                        <div style="font-weight: 900;">{{ optional($pengajuan->tanggal)->format('d/m/Y') }}</div>

                        <div style="margin-top: 12px; font-size:12px; color: var(--muted); font-weight:800;">Barang</div>
                        <div style="margin-top:6px; display:grid; gap:6px;">
                            @foreach ($pengajuan->items as $it)
                                <div style="font-weight:900;">• {{ $it->barang->nama_barang }} <span style="color:var(--muted);font-weight:800;">(x{{ $it->jumlah }})</span></div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card" style="box-shadow: var(--shadow-soft);">
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.pengajuan.update', $pengajuan) }}">
                            @csrf
                            @method('PATCH')

                            <div class="field">
                                <label for="status">Status</label>
                                <select id="status" name="status" class="control" required>
                                    <option value="Pending" @selected(old('status', $pengajuan->status)==='Pending')>Pending</option>
                                    <option value="Disetujui" @selected(old('status', $pengajuan->status)==='Disetujui')>Disetujui</option>
                                    <option value="Ditolak" @selected(old('status', $pengajuan->status)==='Ditolak')>Ditolak</option>
                                </select>
                                @error('status') <div class="err">{{ $message }}</div> @enderror
                            </div>

                            <div style="margin-top: 12px;">
                                <button class="btn btn-blue" type="submit">Simpan Perubahan</button>
                            </div>
                        </form>

                        <div class="hint" style="margin-top: 10px;">
                            Anda juga bisa memakai tombol Setujui/Tolak di halaman daftar admin.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

