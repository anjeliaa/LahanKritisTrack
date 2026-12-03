<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#0c3a2b">
    <title>@yield('code') · @yield('title') — LahanKritisTrack</title>
    {{-- Halaman ini sengaja berdiri sendiri (CSS inline, tanpa DB/session/Vite) supaya tetap tampil saat sistem bermasalah. --}}
    <style>
        @font-face{font-family:'Fraunces';font-style:normal;font-weight:100 900;font-display:swap;src:url('{{ asset('fonts/fraunces-latin-wght-normal.woff2') }}') format('woff2')}
        @font-face{font-family:'Fraunces';font-style:italic;font-weight:100 900;font-display:swap;src:url('{{ asset('fonts/fraunces-latin-wght-italic.woff2') }}') format('woff2')}
        @font-face{font-family:'Plus Jakarta Sans';font-weight:500;font-display:swap;src:url('{{ asset('fonts/plus-jakarta-sans-latin-500-normal.woff2') }}') format('woff2')}
        @font-face{font-family:'Plus Jakarta Sans';font-weight:600;font-display:swap;src:url('{{ asset('fonts/plus-jakarta-sans-latin-600-normal.woff2') }}') format('woff2')}
        @font-face{font-family:'Plus Jakarta Sans';font-weight:700;font-display:swap;src:url('{{ asset('fonts/plus-jakarta-sans-latin-700-normal.woff2') }}') format('woff2')}

        :root{
            --forest:#0c3a2b;--forest2:#0f5039;--forest3:#1b5a43;--leaf:#1f8f5a;--mint:#6fcf8f;
            --cream:#f6f3e8;--ink:#10261d;--muted:#5d6f66;--line:#e7e4d6;
            --display:'Fraunces',Georgia,'Times New Roman',serif;
            --font:'Plus Jakarta Sans',system-ui,-apple-system,'Segoe UI',sans-serif;
            /* warna aksen default (hijau) */
            --accent:#6fcf8f;--tint:#e3f1e8;--tint-ink:#0f5039;
        }
        .tone-amber{--accent:#f4c15d;--tint:#fbf0d3;--tint-ink:#8a5a00}
        .tone-orange{--accent:#f5a25f;--tint:#fde6d3;--tint-ink:#9a4a0b}
        .tone-red{--accent:#f58a7e;--tint:#fbe0dc;--tint-ink:#9b2c20}
        .tone-blue{--accent:#82c8f2;--tint:#dcedf9;--tint-ink:#1b5b88}

        *{box-sizing:border-box}
        html,body{margin:0;min-height:100%}
        body{
            font-family:var(--font);color:var(--ink);background:var(--cream);
            -webkit-font-smoothing:antialiased;line-height:1.55;
            display:flex;flex-direction:column;min-height:100vh;position:relative;overflow-x:hidden;
        }
        a{color:inherit}

        /* latar garis kontur peta */
        .bg{position:fixed;inset:0;z-index:0;pointer-events:none;opacity:.55}
        .bg svg{width:100%;height:100%}

        .top{position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:22px clamp(18px,4vw,48px)}
        .brand{display:flex;align-items:center;gap:12px;text-decoration:none}
        .mark{position:relative;width:44px;height:44px;flex:none;border-radius:12px;background:var(--forest);border:1.5px solid var(--leaf)}
        .mark b{position:absolute;left:11px;top:5px;font:700 24px/1 var(--display);color:#fff}
        .mark svg{position:absolute;right:7px;bottom:7px;width:15px;height:15px;color:#34d27b}
        .brand-name{display:block;font:700 17px var(--display);letter-spacing:-.01em;color:var(--forest)}
        .brand-name i{font-style:italic;color:var(--leaf)}
        .brand-sub{display:block;font:700 10px var(--font);letter-spacing:.14em;text-transform:uppercase;color:var(--leaf);margin-top:2px}

        main{position:relative;z-index:1;flex:1;display:grid;place-items:center;padding:12px clamp(16px,4vw,48px) 36px}
        .card{
            width:100%;max-width:960px;display:grid;grid-template-columns:minmax(260px,5fr) 7fr;
            background:#fff;border:1px solid var(--line);border-radius:28px;overflow:hidden;
            box-shadow:0 30px 60px -30px rgba(12,58,43,.35),0 2px 4px rgba(12,58,43,.05);
            animation:rise .55s cubic-bezier(.2,.8,.2,1) both;
        }

        /* panel kiri (gelap) */
        .visual{
            position:relative;background:radial-gradient(120% 90% at 20% 0%,var(--forest3) 0%,var(--forest) 62%);
            color:#fff;padding:36px 30px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:18px;
            text-align:center;overflow:hidden;min-height:340px;
        }
        .visual::before,.visual::after{content:"";position:absolute;border-radius:50%;border:1.5px solid rgba(255,255,255,.08)}
        .visual::before{width:420px;height:420px;left:-140px;bottom:-200px}
        .visual::after{width:260px;height:260px;right:-90px;top:-110px}
        .bubble{
            position:relative;width:104px;height:104px;border-radius:30px;display:grid;place-items:center;
            background:rgba(255,255,255,.07);border:1.5px solid var(--accent);color:var(--accent);
            box-shadow:0 0 0 10px rgba(255,255,255,.04),0 18px 40px -12px rgba(0,0,0,.45);
            animation:float 4.2s ease-in-out infinite;
        }
        .bubble svg{width:48px;height:48px;fill:none;stroke:currentColor;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
        .code{
            position:relative;font:italic 700 clamp(72px,11vw,120px)/.9 var(--display);letter-spacing:-.04em;
            padding:0 .1em .06em 0;background:linear-gradient(180deg,#fff 20%,var(--accent) 130%);-webkit-background-clip:text;background-clip:text;color:transparent;
        }
        .code-cap{position:relative;font:700 11px var(--font);letter-spacing:.2em;text-transform:uppercase;color:var(--accent)}

        /* panel kanan (konten) */
        .content{padding:clamp(28px,4vw,48px);display:flex;flex-direction:column;justify-content:center;gap:16px}
        .pill{align-self:flex-start;display:inline-flex;align-items:center;gap:8px;padding:6px 12px;border-radius:999px;background:var(--tint);color:var(--tint-ink);font:700 11px var(--font);letter-spacing:.1em;text-transform:uppercase}
        .pill::before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}
        h1{margin:0;font:700 clamp(26px,3.6vw,36px)/1.15 var(--display);letter-spacing:-.02em;color:var(--forest)}
        .lead{margin:0;color:var(--muted);font-size:15px;max-width:52ch}

        .tips{margin:2px 0 0;padding:16px 18px;list-style:none;background:#f8f7f1;border:1px solid var(--line);border-radius:16px;display:grid;gap:9px;font-size:13.5px;color:#2c4137}
        .tips li{display:flex;gap:10px;align-items:flex-start}
        .tips li::before{content:"";flex:none;width:18px;height:18px;margin-top:1px;border-radius:50%;background:var(--leaf) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 12.5l4 4 8-9'/%3E%3C/svg%3E") center/11px no-repeat}

        .actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:4px}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:12px 20px;border-radius:14px;font:700 13.5px var(--font);text-decoration:none;cursor:pointer;border:1px solid transparent;transition:transform .15s,box-shadow .15s,background .15s}
        .btn svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:2.2;stroke-linecap:round;stroke-linejoin:round}
        .btn:focus-visible{outline:3px solid var(--mint);outline-offset:2px}
        .btn-primary{background:var(--forest);color:#fff;box-shadow:0 10px 22px -10px rgba(12,58,43,.7)}
        .btn-primary:hover{background:var(--forest2);transform:translateY(-1px)}
        .btn-ghost{background:#fff;color:var(--forest);border-color:var(--line)}
        .btn-ghost:hover{background:#f8f7f1;transform:translateY(-1px)}

        .meta{margin-top:6px;padding-top:14px;border-top:1px dashed var(--line);display:flex;flex-wrap:wrap;gap:6px 18px;font:500 11.5px var(--font);color:#7a8a82}
        .meta code{font-family:ui-monospace,Menlo,Consolas,monospace;background:#f1efe4;padding:2px 7px;border-radius:6px;color:#3b5247;word-break:break-all}
        #retry-note{display:none}

        footer{position:relative;z-index:1;text-align:center;padding:0 16px 26px;font-size:12px;color:#7a8a82}

        @keyframes rise{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
        @media (max-width:760px){
            .card{grid-template-columns:1fr;border-radius:22px}
            .visual{min-height:0;padding:30px 20px;flex-direction:row;flex-wrap:wrap;gap:20px}
            .bubble{width:78px;height:78px;border-radius:22px}
            .bubble svg{width:36px;height:36px}
            .visual-text{display:flex;flex-direction:column;align-items:flex-start;text-align:left}
            .code{font-size:68px}
            .btn{flex:1 1 auto;justify-content:center}
        }
        @media (prefers-reduced-motion:reduce){.card,.bubble{animation:none}.btn{transition:none}}
    </style>
</head>
<body class="@yield('tone')">

<div class="bg" aria-hidden="true">
    <svg viewBox="0 0 1200 800" preserveAspectRatio="xMidYMid slice" fill="none" stroke="#1f8f5a" stroke-opacity=".16" stroke-width="1.3">
        <path d="M-40 640C120 590 200 690 360 650S600 520 760 570s300 110 480 40"/>
        <path d="M-40 600C130 548 210 646 362 608S606 480 762 530s300 106 478 36"/>
        <path d="M-40 560C140 506 222 602 364 566S612 440 764 490s300 102 476 32"/>
        <path d="M-40 520C150 464 232 560 366 524S618 400 766 450s300 98 474 28"/>
        <circle cx="980" cy="170" r="60"/><circle cx="980" cy="170" r="100"/><circle cx="980" cy="170" r="140"/><circle cx="980" cy="170" r="180"/>
        <circle cx="170" cy="150" r="40"/><circle cx="170" cy="150" r="76"/><circle cx="170" cy="150" r="112"/>
    </svg>
</div>

<header class="top">
    <a class="brand" href="{{ url('/') }}" aria-label="LahanKritisTrack — beranda">
        <span class="mark">
            <b>L</b>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.6 5-7"/></svg>
        </span>
        <span>
            <span class="brand-name">LahanKritis<i>Track</i></span>
            <span class="brand-sub">Kota Bengkulu</span>
        </span>
    </a>
</header>

<main id="konten">
    <section class="card" role="alert" aria-labelledby="judul-error">
        <div class="visual">
            <div class="bubble" aria-hidden="true">
                <svg viewBox="0 0 24 24">@yield('icon')</svg>
            </div>
            <div class="visual-text">
                <div class="code">@yield('code')</div>
                <div class="code-cap">@yield('caption')</div>
            </div>
        </div>

        <div class="content">
            <span class="pill">@yield('label', 'Terjadi kesalahan')</span>
            <h1 id="judul-error">@yield('heading')</h1>
            <p class="lead">@yield('message')</p>

            @hasSection('tips')
                <ul class="tips">@yield('tips')</ul>
            @endif

            <div class="actions">
                @hasSection('actions')
                    @yield('actions')
                @else
                    <a class="btn btn-primary" href="{{ url('/') }}">
                        <svg viewBox="0 0 24 24"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>
                        Ke Beranda
                    </a>
                @endif
                <button type="button" class="btn btn-ghost" onclick="history.length > 1 ? history.back() : location.assign('{{ url('/') }}')">
                    <svg viewBox="0 0 24 24"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                    Kembali
                </button>
            </div>

            <div class="meta">
                <span>Halaman: <code>{{ '/'.ltrim(request()->path(), '/') }}</code></span>
                <span>Waktu: {{ now()->format('d/m/Y H:i') }} WIB</span>
                @hasSection('autoretry')
                    <span id="retry-note">Mencoba memuat ulang otomatis…</span>
                @endif
            </div>
        </div>
    </section>
</main>

<footer>© {{ date('Y') }} Pemerintah Kota Bengkulu · LahanKritisTrack</footer>

@hasSection('autoretry')
<script>
    // Untuk mode pemeliharaan: coba muat ulang otomatis tiap 30 detik.
    (function(){var n=document.getElementById('retry-note');if(n)n.style.display='inline';setTimeout(function(){location.reload()},30000)})();
</script>
@endif
</body>
</html>
