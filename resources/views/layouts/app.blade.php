<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Jadwal Kereta Api') | Haris Railways</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --navy:#20283e; --blue:#3154b7; --violet:#7969df; --sky:#e8f7ff; --soft:#f4f6fb; --ink:#20283e; }
        * { box-sizing:border-box; }
        body { background:var(--soft); color:var(--ink); font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif; }
        a { text-decoration:none; }
        .brand-mark { color:var(--blue); font-size:1.25rem; font-weight:850; letter-spacing:.08em; }
        .brand-icon { display:inline-grid; place-items:center; width:34px; height:34px; border-radius:11px; color:#fff; background:linear-gradient(135deg,var(--blue),var(--violet)); font-size:18px; object-fit:cover; }
        .site-nav { position:relative; z-index:2; background:linear-gradient(110deg,#e4f6ff 0%,#eef0ff 100%); }
        .site-nav::after { content:""; display:block; height:15px; background:linear-gradient(100deg,#8dddf2,#9788ee); clip-path:ellipse(60% 42% at 50% 0%); opacity:.9; }
        .site-nav-inner { min-height:66px; }
        .site-link { color:#48536c; font-size:.9rem; font-weight:600; }
        .site-link:hover { color:var(--blue); }
        .site-link.active { color:var(--blue); }
        .top-menu { gap:clamp(.65rem,2vw,1.6rem); }
        .btn-primary { background:var(--blue); border-color:var(--blue); }
        .btn-primary:hover { background:#253f93; border-color:#253f93; }
        .home-intro { padding:42px 0 34px; background:radial-gradient(ellipse at 50% 0%,#e9e4ff 0%,transparent 54%); }
        .intro-avatar { width:142px; height:142px; object-fit:cover; border-radius:50%; border:7px solid #fff; box-shadow:0 12px 30px #27376020; }
        .intro-copy h1 { color:#252b3c; font-size:clamp(2rem,4vw,2.75rem); font-weight:800; letter-spacing:-.04em; }
        .intro-copy .eyebrow { color:var(--violet); font-size:.85rem; font-weight:700; letter-spacing:.04em; }
        .search-panel { max-width:780px; margin:0 auto; padding:14px; background:#fff; border:1px solid #edf0f7; border-radius:16px; box-shadow:0 12px 35px #29365d0e; }
        .section-heading { display:flex; justify-content:space-between; align-items:end; gap:1rem; margin-bottom:14px; }
        .section-heading h2 { font-weight:800; letter-spacing:-.025em; }
        .table-wrap,.card { border:0; border-radius:15px; box-shadow:0 9px 26px #23385c0d; }
        .table thead th { background:#f3f5fa; color:#64708a; font-size:.73rem; letter-spacing:.04em; text-transform:uppercase; padding:1rem .8rem; white-space:nowrap; }
        .table td { padding:.9rem .8rem; vertical-align:middle; }
        .train-thumb { width:64px; height:44px; object-fit:cover; border-radius:8px; background:#eaf0f8; }
        .project-card-link { display:block; height:100%; color:inherit; text-decoration:none; }
        .project-card-link:hover { color:inherit; }
        .project-card { transition:transform .18s ease,box-shadow .18s ease; }
        .project-card-link:hover .project-card,.project-card-link:focus-visible .project-card { transform:translateY(-3px); box-shadow:0 14px 34px #23385c1c; }
        .login-stage { min-height:calc(100vh - 90px); display:grid; place-items:center; padding:48px 16px; background:linear-gradient(100deg,#1826409e,#343c6399),url('/uploads/gambar-kereta/lodaya.jpg') center 54%/cover no-repeat; }
        .login-panel { width:min(100%,440px); padding:36px; border:1px solid #ffffffaa; border-radius:20px; background:#ffffffec; box-shadow:0 25px 70px #101a3480; backdrop-filter:blur(10px); }
        .admin-shell { min-height:100vh; background:#f1f3f8; }
        .admin-navbar { min-height:75px; display:flex; align-items:center; justify-content:space-between; gap:16px; padding:10px 22px; color:#fff; background:#111827; }
        .admin-brand { color:#fff; font-size:1.15rem; font-weight:850; letter-spacing:.07em; }
        .admin-brand:hover { color:#fff; }
        .admin-brand span { color:#9ca3af; font-weight:400; letter-spacing:0; }
        .admin-user { display:flex; align-items:center; gap:20px; }
        .admin-avatar { width:38px; height:38px; border-radius:50%; object-fit:cover; border:2px solid #ffffff70; }
        .admin-frame { display:flex; min-height:calc(100vh - 75px); background:#f1f3f8; }
        .admin-sidebar { width:315px; flex:0 0 315px; padding:28px 18px; display:flex; flex-direction:column; color:#273247; background:#fff; border-right:1px solid #e2e5eb; }
        .admin-sidebar .brand-row { display:none!important; }
        .sidebar-caption { margin:10px 12px 14px; color:#8b93a2; font-size:.72rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; }
        .sidebar-link { display:flex; align-items:center; gap:14px; padding:13px 14px; margin:2px 0; border-radius:12px; color:#344054; font-size:1rem; }
        .sidebar-link:hover { color:#c8102e; background:#fff6f7; }
        .sidebar-link.active { color:#c8102e; background:#fff0f2; font-weight:700; }
        .sidebar-bottom { display:none; }
        .admin-content { min-width:0; flex:1; display:flex; flex-direction:column; }
        .admin-topbar { display:none; }
        .admin-page { width:100%; max-width:1800px; margin:0 auto; padding:36px; }
        .admin-footer { margin-top:auto; padding:16px 30px; color:#8a91a2; font-size:.75rem; }
        .admin-page .card { border-radius:10px; box-shadow:0 4px 18px #1d2b4a0a; }
        .admin-page .table thead th { background:#fafbfe; font-size:.68rem; }
        .admin-page .table td { font-size:.88rem; }
        .admin-page .btn { border-radius:6px; }
        .admin-dashboard-hero { position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between; gap:24px; min-height:264px; padding:42px 48px; color:#fff; border-radius:26px; background:linear-gradient(115deg,#172235 0%,#252b3b 58%,#6d1c31 100%); box-shadow:0 18px 40px #18223620; }
        .admin-dashboard-hero::after { content:""; position:absolute; width:360px; height:360px; right:12%; top:-190px; border:1px solid #ffffff12; border-radius:50%; box-shadow:0 0 0 55px #ffffff05,0 0 0 110px #ffffff04; }
        .admin-dashboard-copy,.admin-dashboard-actions { position:relative; z-index:1; }
        .admin-dashboard-eyebrow { color:#ffb2bd; font-size:.76rem; font-weight:800; letter-spacing:.15em; }
        .admin-dashboard-hero h1 { margin:14px 0 8px; font-size:clamp(2.4rem,4vw,3.6rem); font-weight:800; letter-spacing:-.04em; }
        .admin-dashboard-hero p { margin:0; color:#e1e5ed; font-size:1.05rem; }
        .admin-dashboard-actions { text-align:right; min-width:220px; }
        .admin-stat-card { height:100%; padding:24px; border-radius:22px!important; background:#fff; }
        .admin-stat-icon { display:grid; place-items:center; width:58px; height:58px; margin-bottom:18px; border-radius:18px; font-size:1.35rem; }
        .admin-stat-label { color:#697386; font-size:.88rem; font-weight:600; }
        .admin-stat-value { margin:4px 0; color:#111827; font-size:2.25rem; font-weight:800; line-height:1.1; }
        @media (max-width:767.98px) {
            .site-nav-inner { min-height:58px; flex-wrap:wrap; padding-top:8px; }
            .top-menu { width:100%; margin-left:0!important; justify-content:space-between; gap:.5rem; padding:8px 0 10px; }
            .site-link { font-size:.76rem; }
            .home-intro { padding:30px 0 24px; }
            .intro-avatar { width:110px; height:110px; }
            .section-heading { align-items:start; flex-direction:column; }
            .login-panel { padding:28px 22px; }
            .admin-navbar { min-height:64px; padding:10px 14px; }
            .admin-frame { display:block; }
            .admin-sidebar { width:100%; padding:10px; }
            .sidebar-caption,.sidebar-bottom { display:none; }
            .sidebar-nav { display:flex; gap:4px; overflow-x:auto; }
            .sidebar-link { flex:0 0 auto; padding:9px 10px; }
            .admin-topbar { display:none; }
            .admin-page { padding:20px 14px; }
            .admin-footer { padding:14px; }
            .admin-dashboard-hero { align-items:flex-start; flex-direction:column; padding:28px 24px; }
            .admin-dashboard-actions { min-width:0; text-align:left; }
        }
        @media print { .no-print,.admin-sidebar,.admin-topbar,.admin-footer { display:none!important; } body { background:#fff; } }
    </style>
</head>
<body>
@if(request()->routeIs('admin.*'))
<div class="admin-shell">
<header class="admin-navbar no-print">
    <a class="admin-brand" href="{{ route('admin.dashboard') }}">HARIS RAILWAYS <span>/ ADMIN</span></a>
    <div class="admin-user"><span>Administrator</span><img class="admin-avatar" src="{{ asset('uploads/gambar-kereta/foto-contact.png') }}" alt="Foto admin"><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-light btn-sm">Keluar</button></form></div>
</header>
<div class="admin-frame">
    <aside class="admin-sidebar no-print">
        <div class="sidebar-caption">Menu utama</div>
        <nav class="sidebar-nav flex-column">
            <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span>▦</span> Dashboard</a>
            <a class="sidebar-link {{ request()->routeIs('admin.jadwal.index') ? 'active' : '' }}" href="{{ route('admin.jadwal.index') }}"><span>▤</span> Data jadwal</a>
            <a class="sidebar-link" href="{{ route('admin.jadwal.pdf') }}"><span>▧</span> Cetak laporan PDF</a>
            <a class="sidebar-link" href="{{ route('beranda') }}"><span>↗</span> Lihat website</a>
        </nav>
    </aside>
    <div class="admin-content">
        @if (session('success')) <div class="alert alert-success m-3 mb-0 no-print">{{ session('success') }}</div> @endif
        <main class="admin-page">@yield('content')</main>
        <footer class="admin-footer no-print">Haris Railways · Sistem Informasi Jadwal Kereta</footer>
    </div>
</div>
</div>
@else
<nav class="site-nav no-print">
    <div class="container site-nav-inner d-flex align-items-center">
        <a class="d-flex align-items-center gap-2" href="{{ route('beranda') }}"><img class="brand-icon" src="{{ asset('uploads/gambar-kereta/foto-contact.png') }}" alt=""><span><span class="brand-mark">HARIS RAILWAYS</span><span class="d-block small text-secondary" style="font-size:.68rem">Jadwal Kereta Api</span></span></a>
        <div class="top-menu ms-auto d-flex align-items-center">
            <a class="site-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Dashboard</a>
            <a class="site-link {{ request()->routeIs('projects') ? 'active' : '' }}" href="{{ route('projects') }}">Projects</a>
            <a class="site-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
            <a class="site-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
            <a class="site-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Admin</a>
            @auth<form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-secondary btn-sm">Keluar</button></form>@endauth
        </div>
    </div>
</nav>
@if(session('success'))<div class="container mt-3"><div class="alert alert-success alert-dismissible fade show no-print">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div></div>@endif
@if(request()->routeIs('login'))
    <main class="login-stage">@yield('content')</main>
@else
    <main class="container py-3 py-lg-4">@yield('content')</main>
    <footer class="container py-4 text-center small text-secondary no-print">© {{ date('Y') }} Haris Railways · Sistem Informasi Jadwal Kereta</footer>
@endif
@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
