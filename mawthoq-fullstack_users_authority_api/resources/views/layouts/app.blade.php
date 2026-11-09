<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#062A22">
    <meta name="description" content="موثوق — سجل ملكية الأجهزة عبر IMEI، ونقل ملكية محمي بفترة تعليق، وفحص عام قبل الشراء.">
    <title>@yield('title', 'موثوق') — سجل ملكية الأجهزة</title>

    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%23062A22'/%3E%3Cpath d='M16 46V18h7l9 14 9-14h7v28h-7V30l-9 13-9-13v16z' fill='%237FE0C0'/%3E%3C/svg%3E">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="موثوق">
    <meta property="og:locale" content="ar_SA">
    <meta property="og:title" content="@yield('title', 'موثوق') — سجل ملكية الأجهزة">
    <meta property="og:description" content="افحص سجل ملكية أي جهاز عبر IMEI قبل الشراء، وانقل الملكية بفترة تعليق محمية.">
    <meta name="twitter:card" content="summary">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>document.documentElement.classList.add('js');</script>

    <style>
        :root {
            --ink: #08201A;
            --deep: #062A22;
            --deep-2: #0A3A2E;
            --primary: #0E7360;
            --primary-2: #0A5A4A;
            --mint: #DFF5EB;
            --mint-2: #B7EBD8;
            --mint-bright: #7FE0C0;
            --sand: #F7F6F1;
            --sand-card: #FAF9F5;
            --paper: #FFFFFF;
            --line: #E5E3D9;
            --line-strong: #D2CFC2;
            --muted: #61706A;
            --success: #0B6B4F;
            --success-soft: #E3F5ED;
            --warn: #96601A;
            --warn-soft: #FBF0DF;
            --danger: #AE2A22;
            --danger-soft: #FBEAE8;
            --info: #1D4E89;
            --info-soft: #E9F1FB;
            --gold: #B98A2F;
            --radius: 16px;
            --radius-sm: 10px;
            --radius-lg: 24px;
            --shadow-sm: 0 2px 4px rgba(8, 32, 26, .04);
            --shadow: 0 24px 60px -28px rgba(8, 32, 26, .24);
            --shadow-card: 0 8px 24px -12px rgba(8, 32, 26, .12), 0 2px 6px -2px rgba(8, 32, 26, .04);
            --shadow-elevated: 0 16px 36px -12px rgba(8, 32, 26, .18), 0 4px 10px -2px rgba(8, 32, 26, .06);
            --font: "IBM Plex Sans Arabic", "Segoe UI", Tahoma, sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; }

        body {
            margin: 0;
            background: var(--sand);
            color: var(--ink);
            font-family: var(--font);
            font-size: 15px;
            line-height: 1.75;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        a { color: var(--primary); text-decoration: none; transition: color .18s ease; }
        a:hover { color: var(--primary-2); }
        img, svg { vertical-align: middle; }
        hr { border: 0; border-top: 1px solid var(--line); }

        .container { width: min(1240px, 92%); margin: 0 auto; }
        .container.narrow { width: min(920px, 92%); }

        /* ---------- Typography ---------- */

        h1, h2, h3, h4 {
            color: var(--ink);
            margin: 0 0 12px;
            line-height: 1.3;
            font-weight: 700;
        }
        h1 { font-size: clamp(34px, 5vw, 60px); line-height: 1.24; letter-spacing: normal; }
        h2 { font-size: clamp(24px, 2.6vw, 34px); line-height: 1.3; letter-spacing: normal; }
        h3 { font-size: 18px; font-weight: 600; }
        p { margin: 0 0 14px; }
        .lead { font-size: 17px; color: var(--muted); line-height: 1.9; max-width: 56ch; }
        .muted { color: var(--muted); font-size: 13px; }
        .small { font-size: 12.5px; }
        .notice { font-size: 12.5px; color: var(--muted); line-height: 1.9; }
        .mono { font-family: ui-monospace, "SF Mono", Menlo, Consolas, monospace; direction: ltr; letter-spacing: .9px; font-size: 12.5px; }

        .eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 11.5px; font-weight: 600; letter-spacing: normal;
            color: var(--primary-2);
        }
        .eyebrow::before { content: ""; width: 22px; height: 1.5px; background: var(--primary); border-radius: 2px; }

        .section-index {
            display: flex; align-items: baseline; gap: 12px;
            font-size: 12px; font-weight: 600; color: var(--muted);
            letter-spacing: normal; margin-bottom: 14px;
        }
        .section-index b { font-size: 13px; color: var(--primary); font-weight: 700; }
        .section-index::after { content: ""; flex: 1; height: 1px; background: var(--line); }

        /* ---------- Surfaces ---------- */

        .card {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow-card);
            transition: transform .2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .2s cubic-bezier(0.16, 1, 0.3, 1), border-color .2s ease;
        }
        .card:hover {
            box-shadow: var(--shadow-elevated);
        }
        .card.flat { box-shadow: none; }
        .card.flat:hover { box-shadow: none; }
        .card.tight { padding: 18px; }

        .grid { display: grid; gap: 18px; }
        .grid.two { grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); }
        .grid.three { grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); }
        .grid.stats { grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); }

        .section-head {
            display: flex; align-items: flex-end; justify-content: space-between;
            gap: 18px; margin: 56px 0 20px;
        }
        .section-head h2 { margin: 0; }
        .section-head .muted { margin: 0; }

        /* ---------- Header ---------- */

        .site-header {
            position: sticky; top: 0; z-index: 50;
            background: rgba(6, 42, 34, .92);
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            backdrop-filter: blur(16px);
        }
        .header-inner {
            display: flex; align-items: center; gap: 18px; min-height: 70px;
        }

        .brand { display: flex; align-items: center; gap: 11px; color: #fff; }
        .brand:hover { color: #fff; }
        .brand-mark {
            width: 38px; height: 38px; border-radius: 11px;
            display: grid; place-items: center;
            background: linear-gradient(150deg, rgba(183, 235, 216, .18), rgba(183, 235, 216, .05));
            border: 1px solid rgba(183, 235, 216, .25);
            color: var(--mint-2);
            flex: none;
        }
        .brand-text { display: flex; flex-direction: column; line-height: 1.2; }
        .brand-text b { font-size: 18px; font-weight: 700; letter-spacing: -.2px; }
        .brand-text span { font-size: 10.5px; color: rgba(255, 255, 255, .55); font-weight: 400; }

        nav.site-nav {
            margin-inline-start: auto;
            display: flex; align-items: center; gap: 4px; flex-wrap: wrap;
        }
        nav.site-nav a, nav.site-nav button.link {
            font-family: inherit; font-size: 13px; font-weight: 500;
            color: rgba(255, 255, 255, .7); background: none; border: 0; cursor: pointer;
            padding: 8px 12px; border-radius: 8px;
            transition: background .18s ease, color .18s ease;
        }
        nav.site-nav a:hover, nav.site-nav button.link:hover {
            background: rgba(255, 255, 255, .07); color: #fff;
        }
        nav.site-nav a.active { color: var(--mint-2); background: rgba(183, 235, 216, .1); }
        nav.site-nav a.cta {
            background: var(--mint-2); color: var(--deep); font-weight: 600;
            padding: 9px 18px; margin-inline-start: 6px;
        }
        nav.site-nav a.cta:hover { background: #fff; color: var(--deep); }

        main { padding: 0 0 80px; min-height: 60vh; }

        /* ---------- Buttons ---------- */

        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 9px;
            min-height: 48px; padding: 12px 22px;
            border-radius: 10px; border: 1px solid transparent;
            background: var(--primary); color: #fff;
            font-family: inherit; font-size: 14px; font-weight: 600;
            cursor: pointer; white-space: nowrap;
            transition: background .18s ease, transform .12s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .btn:hover { background: var(--primary-2); color: #fff; box-shadow: 0 10px 24px -12px rgba(14, 115, 96, .7); }
        .btn:active { transform: translateY(1px); }
        .btn svg { flex: none; transition: transform .18s ease; }
        .btn:hover svg.arrow { transform: translateX(-3px); }

        .btn.ghost { background: transparent; color: var(--ink); border-color: var(--line-strong); }
        .btn.ghost:hover { background: #fff; color: var(--ink); border-color: var(--muted); box-shadow: var(--shadow-sm); }
        .btn.dark { background: var(--deep); }
        .btn.dark:hover { background: var(--deep-2); }
        .btn.danger { background: #fff; color: var(--danger); border-color: #EDC6C2; }
        .btn.danger:hover { background: var(--danger-soft); color: var(--danger); box-shadow: none; }
        .btn.small { min-height: 36px; padding: 7px 14px; font-size: 12.5px; border-radius: 8px; }
        .btn.light { background: var(--mint-2); color: var(--deep); }
        .btn.light:hover { background: #fff; color: var(--deep); }
        .btn.outline-light { background: transparent; color: #fff; border-color: rgba(255, 255, 255, .28); }
        .btn.outline-light:hover { background: rgba(255, 255, 255, .08); color: #fff; border-color: rgba(255, 255, 255, .5); }
        .btn[disabled] { opacity: .55; cursor: not-allowed; box-shadow: none; }

        /* ---------- Badges ---------- */

        .badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 10px; border-radius: 999px;
            font-size: 11.5px; font-weight: 600; white-space: nowrap;
            background: #F1F0EA; color: #4C524E;
        }
        .badge::before { content: ""; width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
        .badge.plain::before { display: none; }
        .badge.clean, .badge.completed, .badge.approved, .badge.resolved, .badge.verified { background: var(--success-soft); color: var(--success); }
        .badge.stolen, .badge.rejected { background: var(--danger-soft); color: var(--danger); }
        .badge.pending, .badge.pending_transfer, .badge.disputed, .badge.active { background: var(--warn-soft); color: var(--warn); }
        .badge.unregistered, .badge.cancelled { background: #F1F0EA; color: var(--muted); }

        /* ---------- Forms ---------- */

        form.inline { display: inline; }

        label.field {
            display: block; font-size: 12.5px; font-weight: 600;
            color: var(--ink); margin-bottom: 7px; letter-spacing: .1px;
        }

        input[type=text], input[type=email], input[type=password], input[type=number],
        input[type=tel], input[type=file], select, textarea {
            width: 100%; min-height: 48px; padding: 11px 16px;
            border-radius: var(--radius-sm); border: 1.5px solid var(--line-strong);
            background: #fff; font-family: inherit; font-size: 14px; color: var(--ink);
            transition: border-color .18s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .18s cubic-bezier(0.16, 1, 0.3, 1), background-color .18s ease;
        }
        input[type=file] { padding: 9px 12px; font-size: 12.5px; }
        input::placeholder, textarea::placeholder { color: var(--muted); }
        input:focus, select:focus, textarea:focus {
            outline: none; border-color: var(--primary);
            background-color: #FAFFFC;
            box-shadow: 0 0 0 4px rgba(14, 115, 96, .12);
        }
        input[aria-invalid=true] { border-color: var(--danger); }
        textarea { min-height: 96px; resize: vertical; }
        .form-row { display: grid; gap: 10px; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); align-items: end; }
        .form-grid { display: grid; gap: 14px; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); }
        .form-grid .full { grid-column: 1 / -1; }
        .help { font-size: 11.5px; color: var(--muted); margin-top: 6px; line-height: 1.7; }
        .error-text { color: var(--danger); font-size: 12px; margin-top: 6px; }
        .checkline { display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: var(--muted); }
        .checkline input { width: auto; min-height: auto; }

        /* ---------- Hero ---------- */

        .hero {
            position: relative; overflow: hidden;
            background:
                radial-gradient(1100px 460px at 88% -10%, rgba(183, 235, 216, .22), transparent 62%),
                radial-gradient(800px 420px at 8% 110%, rgba(14, 115, 96, .35), transparent 60%),
                var(--deep);
            color: #fff;
            padding: 64px 0 0;
        }
        .hero::before {
            content: "سجل";
            position: absolute; inset-inline-start: -40px; top: 20px;
            font-size: 300px; font-weight: 700; line-height: 1;
            color: rgba(255, 255, 255, .028); pointer-events: none;
            letter-spacing: -10px;
        }
        .hero::after {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, .04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .04) 1px, transparent 1px);
            background-size: 78px 78px;
            mask-image: radial-gradient(ellipse at 50% 20%, #000 10%, transparent 72%);
        }
        .hero-grid {
            position: relative; z-index: 2;
            display: grid; grid-template-columns: 1.08fr .92fr;
            gap: 48px; align-items: center;
            padding-bottom: 64px;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 9px;
            padding: 6px 13px 6px 11px; border-radius: 999px;
            border: 1px solid rgba(183, 235, 216, .25);
            background: rgba(183, 235, 216, .08);
            color: var(--mint-2); font-size: 11.5px; font-weight: 500; letter-spacing: .3px;
        }
        .pulse-dot {
            width: 6px; height: 6px; border-radius: 50%; background: var(--mint-2);
            box-shadow: 0 0 0 0 rgba(183, 235, 216, .5);
            animation: pulse 2.6s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(183, 235, 216, .45); }
            70% { box-shadow: 0 0 0 9px rgba(183, 235, 216, 0); }
            100% { box-shadow: 0 0 0 0 rgba(183, 235, 216, 0); }
        }
        .hero h1 { color: #fff; margin: 22px 0 18px; letter-spacing: normal; }
        .hero h1 .ink-accent {
            color: var(--mint-2); position: relative; white-space: nowrap;
        }
        .hero h1 .ink-accent::after {
            content: ""; position: absolute; inset-inline: 0; bottom: 6px; height: 10px;
            background: rgba(183, 235, 216, .16); border-radius: 4px; z-index: -1;
        }
        .hero-lead {
            color: rgba(255, 255, 255, .68); font-size: 16.5px;
            line-height: 1.95; max-width: 50ch; margin: 0 0 28px;
        }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .hero-facts {
            list-style: none; margin: 36px 0 0; padding: 26px 0 0;
            border-top: 1px solid rgba(255, 255, 255, .1);
            display: flex; gap: 34px; flex-wrap: wrap;
        }
        .hero-facts li { display: grid; gap: 1px; }
        .hero-facts b { font-size: 15px; font-weight: 600; color: #fff; }
        .hero-facts span { font-size: 11.5px; color: rgba(255, 255, 255, .5); }

        /* ---------- Record card ---------- */

        .hero-visual { position: relative; }
        .record-card {
            position: relative; z-index: 2;
            background: linear-gradient(170deg, #FFFFFF, #F4FBF7);
            border: 1px solid rgba(255, 255, 255, .6);
            border-radius: var(--radius-lg);
            padding: 24px;
            color: var(--ink);
            box-shadow: 0 40px 80px -30px rgba(0, 0, 0, .55);
            transform: rotate(-1.2deg);
        }
        .record-top {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding-bottom: 16px; border-bottom: 1px dashed var(--line-strong);
        }
        .record-brand {
            font-size: 10px; letter-spacing: 1.6px; color: var(--muted);
            text-transform: uppercase; font-weight: 500;
        }
        .record-device { display: flex; align-items: center; gap: 13px; margin: 18px 0 6px; }
        .device-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: grid; place-items: center;
            background: var(--deep); color: var(--mint-2);
        }
        .record-device b { display: block; font-size: 16px; font-weight: 600; }
        .record-device span { font-size: 11.5px; color: var(--muted); }

        .record-rows { margin: 12px 0 0; display: grid; }
        .record-row {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: 10px 0; border-top: 1px solid var(--line);
            font-size: 12.5px;
        }
        .record-row:first-child { border-top: 0; }
        .record-row span, .record-row dt { color: var(--muted); margin: 0; }
        .record-row b, .record-row dd { margin: 0; color: var(--ink); font-weight: 600; font-size: 12.5px; }

        .record-foot {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            margin-top: 16px; padding-top: 14px; border-top: 1px dashed var(--line-strong);
        }
        .record-foot small { font-size: 10.5px; color: var(--muted); }
        .stamp {
            display: inline-grid; place-items: center;
            padding: 5px 12px; border: 1.5px solid var(--primary);
            color: var(--primary); border-radius: 6px;
            font-size: 11px; font-weight: 700; letter-spacing: normal;
            transform: rotate(-4deg);
        }
        .floating-note {
            position: absolute; z-index: 3; inset-inline-start: -10px; bottom: -20px;
            background: #fff; color: var(--ink);
            border-radius: 10px; padding: 9px 14px;
            font-size: 11.5px; font-weight: 600;
            display: flex; align-items: center; gap: 7px;
            box-shadow: 0 20px 40px -20px rgba(0, 0, 0, .6);
        }
        .floating-note svg { color: var(--primary); }

        .hero-strip {
            position: relative; z-index: 2;
            display: grid; grid-template-columns: repeat(4, 1fr);
            border-top: 1px solid rgba(255, 255, 255, .1);
            padding: 22px 0 26px;
        }
        .hero-strip div { padding-inline: 22px; border-inline-start: 1px solid rgba(255, 255, 255, .1); }
        .hero-strip div:first-child { border: 0; padding-inline-start: 0; }
        .hero-strip b { display: block; font-size: 20px; font-weight: 600; color: var(--mint-2); letter-spacing: normal; }
        .hero-strip span { font-size: 11.5px; color: rgba(255, 255, 255, .5); }

        /* ---------- Sections ---------- */

        .section { padding: 72px 0 0; }
        .section.alt { background: #F1EFE7; margin-top: 72px; padding: 72px 0; }

        .check-grid { display: grid; grid-template-columns: 1.05fr .95fr; gap: 24px; align-items: start; }
        .check-card { padding: 28px; }
        .check-card h3 { font-size: 16px; margin-bottom: 4px; }

        .lookup-result {
            border-radius: 14px; padding: 18px; margin-top: 20px;
            border: 1px solid var(--line); background: #F8F7F2;
        }
        .lookup-result.ok { background: var(--success-soft); border-color: #BEE5D4; }
        .lookup-result.danger { background: var(--danger-soft); border-color: #EFC7C2; }
        .lookup-result.warn { background: var(--warn-soft); border-color: #EED9B6; }
        .lookup-result strong { font-size: 16px; color: var(--ink); display: block; }
        .lookup-result .imei { font-size: 12px; letter-spacing: 1.4px; color: var(--muted); direction: ltr; text-align: right; margin-top: 2px; }
        .lookup-result p { margin: 10px 0 0; font-size: 13px; line-height: 1.85; }

        .legend { display: grid; gap: 0; margin-top: 6px; }
        .legend-row {
            display: flex; gap: 12px; align-items: flex-start;
            padding: 14px 0; border-top: 1px solid var(--line);
        }
        .legend-row:first-child { border-top: 0; }
        .legend-row .badge { flex: none; margin-top: 2px; }
        .legend-row p { margin: 0; font-size: 12.5px; color: var(--muted); line-height: 1.8; }

        .aside-note {
            border-radius: var(--radius); padding: 22px;
            background: var(--deep); color: #fff;
        }
        .aside-note h3 { color: #fff; font-size: 15px; margin-bottom: 8px; }
        .aside-note p { color: rgba(255, 255, 255, .65); font-size: 12.5px; line-height: 1.9; margin: 0; }
        .aside-note .btn { margin-top: 16px; }

        /* ---------- Process ---------- */

        .process { list-style: none; margin: 0; padding: 0; display: grid; }
        .process li {
            display: grid; grid-template-columns: 92px 1fr; gap: 24px;
            padding: 26px 0; border-top: 1px solid var(--line);
        }
        .process li:first-child { border-top: 0; }
        .process-index {
            font-size: 40px; font-weight: 300; line-height: 1;
            color: var(--line-strong); letter-spacing: -1px;
            transition: color .2s ease;
        }
        .process li:hover .process-index { color: var(--primary); }
        .process h3 { margin-bottom: 5px; font-size: 17px; }
        .process p { margin: 0; color: var(--muted); font-size: 13.5px; line-height: 1.9; max-width: 62ch; }

        /* ---------- Roles ---------- */

        .role-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .role-card {
            position: relative; overflow: hidden;
            background: #fff; border: 1px solid var(--line);
            border-radius: var(--radius); padding: 26px;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .role-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); border-color: var(--line-strong); }
        .role-card::before {
            content: ""; position: absolute; inset: 0 0 auto; height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--mint-2));
            opacity: 0; transition: opacity .2s ease;
        }
        .role-card:hover::before { opacity: 1; }
        .role-icon {
            width: 42px; height: 42px; border-radius: 11px;
            display: grid; place-items: center; margin-bottom: 16px;
            background: var(--mint); color: var(--primary-2);
        }
        .role-card h3 { font-size: 16px; margin-bottom: 6px; }
        .role-card p { color: var(--muted); font-size: 13px; line-height: 1.9; margin: 0; }
        .role-watermark {
            position: absolute; inset-inline-end: 18px; top: 6px;
            font-size: 58px; font-weight: 700; color: rgba(8, 32, 26, .04);
            line-height: 1; pointer-events: none;
        }

        /* ---------- CTA ---------- */

        .cta-panel {
            position: relative; overflow: hidden; margin-top: 72px;
            border-radius: var(--radius-lg);
            padding: 44px;
            background:
                radial-gradient(600px 260px at 100% 0%, rgba(183, 235, 216, .5), transparent 60%),
                var(--mint);
            border: 1px solid #C7E9DC;
            display: flex; align-items: center; justify-content: space-between;
            gap: 26px; flex-wrap: wrap;
        }
        .cta-panel h2 { margin: 0 0 8px; font-size: clamp(22px, 2.6vw, 30px); }
        .cta-panel p { margin: 0; color: #3D5A50; font-size: 13.5px; max-width: 52ch; }

        /* ---------- Tables ---------- */

        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: right; padding: 13px 10px; border-bottom: 1px solid var(--line); vertical-align: middle; }
        th {
            color: var(--muted); font-weight: 600; font-size: 11px;
            letter-spacing: normal; white-space: nowrap;
        }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr { transition: background .15s ease; }
        tbody tr:hover { background: #FAFAF6; }
        td strong { color: var(--ink); font-weight: 600; }
        .table-wrap { overflow-x: auto; margin: 0 -4px; }
        .table-wrap table { min-width: 560px; }

        /* Below tablet width a table becomes a stack of labelled rows, so no
           horizontal scrolling and no squeezed action forms. */
        @media (max-width: 720px) {
            .table-wrap { overflow: visible; margin: 0; }
            .table-wrap table { min-width: 0; }
            .table-wrap thead { display: none; }
            .table-wrap tbody, .table-wrap tr, .table-wrap td { display: block; }
            .table-wrap tr {
                border: 1px solid var(--line); border-radius: 12px;
                padding: 8px 13px; margin-bottom: 10px; background: #fff;
            }
            .table-wrap tr:hover { background: #fff; }
            .table-wrap td {
                display: grid; grid-template-columns: 88px minmax(0, 1fr); gap: 10px;
                border: 0; padding: 7px 0; text-align: start; min-width: 0 !important;
                white-space: normal !important; word-break: break-word;
            }
            .table-wrap td::before {
                content: attr(data-label); color: var(--muted);
                font-size: 11.5px; font-weight: 600; line-height: 1.6;
            }
            .table-wrap td[data-label=""]::before, .table-wrap td:not([data-label])::before { content: none; }
            .table-wrap td[data-label=""] { display: block; }
            .table-wrap td > .badge { justify-self: start; }
            .table-wrap .form-row { grid-template-columns: 1fr; }
        }

        /* ---------- Device record ---------- */

        .back-link {
            display: inline-flex; align-items: center; gap: 7px;
            font-size: 12.5px; font-weight: 600; color: var(--muted);
            margin-bottom: 14px;
        }
        .back-link:hover { color: var(--primary); }
        .back-link::before { content: "←"; font-size: 14px; }

        .device-meta { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 10px; }
        .device-meta .mono { color: var(--muted); }

        .timeline { list-style: none; margin: 0; padding: 0; }
        .timeline li {
            position: relative;
            padding-inline-start: 22px;
            padding-bottom: 20px;
            border-inline-start: 2px solid var(--line);
            margin-inline-start: 5px;
        }
        .timeline li:last-child { border-color: transparent; padding-bottom: 0; }
        .timeline li::before {
            content: "";
            position: absolute;
            inset-inline-start: -6px;
            top: 4px;
            width: 10px; height: 10px;
            border-radius: 50%;
            background: var(--line-strong);
            box-shadow: 0 0 0 3px var(--paper);
        }
        .timeline li.current::before { background: var(--primary); box-shadow: 0 0 0 3px var(--mint); }
        .timeline-head { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .timeline-head b { font-size: 13.5px; font-weight: 600; }
        .timeline time { display: block; margin-top: 3px; font-size: 11.5px; color: var(--muted); }

        .lookup-form { display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap; margin-top: 12px; }
        .lookup-form .field-group { flex: 1; min-width: 220px; }
        .lookup-form label.field { margin-bottom: 6px; }

        /* ---------- Dashboard ---------- */

        .page-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; flex-wrap: wrap; }
        .page-head h1 { font-size: clamp(25px, 3vw, 34px); margin-bottom: 6px; letter-spacing: normal; }
        .page-head p { margin: 0; }

        .avatar {
            width: 52px; height: 52px; border-radius: 14px;
            display: grid; place-items: center; font-size: 19px; font-weight: 600;
            background: var(--mint); color: var(--primary-2);
            border: 1px solid #CBE8DC;
        }
        .identity-card { display: flex; align-items: center; gap: 16px; }
        .identity-card .meta { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-top: 6px; }

        .stat {
            position: relative; overflow: hidden;
            background: var(--paper); border: 1px solid var(--line);
            border-radius: 14px; padding: 16px;
        }
        .stat::before {
            content: ""; position: absolute; inset: 0 0 auto; height: 2px;
            background: var(--primary); opacity: .18;
        }
        .stat .stat-icon {
            width: 30px; height: 30px; border-radius: 9px;
            display: grid; place-items: center; margin-bottom: 10px;
            background: var(--mint); color: var(--primary);
        }
        .stat b { display: block; font-size: 26px; color: var(--ink); line-height: 1.2; font-weight: 600; letter-spacing: normal; }
        .stat span { font-size: 11.5px; color: var(--muted); }
        .stat.warn::before { background: var(--warn); }
        .stat.warn .stat-icon { background: var(--warn-soft); color: var(--warn); }
        .stat.danger::before { background: var(--danger); }
        .stat.danger .stat-icon { background: var(--danger-soft); color: var(--danger); }
        .stat.blue::before { background: var(--info); }
        .stat.blue .stat-icon { background: var(--info-soft); color: var(--info); }

        .shop-banner { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; }

        .identity-strip {
            display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
            padding: 15px 18px; border-radius: 14px;
        }
        .identity-strip .strip-icon {
            width: 40px; height: 40px; border-radius: 11px; flex: none;
            display: grid; place-items: center; background: var(--mint); color: var(--primary);
        }
        .identity-strip.pending { background: var(--warn-soft); border-color: #EED9B6; }
        .identity-strip.pending .strip-icon { background: #F7E4C7; color: var(--warn); }
        .identity-strip.rejected { background: var(--danger-soft); border-color: #EFC7C2; }
        .identity-strip.rejected .strip-icon { background: #F5D9D5; color: var(--danger); }

        .doc-link { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; }

        /* ---------- Notifications ---------- */

        .notice-list { display: grid; gap: 8px; }
        .notice-item {
            border: 1px solid var(--line); border-radius: 12px;
            padding: 13px 15px; background: #fff;
            transition: border-color .15s ease, background .15s ease;
        }
        .notice-item.unread { border-color: #C7E9DC; background: #FBFEFC; }
        .notice-item .head { display: flex; align-items: center; gap: 10px; justify-content: space-between; }
        .notice-item strong { font-size: 13px; font-weight: 600; color: var(--ink); }
        .notice-item p { margin: 5px 0 0; font-size: 12px; color: var(--muted); line-height: 1.8; }
        .unread-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--primary); flex: none; }
        .notice-item .head-left { display: flex; align-items: center; gap: 9px; }
        .notice-type {
            width: 30px; height: 30px; border-radius: 9px;
            display: grid; place-items: center; background: var(--mint); color: var(--primary); flex: none;
        }

        /* ---------- Empty / flash ---------- */

        .empty {
            display: grid; place-items: center; text-align: center;
            padding: 34px 16px; gap: 7px; color: var(--muted);
        }
        .empty .empty-icon {
            width: 52px; height: 52px; border-radius: 50%;
            display: grid; place-items: center; background: var(--mint); color: var(--primary);
            margin-bottom: 4px;
        }
        .empty b { color: var(--ink); font-size: 14px; font-weight: 600; }
        .empty span { font-size: 12.5px; max-width: 44ch; line-height: 1.8; }

        .flash {
            display: flex; align-items: flex-start; gap: 10px;
            border-radius: 12px; padding: 12px 15px; margin: 20px 0 0;
            font-size: 13px; border: 1px solid transparent;
        }
        .flash.success { background: var(--success-soft); color: var(--success); border-color: #BEE5D4; }
        .flash.error { background: var(--danger-soft); color: var(--danger); border-color: #EFC7C2; }
        .flash svg { flex: none; margin-top: 2px; }

        /* flash inside main needs breathing room on dark hero pages */
        main > .container > .flash:first-child { margin-top: 24px; }

        /* ---------- Auth ---------- */

        .auth-stage {
            display: grid; grid-template-columns: 1fr 1fr;
            width: min(1080px, 94%); margin: 40px auto;
            border: 1px solid var(--line); border-radius: var(--radius-lg);
            overflow: hidden; background: #fff; box-shadow: var(--shadow);
        }
        .auth-aside {
            position: relative; overflow: hidden;
            background:
                radial-gradient(700px 320px at 100% 0%, rgba(183, 235, 216, .2), transparent 60%),
                var(--deep);
            color: #fff; padding: 40px;
            display: flex; flex-direction: column; gap: 20px;
        }
        .auth-aside::after {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, .04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .04) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: radial-gradient(ellipse at 30% 30%, #000 10%, transparent 75%);
        }
        .auth-aside > * { position: relative; z-index: 2; }
        .auth-aside .aside-title { color: #fff; font-size: clamp(24px, 2.6vw, 32px); margin: 6px 0 0; letter-spacing: normal; font-weight: 700; line-height: 1.3; }
        .auth-aside p { color: rgba(255, 255, 255, .65); font-size: 13px; line-height: 1.95; margin: 0; }
        .auth-aside ul { list-style: none; padding: 0; margin: auto 0 0; display: grid; gap: 11px; }
        .auth-aside li { display: flex; gap: 9px; font-size: 12.5px; color: rgba(255, 255, 255, .78); line-height: 1.7; }
        .auth-aside li svg { flex: none; color: var(--mint-2); margin-top: 3px; }
        .auth-aside .brand { margin-bottom: 4px; }

        .auth-form { padding: 40px; display: flex; flex-direction: column; }
        .auth-form h1 { font-size: 26px; margin-bottom: 6px; letter-spacing: normal; }
        .auth-form form { margin-top: 22px; display: grid; gap: 14px; }
        .auth-form .btn { width: 100%; }

        /* ---------- Registration ---------- */

        .register-wrap { width: min(1120px, 92%); margin: 36px auto; }
        .dashboard-wrap { padding-top: 30px; }
        .register-head { margin-bottom: 24px; max-width: 72ch; }
        .register-head h1 { font-size: clamp(28px, 3.4vw, 40px); margin-top: 12px; letter-spacing: normal; }
        .register-grid {
            display: grid; grid-template-columns: minmax(0, 1.32fr) minmax(0, .68fr);
            gap: 20px; align-items: start;
        }
        .register-form { padding: 26px; }

        .form-section { margin-top: 24px; padding-top: 22px; border-top: 1px solid var(--line); }
        .form-section h3 { font-size: 15px; margin-bottom: 2px; display: flex; align-items: center; gap: 8px; }
        .step-chip {
            width: 22px; height: 22px; border-radius: 7px; flex: none;
            display: inline-grid; place-items: center;
            background: var(--mint); color: var(--primary-2);
            font-size: 11px; font-weight: 700;
        }

        .password-field { position: relative; }
        .password-field input { padding-inline-end: 48px; }
        .password-toggle {
            position: absolute; inset-inline-end: 6px; top: 50%; transform: translateY(-50%);
            width: 36px; height: 36px; border: 0; border-radius: 8px;
            background: transparent; color: var(--muted); cursor: pointer;
            display: grid; place-items: center;
        }
        .password-toggle:hover { background: var(--sand); color: var(--ink); }

        .choice-grid { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); }
        .choice { position: relative; cursor: pointer; display: block; }
        .choice input { position: absolute; opacity: 0; width: 1px; height: 1px; }
        .choice-body {
            display: grid; gap: 4px; padding: 16px; height: 100%;
            border: 1.4px solid var(--line); border-radius: 13px; background: #fff;
            transition: border-color .16s ease, background .16s ease, box-shadow .16s ease;
        }
        .choice-body b { color: var(--ink); font-size: 13.5px; }
        .choice-body > span:last-child { color: var(--muted); font-size: 12px; line-height: 1.65; }
        .choice-body .feature-icon { width: 33px; height: 33px; border-radius: 9px; margin-bottom: 6px; }
        .choice input:checked + .choice-body {
            border-color: var(--primary); background: var(--mint);
            box-shadow: 0 0 0 2px rgba(14, 115, 96, .12);
        }
        .choice input:focus-visible + .choice-body { outline: 3px solid rgba(14, 115, 96, .25); outline-offset: 2px; }

        .upload {
            display: grid; justify-items: center; gap: 5px; text-align: center;
            padding: 24px 18px; border: 1.5px dashed #C6D6CF; border-radius: 14px;
            background: #FBFDFC; cursor: pointer; transition: border-color .16s ease, background .16s ease;
        }
        .upload:hover { border-color: var(--primary); background: var(--mint); }
        .upload { position: relative; }
        .upload input {
            position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0;
            overflow: hidden; clip: rect(0 0 0 0); clip-path: inset(50%);
            border: 0; white-space: nowrap;
        }
        .upload:focus-within { outline: 3px solid rgba(14, 115, 96, .38); outline-offset: 3px; }
        .upload b { font-size: 13px; color: var(--ink); font-weight: 600; }
        .upload .muted { font-size: 11.5px; }
        .upload-icon {
            width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center;
            background: var(--mint); color: var(--primary); margin-bottom: 4px;
        }
        .upload.has-file { border-style: solid; border-color: var(--primary); background: #F7FDFA; }
        .upload-file { font-size: 11.5px; color: var(--primary-2); font-weight: 600; }
        .upload-preview { max-width: 100%; max-height: 170px; border-radius: 10px; border: 1px solid var(--line); margin-top: 6px; }

        details.shop-details { margin-top: 24px; border-top: 1px solid var(--line); padding-top: 20px; }
        details.shop-details summary {
            cursor: pointer; font-weight: 600; font-size: 13.5px; color: var(--ink);
            list-style: none; display: flex; align-items: center; gap: 8px;
        }
        details.shop-details summary::-webkit-details-marker { display: none; }
        details.shop-details summary::before {
            content: "+"; width: 22px; height: 22px; border-radius: 7px;
            display: grid; place-items: center; background: var(--mint); color: var(--primary-2);
            font-size: 14px; font-weight: 700;
        }
        details.shop-details[open] summary::before { content: "−"; }

        .terms { display: flex; gap: 9px; align-items: flex-start; font-size: 12.5px; color: var(--muted); line-height: 1.8; }
        .terms input { width: auto; min-height: auto; margin-top: 4px; }

        .side-card { margin-bottom: 14px; }
        .side-card h3 { font-size: 13.5px; margin-bottom: 10px; }
        .side-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 9px; }
        .side-list li { display: flex; gap: 8px; font-size: 12px; color: var(--muted); line-height: 1.75; }
        .side-list li::before {
            content: ""; width: 5px; height: 5px; border-radius: 50%;
            background: var(--primary); margin-top: 8px; flex: none;
        }
        .steps-mini { counter-reset: step; display: grid; gap: 11px; }
        .steps-mini div { position: relative; padding-inline-start: 30px; font-size: 12px; color: var(--muted); line-height: 1.75; }
        .steps-mini div::before {
            counter-increment: step; content: counter(step);
            position: absolute; inset-inline-start: 0; top: 1px;
            width: 20px; height: 20px; border-radius: 6px; background: var(--mint);
            color: var(--primary-2); font-size: 10.5px; font-weight: 700;
            display: grid; place-items: center;
        }

        /* ---------- Feature / step helpers (legacy pages) ---------- */

        .feature-icon {
            width: 40px; height: 40px; border-radius: 11px;
            display: grid; place-items: center; margin-bottom: 12px;
            background: var(--mint); color: var(--primary);
        }
        .feature-icon.amber { background: var(--warn-soft); color: var(--warn); }
        .feature-icon.blue { background: var(--info-soft); color: var(--info); }
        .feature-card p { margin: 0; color: var(--muted); font-size: 12.5px; line-height: 1.85; }
        .step-number {
            width: 28px; height: 28px; border-radius: 8px;
            display: grid; place-items: center; margin-bottom: 12px;
            background: var(--deep); color: #fff; font-size: 12px; font-weight: 600;
        }
        .step-card p { margin: 0; color: var(--muted); font-size: 12.5px; line-height: 1.85; }

        /* ---------- Error pages ---------- */

        .error-shell {
            max-width: 660px; margin: 48px auto; text-align: center;
            padding: 48px 28px; background: #fff; border: 1px solid var(--line);
            border-radius: var(--radius-lg); box-shadow: var(--shadow);
        }
        .error-code {
            display: inline-grid; place-items: center; min-width: 88px; height: 54px;
            padding: 0 18px; border-radius: 13px; background: var(--mint);
            color: var(--primary-2); font-size: 21px; font-weight: 700;
            letter-spacing: 2px; margin-bottom: 16px; direction: ltr;
        }
        .error-shell h1 { font-size: clamp(24px, 3.2vw, 32px); }
        .error-actions { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-top: 22px; }

        .inline-form { margin-top: 14px; border-top: 1px dashed var(--line); padding-top: 12px; }
        .inline-form summary {
            cursor: pointer; font-size: 12.5px; font-weight: 600; color: var(--primary-2);
            list-style: none; display: inline-flex; align-items: center; gap: 7px;
        }
        .inline-form summary::-webkit-details-marker { display: none; }
        .inline-form summary::before {
            content: "+"; width: 20px; height: 20px; border-radius: 6px;
            background: var(--mint); display: grid; place-items: center;
            font-weight: 700; color: var(--primary-2);
        }
        .inline-form[open] summary::before { content: "−"; }
        .inline-form form { margin-top: 12px; }

        /* ---------- Footer ---------- */

        footer.site-footer {
            background: var(--deep); color: #fff;
            padding: 48px 0 34px; margin-top: 0;
        }
        .footer-grid {
            display: grid; grid-template-columns: 1.4fr 1fr 1fr 1.2fr; gap: 32px;
        }
        .footer-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .footer-brand .brand-mark { width: 34px; height: 34px; border-radius: 10px; }
        .footer-brand strong { font-size: 16px; font-weight: 600; }
        .footer-grid p { color: rgba(255, 255, 255, .55); font-size: 12px; line-height: 1.9; margin: 0; }
        .footer-grid h4 { color: rgba(255, 255, 255, .85); font-size: 11.5px; font-weight: 600; letter-spacing: normal; margin: 0 0 12px; }
        .footer-grid a { display: block; color: rgba(255, 255, 255, .55); font-size: 12.5px; padding: 4px 0; }
        .footer-grid a:hover { color: var(--mint-2); }
        .footer-bottom {
            margin-top: 34px; padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, .1);
            display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap;
            color: rgba(255, 255, 255, .68); font-size: 11.5px;
        }
        .footer-bottom p { margin: 0; max-width: 78ch; line-height: 1.9; }

        /* ---------- Accessibility ---------- */

        .skip-link {
            position: absolute; inset-inline-start: 12px; top: -60px; z-index: 60;
            background: var(--mint-2); color: var(--deep); padding: 10px 18px;
            border-radius: 0 0 10px 10px; font-weight: 600; transition: top .16s ease;
        }
        .skip-link:focus { top: 0; color: var(--deep); }

        :focus-visible { outline: 3px solid rgba(14, 115, 96, .38); outline-offset: 2px; }
        ::selection { background: rgba(14, 115, 96, .18); }
        [id] { scroll-margin-top: 86px; }

        .js [data-reveal] { opacity: 0; transform: translateY(16px); }
        .js [data-reveal].is-visible { opacity: 1; transform: none; transition: opacity .6s ease, transform .6s cubic-bezier(.2, .7, .3, 1); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important; animation-iteration-count: 1 !important;
                transition-duration: .01ms !important; scroll-behavior: auto !important;
            }
            .js [data-reveal] { opacity: 1; transform: none; }
        }

        /* ---------- Responsive ---------- */

        @media (max-width: 1040px) {
            .hero-grid { grid-template-columns: 1fr; gap: 40px; padding-bottom: 48px; }
            .hero-visual { width: 100%; max-width: 520px; margin-inline: auto; }
            .hero-strip { grid-template-columns: repeat(2, 1fr); gap: 0; }
            .hero-strip div:nth-child(3) { border-inline-start: 0; padding-inline-start: 0; }
            .hero-strip div:nth-child(n+3) { border-top: 1px solid rgba(255, 255, 255, .1); padding-top: 16px; margin-top: 16px; }
            .check-grid { grid-template-columns: 1fr; }
            .role-grid { grid-template-columns: 1fr; }
            .auth-stage { grid-template-columns: 1fr; }
            /* On narrow screens the task comes first; the brand story follows. */
            .auth-stage .auth-form { order: -1; }
            .register-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 720px) {
            body { font-size: 14.5px; }
            .hero { padding-top: 40px; }
            .hero::before { font-size: 180px; }
            .hero h1 { letter-spacing: -.6px; }
            .hero-lead { font-size: 15px; }
            .hero-facts { gap: 22px; }
            .record-card { padding: 18px; }
            .floating-note { inset-inline-start: 0; bottom: -16px; font-size: 10.5px; }
            .section { padding-top: 52px; }
            .section-head { margin-top: 40px; align-items: flex-start; flex-direction: column; gap: 6px; }
            .process li { grid-template-columns: 54px 1fr; gap: 14px; padding: 20px 0; }
            .process-index { font-size: 27px; }
            .cta-panel { padding: 26px; }
            .auth-aside, .auth-form { padding: 24px; }
            .card { padding: 18px; }
            .brand-text span { display: none; }
            nav.site-nav {
                gap: 2px; flex-wrap: nowrap; overflow-x: auto; max-width: 100%;
                scrollbar-width: none; padding-bottom: 2px;
            }
            nav.site-nav::-webkit-scrollbar { display: none; }
            nav.site-nav a, nav.site-nav button.link { padding: 8px 9px; font-size: 12px; white-space: nowrap; }
            .footer-grid { grid-template-columns: 1fr; gap: 22px; }
            .error-shell { padding: 32px 18px; margin-top: 20px; }
        }
    </style>
</head>
<body>
<a class="skip-link" href="#main">تجاوز إلى المحتوى</a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="موثوق — الصفحة الرئيسية">
            <span class="brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2.5 4.5 6v5.5c0 4.8 3.2 8.3 7.5 9.9 4.3-1.6 7.5-5.1 7.5-9.9V6z"/><path d="m9 11.8 2.1 2.1 4-4.2"/></svg>
            </span>
            <span class="brand-text">
                <b>موثوق</b>
                <span>سجل ملكية الأجهزة</span>
            </span>
        </a>

        <nav class="site-nav" aria-label="التنقل الرئيسي">
            <a href="{{ route('home') }}#check" @class(['active' => request()->routeIs('home')])>فحص IMEI</a>
            @auth
                @if (auth()->user()->isAuthorityAdmin())
                    <a href="{{ route('authority') }}" @class(['active' => request()->routeIs('authority')])>لوحة الجهات</a>
                @else
                    <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>لوحة حسابي</a>
                @endif
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="link" type="submit">خروج</button>
                </form>
            @else
                <a href="{{ route('register') }}" @class(['active' => request()->routeIs('register')])>إنشاء حساب</a>
                <a class="cta" href="{{ route('login') }}">دخول</a>
            @endauth
        </nav>
    </div>
</header>

<main id="main">
    @if (session('status'))
        <div class="container">
            <div class="flash success" role="status">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="container">
            <div class="flash error" role="alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-brand">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2.5 4.5 6v5.5c0 4.8 3.2 8.3 7.5 9.9 4.3-1.6 7.5-5.1 7.5-9.9V6z"/><path d="m9 11.8 2.1 2.1 4-4.2"/></svg>
                    </span>
                    <strong>موثوق</strong>
                </div>
                <p>سجل ملكية الأجهزة ونقلها بين المستخدمين، بفحص عام متاح للجميع قبل الشراء.</p>
            </div>

            <div>
                <h4>المنصة</h4>
                <a href="{{ route('home') }}#check">فحص IMEI</a>
                <a href="{{ route('home') }}#how">كيف تعمل</a>
                <a href="{{ route('home') }}#roles">لمن</a>
            </div>

            <div>
                <h4>الحساب</h4>
                @auth
                    <a href="{{ auth()->user()->isAuthorityAdmin() ? route('authority') : route('dashboard') }}">لوحتي</a>
                @else
                    <a href="{{ route('login') }}">تسجيل الدخول</a>
                    <a href="{{ route('register') }}">إنشاء حساب</a>
                @endauth
            </div>

            <div>
                <h4>تنبيه مهم</h4>
                <p>توثيق الجهاز يعكس ما سُجّل في المنصة حتى لحظة الفحص، ولا يُعد ضماناً قانونياً كاملاً. غياب بلاغ السرقة لا يعني بالضرورة سلامة المصدر.</p>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© {{ date('Y') }} موثوق — جميع الحقوق محفوظة.</span>
            <p>منصة سجل ملكية الأجهزة · لا تُعرض بيانات الهوية لأي طرف غير مخوّل.</p>
        </div>
    </div>
</footer>

<script>
    (function () {
        const items = document.querySelectorAll('[data-reveal]');

        if (!items.length) return;

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            items.forEach(function (item) { item.classList.add('is-visible'); });
            return;
        }

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        items.forEach(function (item) { observer.observe(item); });
    })();
</script>

@stack('scripts')
</body>
</html>
