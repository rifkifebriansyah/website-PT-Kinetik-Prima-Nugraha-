<x-app-layout>
    @php
        $title = 'Tambah Pegawai';
        $subtitle = 'Input master data pegawai';
    @endphp

    <div class="card">
        <div class="card-head">
            <h2>Form Tambah Pegawai</h2>
            <a class="btn btn-ghost" href="{{ route('pegawai.index') }}">Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('pegawai.store') }}">
                @csrf

                <div class="form-row">
                    <div class="field">
                        <label for="nama_pegawai">Nama Pegawai</label>
                        <input id="nama_pegawai" class="control" name="nama_pegawai" value="{{ old('nama_pegawai') }}" required>
                        @error('nama_pegawai') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="nip">NIP</label>
                        <input id="nip" class="control" name="nip" value="{{ old('nip') }}" required>
                        @error('nip') <div class="err">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="field">
                        <label for="jabatan">Jabatan</label>
                        <input id="jabatan" class="control" name="jabatan" value="{{ old('jabatan') }}">
                        @error('jabatan') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="departemen">Departemen</label>
                        <input id="departemen" class="control" name="departemen" value="{{ old('departemen') }}">
                        @error('departemen') <div class="err">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="margin-top: 12px;">
                    <button class="btn btn-blue" type="submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
