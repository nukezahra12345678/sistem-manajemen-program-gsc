<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') &mdash; @yield('title') | {{ config('app.name', 'LAZ GSC Cilacap') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #F1F6F7;
            color: #0F172A;
            -webkit-font-smoothing: antialiased;
        }
        .page-wrap {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .card {
            width: 100%;
            max-width: 520px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 5px;
            padding: 40px 32px;
            text-align: center;
            box-shadow: 0 10px 30px -15px rgba(7, 122, 151, 0.14);
        }
        .logo {
            height: 44px;
            width: auto;
            margin: 0 auto 24px auto;
            display: block;
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #077A97;
            margin-bottom: 12px;
        }
        .eyebrow-line {
            width: 32px;
            height: 2px;
            background-color: #077A97;
            display: inline-block;
        }
        .code {
            font-size: 56px;
            font-weight: 900;
            line-height: 1;
            letter-spacing: -0.03em;
            color: #077A97;
            margin: 0 0 12px 0;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }
        h1 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0F172A;
            margin: 0 0 10px 0;
        }
        p {
            font-size: 14px;
            line-height: 1.625;
            color: #475569;
            margin: 0 0 28px 0;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 22px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
            cursor: pointer;
        }
        .btn-primary {
            background-color: #077A97;
            color: #FFFFFF;
            border: 1.5px solid #077A97;
        }
        .btn-primary:hover {
            background-color: #095E70;
            border-color: #095E70;
        }
        .btn-outline {
            background-color: #FFFFFF;
            color: #077A97;
            border: 1.5px solid #077A97;
        }
        .btn-outline:hover {
            background-color: #EDF6F8;
        }
        .footer-note {
            margin-top: 24px;
            font-size: 12px;
            color: #64748B;
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <div class="card">
            <img src="{{ asset('images/logo-gsc-full.webp') }}" alt="LAZ GSC Cilacap" class="logo" onerror="this.style.display='none'">

            <div class="eyebrow">
                <span class="eyebrow-line"></span>
                <span>@yield('eyebrow', 'Informasi Sistem')</span>
            </div>

            <div class="code">@yield('code')</div>
            <h1>@yield('title')</h1>
            <p>@yield('message')</p>

            <div class="actions">
                <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
                <button type="button" onclick="history.back()" class="btn btn-outline">Halaman Sebelumnya</button>
            </div>
        </div>
        <div class="footer-note">
            &copy; {{ date('Y') }} Lembaga Amil Zakat Gerak Sedekah Cilacap (LAZ GSC)
        </div>
    </div>
</body>
</html>

