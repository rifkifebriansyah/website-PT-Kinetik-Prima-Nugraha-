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

        <style>
            :root {
                --pln-blue: #0b4aa2;
                --pln-blue-2: #0a66c2;
                --pln-yellow: #f8c103;
                --ink: #0f172a;
                --muted: #64748b;
                --card: rgba(255, 255, 255, 0.92);
                --ring: rgba(11, 74, 162, 0.25);
            }

            body {
                margin: 0;
                font-family: Figtree, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, "Noto Sans", "Liberation Sans", sans-serif;
                color: var(--ink);
            }

            .auth-bg {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 28px 16px;
                background:
                    radial-gradient(1200px 500px at 15% 10%, rgba(248, 193, 3, 0.35), transparent 55%),
                    radial-gradient(900px 500px at 85% 10%, rgba(10, 102, 194, 0.45), transparent 60%),
                    linear-gradient(135deg, #062a5f 0%, #0b4aa2 45%, #0a66c2 100%);
            }

            .auth-shell {
                width: min(980px, 100%);
                display: grid;
                grid-template-columns: 1.1fr 0.9fr;
                gap: 18px;
                align-items: stretch;
            }

            .auth-brand {
                border-radius: 18px;
                padding: 26px;
                color: #fff;
                position: relative;
                overflow: hidden;
                box-shadow: 0 24px 80px rgba(2, 6, 23, 0.35);
                background:
                    radial-gradient(700px 260px at 20% 35%, rgba(248, 193, 3, 0.28), transparent 60%),
                    linear-gradient(160deg, rgba(255, 255, 255, 0.06), rgba(255, 255, 255, 0.02));
                border: 1px solid rgba(255, 255, 255, 0.12);
            }

            .brand-top {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 18px;
            }

            .brand-mark {
                width: 44px;
                height: 44px;
                border-radius: 12px;
                background: linear-gradient(135deg, var(--pln-yellow), #ffe27a);
                display: grid;
                place-items: center;
                color: #08306b;
                font-weight: 800;
                box-shadow: 0 10px 30px rgba(248, 193, 3, 0.25);
            }

            .brand-title {
                font-size: 20px;
                font-weight: 800;
                letter-spacing: 0.3px;
                line-height: 1.2;
            }

            .brand-subtitle {
                margin-top: 2px;
                font-size: 13px;
                color: rgba(255, 255, 255, 0.85);
            }

            .brand-hero {
                margin-top: 18px;
                font-size: 36px;
                font-weight: 900;
                line-height: 1.06;
                letter-spacing: -0.6px;
            }

            .brand-desc {
                margin-top: 12px;
                max-width: 42ch;
                color: rgba(255, 255, 255, 0.85);
                font-size: 14px;
                line-height: 1.6;
            }

            .brand-badges {
                margin-top: 18px;
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
            }

            .badge {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 10px 12px;
                border-radius: 12px;
                border: 1px solid rgba(255, 255, 255, 0.14);
                background: rgba(2, 6, 23, 0.18);
                font-size: 12px;
                color: rgba(255, 255, 255, 0.88);
            }

            .badge-dot {
                width: 8px;
                height: 8px;
                border-radius: 999px;
                background: var(--pln-yellow);
            }

            .auth-card {
                border-radius: 18px;
                background: var(--card);
                backdrop-filter: blur(10px);
                box-shadow: 0 24px 80px rgba(2, 6, 23, 0.35);
                overflow: hidden;
                border: 1px solid rgba(255, 255, 255, 0.35);
            }

            .auth-card-head {
                padding: 18px 20px;
                border-bottom: 1px solid rgba(15, 23, 42, 0.06);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
            }

            .auth-card-head h1 {
                margin: 0;
                font-size: 16px;
                letter-spacing: 0.2px;
            }

            .auth-card-head p {
                margin: 0;
                font-size: 12px;
                color: var(--muted);
            }

            .auth-card-body {
                padding: 18px 20px 20px;
            }

            .auth-card-body label {
                display: block;
                font-size: 12px;
                font-weight: 700;
                color: #0f172a;
                margin-bottom: 6px;
            }

            .auth-card-body input,
            .auth-card-body select,
            .auth-card-body textarea {
                width: 100%;
                box-sizing: border-box;
                padding: 12px 12px;
                border-radius: 12px;
                border: 1px solid rgba(15, 23, 42, 0.16);
                background: rgba(255, 255, 255, 0.98);
                outline: none;
            }

            .auth-card-body input:focus,
            .auth-card-body select:focus,
            .auth-card-body textarea:focus {
                border-color: rgba(11, 74, 162, 0.55);
                box-shadow: 0 0 0 4px var(--ring);
            }

            .auth-btn {
                width: 100%;
                display: inline-flex;
                justify-content: center;
                align-items: center;
                gap: 10px;
                padding: 12px 14px;
                border-radius: 12px;
                border: 0;
                color: #fff;
                font-weight: 800;
                letter-spacing: 0.3px;
                cursor: pointer;
                background: linear-gradient(90deg, var(--pln-blue) 0%, var(--pln-blue-2) 60%, #0b4aa2 100%);
                box-shadow: 0 12px 28px rgba(11, 74, 162, 0.26);
            }

            .auth-btn:hover {
                filter: brightness(1.03);
            }

            .auth-link {
                color: #0b4aa2;
                font-weight: 700;
                text-decoration: none;
            }

            .auth-link:hover {
                text-decoration: underline;
            }

            .auth-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                margin-top: 12px;
                font-size: 12px;
                color: var(--muted);
            }

            .auth-error {
                margin-top: 8px;
                color: #b91c1c;
                font-size: 12px;
                font-weight: 600;
            }

            .auth-success {
                margin-bottom: 12px;
                padding: 10px 12px;
                border-radius: 12px;
                border: 1px solid rgba(34, 197, 94, 0.25);
                background: rgba(34, 197, 94, 0.08);
                color: #14532d;
                font-size: 12px;
                font-weight: 700;
            }

            @media (max-width: 860px) {
                .auth-shell {
                    grid-template-columns: 1fr;
                }

                .auth-brand {
                    padding: 22px;
                }

                .brand-hero {
                    font-size: 28px;
                }
            }
        </style>
    </head>
    <body>
        <div class="auth-bg">
            <div class="auth-shell">
                <section class="auth-brand" aria-label="Branding">
                    <div class="brand-top">
                        <div class="brand-mark">PLN</div>
                        <div>
                            <div class="brand-title">E-BARANG</div>
                            <div class="brand-subtitle">Pengajuan Barang Online</div>
                        </div>
                    </div>

                    <div class="brand-hero">Ajukan kebutuhan barang<br>lebih cepat & tertata.</div>
                    <div class="brand-desc">
                        Sistem pengajuan barang internal dengan tracking status: Pending, Disetujui, dan Ditolak.
                        Semua riwayat tersimpan dan bisa dicetak menjadi struk PDF.
                    </div>

                    <div class="brand-badges">
                        <div class="badge"><span class="badge-dot"></span> Login dengan Username</div>
                        <div class="badge"><span class="badge-dot"></span> Riwayat & Filter Status</div>
                        <div class="badge"><span class="badge-dot"></span> Cetak PDF</div>
                    </div>
                </section>

                <section class="auth-card" aria-label="Authentication">
                    {{ $slot }}
                </section>
            </div>
        </div>
    </body>
</html>
