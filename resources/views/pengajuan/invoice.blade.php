<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pengajuan #{{ $pengajuan->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 24px; color: #0f172a; }
        .header {
            text-align: center;
            margin-bottom: 14px;
            border: 1px solid #cbd5e1;
            background: #f8fbff;
            padding: 12px 10px;
        }
        .header h2 { margin: 0; font-size: 20px; letter-spacing: .5px; }
        .header p { margin: 8px 0 0; font-size: 12px; color: #334155; }
        .meta {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            margin-bottom: 12px;
        }
        .meta td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            font-size: 12px;
        }
        .meta .label {
            width: 22%;
            background: #f1f5f9;
            font-weight: bold;
        }
        .items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        .items th, .items td {
            border: 1px solid #cbd5e1;
            padding: 8px;
            font-size: 12px;
            text-align: left;
        }
        .items th {
            background: #eaf2ff;
            color: #1e3a8a;
            font-weight: bold;
        }
        .items .no { width: 40px; text-align: center; }
        .items .qty { width: 80px; text-align: center; }
        .reason {
            margin-top: 10px;
            border: 1px solid #cbd5e1;
            padding: 8px;
            background: #f8fafc;
        }
        .reason b { display: inline-block; margin-bottom: 4px; }
        .footer-note { margin-top: 50px; text-align: right; font-size: 12px; color: #334155; }
    </style>
</head>
<body>
    <div class="header">
        <h2>STRUK PENGAJUAN BARANG</h2>
        <p>E-BARANG</p>
    </div>

    <table class="meta">
        <tr>
            <td class="label">No. Pengajuan</td>
            <td>#{{ $pengajuan->id }}</td>
            <td class="label">Tanggal</td>
            <td>{{ optional($pengajuan->tanggal)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Nama Pegawai</td>
            <td>{{ $pengajuan->pegawai->nama_pegawai ?? $pengajuan->user->name }}</td>
            <td class="label">Status</td>
            <td>{{ $pengajuan->status }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th class="no">No</th>
                <th>Daftar Barang</th>
                <th class="qty">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pengajuan->items as $index => $it)
                <tr>
                    <td class="no">{{ $index + 1 }}</td>
                    <td>{{ $it->barang->nama_barang }}</td>
                    <td class="qty">x{{ $it->jumlah }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="reason">
        <b>Alasan Pengajuan</b><br>
        {{ $pengajuan->alasan }}
    </div>

    <div class="footer-note">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>

