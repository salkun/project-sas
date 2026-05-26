<?php
// includes/layout.php
// Usage: include with $pageTitle and $activePage set
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'InvenTrack') ?> — InvenTrack</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --ink: #0a0a0f; --ink-soft: #1e1e2e;
    --accent: #e8500a; --accent2: #2563eb; --gold: #f0a500;
    --surface: #f5f4f0; --surface-alt: #ece9e1;
    --white: #ffffff; --muted: #6b6b7b;
    --success: #10b981; --danger: #ef4444; --warning: #f59e0b;
    --sidebar-w: 256px;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }
  body { font-family: 'DM Sans', sans-serif; background: var(--surface); color: var(--ink); display: flex; min-height: 100vh; }

  /* SIDEBAR */
  .sidebar {
    width: var(--sidebar-w); background: var(--ink-soft);
    display: flex; flex-direction: column; position: fixed;
    top: 0; left: 0; bottom: 0; z-index: 50; overflow-y: auto;
  }
  .sidebar-brand {
    padding: 1.8rem 1.5rem 1.5rem;
    border-bottom: 1px solid rgba(255,255,255,.07);
  }
  .brand-name {
    font-family: 'Syne', sans-serif; font-weight: 800;
    font-size: 1.4rem; color: #fff; text-decoration: none;
    display: block;
  }
  .brand-name span { color: var(--accent); }
  .brand-sub { color: rgba(255,255,255,.35); font-size: .72rem; margin-top: .2rem; }
  .sidebar-nav { flex: 1; padding: 1rem 0; }
  .nav-section { margin-bottom: 1.5rem; }
  .nav-section-label {
    padding: .4rem 1.5rem; font-size: .67rem; font-weight: 600;
    letter-spacing: .1em; text-transform: uppercase;
    color: rgba(255,255,255,.25); display: block;
  }
  .nav-item {
    display: flex; align-items: center; gap: .75rem;
    padding: .65rem 1.5rem; color: rgba(255,255,255,.6);
    text-decoration: none; font-size: .88rem; font-weight: 500;
    transition: background .15s, color .15s;
    border-left: 3px solid transparent;
    position: relative;
  }
  .nav-item:hover { background: rgba(255,255,255,.05); color: #fff; }
  .nav-item.active {
    background: rgba(232,80,10,.15); color: var(--accent);
    border-left-color: var(--accent);
  }
  .nav-icon { font-size: 1.05rem; width: 20px; text-align: center; }
  .sidebar-footer {
    padding: 1rem 1.5rem; border-top: 1px solid rgba(255,255,255,.07);
  }
  .user-info { display: flex; align-items: center; gap: .75rem; margin-bottom: .75rem; }
  .user-avatar {
    width: 36px; height: 36px; border-radius: 50%;
    background: var(--accent); display: flex; align-items: center; justify-content: center;
    color: #fff; font-family: 'Syne', sans-serif; font-weight: 800; font-size: .85rem;
  }
  .user-name { color: #fff; font-size: .88rem; font-weight: 500; }
  .user-role {
    font-size: .7rem; padding: .15rem .5rem; border-radius: 1rem;
    font-weight: 600; text-transform: uppercase;
  }
  .role-admin { background: rgba(232,80,10,.2); color: var(--accent); }
  .role-staff { background: rgba(37,99,235,.2); color: #60a5fa; }
  .btn-logout {
    display: flex; align-items: center; gap: .5rem;
    width: 100%; padding: .6rem 1rem; border: none;
    background: rgba(239,68,68,.1); color: #f87171;
    border-radius: .5rem; cursor: pointer; font-size: .85rem;
    font-family: 'DM Sans', sans-serif; transition: background .2s;
    text-decoration: none;
  }
  .btn-logout:hover { background: rgba(239,68,68,.2); }

  /* MAIN */
  .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }
  .topbar {
    background: var(--white); border-bottom: 1px solid var(--surface-alt);
    padding: 1rem 2rem; display: flex; align-items: center; justify-content: space-between;
    position: sticky; top: 0; z-index: 10;
  }
  .page-title { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.3rem; }
  .topbar-right { display: flex; align-items: center; gap: 1rem; }
  .content { padding: 2rem; flex: 1; }

  /* CARDS */
  .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem; }
  .stat-card {
    background: var(--white); border-radius: .9rem; padding: 1.4rem;
    border: 1.5px solid var(--surface-alt);
    display: flex; flex-direction: column; gap: .5rem;
    transition: border-color .2s, box-shadow .2s;
  }
  .stat-card:hover { border-color: var(--accent); box-shadow: 0 4px 20px rgba(232,80,10,.08); }
  .stat-icon {
    width: 44px; height: 44px; border-radius: .6rem;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
  }
  .stat-value { font-family: 'Syne', sans-serif; font-size: 1.8rem; font-weight: 800; }
  .stat-label { font-size: .8rem; color: var(--muted); }
  .stat-change { font-size: .78rem; }

  /* TABLE */
  .table-card { background: var(--white); border-radius: .9rem; border: 1.5px solid var(--surface-alt); overflow: hidden; }
  .table-card-header {
    padding: 1.2rem 1.5rem; display: flex; align-items: center; justify-content: space-between;
    border-bottom: 1.5px solid var(--surface-alt);
  }
  .table-card-title { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1rem; }
  table { width: 100%; border-collapse: collapse; }
  th {
    padding: .75rem 1rem; text-align: left; font-size: .75rem;
    font-weight: 600; text-transform: uppercase; letter-spacing: .06em;
    color: var(--muted); background: var(--surface);
    border-bottom: 1.5px solid var(--surface-alt);
  }
  td { padding: .85rem 1rem; border-bottom: 1px solid var(--surface-alt); font-size: .9rem; vertical-align: middle; }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: rgba(245,244,240,.6); }

  /* BADGES */
  .badge {
    display: inline-block; padding: .25rem .65rem; border-radius: 2rem;
    font-size: .72rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em;
  }
  .badge-success { background: rgba(16,185,129,.1); color: var(--success); }
  .badge-danger { background: rgba(239,68,68,.1); color: var(--danger); }
  .badge-warning { background: rgba(245,158,11,.1); color: var(--warning); }
  .badge-info { background: rgba(37,99,235,.1); color: var(--accent2); }
  .badge-in { background: rgba(16,185,129,.1); color: var(--success); }
  .badge-out { background: rgba(239,68,68,.1); color: var(--danger); }

  /* BUTTONS */
  .btn { display: inline-flex; align-items: center; gap: .4rem; padding: .55rem 1.1rem; border-radius: .5rem; font-size: .88rem; font-weight: 500; cursor: pointer; text-decoration: none; border: none; font-family: 'DM Sans', sans-serif; transition: all .15s; }
  .btn-sm { padding: .35rem .7rem; font-size: .8rem; }
  .btn-primary { background: var(--accent); color: #fff; box-shadow: 0 2px 8px rgba(232,80,10,.25); }
  .btn-primary:hover { background: #c8400a; transform: translateY(-1px); }
  .btn-secondary { background: var(--surface); color: var(--ink); border: 1.5px solid var(--surface-alt); }
  .btn-secondary:hover { border-color: #aaa; }
  .btn-danger { background: rgba(239,68,68,.1); color: var(--danger); border: 1.5px solid rgba(239,68,68,.2); }
  .btn-danger:hover { background: var(--danger); color: #fff; }
  .btn-success { background: rgba(16,185,129,.1); color: var(--success); border: 1.5px solid rgba(16,185,129,.2); }
  .btn-success:hover { background: var(--success); color: #fff; }

  /* FORM */
  .form-card { background: var(--white); border-radius: .9rem; padding: 2rem; border: 1.5px solid var(--surface-alt); }
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; }
  .form-group { margin-bottom: 1.2rem; }
  .form-group.full { grid-column: 1 / -1; }
  .form-label { display: block; font-size: .85rem; font-weight: 500; margin-bottom: .4rem; }
  .form-control {
    width: 100%; padding: .75rem 1rem;
    border: 1.5px solid #ddd; border-radius: .5rem;
    font-family: 'DM Sans', sans-serif; font-size: .95rem;
    background: #fff; transition: border-color .2s, box-shadow .2s; outline: none;
  }
  select.form-control { cursor: pointer; }
  .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(232,80,10,.1); }
  textarea.form-control { resize: vertical; min-height: 100px; }

  /* ALERTS */
  .alert { padding: .9rem 1.2rem; border-radius: .6rem; margin-bottom: 1.2rem; font-size: .9rem; display: flex; align-items: center; gap: .6rem; }
  .alert-success { background: rgba(16,185,129,.08); border: 1.5px solid rgba(16,185,129,.2); color: #065f46; }
  .alert-danger { background: rgba(239,68,68,.08); border: 1.5px solid rgba(239,68,68,.2); color: #991b1b; }

  /* PAGINATION */
  .pagination { display: flex; gap: .4rem; align-items: center; margin-top: 1rem; justify-content: flex-end; }
  .page-link { padding: .4rem .8rem; border-radius: .4rem; font-size: .85rem; text-decoration: none; color: var(--ink); border: 1.5px solid var(--surface-alt); transition: all .15s; }
  .page-link:hover, .page-link.active { background: var(--accent); color: #fff; border-color: var(--accent); }

  /* SEARCH */
  .search-bar { display: flex; gap: .75rem; margin-bottom: 1.2rem; }
  .search-input { flex: 1; padding: .65rem 1rem; border: 1.5px solid #ddd; border-radius: .5rem; font-family: 'DM Sans', sans-serif; font-size: .9rem; outline: none; }
  .search-input:focus { border-color: var(--accent); }

  /* MODAL OVERLAY */
  .modal-overlay {
    display: none; position: fixed; inset: 0; z-index: 200;
    background: rgba(10,10,15,.6); backdrop-filter: blur(4px);
    align-items: center; justify-content: center;
  }
  .modal-overlay.open { display: flex; }
  .modal {
    background: var(--white); border-radius: 1rem; padding: 2rem;
    max-width: 480px; width: 90%; box-shadow: 0 24px 64px rgba(0,0,0,.25);
    animation: slideUp .25s ease;
  }
  @keyframes slideUp { from{transform:translateY(20px);opacity:0} to{transform:translateY(0);opacity:1} }
  .modal-title { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.15rem; margin-bottom: .5rem; }
  .modal-body { color: var(--muted); font-size: .9rem; margin-bottom: 1.5rem; }
  .modal-footer { display: flex; gap: .75rem; justify-content: flex-end; }

  /* EMPTY STATE */
  .empty-state { text-align: center; padding: 4rem 2rem; color: var(--muted); }
  .empty-icon { font-size: 3rem; margin-bottom: 1rem; opacity: .4; }
  .empty-title { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.1rem; color: var(--ink); margin-bottom: .5rem; }

  @media (max-width: 900px) {
    .sidebar { transform: translateX(-100%); }
    .main { margin-left: 0; }
    .stat-grid { grid-template-columns: 1fr 1fr; }
    .form-grid { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-brand">
    <a href="dashboard.php" class="brand-name">Inven<span>Track</span></a>
    <div class="brand-sub">Sistem Manajemen Barang</div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">
      <span class="nav-section-label">Utama</span>
      <a href="dashboard.php" class="nav-item <?= ($activePage??'')==='dashboard'?'active':'' ?>">
        <span class="nav-icon">📊</span> Dashboard
      </a>
    </div>
    <div class="nav-section">
      <span class="nav-section-label">Inventaris</span>
      <a href="items.php" class="nav-item <?= ($activePage??'')==='items'?'active':'' ?>">
        <span class="nav-icon">📦</span> Barang
      </a>
      <a href="categories.php" class="nav-item <?= ($activePage??'')==='categories'?'active':'' ?>">
        <span class="nav-icon">🏷️</span> Kategori
      </a>
      <a href="transactions.php" class="nav-item <?= ($activePage??'')==='transactions'?'active':'' ?>">
        <span class="nav-icon">🔄</span> Transaksi
      </a>
    </div>
    <?php if (isAdmin()): ?>
    <div class="nav-section">
      <span class="nav-section-label">Administrasi</span>
      <a href="users.php" class="nav-item <?= ($activePage??'')==='users'?'active':'' ?>">
        <span class="nav-icon">👥</span> Pengguna
      </a>
    </div>
    <?php endif; ?>
  </nav>
  <div class="sidebar-footer">
    <div class="user-info">
      <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name']??'U', 0, 1)) ?></div>
      <div>
        <div class="user-name"><?= htmlspecialchars($_SESSION['user_name']??'') ?></div>
        <span class="user-role <?= 'role-'.($_SESSION['role']??'staff') ?>"><?= $_SESSION['role']??'' ?></span>
      </div>
    </div>
    <a href="../logout.php" class="btn-logout">🚪 Keluar</a>
  </div>
</aside>

<main class="main">
  <div class="topbar">
    <h1 class="page-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h1>
    <div class="topbar-right">
      <span style="font-size:.85rem;color:var(--muted)"><?= date('d M Y') ?></span>
    </div>
  </div>
  <div class="content">
