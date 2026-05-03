<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'E-Barang') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            :root{
                --pln-blue:#0b4aa2;
                --pln-blue-2:#0a66c2;
                --pln-yellow:#f8c103;
                --bg:#f3f6ff;
                --ink:#0f172a;
                --muted:#64748b;
                --card:#ffffff;
                --shadow:0 14px 35px rgba(2,6,23,.10);
                --shadow-soft:0 10px 25px rgba(2,6,23,.08);
                --border: rgba(15,23,42,.08);
            }

            body{ margin:0; font-family:Figtree, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; color:var(--ink); background:var(--bg); }
            a{ color:inherit; text-decoration:none; }
            .container{ width:min(1180px, 100%); margin:0 auto; padding:0 16px; }
            .sr-only{ position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }

            /* Argon-like layout */
            .app-shell{ min-height:100vh; display:flex; }
            .sidenav{
                width: 260px;
                background: linear-gradient(180deg, #062a5f 0%, var(--pln-blue) 45%, var(--pln-blue-2) 100%);
                color:#fff;
                position: sticky;
                top:0;
                height:100vh;
                box-shadow: 12px 0 40px rgba(2,6,23,.18);
                display:flex;
                flex-direction:column;
            }
            .sidenav .brand{
                padding: 18px 18px 14px;
                display:flex;
                align-items:center;
                gap:10px;
                font-weight: 900;
                letter-spacing:.3px;
            }
            .brand-mark{
                width:36px; height:36px; border-radius:10px;
                background: linear-gradient(135deg, var(--pln-yellow), #ffe27a);
                display:grid; place-items:center; color:#08306b; font-weight:900;
            }
            .sidenav .subtitle{
                padding: 0 18px 14px;
                font-size: 12px;
                font-weight: 700;
                color: rgba(255,255,255,.82);
            }
            .nav-list{ padding: 8px 10px 12px; display:flex; flex-direction:column; gap: 6px; }
            .nav-item{
                display:flex;
                align-items:center;
                gap: 10px;
                padding: 10px 12px;
                border-radius: 14px;
                font-weight: 800;
                font-size: 14px;
                color: rgba(255,255,255,.92);
                border: 1px solid rgba(255,255,255,.08);
                background: rgba(255,255,255,.06);
            }
            .nav-item:hover{ background: rgba(255,255,255,.12); }
            .nav-item.active{
                background: rgba(248,193,3,.18);
                border-color: rgba(248,193,3,.26);
                box-shadow: inset 0 0 0 1px rgba(248,193,3,.15);
            }
            .nav-ico{
                width: 30px;
                height: 30px;
                border-radius: 12px;
                display:grid;
                place-items:center;
                background: rgba(248,193,3,.16);
                border: 1px solid rgba(248,193,3,.22);
                color: #08306b;
                font-weight: 900;
                flex: 0 0 auto;
            }
            .sidenav .bottom{
                margin-top:auto;
                padding: 14px 12px 16px;
                border-top: 1px solid rgba(255,255,255,.10);
            }
            .sidenav .help{
                padding: 12px 12px;
                border-radius: 16px;
                background: rgba(2,6,23,.18);
                border: 1px solid rgba(255,255,255,.10);
                font-weight: 800;
                font-size: 12px;
                color: rgba(255,255,255,.88);
                line-height: 1.5;
            }

            .main{
                flex: 1;
                display:flex;
                flex-direction:column;
                min-width: 0;
            }
            .topbar{
                position: sticky;
                top: 0;
                z-index: 15;
                background: rgba(255,255,255,.86);
                backdrop-filter: blur(10px);
                border-bottom: 1px solid var(--border);
                box-shadow: 0 8px 18px rgba(2,6,23,.06);
            }
            .topbar-inner{
                height: 64px;
                display:flex;
                align-items:center;
                justify-content:space-between;
                gap: 14px;
            }
            .topbar-title{
                display:flex;
                align-items:baseline;
                gap: 10px;
            }
            .topbar-title h1{
                margin:0;
                font-size: 16px;
                font-weight: 900;
                letter-spacing:.2px;
            }
            .topbar-title p{
                margin:0;
                font-size: 12px;
                color: var(--muted);
                font-weight: 700;
            }

            .userbox{ display:flex; align-items:center; gap:10px; }
            .avatar{
                width:32px; height:32px; border-radius:999px;
                background: rgba(11,74,162,.10);
                display:grid; place-items:center; font-weight:900;
                border: 1px solid rgba(11,74,162,.18);
            }
            .dropdown{ position:relative; }
            .dropdown button{
                background: #fff;
                border:1px solid var(--border);
                color: var(--ink); border-radius:14px; padding:8px 10px;
                font-weight:800; cursor:pointer;
                display:flex; align-items:center; gap:8px;
                box-shadow: var(--shadow-soft);
            }
            .menu{
                position:absolute; right:0; top:calc(100% + 10px);
                background:#fff; color:var(--ink);
                border-radius:14px; box-shadow: var(--shadow);
                border:1px solid var(--border);
                min-width:180px; overflow:hidden;
                display:none;
            }
            .menu a, .menu button{
                display:block; width:100%; text-align:left;
                padding:10px 12px; font-weight:700; font-size:14px;
                background:#fff; border:0; cursor:pointer;
            }
            .menu a:hover, .menu button:hover{ background:#f1f6ff; }
            .dropdown.open .menu{ display:block; }

            .page{ padding: 20px 0 34px; }
            .card{ background:var(--card); border-radius:18px; box-shadow: var(--shadow); border:1px solid var(--border); }
            .card-head{
                padding: 14px 16px;
                border-bottom: 1px solid var(--border);
                display:flex;
                align-items:center;
                justify-content:space-between;
                gap: 10px;
            }
            .card-head h2{ margin:0; font-size: 14px; font-weight: 900; letter-spacing:.2px; }
            .card-body{ padding: 16px; }

            .row{ display:flex; flex-wrap:wrap; gap: 12px; }
            .col{ flex:1; min-width: 260px; }
            .grid-2{ display:grid; grid-template-columns: 1fr 1fr; gap: 12px; }
            .grid-3{ display:grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
            @media (max-width: 980px){ .grid-2{ grid-template-columns: 1fr; } .grid-3{ grid-template-columns: 1fr; } .sidenav{ display:none; } }

            .btn{
                display:inline-flex;
                align-items:center;
                justify-content:center;
                gap: 10px;
                padding: 10px 12px;
                border-radius: 14px;
                border: 1px solid transparent;
                font-weight: 900;
                font-size: 13px;
                cursor: pointer;
                box-shadow: var(--shadow-soft);
                white-space: nowrap;
            }
            .btn-primary{
                background: linear-gradient(180deg, #ffd84e 0%, var(--pln-yellow) 100%);
                color: #08306b;
                border-color: rgba(8,48,107,.12);
            }
            .btn-blue{
                background: linear-gradient(90deg, var(--pln-blue) 0%, var(--pln-blue-2) 80%);
                color:#fff;
                border-color: rgba(255,255,255,.12);
            }
            .btn-danger{
                background: #fff;
                color: #b91c1c;
                border-color: rgba(185,28,28,.22);
            }
            .btn-ghost{
                background: rgba(11,74,162,.06);
                border-color: rgba(11,74,162,.14);
                color: var(--pln-blue);
            }

            .form-row{ display:grid; grid-template-columns: 1fr 1fr; gap: 10px; }
            .form-row.one{ grid-template-columns: 1fr; }
            @media (max-width: 700px){ .form-row{ grid-template-columns: 1fr; } }
            .field label{ display:block; font-size: 12px; font-weight: 900; color:#334155; margin-bottom: 6px; }
            .control{
                width:100%;
                box-sizing:border-box;
                padding: 11px 12px;
                border-radius: 14px;
                border: 1px solid rgba(15,23,42,.14);
                outline: none;
                background:#fff;
            }
            .control:focus{ border-color: rgba(11,74,162,.55); box-shadow: 0 0 0 4px rgba(11,74,162,.14); }
            .hint{ margin-top: 6px; font-size: 12px; color: var(--muted); font-weight: 700; }
            .err{ margin-top: 6px; font-size: 12px; color:#b91c1c; font-weight: 800; }

            .table-wrap{ overflow-x:auto; }
            table{ width:100%; border-collapse: collapse; font-size: 13px; }
            th, td{ padding: 10px 10px; border-bottom: 1px solid var(--border); vertical-align: top; }
            th{ text-align:left; color:#334155; font-weight: 900; background: #f1f6ff; }
            td{ color:#0f172a; font-weight:800; }
            .badge{
                display:inline-flex;
                align-items:center;
                justify-content:center;
                padding: 6px 10px;
                border-radius: 999px;
                font-size: 12px;
                font-weight: 900;
                border:1px solid transparent;
                white-space: nowrap;
            }
            .badge-p{ background: rgba(248,193,3,.20); color:#7a5200; border-color: rgba(248,193,3,.25); }
            .badge-a{ background: rgba(34,197,94,.12); color:#14532d; border-color: rgba(34,197,94,.18); }
            .badge-r{ background: rgba(239,68,68,.12); color:#7f1d1d; border-color: rgba(239,68,68,.18); }

            .flash{
                margin: 14px 0;
                padding: 10px 12px;
                border-radius: 14px;
                border:1px solid rgba(34,197,94,.25);
                background: rgba(34,197,94,.08);
                color:#14532d;
                font-weight:800;
                font-size:14px;
            }
            .errors{
                margin: 14px 0;
                padding: 10px 12px;
                border-radius: 14px;
                border:1px solid rgba(239,68,68,.25);
                background: rgba(239,68,68,.08);
                color:#7f1d1d;
                font-weight:800;
                font-size:14px;
            }

        </style>
    </head>
    <body>
        <div class="app-shell">
            <aside class="sidenav" aria-label="Sidebar">
                <a class="brand" href="{{ route('dashboard') }}">
                    <span class="brand-mark">⚡</span>
                    <span>PT KINETIK PRIMA NUGRAHA</span>
                </a>
                <div class="subtitle">Pengajuan Barang Online</div>

                <nav class="nav-list" aria-label="Menu">
                    @php
                        $activeRole = session('active_role', (Auth::user()->is_admin ?? false) ? 'admin' : 'pegawai');
                        $isAdmin = (bool) ((Auth::user()->is_admin ?? false) && $activeRole === 'admin');
                    @endphp
                    <a class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <span class="nav-ico">🏠</span>
                        <span>Beranda</span>
                    </a>
                    @if (! $isAdmin)
                        <a class="nav-item {{ request()->routeIs('pengajuan.create') ? 'active' : '' }}" href="{{ route('pengajuan.create') }}">
                            <span class="nav-ico">📝</span>
                            <span>Form Pengajuan</span>
                        </a>
                        <a class="nav-item {{ request()->routeIs('pengajuan.index') ? 'active' : '' }}" href="{{ route('pengajuan.index') }}">
                            <span class="nav-ico">📌</span>
                            <span>Status Pengajuan</span>
                        </a>
                        <a class="nav-item {{ request()->routeIs('struk.*') ? 'active' : '' }}" href="{{ route('struk.index') }}">
                            <span class="nav-ico">🧾</span>
                            <span>Struk dari Admin</span>
                        </a>
                    @else
                        <a class="nav-item {{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}" href="{{ route('admin.pengajuan.index') }}">
                            <span class="nav-ico">🗂️</span>
                            <span>Menu Pengajuan Barang</span>
                        </a>
                        <a class="nav-item {{ request()->routeIs('barang.*') ? 'active' : '' }}" href="{{ route('barang.index') }}">
                            <span class="nav-ico">📦</span>
                            <span>Kelola Data Barang</span>
                        </a>
                        <a class="nav-item {{ request()->routeIs('pegawai.*') ? 'active' : '' }}" href="{{ route('pegawai.index') }}">
                            <span class="nav-ico">👤</span>
                            <span>Kelola Data Pegawai</span>
                        </a>
                    @endif
                </nav>

                <div class="bottom">
                    <div class="help">
                       <br>
                    </div>
                </div>
            </aside>

            <div class="main">
                <header class="topbar">
                    <div class="container">
                        <div class="topbar-inner">
                            <div class="topbar-title">
                                <h1>{{ $title ?? 'E-BARANG' }}</h1>
                                <p>{{ $subtitle ?? 'Sistem Pengajuan Barang' }}</p>
                            </div>

                            <div class="userbox">
                                <div class="avatar" aria-hidden="true">
                                    {{ strtoupper(mb_substr(Auth::user()->name ?? 'U', 0, 1)) }}
                                </div>

                                <div class="dropdown" id="userMenu">
                                    <button type="button" onclick="(function(){var el=document.getElementById('userMenu'); el.classList.toggle('open');})()">
                                        <span style="max-width:160px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                            {{ Auth::user()->name }}
                                        </span>
                                        <span aria-hidden="true">▾</span>
                                    </button>

                                    <div class="menu" role="menu" aria-label="User menu">
                                        <a href="{{ route('profile.edit') }}" role="menuitem">Profil</a>
                                        @if (Auth::user()->is_admin ?? false)
                                            <form method="POST" action="{{ route('switch-role') }}">
                                                @csrf
                                                <input type="hidden" name="role" value="{{ $activeRole === 'admin' ? 'pegawai' : 'admin' }}">
                                                <button type="submit" role="menuitem">
                                                    {{ $activeRole === 'admin' ? 'Beralih ke Pegawai' : 'Beralih ke Admin' }}
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('switch-account') }}"
                                            data-swal-confirm
                                            data-swal-title="Beralih akun?"
                                            data-swal-text="Sesi saat ini akan diakhiri dan Anda akan kembali ke halaman login."
                                            data-swal-confirm-text="Ya, beralih akun">
                                            @csrf
                                            <button type="submit" role="menuitem">Beralih Akun</button>
                                        </form>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" role="menuitem">Logout</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="page">
                    <div class="container">
                        @if (session('success'))
                            <div class="flash">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="errors">{{ session('error') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="errors">
                                <div style="margin-bottom:6px;">Terjadi kesalahan:</div>
                                <ul style="margin:0; padding-left:18px;">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{ $slot }}
                    </div>
                </main>

                <footer style="margin-top: auto; padding: 18px 0; background: linear-gradient(90deg, #062a5f 0%, #0b4aa2 60%, #0a66c2 100%); color:#fff;">
                    <div class="container" style="display:flex;gap:16px;align-items:center;justify-content:space-between;flex-wrap:wrap;">
                        <div style="display:flex;align-items:center;gap:10px;font-weight:900;">
                            <span style="width:34px;height:34px;border-radius:10px;background:rgba(248,193,3,.22);display:grid;place-items:center;border:1px solid rgba(248,193,3,.35);">+</span>
                            <span>PLN</span>
                        </div>
                        <div style="font-weight:800;opacity:.9;">Hubungi Kami:085136446348 · rifki@company.com</div>
                        <div style="font-weight:800;opacity:.8;">© {{ date('Y') }} E-BARANG</div>
                    </div>
                </footer>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var forms = document.querySelectorAll('form[data-swal-confirm]');
                forms.forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (form.dataset.confirmed === 'true') {
                            return;
                        }

                        event.preventDefault();

                        var title = form.getAttribute('data-swal-title') || 'Yakin ingin melanjutkan?';
                        var text = form.getAttribute('data-swal-text') || 'Data yang diproses mungkin tidak bisa dikembalikan.';
                        var confirmText = form.getAttribute('data-swal-confirm-text') || 'Ya, lanjutkan';
                        var cancelText = form.getAttribute('data-swal-cancel-text') || 'Batal';

                        Swal.fire({
                            title: title,
                            text: text,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#0b4aa2',
                            cancelButtonColor: '#64748b',
                            confirmButtonText: confirmText,
                            cancelButtonText: cancelText
                        }).then(function (result) {
                            if (result.isConfirmed) {
                                form.dataset.confirmed = 'true';
                                form.submit();
                            }
                        });
                    });
                });
            });
        </script>
    </body>
</html>
