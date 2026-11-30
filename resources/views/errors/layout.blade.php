<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') · {{ config('app.name', 'Helpdesk') }}</title>
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:#f3f5f3;color:#0f172a;font-family:ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}
        .kartu{width:100%;max-width:440px;background:#fff;border-radius:24px;padding:40px 32px;text-align:center;box-shadow:0 20px 40px -24px rgba(15,23,42,.25)}
        .merek{display:inline-flex;align-items:center;gap:10px;font-weight:600;margin-bottom:28px}
        .merek span{width:36px;height:36px;border-radius:10px;background:#1b3f3a;display:grid;place-items:center}
        .kode{font-size:56px;font-weight:800;line-height:1;color:#234f49;letter-spacing:-.02em}
        h1{font-size:20px;margin:14px 0 8px}
        p{margin:0 0 28px;color:#64748b;font-size:15px;line-height:1.6}
        a.tombol{display:inline-block;background:#234f49;color:#fff;text-decoration:none;font-weight:600;font-size:14px;padding:12px 20px;border-radius:12px}
        a.tombol:hover{background:#183d39}
    </style>
</head>
<body>
    <main class="kartu">
        <div class="merek">
            <span><svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#cdeae4" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6V6a2 2 0 012-2h12a2 2 0 012 2v9a2 2 0 01-2 2H8l-4 3z"/></svg></span>
            {{ config('app.name', 'Helpdesk') }}
        </div>
        <div class="kode">@yield('code')</div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <a class="tombol" href="{{ url('/dashboard') }}">Kembali ke Dashboard</a>
    </main>
</body>
</html>
