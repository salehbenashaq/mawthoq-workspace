<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#041E19">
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
        .pagination {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            flex-wrap: wrap; margin-top: 16px; padding-top: 12px;
            border-top: 1px dashed var(--line);
        }
        .pagination .page-link {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 64px; min-height: 34px; padding: 6px 12px; border-radius: 8px;
            border: 1px solid var(--line); background: #fff; color: var(--deep);
            font-size: 12.5px; font-weight: 600; text-decoration: none;
        }
        .pagination .page-link:hover { border-color: var(--primary); color: var(--primary); }
        .pagination .page-link.disabled { color: var(--muted); background: #F8F7F2; cursor: not-allowed; }
        .pagination .page-status { color: var(--muted); font-size: 12px; }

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

        /* A counter that opens its own section is a real target. */
        a.stat { display: block; color: inherit; text-decoration: none; transition: transform .2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .2s ease, border-color .2s ease; }
        a.stat:hover, a.stat:focus-visible {
            color: inherit; border-color: #C7E9DC;
            box-shadow: var(--shadow-elevated); transform: translateY(-2px);
        }
        a.stat:focus-visible { outline: 2px solid var(--primary); outline-offset: 3px; }
        .stat .stat-label { display: block; font-size: 11.5px; color: var(--muted); }
        .stat .stat-cta {
            display: inline-flex; align-items: center; gap: 5px; margin-top: 10px;
            font-size: 10.5px; font-weight: 600; color: var(--primary-2);
            opacity: .7; transition: opacity .18s ease, gap .18s ease;
        }
        a.stat:hover .stat-cta { opacity: 1; gap: 8px; }
        .stat.static .stat-cta { color: var(--muted); opacity: .9; margin-top: 10px; }

        .anchor-target { scroll-margin-top: 96px; }

        /* Decision trail for reviewed identity requests. */
        .decision-cell { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

        /* Per-account verification answer, readable at a glance. */
        .account-status { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .account-status .badge { white-space: nowrap; }
        .account-status-meta { margin-top: 5px; font-size: 11.5px; color: var(--muted); }

        /* Review controls sit in two short rows instead of four tall ones. */
        .review-form { display: grid; gap: 8px; min-width: 330px; }
        .review-form .review-line { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .review-form select { flex: 0 0 124px; min-height: 42px; padding-block: 8px; }
        .review-form input[type=text] { flex: 1 1 150px; min-height: 42px; padding-block: 8px; min-width: 0; }
        .review-form .checkline { flex: 0 0 auto; white-space: nowrap; }
        .review-form .btn { flex: 0 0 auto; }
        .review-form .help { margin: 0; }
        @media (max-width: 720px) {
            .review-form { min-width: 0; }
            .review-form select { flex: 1 1 100%; }
        }
        .decision-note {
            margin-top: 6px; font-size: 11.5px; line-height: 1.7;
            color: var(--muted); max-width: 260px;
        }
        .decision-note b { color: var(--ink); font-weight: 600; }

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
        .identity-strip .strip-meta {
            display: flex; align-items: center; gap: 6px; flex-wrap: wrap;
            margin-top: 7px; font-size: 11.5px; color: var(--muted);
        }
        .identity-strip .strip-meta .dot { width: 3px; height: 3px; border-radius: 50%; background: var(--line-strong); }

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
        .auth-stage.auth-single {
            width: min(620px, 94%);
            grid-template-columns: 1fr;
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
        .choice { position: relative; cursor: pointer; display: flex; }
        .choice input { position: absolute; opacity: 0; width: 1px; height: 1px; }
        .choice-body {
            display: flex; flex-direction: column; align-items: flex-start;
            gap: 4px; padding: 16px; width: 100%;
            border: 1.4px solid var(--line); border-radius: 13px; background: #fff;
            transition: border-color .16s ease, background .16s ease, box-shadow .16s ease;
        }
        .choice-body b { color: var(--ink); font-size: 13.5px; }
        .choice-body > span:last-child { color: var(--muted); font-size: 12px; line-height: 1.65; }
        .choice-body .feature-icon { width: 33px; height: 33px; border-radius: 9px; margin-bottom: 6px; }
        .choice input:checked + .choice-body {
            border-color: var(--primary); background: var(--mint);
            box-shadow: 0 0 0 2px rgba(15, 122, 99, .12);
        }
        .choice input:focus-visible + .choice-body { outline: 3px solid rgba(15, 122, 99, .28); outline-offset: 2px; }

        .upload {
            display: grid; justify-items: center; gap: 5px; text-align: center;
            padding: 24px 18px; border: 1.5px dashed var(--line-strong); border-radius: 14px;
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
        details.shop-details:not([open]) > *:not(summary) { display: none; }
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

        :focus-visible { outline: 3px solid rgba(15, 122, 99, .42); outline-offset: 2px; }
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

        /* ============================================================
           Edition 2026 — "A registry you can see"
           A single visual layer over the working pages. Structure and
           behaviour stay untouched; only surfaces, rhythm and finish
           change. Deep pine, lit mint, paper, and one gold accent.
           ============================================================ */

        :root {
            --ink: #071C17;
            --deep: #041E19;
            --deep-2: #072B23;
            --deep-3: #0B3A2F;
            --primary: #0F7A63;
            --primary-2: #0A5C4B;
            --mint: #E3F6ED;
            --mint-2: #C4F2E1;
            --mint-bright: #7FE7C4;
            --glow: #A8F5D8;
            --sand: #F4F2EB;
            --paper: #FFFDF9;
            --line: #E4E0D4;
            --line-strong: #CFC9B9;
            --muted: #5C6B65;
            --gold: #C7A15B;
            --radius: 18px;
            --radius-sm: 11px;
            --radius-lg: 28px;
            --shadow-sm: 0 1px 2px rgba(7, 28, 23, .05);
            --shadow-card: 0 1px 2px rgba(7, 28, 23, .04), 0 18px 40px -30px rgba(7, 28, 23, .28);
            --shadow-elevated: 0 2px 4px rgba(7, 28, 23, .05), 0 28px 56px -28px rgba(7, 28, 23, .30);
            --shadow: 0 40px 90px -40px rgba(4, 30, 25, .45);
        }

        body {
            background:
                radial-gradient(1100px 420px at 100% -160px, rgba(15, 122, 99, .07), transparent 70%),
                var(--sand);
        }

        h1, h2, h3, h4 { color: var(--ink); }
        h2 { font-size: clamp(26px, 2.8vw, 38px); line-height: 1.25; }
        .lead { color: #4E5E57; }

        /* ---------- Header: a lit instrument, not a bar ---------- */

        .site-header {
            background: rgba(4, 30, 25, .78);
            border-bottom: 1px solid rgba(168, 245, 216, .10);
            backdrop-filter: blur(24px) saturate(140%);
            -webkit-backdrop-filter: blur(24px) saturate(140%);
        }
        .site-header::after {
            content: ""; position: absolute; inset-inline: 0; bottom: -1px; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(168, 245, 216, .45), transparent);
            opacity: .55;
        }
        .header-inner { min-height: 78px; gap: 22px; }
        .brand-mark {
            width: 42px; height: 42px; border-radius: 13px;
            background:
                linear-gradient(155deg, rgba(168, 245, 216, .30), rgba(168, 245, 216, .04));
            border: 1px solid rgba(168, 245, 216, .30);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .18), 0 8px 22px -14px rgba(127, 231, 196, .8);
            color: var(--glow);
        }
        .brand-text b { font-size: 19px; letter-spacing: 0; }
        .brand-text span { color: rgba(255, 255, 255, .50); }
        nav.site-nav {
            gap: 2px; padding: 4px;
            background: rgba(255, 255, 255, .035);
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 999px;
        }
        nav.site-nav a, nav.site-nav button.link { border-radius: 999px; padding: 8px 14px; }
        nav.site-nav a:hover, nav.site-nav button.link:hover { background: rgba(255, 255, 255, .07); }
        nav.site-nav a.active {
            background: rgba(168, 245, 216, .13);
            color: var(--glow);
            box-shadow: inset 0 0 0 1px rgba(168, 245, 216, .16);
        }
        nav.site-nav a.cta {
            margin-inline-start: 4px; padding: 9px 18px;
            background: linear-gradient(135deg, var(--glow), #D8FBEC);
            color: var(--deep); font-weight: 700;
            box-shadow: 0 8px 20px -12px rgba(127, 231, 196, .8);
        }
        nav.site-nav a.cta:hover { background: #fff; }

        /* ---------- Hero: an editorial cover ---------- */

        .hero {
            padding: 88px 0 0;
            background:
                radial-gradient(900px 520px at 92% -12%, rgba(127, 231, 196, .20), transparent 62%),
                radial-gradient(760px 460px at 4% 106%, rgba(15, 122, 99, .42), transparent 64%),
                linear-gradient(160deg, #05241D 0%, #041E19 46%, #061F1A 100%);
        }
        .hero::before {
            content: "MOUTHOQ";
            inset-inline-start: -32px; top: 44px;
            font-family: ui-monospace, "SF Mono", Menlo, Consolas, monospace;
            font-size: clamp(120px, 20vw, 290px); font-weight: 500;
            letter-spacing: 0; color: rgba(255, 255, 255, .028);
        }
        .hero::after {
            background-image:
                linear-gradient(rgba(168, 245, 216, .05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(168, 245, 216, .05) 1px, transparent 1px);
            background-size: 72px 72px;
            mask-image: radial-gradient(ellipse at 55% 12%, #000 8%, transparent 74%);
        }
        .hero-grid { grid-template-columns: 1.04fr .96fr; gap: 64px; padding-bottom: 76px; }
        .hero-badge {
            padding: 7px 14px; border-radius: 999px;
            border-color: rgba(168, 245, 216, .22);
            background: rgba(168, 245, 216, .07);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .08);
            color: var(--mint-2);
        }
        .hero h1 {
            margin: 26px 0 20px;
            font-size: clamp(38px, 5.4vw, 68px);
            line-height: 1.16;
            font-weight: 700;
            color: #fff;
        }
        .hero h1 .ink-accent { color: var(--glow); }
        .hero h1 .ink-accent::after {
            height: 14px; bottom: 2px;
            background: linear-gradient(90deg, rgba(127, 231, 196, .24), rgba(127, 231, 196, .02));
        }
        .hero-lead { max-width: 48ch; color: rgba(255, 255, 255, .66); font-size: 16px; line-height: 1.95; }
        .hero-actions { gap: 12px; }
        .hero .btn { min-height: 50px; border-radius: 999px; padding-inline: 24px; }
        .hero .btn.light {
            background: linear-gradient(135deg, var(--glow), #DDFCEF);
            color: var(--deep);
            box-shadow: 0 18px 40px -22px rgba(127, 231, 196, .9);
        }
        .hero .btn.outline-light { border-color: rgba(255, 255, 255, .24); backdrop-filter: blur(10px); }
        .hero-facts { margin-top: 40px; padding-top: 24px; border-top-color: rgba(168, 245, 216, .14); gap: 38px; }
        .hero-facts b { font-size: 16px; letter-spacing: 0; }
        .hero-facts span { color: rgba(255, 255, 255, .46); }

        /* ---------- The record: stacked paper with a glow ---------- */

        .hero-visual { position: relative; isolation: isolate; padding: 18px 6px 26px; }
        .hero-visual::before {
            content: ""; position: absolute; inset: 34px 8px 8px 24px; z-index: 0;
            border-radius: 30px;
            border: 1px solid rgba(168, 245, 216, .18);
            transform: rotate(3.2deg);
            background: rgba(255, 255, 255, .025);
        }
        .hero-visual::after {
            content: ""; position: absolute; z-index: 0; width: 320px; height: 320px;
            inset-inline-end: -90px; top: -70px; border-radius: 50%;
            background: radial-gradient(circle, rgba(127, 231, 196, .22), transparent 66%);
            filter: blur(12px); pointer-events: none;
        }
        .record-card {
            z-index: 2; padding: 26px;
            border-radius: 26px;
            border: 1px solid rgba(255, 255, 255, .70);
            background: linear-gradient(168deg, #FFFEFB 0%, #F7FCF8 62%, #EDF8F2 100%);
            box-shadow:
                0 50px 100px -42px rgba(0, 0, 0, .72),
                0 2px 0 rgba(255, 255, 255, .7) inset;
            transform: rotate(-1.6deg);
        }
        .record-card::before {
            content: ""; position: absolute; inset: 0; border-radius: inherit; pointer-events: none;
            background: linear-gradient(120deg, rgba(255, 255, 255, .55), transparent 38%);
            opacity: .7;
        }
        .record-top { border-bottom-color: #D8D4C6; padding-bottom: 15px; }
        .record-brand { font-size: 9.5px; color: #7C887F; }
        .record-device { margin-top: 20px; }
        .device-icon {
            width: 52px; height: 52px; border-radius: 15px;
            background: linear-gradient(150deg, #08392E, #041E19);
            box-shadow: 0 10px 24px -14px rgba(4, 30, 25, .9);
        }
        .record-rows { margin-top: 16px; }
        .record-row { padding: 11px 0; border-top-color: #E7E3D7; }
        .record-foot { border-top-color: #D8D4C6; }
        .stamp { border-radius: 7px; border-width: 1.4px; }
        .floating-note {
            z-index: 3; bottom: -6px; inset-inline-start: 8px;
            padding: 10px 16px; border-radius: 12px;
            background: #FFFDF9;
            box-shadow: 0 22px 44px -20px rgba(0, 0, 0, .55);
            border: 1px solid rgba(255, 255, 255, .8);
        }
        .floating-note svg { color: var(--primary); }

        .hero-strip { border-top-color: rgba(168, 245, 216, .13); padding: 20px 0 30px; }
        .hero-strip div { border-inline-start-color: rgba(168, 245, 216, .13); }
        .hero-strip b { color: var(--glow); font-size: 19px; }
        .hero-strip span { color: rgba(255, 255, 255, .45); }

        /* ---------- Sections ---------- */

        .section { padding: 88px 0 0; }
        .section.alt {
            background:
                radial-gradient(800px 360px at 100% 0%, rgba(15, 122, 99, .06), transparent 70%),
                #EFEDE4;
            margin-top: 88px; padding: 80px 0 88px;
            border-block: 1px solid rgba(7, 28, 23, .06);
        }
        .section-index {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 5px 12px 5px 6px; margin-bottom: 18px;
            border: 1px solid var(--line); border-radius: 999px;
            background: rgba(255, 253, 249, .7);
            font-size: 11.5px; color: var(--muted);
        }
        .section-index b {
            display: inline-grid; place-items: center;
            width: 26px; height: 22px; border-radius: 999px;
            background: var(--deep); color: var(--glow); font-size: 10px;
        }
        .section-index::after { display: none; }
        .section-head { margin: 56px 0 22px; }
        .section-head h2 { line-height: 1.25; }

        /* ---------- Surfaces ---------- */

        .card {
            position: relative;
            background: linear-gradient(180deg, var(--paper), #FCFAF3);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow-card);
        }
        .card::before {
            content: ""; position: absolute; inset: 0 0 auto; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .9), transparent);
            border-radius: inherit; pointer-events: none;
        }
        .card:hover { box-shadow: var(--shadow-card); }
        .check-card { padding: 30px; }
        .check-card h3 { font-size: 17px; }
        .aside-note {
            position: relative; overflow: hidden;
            border-radius: 18px; padding: 26px;
            background:
                radial-gradient(420px 200px at 100% 0%, rgba(127, 231, 196, .20), transparent 65%),
                linear-gradient(155deg, #072B23, #041E19);
            box-shadow: 0 24px 50px -30px rgba(4, 30, 25, .6);
        }
        .aside-note::after {
            content: ""; position: absolute; inset-inline-end: -40px; bottom: -60px;
            width: 180px; height: 180px; border-radius: 50%;
            border: 1px solid rgba(168, 245, 216, .18);
        }
        .aside-note h3 { font-size: 16px; }
        .aside-note p { color: rgba(255, 255, 255, .62); }

        .lookup-result { border-radius: 16px; background: #F8F6EF; }
        .lookup-result .imei { color: var(--primary-2); }

        /* ---------- Process as a horizontal ledger ---------- */

        .process { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .process li {
            display: block; padding: 0; border-top: 0;
            background: rgba(255, 253, 249, .6);
            border: 1px solid var(--line); border-radius: 18px;
            padding: 24px;
            transition: transform .2s ease, border-color .2s ease, background .2s ease;
        }
        .process li:hover { transform: translateY(-3px); border-color: var(--line-strong); background: var(--paper); }
        .process-index {
            display: inline-grid; place-items: center;
            width: 38px; height: 38px; border-radius: 12px;
            background: var(--mint); color: var(--primary-2);
            font-size: 12px; font-weight: 700; letter-spacing: 0;
            margin-bottom: 40px;
        }
        .process li:hover .process-index { color: var(--primary-2); }
        .process h3 { font-size: 17px; margin-bottom: 8px; }
        .process p { font-size: 13px; line-height: 1.9; }

        /* ---------- Roles: one consistent paper system ---------- */

        .role-card {
            border-radius: 20px; padding: 28px;
            border-color: var(--line);
            background:
                radial-gradient(260px 170px at 100% 0%, rgba(127, 231, 196, .11), transparent 70%),
                linear-gradient(180deg, var(--paper), #FBF8F0);
        }
        .role-card:hover {
            border-color: rgba(15, 122, 99, .26);
            box-shadow: 0 26px 52px -38px rgba(4, 30, 25, .5);
        }
        .role-card:hover .role-icon {
            background: var(--primary); color: #fff;
            transform: translateY(-1px);
        }
        .role-watermark { font-size: 64px; top: 2px; color: rgba(8, 32, 26, .05); }
        .role-icon {
            width: 44px; height: 44px; border-radius: 13px; margin-bottom: 22px;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }

        .cta-panel {
            margin-top: 88px; border-radius: 26px; padding: 48px;
            background:
                radial-gradient(520px 260px at 92% 0%, rgba(127, 231, 196, .22), transparent 62%),
                linear-gradient(150deg, #072B23, #041E19);
            border-color: rgba(127, 231, 196, .16);
            box-shadow: 0 40px 80px -46px rgba(4, 30, 25, .7);
        }
        .cta-panel h2 { color: #fff; }
        .cta-panel p { color: rgba(255, 255, 255, .62); }
        .cta-panel .btn.dark {
            background: linear-gradient(135deg, var(--glow), #D9FBEC);
            color: var(--deep);
        }

        /* ---------- Buttons ---------- */

        .btn { border-radius: 999px; min-height: 46px; padding-inline: 22px; }
        .btn:not(.ghost):not(.outline-light):not(.danger) {
            background: linear-gradient(135deg, #12876E, var(--primary-2));
            box-shadow: 0 12px 26px -18px rgba(15, 122, 99, .8), inset 0 1px 0 rgba(255, 255, 255, .14);
        }
        .btn:hover { transform: translateY(-1px); }
        .btn.small { border-radius: 10px; min-height: 34px; }
        .btn.ghost { background: rgba(255, 253, 249, .7); }

        /* ---------- Tables as data glass ---------- */

        th {
            font-size: 10.5px; color: #78857F;
            background: #F8F6EF;
            padding: 12px 12px;
        }
        th:first-child { border-start-start-radius: 10px; }
        th:last-child { border-start-end-radius: 10px; }
        td { padding: 14px 12px; }
        tbody tr:hover { background: #FBFDF9; }

        /* ---------- Dashboard ---------- */

        .dashboard-wrap { padding-top: 28px; }

        .account-banner {
            position: relative; overflow: hidden;
            display: flex; align-items: center; justify-content: space-between;
            gap: 20px; flex-wrap: wrap;
            padding: 28px 30px; margin-bottom: 16px;
            border-radius: 24px;
            border: 1px solid rgba(127, 231, 196, .16);
            background:
                radial-gradient(520px 260px at 100% 0%, rgba(127, 231, 196, .20), transparent 62%),
                linear-gradient(150deg, #072B23, #041E19);
            box-shadow: 0 32px 64px -42px rgba(4, 30, 25, .8);
        }
        .account-banner::after {
            content: "MOUTHOQ / ACCOUNT";
            position: absolute; inset-inline-end: 26px; bottom: 14px;
            font-family: ui-monospace, "SF Mono", Menlo, Consolas, monospace;
            font-size: 9px; color: rgba(255, 255, 255, .22); letter-spacing: 1.8px;
        }
        .account-banner .page-head { flex: 1; align-items: center; }
        .account-banner .identity-card { gap: 16px; }
        .account-banner .avatar {
            width: 58px; height: 58px; border-radius: 18px;
            background: rgba(168, 245, 216, .13);
            border: 1px solid rgba(168, 245, 216, .26);
            color: var(--glow); font-size: 21px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, .15);
        }
        .account-banner h1 { color: #fff; font-size: clamp(24px, 3vw, 32px); }
        .account-banner .muted { color: rgba(255, 255, 255, .58) !important; }
        .account-banner .eyebrow { color: var(--glow); }
        .account-banner .eyebrow::before { background: var(--glow); }
        .account-banner .badge.pending { background: rgba(199, 161, 91, .16); color: #F0CF94; }
        .account-banner .badge.approved { background: rgba(127, 231, 196, .14); color: var(--glow); }
        .account-banner .btn.ghost {
            background: rgba(255, 255, 255, .06); color: #fff;
            border-color: rgba(255, 255, 255, .18);
        }

        .identity-strip { border-radius: 16px; background: rgba(255, 253, 249, .7); }
        .stat {
            border-radius: 16px; padding: 18px;
            background: linear-gradient(180deg, var(--paper), #FCFAF3);
            box-shadow: var(--shadow-card);
        }
        .stat::before { height: 2px; opacity: .7; background: linear-gradient(90deg, var(--primary), transparent); }
        .stat b { font-size: 30px; font-weight: 600; }
        .stat .stat-icon { width: 34px; height: 34px; border-radius: 10px; margin-bottom: 14px; }
        .stat span { font-size: 11px; color: var(--muted); }

        .notice-item { border-radius: 14px; background: rgba(255, 253, 249, .8); }
        .notice-item.unread {
            background: linear-gradient(90deg, rgba(227, 246, 237, .8), rgba(255, 253, 249, .9));
            border-color: #BFE9D8;
            box-shadow: inset 3px 0 0 var(--primary);
        }

        /* ---------- Authority ---------- */

        .authority-banner {
            position: relative; overflow: hidden;
            padding: 30px; border-radius: 24px;
            border: 1px solid rgba(199, 161, 91, .22);
            background:
                radial-gradient(600px 260px at 100% 0%, rgba(199, 161, 91, .16), transparent 60%),
                radial-gradient(500px 260px at 0% 100%, rgba(15, 122, 99, .22), transparent 62%),
                linear-gradient(150deg, #072B23, #041E19);
            box-shadow: 0 32px 64px -42px rgba(4, 30, 25, .8);
        }
        .authority-banner h1 { color: #fff; font-size: clamp(27px, 3.4vw, 38px); }
        .authority-banner p { color: rgba(255, 255, 255, .58); max-width: 72ch; }
        .authority-banner .eyebrow { color: #E8C98F; }
        .authority-banner .eyebrow::before { background: #E8C98F; }
        .authority-banner .badge { background: rgba(199, 161, 91, .15); color: #F0CF94; }
        .authority-banner .badge::before { background: #F0CF94; }

        /* ---------- Device record ---------- */

        .record-banner {
            position: relative; overflow: hidden;
            padding: 28px 30px; border-radius: 24px;
            border: 1px solid rgba(127, 231, 196, .18);
            background:
                radial-gradient(600px 280px at 100% 0%, rgba(127, 231, 196, .20), transparent 62%),
                linear-gradient(150deg, #072B23, #041E19);
            box-shadow: 0 32px 64px -42px rgba(4, 30, 25, .8);
            margin-bottom: 18px;
        }
        .record-banner::after {
            content: "MOUTHOQ / RECORD";
            position: absolute; inset-inline-end: 26px; bottom: 14px;
            font-family: ui-monospace, "SF Mono", Menlo, Consolas, monospace;
            font-size: 9px; color: rgba(255, 255, 255, .22); letter-spacing: 1.8px;
        }
        .record-banner h1 { color: #fff; font-size: clamp(28px, 3.6vw, 40px); }
        .record-banner .eyebrow { color: var(--glow); }
        .record-banner .eyebrow::before { background: var(--glow); }
        .record-banner .badge { background: rgba(168, 245, 216, .12); }
        .record-banner .device-meta .mono { color: rgba(255, 255, 255, .62); font-size: 13px; }
        .record-banner .badge.plain { color: rgba(255, 255, 255, .6); background: rgba(255, 255, 255, .06); }
        .record-banner .badge.plain::before { background: rgba(255, 255, 255, .5); }

        .timeline li { border-inline-start-color: #DDD9CB; }
        .timeline li.current::before { box-shadow: 0 0 0 3px var(--mint), 0 0 16px rgba(15, 122, 99, .35); }

        /* ---------- Auth: dark room, paper form ---------- */

        .auth-stage {
            background: transparent; border-color: rgba(127, 231, 196, .16);
            border-radius: 26px; box-shadow: 0 50px 100px -50px rgba(4, 30, 25, .65);
            margin: 44px auto;
        }
        .auth-aside {
            background:
                radial-gradient(700px 380px at 100% 0%, rgba(127, 231, 196, .20), transparent 62%),
                radial-gradient(500px 300px at 0% 100%, rgba(15, 122, 99, .35), transparent 65%),
                linear-gradient(155deg, #072B23, #041E19);
            padding: 46px;
        }
        .auth-aside::after {
            background-size: 56px 56px;
            background-image:
                linear-gradient(rgba(168, 245, 216, .045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(168, 245, 216, .045) 1px, transparent 1px);
        }
        .auth-aside .aside-title { font-size: clamp(27px, 3vw, 36px); }
        .auth-aside li { color: rgba(255, 255, 255, .72); }
        .auth-form {
            background: linear-gradient(180deg, #FFFEFA, #FBF8F0);
            padding: 46px;
        }
        .auth-form h1 { font-size: 29px; }
        .auth-form form { gap: 16px; margin-top: 26px; }
        .auth-form .btn { border-radius: 12px; }

        /* ---------- Register ---------- */

        .register-wrap { margin: 44px auto; }
        .register-head h1 { font-size: clamp(30px, 3.8vw, 46px); line-height: 1.2; }
        .register-form { padding: 30px; }
        .register-grid { gap: 24px; }
        .side-card { border-radius: 16px; }
        .form-section h3 { font-size: 15.5px; }
        .choice-body { border-radius: 15px; background: #FFFDF9; }
        .choice input:checked + .choice-body {
            background: linear-gradient(160deg, var(--mint), #F5FCF8);
            border-color: var(--primary);
        }
        .upload {
            border-radius: 16px; border-color: var(--line-strong);
            background:
                radial-gradient(340px 160px at 50% 0%, rgba(227, 246, 237, .7), transparent 70%),
                #FCFBF6;
        }

        /* ---------- Errors ---------- */

        .error-shell {
            border-radius: 26px; background: linear-gradient(180deg, var(--paper), #FAF7EF);
            box-shadow: var(--shadow);
        }
        .error-code {
            background: var(--deep); color: var(--glow);
            border-radius: 999px; letter-spacing: 2px;
            box-shadow: 0 12px 24px -14px rgba(4, 30, 25, .8);
        }

        /* ---------- Footer ---------- */

        footer.site-footer {
            position: relative; overflow: hidden;
            background:
                radial-gradient(900px 360px at 85% 0%, rgba(127, 231, 196, .09), transparent 62%),
                linear-gradient(180deg, #041E19, #031713);
            padding: 64px 0 30px;
        }
        footer.site-footer::before {
            content: ""; position: absolute; inset: 0 0 auto; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(168, 245, 216, .35), transparent);
        }
        .footer-grid { gap: 40px; }
        .footer-grid h4 { color: rgba(255, 255, 255, .48); font-size: 10px; letter-spacing: 1.4px; }
        .footer-grid a { color: rgba(255, 255, 255, .66); }
        .footer-bottom { border-top-color: rgba(255, 255, 255, .08); }

        /* ---------- Responsive layer ---------- */

        @media (max-width: 1040px) {
            .hero-grid { grid-template-columns: 1fr; gap: 44px; }
            .hero-grid > * { min-width: 0; }
            .hero-visual { width: 100%; max-width: 100%; min-width: 0; }
            .record-card { width: 100%; min-width: 0; max-width: 100%; }
            .record-top, .record-device { flex-wrap: wrap; }
            .process { grid-template-columns: 1fr; }
            .process-index { margin-bottom: 20px; }
            .account-banner .page-head { flex-direction: column; align-items: flex-start; }
        }

        @media (max-width: 720px) {
            .hero { padding-top: 52px; }
            .hero h1 { font-size: clamp(32px, 9vw, 42px); }
            .hero-grid { gap: 34px; padding-bottom: 44px; }
            .hero-visual { padding: 8px 2px 20px; }
            .hero-visual::before { inset: 20px 2px 4px 16px; }
            .record-card { padding: 20px; border-radius: 22px; transform: rotate(-1deg); }
            .section { padding-top: 60px; }
            .section.alt { margin-top: 60px; padding: 56px 0 64px; }
            .section-head { margin-top: 34px; }
            .check-card { padding: 20px; }
            .cta-panel { padding: 28px; margin-top: 60px; }
            .account-banner { padding: 22px; border-radius: 20px; }
            .account-banner::after { display: none; }
            .authority-banner, .record-banner { padding: 22px; border-radius: 20px; }
            .auth-aside, .auth-form { padding: 24px; }
            .auth-form { order: -1; }
            nav.site-nav { background: transparent; border: 0; padding: 0; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
        }

        @media (prefers-reduced-motion: reduce) {
            .record-card { transform: none; }
            .hero-visual::before { transform: none; }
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
