<x-app-layout>
    @php
        $title = 'Data Barang';
        $subtitle = 'Kelola master data barang';
    @endphp

    <div class="card">
        <div class="card-head">
            <h2>Daftar Barang</h2>
            <a class="btn btn-blue" href="{{ route('barang.create') }}">Tambah Barang</a>
        </div>
        <div class="card-body">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th style="text-align:right;">Stok</th>
                            <th>Deskripsi</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barang as $item)
                            <tr>
                                <td>{{ $item->nama_barang }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td style="text-align:right;">{{ $item->stok }}</td>
                                <td>{{ $item->deskripsi }}</td>
                                <td style="text-align:center; white-space:nowrap;">
                                    <a class="btn btn-ghost" href="{{ route('barang.edit', $item) }}">Edit</a>
                                    <form style="display:inline;" method="POST" action="{{ route('barang.destroy', $item) }}"
                                        data-swal-confirm
                                        data-swal-title="Hapus data barang?"
                                        data-swal-text="Data barang yang dihapus tidak dapat dikembalikan."
                                        data-swal-confirm-text="Ya, hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:14px; color: var(--muted); font-weight: 800;">
                                    Belum ada data barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 14px;">
                {{ $barang->links() }}
            </div>
        </div>
    </div>
</x-app-layout>

