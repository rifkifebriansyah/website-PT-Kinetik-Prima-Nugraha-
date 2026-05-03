<x-app-layout>
    @php
        $title = 'Beranda';
        $subtitle = 'Ringkasan & pengajuan cepat';
        $isAdmin = (bool) ($isAdminView ?? false);
        $menuPengajuanUrl = $isAdmin ? route('admin.pengajuan.index') : route('pengajuan.create');
        $statusUrl = $isAdmin ? route('admin.pengajuan.index') : route('pengajuan.index');
    @endphp

    <style>
        .hero{
            background: linear-gradient(135deg, #0b4aa2 0%, #0a66c2 60%, #0b4aa2 100%);
            border-radius: 18px;
            color:#fff;
            overflow:hidden;
            position:relative;
            box-shadow: 0 18px 60px rgba(2,6,23,.18);
            border:1px solid rgba(255,255,255,.10);
        }
        .hero-inner{
            display:grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 16px;
            padding: 22px;
            align-items:center;
        }
        .hero h1{ margin:0; font-size:42px; line-height:1.05; letter-spacing:-.6px; font-weight: 900; }
        .hero p{ margin:10px 0 0; max-width:46ch; opacity:.9; font-weight:700; line-height:1.6; }
        .btn-primary{
            margin-top: 14px;
            display:inline-flex; align-items:center; justify-content:center;
            padding: 12px 16px;
            border-radius: 12px;
            background: linear-gradient(180deg, #ffd84e 0%, #f8c103 100%);
            color:#08306b;
            font-weight: 900;
            border: 1px solid rgba(8,48,107,.15);
            box-shadow: 0 14px 30px rgba(248,193,3,.25);
        }
        .hero-art{
            height: 190px;
            border-radius: 16px;
            background:
              radial-gradient(400px 140px at 30% 40%, rgba(248,193,3,.35), transparent 65%),
              radial-gradient(420px 160px at 70% 55%, rgba(255,255,255,.18), transparent 65%),
              rgba(255,255,255,.06);
            border:1px solid rgba(255,255,255,.12);
            position:relative;
        }
        .hero-art:after{
            content:"";
            position:absolute; inset:14px;
            border-radius: 12px;
            border:1px dashed rgba(255,255,255,.25);
        }

        .section{ margin-top: 16px; }
        .features{
            margin-top: 14px;
            display:grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }
        .feature{
            background:#fff;
            border-radius: 16px;
            padding: 14px;
            border:1px solid rgba(15,23,42,.06);
            box-shadow: 0 10px 30px rgba(2,6,23,.08);
        }
        .feature h3{ margin:0 0 6px; font-size:14px; font-weight:900; }
        .feature p{ margin:0; color:#64748b; font-weight:700; font-size:12px; line-height:1.5; }
        .feature .icon{
            width:40px;height:40px;border-radius:12px;
            display:grid;place-items:center;
            background: rgba(248,193,3,.20);
            border:1px solid rgba(248,193,3,.25);
            color:#08306b; font-weight:900;
            margin-bottom: 10px;
        }

        .grid-2{
            margin-top: 14px;
            display:grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .card-pad{ padding: 16px; }
        .card-title{ margin:0 0 10px; font-size:16px; font-weight:900; }

        .quick-form{ display:grid; grid-template-columns: 1fr 1fr 1fr; gap:10px; }
        .quick-form input, .quick-form select, .quick-form textarea{
            width:100%; box-sizing:border-box;
            padding: 10px 10px;
            border-radius: 12px;
            border:1px solid rgba(15,23,42,.14);
            background:#fff;
            outline:none;
        }
        .quick-form textarea{ grid-column: 1 / -1; min-height: 80px; resize: vertical; }
        .quick-form .full{ grid-column: 1 / -1; }
        .btn-wide{
            width:100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 0;
            cursor: pointer;
            background: linear-gradient(180deg, #ffd84e 0%, #f8c103 100%);
            color:#08306b;
            font-weight: 900;
            box-shadow: 0 14px 30px rgba(248,193,3,.25);
        }

        .tracking{
            display:flex;
            flex-direction:column;
            gap: 10px;
        }
        .track-item{
            display:flex; align-items:center; justify-content:space-between;
            gap: 12px;
            padding: 12px 12px;
            border-radius: 14px;
            border:1px solid rgba(15,23,42,.06);
            background:#fff;
            box-shadow: 0 10px 26px rgba(2,6,23,.06);
        }
        .track-left{ display:flex; align-items:center; gap: 10px; }
        .track-badge{
            min-width: 30px; height: 30px; border-radius: 10px;
            display:grid; place-items:center;
            font-weight: 900;
            color:#08306b;
            background: rgba(248,193,3,.20);
            border:1px solid rgba(248,193,3,.25);
        }
        .track-label{ font-weight: 900; }
        .track-pill{
            min-width: 30px;
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 900;
            color:#0b4aa2;
            background: rgba(11,74,162,.10);
            border:1px solid rgba(11,74,162,.18);
            text-align:center;
        }

        table{ width:100%; border-collapse: collapse; font-size: 13px; }
        th, td{ padding: 10px 10px; border-bottom: 1px solid rgba(15,23,42,.08); }
        th{ text-align:left; color:#334155; font-weight: 900; background: #f1f6ff; }
        td{ color:#0f172a; font-weight:700; }
        .status{
            display:inline-flex; align-items:center; justify-content:center;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 900;
        }
        .st-p{ background: rgba(248,193,3,.20); color:#7a5200; border:1px solid rgba(248,193,3,.25);}
        .st-a{ background: rgba(34,197,94,.12); color:#14532d; border:1px solid rgba(34,197,94,.18);}
        .st-r{ background: rgba(239,68,68,.12); color:#7f1d1d; border:1px solid rgba(239,68,68,.18);}

        @media (max-width: 950px){
            .hero-inner{ grid-template-columns: 1fr; }
            .features{ grid-template-columns: 1fr; }
            .grid-2{ grid-template-columns: 1fr; }
            .quick-form{ grid-template-columns: 1fr; }
        }
    </style>

    <div class="hero">
        <div class="hero-inner">
            <div>
                <h1>Pengajuan Barang<br>Online</h1>
                <p>Ajukan kebutuhan barang Anda dengan mudah dan cepat. Pantau status pengajuan secara real-time.</p>
                <a class="btn-primary" href="{{ $menuPengajuanUrl }}">{{ $isAdmin ? 'Proses Pengajuan' : 'Ajukan Barang' }}</a>
            </div>
            <div class="hero-art" aria-hidden="true"></div>
        </div>
    </div>

    <div class="features">
        <div class="feature">
            <div class="icon">✓</div>
            <h3>Ajukan Pengajuan</h3>
            <p>Isi form pengajuan barang dengan cepat dan terstruktur.</p>
        </div>
        <div class="feature">
            <div class="icon">◎</div>
            <h3>Pantau Status</h3>
            <p>Lacak status pengajuan barang Anda secara real-time.</p>
        </div>
        <div class="feature">
            <div class="icon">▦</div>
            <h3>Laporan & Riwayat</h3>
            <p>Lihat riwayat pengajuan dan cetak struk PDF kapan saja.</p>
        </div>
    </div>

    <div class="grid-2 section">
        <div class="card">
            <div class="card-pad">
                <h2 class="card-title">Tracking Pengajuan</h2>
                <div class="tracking">
                    <div class="track-item">
                        <div class="track-left">
                            <div class="track-badge">⏳</div>
                            <div class="track-label">Pending</div>
                        </div>
                        <div class="track-pill">{{ $pending ?? 0 }}</div>
                    </div>
                    <div class="track-item">
                        <div class="track-left">
                            <div class="track-badge">✓</div>
                            <div class="track-label">Disetujui</div>
                        </div>
                        <div class="track-pill">{{ $disetujui ?? 0 }}</div>
                    </div>
                    <div class="track-item">
                        <div class="track-left">
                            <div class="track-badge">✕</div>
                            <div class="track-label">Ditolak</div>
                        </div>
                        <div class="track-pill">{{ $ditolak ?? 0 }}</div>
                    </div>
                    <div class="track-item">
                        <div class="track-left">
                            <div class="track-badge">#</div>
                            <div class="track-label">Total Pengajuan</div>
                        </div>
                        <div class="track-pill">{{ $totalPengajuan ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-pad">
                <h2 class="card-title">Aksi Cepat</h2>
                <p style="margin:0;color:#64748b;font-weight:700;line-height:1.6;">
                    Buat pengajuan baru atau lihat status pengajuan Anda.
                </p>
                <div style="margin-top: 12px; display:flex; gap:10px; flex-wrap:wrap;">
                    <a class="btn-primary" href="{{ $menuPengajuanUrl }}">{{ $isAdmin ? 'Menu Pengajuan Barang' : 'Ajukan Barang' }}</a>
                    <a class="btn-primary" style="background: rgba(255,255,255,.12); color:#fff; border-color: rgba(255,255,255,.18);" href="{{ $statusUrl }}">{{ $isAdmin ? 'Formulir Masuk' : 'Status Pengajuan' }}</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card section">
        <div class="card-pad">
            <h2 class="card-title">Riwayat Pengajuan Terbaru</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th style="width:70px;">No</th>
                            <th>Nama Barang</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatTerbaru as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <div style="display:grid; gap:6px;">
                                        @foreach ($row->items as $it)
                                            <div>• {{ $it->barang->nama_barang }} <span style="color:#64748b;font-weight:800;">(x{{ $it->jumlah }})</span></div>
                                        @endforeach
                                    </div>
                                </td>
                                <td>{{ optional($row->tanggal)->format('d/m/Y') }}</td>
                                <td>
                                    @if ($row->status === 'Disetujui')
                                        <span class="status st-a">Disetujui</span>
                                    @elseif ($row->status === 'Ditolak')
                                        <span class="status st-r">Ditolak</span>
                                    @else
                                        <span class="status st-p">Pending</span>
                                    @endif
                                </td>
                                <td style="text-align:center; white-space:nowrap;">
                                    @if ($isAdmin)
                                        <a href="{{ route('admin.pengajuan.edit', $row) }}" style="font-weight:900;color:#0b4aa2;">Proses</a>
                                    @else
                                        <a href="{{ route('pengajuan.show', $row) }}" style="font-weight:900;color:#0b4aa2;">Detail</a>
                                        @if ($row->struk_pdf_path)
                                            <span style="opacity:.4;margin:0 8px;">|</span>
                                            <a href="{{ route('struk.show', $row) }}" target="_blank" rel="noopener" style="font-weight:900;color:#0a7a2f;">Lihat Struk</a>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding:14px; color:#64748b; font-weight:800;">
                                    Belum ada riwayat pengajuan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
