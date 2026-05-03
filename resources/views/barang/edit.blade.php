<x-app-layout>
    @php
        $title = 'Edit Barang';
        $subtitle = 'Perbarui master data barang';
    @endphp

    <div class="card">
        <div class="card-head">
            <h2>Form Edit Barang</h2>
            <a class="btn btn-ghost" href="{{ route('barang.index') }}">Kembali</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('barang.update', $barang) }}">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="field">
                        <label for="nama_barang">Nama Barang</label>
                        <input id="nama_barang" class="control" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                        @error('nama_barang') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="kategori">Kategori</label>
                        <input id="kategori" class="control" name="kategori" value="{{ old('kategori', $barang->kategori) }}" required>
                        @error('kategori') <div class="err">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="field">
                        <label for="stok">Stok</label>
                        <input id="stok" class="control" type="number" min="0" name="stok" value="{{ old('stok', $barang->stok) }}" required>
                        @error('stok') <div class="err">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="deskripsi">Deskripsi</label>
                        <input id="deskripsi" class="control" name="deskripsi" value="{{ old('deskripsi', $barang->deskripsi) }}" required>
                        @error('deskripsi') <div class="err">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="margin-top: 12px;">
                    <button class="btn btn-blue" type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

