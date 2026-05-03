<x-app-layout>
    @php
        $title = 'Data Pegawai';
        $subtitle = 'Kelola master data pegawai';
    @endphp

    <div class="card">
        <div class="card-head">
            <h2>Daftar Pegawai</h2>
            <a class="btn btn-blue" href="{{ route('pegawai.create') }}">Tambah Pegawai</a>
        </div>
        <div class="card-body">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Pegawai</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Departemen</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pegawai as $item)
                            <tr>
                                <td>{{ $item->nama_pegawai }}</td>
                                <td>{{ $item->nip }}</td>
                                <td>{{ $item->jabatan ?: '-' }}</td>
                                <td>{{ $item->departemen ?: '-' }}</td>
                                <td style="text-align:center; white-space:nowrap;">
                                    <a class="btn btn-ghost" href="{{ route('pegawai.edit', $item) }}">Edit</a>
                                    <form style="display:inline;" method="POST" action="{{ route('pegawai.destroy', $item) }}"
                                        data-swal-confirm
                                        data-swal-title="Hapus data pegawai?"
                                        data-swal-text="Data pegawai yang dihapus tidak dapat dikembalikan."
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
                                    Belum ada data pegawai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 14px;">
                {{ $pegawai->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
