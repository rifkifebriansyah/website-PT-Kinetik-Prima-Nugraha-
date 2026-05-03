<x-app-layout>
    @php
        $title = 'Pengajuan Barang';
        $subtitle = 'Buat pengajuan baru';
    @endphp

    <div class="card">
        <div class="card-head">
            <h2>Form Pengajuan</h2>
            <a class="btn btn-ghost" href="{{ route('pengajuan.index') }}">Riwayat</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('pengajuan.store') }}">
                @csrf

                <div class="form-row one" style="margin-bottom: 12px;">
                    <div class="field">
                        <label for="pegawai_id">Pegawai</label>
                        <select id="pegawai_id" name="pegawai_id" class="control" required>
                            <option value="">-- Pilih Pegawai --</option>
                            @foreach ($pegawai as $p)
                                <option value="{{ $p->id }}" @selected(old('pegawai_id') == $p->id)>
                                    {{ $p->nama_pegawai }} (NIP: {{ $p->nip }})
                                </option>
                            @endforeach
                        </select>
                        @error('pegawai_id') <div class="err">{{ $message }}</div> @enderror
                    </div>
                </div>

                <template id="itemRowTpl">
                    <tr>
                        <td>
                            <select name="barang_id[]" class="control" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach ($barang as $b)
                                    <option value="{{ $b->id }}">{{ $b->nama_barang }} (Stok: {{ $b->stok }})</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input class="control" type="number" min="1" name="jumlah[]" value="1" required>
                        </td>
                        <td style="text-align:center;">
                            <button class="btn btn-danger" type="button" onclick="removeItemRow(this)">Hapus</button>
                        </td>
                    </tr>
                </template>

                <div class="card" style="box-shadow: var(--shadow-soft); margin-bottom: 12px;">
                    <div class="card-body">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap;">
                            <div style="font-weight: 900;">Daftar Barang</div>
                            <button class="btn btn-blue" type="button" onclick="addItemRow()">+ Tambah Barang</button>
                        </div>

                        <div class="table-wrap" style="margin-top: 10px;">
                            <table id="itemsTable">
                                <thead>
                                    <tr>
                                        <th>Barang</th>
                                        <th style="width:160px;">Jumlah</th>
                                        <th style="width:120px; text-align:center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $oldBarang = old('barang_id', []);
                                        $oldJumlah = old('jumlah', []);
                                        $rows = max(1, is_array($oldBarang) ? count($oldBarang) : 1);
                                    @endphp

                                    @for ($i = 0; $i < $rows; $i++)
                                        <tr>
                                            <td>
                                                <select name="barang_id[]" class="control" required>
                                                    <option value="">-- Pilih Barang --</option>
                                                    @foreach ($barang as $b)
                                                        <option value="{{ $b->id }}" @selected(($oldBarang[$i] ?? '') == $b->id)>
                                                            {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input class="control" type="number" min="1" name="jumlah[]" value="{{ $oldJumlah[$i] ?? 1 }}" required>
                                            </td>
                                            <td style="text-align:center;">
                                                <button class="btn btn-danger" type="button" onclick="removeItemRow(this)">Hapus</button>
                                            </td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>

                        @error('barang_id') <div class="err">{{ $message }}</div> @enderror
                        @error('barang_id.*') <div class="err">{{ $message }}</div> @enderror
                        @error('jumlah') <div class="err">{{ $message }}</div> @enderror
                        @error('jumlah.*') <div class="err">{{ $message }}</div> @enderror
                        <div class="hint">Tambahkan beberapa baris barang jika perlu.</div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="field">
                        <label for="tanggal">Tanggal</label>
                        <input id="tanggal" class="control" type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required>
                        @error('tanggal') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="alasan">Alasan</label>
                        <input id="alasan" class="control" name="alasan" value="{{ old('alasan') }}" required>
                        @error('alasan') <div class="err">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="margin-top: 12px;">
                    <button class="btn btn-primary" type="submit">Kirim Pengajuan</button>
                </div>
            </form>

            <script>
                function addItemRow() {
                    var tbody = document.querySelector('#itemsTable tbody');
                    if (!tbody) return;

                    var tpl = document.getElementById('itemRowTpl');
                    if (!tpl || !tpl.content) return;
                    tbody.appendChild(tpl.content.cloneNode(true));
                }

                function removeItemRow(btn) {
                    var tr = btn && btn.closest ? btn.closest('tr') : null;
                    if (!tr) return;
                    var tbody = tr.parentElement;
                    tr.remove();
                    if (tbody && tbody.children.length === 0) {
                        addItemRow();
                    }
                }
            </script>
        </div>
    </div>
</x-app-layout>

