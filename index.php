<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>InvenTrack — Sistem Manajemen Barang</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --ink: #0a0a0f;
    --ink-soft: #1e1e2e;
    --surface: #f5f4f0;
    --surface-alt: #ece9e1;
    --accent: #e8500a;
    --accent2: #2563eb;
    --gold: #f0a500;
    --white: #ffffff;
    --text-muted: #6b6b7b;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }
  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--surface);
    color: var(--ink);
    overflow-x: hidden;
  }

  /* NAV */
  nav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    display: flex; align-items: center; justify-content: space-between;
    padding: 1.2rem 3rem;
    background: rgba(245,244,240,0.85);
    backdrop-filter: blur(16px);
    border-bottom: 1px solid rgba(0,0,0,0.08);
  }
  .nav-logo {
    font-family: 'Syne', sans-serif;
    font-weight: 800; font-size: 1.5rem;
    color: var(--ink); text-decoration: none;
    display: flex; align-items: center; gap: .5rem;
  }
  .nav-logo span { color: var(--accent); }
  .nav-links { display: flex; gap: 2rem; align-items: center; }
  .nav-links a {
    font-size: .9rem; font-weight: 500; color: var(--ink);
    text-decoration: none; opacity: .7; transition: opacity .2s;
  }
  .nav-links a:hover { opacity: 1; }
  .btn-nav {
    background: var(--ink); color: var(--white) !important; opacity: 1 !important;
    padding: .55rem 1.4rem; border-radius: 2rem;
    transition: background .2s, transform .15s !important;
  }
  .btn-nav:hover { background: var(--accent) !important; transform: translateY(-1px); }

  /* HERO */
  .hero {
    min-height: 100vh;
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 4rem; align-items: center;
    padding: 8rem 3rem 4rem;
    position: relative; overflow: hidden;
  }
  .hero::before {
    content: '';
    position: absolute; top: -20%; right: -10%;
    width: 70vw; height: 70vw; max-width: 700px; max-height: 700px;
    background: radial-gradient(ellipse, rgba(232,80,10,.12) 0%, transparent 70%);
    border-radius: 50%; pointer-events: none;
  }
  .hero-badge {
    display: inline-flex; align-items: center; gap: .5rem;
    background: rgba(232,80,10,.1); color: var(--accent);
    padding: .35rem 1rem; border-radius: 2rem;
    font-size: .8rem; font-weight: 600; letter-spacing: .05em;
    text-transform: uppercase; margin-bottom: 1.5rem;
    border: 1px solid rgba(232,80,10,.2);
  }
  .hero h1 {
    font-family: 'Syne', sans-serif;
    font-size: clamp(2.8rem, 5vw, 5rem);
    font-weight: 800; line-height: 1.05;
    letter-spacing: -.03em; margin-bottom: 1.5rem;
  }
  .hero h1 em { color: var(--accent); font-style: normal; }
  .hero p {
    font-size: 1.1rem; color: var(--text-muted);
    line-height: 1.7; max-width: 480px; margin-bottom: 2.5rem;
  }
  .hero-cta { display: flex; gap: 1rem; flex-wrap: wrap; }
  .btn-primary {
    display: inline-flex; align-items: center; gap: .5rem;
    background: var(--accent); color: var(--white);
    padding: .85rem 2rem; border-radius: .5rem;
    font-family: 'Syne', sans-serif; font-weight: 700;
    font-size: 1rem; text-decoration: none;
    transition: transform .2s, box-shadow .2s;
    box-shadow: 0 4px 20px rgba(232,80,10,.3);
  }
  .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(232,80,10,.4); }
  .btn-secondary {
    display: inline-flex; align-items: center; gap: .5rem;
    background: transparent; color: var(--ink);
    padding: .85rem 2rem; border-radius: .5rem;
    font-family: 'Syne', sans-serif; font-weight: 600;
    font-size: 1rem; text-decoration: none;
    border: 2px solid rgba(0,0,0,.15);
    transition: border-color .2s, background .2s;
  }
  .btn-secondary:hover { border-color: var(--ink); background: var(--ink); color: var(--white); }

  /* HERO VISUAL */
  .hero-visual {
    position: relative; display: flex; justify-content: center;
    animation: float 6s ease-in-out infinite;
  }
  @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-16px)} }
  .dashboard-preview {
    background: var(--ink-soft);
    border-radius: 1.2rem; padding: 1.5rem;
    width: 100%; max-width: 460px;
    box-shadow: 0 40px 80px rgba(0,0,0,.35);
    border: 1px solid rgba(255,255,255,.08);
  }
  .preview-header {
    display: flex; align-items: center; gap: .5rem;
    margin-bottom: 1.2rem; padding-bottom: 1rem;
    border-bottom: 1px solid rgba(255,255,255,.08);
  }
  .preview-dot { width: 10px; height: 10px; border-radius: 50%; }
  .preview-title { color: rgba(255,255,255,.6); font-size: .8rem; margin-left: auto; }
  .preview-stats {
    display: grid; grid-template-columns: 1fr 1fr; gap: .8rem; margin-bottom: 1rem;
  }
  .stat-card {
    background: rgba(255,255,255,.05);
    border-radius: .7rem; padding: .9rem;
    border: 1px solid rgba(255,255,255,.07);
  }
  .stat-num { font-family: 'Syne', sans-serif; font-size: 1.6rem; font-weight: 800; color: #fff; }
  .stat-label { font-size: .72rem; color: rgba(255,255,255,.45); margin-top: .15rem; }
  .stat-card.accent .stat-num { color: var(--accent); }
  .stat-card.gold .stat-num { color: var(--gold); }
  .preview-list { display: flex; flex-direction: column; gap: .5rem; }
  .preview-row {
    display: flex; align-items: center; gap: .8rem;
    background: rgba(255,255,255,.04); border-radius: .5rem; padding: .6rem .8rem;
  }
  .preview-icon {
    width: 28px; height: 28px; border-radius: .35rem;
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem;
  }
  .preview-row-info { flex: 1; }
  .preview-row-name { color: #fff; font-size: .8rem; font-weight: 500; }
  .preview-row-sub { color: rgba(255,255,255,.35); font-size: .7rem; }
  .preview-badge {
    font-size: .65rem; padding: .2rem .55rem; border-radius: 1rem; font-weight: 600;
  }
  .badge-green { background: rgba(16,185,129,.15); color: #10b981; }
  .badge-yellow { background: rgba(240,165,0,.15); color: var(--gold); }

  /* STATS STRIP */
  .stats-strip {
    background: var(--ink); color: var(--white);
    padding: 3rem; display: flex; gap: 0; overflow: hidden;
  }
  .strip-item {
    flex: 1; text-align: center; padding: 1rem 2rem;
    border-right: 1px solid rgba(255,255,255,.1);
  }
  .strip-item:last-child { border-right: none; }
  .strip-num {
    font-family: 'Syne', sans-serif; font-size: 2.5rem; font-weight: 800;
    color: var(--accent);
  }
  .strip-label { font-size: .85rem; color: rgba(255,255,255,.5); margin-top: .25rem; }

  /* FEATURES */
  .features {
    padding: 6rem 3rem; background: var(--white);
  }
  .section-label {
    font-size: .8rem; font-weight: 600; letter-spacing: .1em;
    text-transform: uppercase; color: var(--accent);
    margin-bottom: .75rem; display: block;
  }
  .section-title {
    font-family: 'Syne', sans-serif; font-size: clamp(2rem, 3.5vw, 3rem);
    font-weight: 800; letter-spacing: -.02em; margin-bottom: 1rem;
  }
  .section-subtitle { color: var(--text-muted); font-size: 1.05rem; max-width: 520px; line-height: 1.7; }
  .features-grid {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem; margin-top: 3.5rem;
  }
  .feat-card {
    padding: 2rem; border-radius: 1rem;
    border: 1.5px solid var(--surface-alt);
    transition: border-color .2s, transform .2s, box-shadow .2s;
    cursor: default;
  }
  .feat-card:hover {
    border-color: var(--accent); transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(232,80,10,.1);
  }
  .feat-icon {
    width: 52px; height: 52px; border-radius: .75rem;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; margin-bottom: 1.2rem;
  }
  .feat-icon.orange { background: rgba(232,80,10,.1); }
  .feat-icon.blue { background: rgba(37,99,235,.1); }
  .feat-icon.gold { background: rgba(240,165,0,.1); }
  .feat-title {
    font-family: 'Syne', sans-serif; font-weight: 700;
    font-size: 1.1rem; margin-bottom: .6rem;
  }
  .feat-desc { color: var(--text-muted); font-size: .9rem; line-height: 1.65; }

  /* ROLES */
  .roles { padding: 6rem 3rem; background: var(--surface); }
  .roles-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 3rem; }
  .role-card {
    border-radius: 1.2rem; padding: 2.5rem; position: relative; overflow: hidden;
  }
  .role-card.admin { background: var(--ink); color: var(--white); }
  .role-card.staff { background: var(--white); border: 2px solid var(--surface-alt); }
  .role-badge {
    display: inline-block; padding: .3rem .9rem; border-radius: 2rem;
    font-size: .75rem; font-weight: 700; letter-spacing: .08em;
    text-transform: uppercase; margin-bottom: 1.5rem;
  }
  .admin .role-badge { background: var(--accent); color: #fff; }
  .staff .role-badge { background: rgba(37,99,235,.1); color: var(--accent2); }
  .role-name { font-family: 'Syne', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: .8rem; }
  .staff .role-name { color: var(--ink); }
  .role-perms { list-style: none; display: flex; flex-direction: column; gap: .6rem; margin-top: 1.2rem; }
  .role-perms li {
    display: flex; align-items: center; gap: .6rem;
    font-size: .9rem; opacity: .8;
  }
  .admin .role-perms li { color: rgba(255,255,255,.75); }
  .perm-icon { font-size: 1rem; }

  /* CTA SECTION */
  .cta-section {
    padding: 6rem 3rem; background: var(--ink);
    text-align: center; color: var(--white);
    position: relative; overflow: hidden;
  }
  .cta-section::before {
    content: 'INVENTRACK'; position: absolute;
    font-family: 'Syne', sans-serif; font-weight: 800;
    font-size: 15vw; opacity: .03; color: #fff;
    top: 50%; left: 50%; transform: translate(-50%, -50%);
    white-space: nowrap; pointer-events: none;
  }
  .cta-title {
    font-family: 'Syne', sans-serif; font-size: clamp(2rem, 4vw, 3.5rem);
    font-weight: 800; letter-spacing: -.02em; margin-bottom: 1rem; position: relative;
  }
  .cta-subtitle { color: rgba(255,255,255,.55); font-size: 1.05rem; margin-bottom: 2.5rem; position: relative; }
  .cta-buttons { display: flex; gap: 1rem; justify-content: center; position: relative; }

  /* FOOTER */
  footer {
    background: var(--ink-soft); color: rgba(255,255,255,.5);
    padding: 2rem 3rem; display: flex;
    align-items: center; justify-content: space-between;
    font-size: .85rem;
  }
  .footer-logo { font-family: 'Syne', sans-serif; font-weight: 800; color: #fff; }
  .footer-logo span { color: var(--accent); }

  /* ANIMATIONS */
  .fade-up {
    opacity: 0; transform: translateY(30px);
    animation: fadeUp .7s ease forwards;
  }
  @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
  .delay-1 { animation-delay: .1s; }
  .delay-2 { animation-delay: .2s; }
  .delay-3 { animation-delay: .3s; }
  .delay-4 { animation-delay: .4s; }

  @media (max-width: 900px) {
    .hero { grid-template-columns: 1fr; padding: 7rem 1.5rem 3rem; }
    .hero-visual { display: none; }
    .features-grid { grid-template-columns: 1fr; }
    .roles-grid { grid-template-columns: 1fr; }
    nav { padding: 1rem 1.5rem; }
    .stats-strip { flex-wrap: wrap; }
    .strip-item { border-right: none; border-bottom: 1px solid rgba(255,255,255,.1); min-width: 50%; }
  }
</style>
</head>
<body>

<nav>
  <a href="index.php" class="nav-logo">Inven<span>Track</span></a>
  <div class="nav-links">
    <a href="#features">Fitur</a>
    <a href="#roles">Role</a>
    <a href="login.php" class="btn-nav">Masuk →</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-badge fade-up">✦ Sistem Manajemen Inventaris</div>
    <h1 class="fade-up delay-1">Kelola <em>Barang</em> dengan Lebih Cerdas</h1>
    <p class="fade-up delay-2">Platform manajemen inventaris modern yang membantu bisnis Anda memantau stok, mengelola kategori, dan mencatat transaksi secara real-time dengan sistem peran yang aman.</p>
    <div class="hero-cta fade-up delay-3">
      <a href="login.php" class="btn-primary">Mulai Sekarang →</a>
      <a href="#features" class="btn-secondary">Lihat Fitur</a>
    </div>
  </div>

  <div class="hero-visual fade-up delay-4">
    <div class="dashboard-preview">
      <div class="preview-header">
        <div class="preview-dot" style="background:#ff5f57"></div>
        <div class="preview-dot" style="background:#febc2e"></div>
        <div class="preview-dot" style="background:#28c840"></div>
        <span class="preview-title">Dashboard InvenTrack</span>
      </div>
      <div class="preview-stats">
        <div class="stat-card accent">
          <div class="stat-num">248</div>
          <div class="stat-label">Total Barang</div>
        </div>
        <div class="stat-card">
          <div class="stat-num" style="color:#2563eb">12</div>
          <div class="stat-label">Kategori</div>
        </div>
        <div class="stat-card gold">
          <div class="stat-num">5</div>
          <div class="stat-label">Stok Menipis</div>
        </div>
        <div class="stat-card">
          <div class="stat-num" style="color:#10b981; font-size:1.1rem">Rp 48M</div>
          <div class="stat-label">Nilai Total</div>
        </div>
      </div>
      <div class="preview-list">
        <div class="preview-row">
          <div class="preview-icon" style="background:rgba(232,80,10,.2)">💻</div>
          <div class="preview-row-info">
            <div class="preview-row-name">Laptop Dell XPS</div>
            <div class="preview-row-sub">Stok: 15 unit</div>
          </div>
          <span class="preview-badge badge-green">Aktif</span>
        </div>
        <div class="preview-row">
          <div class="preview-icon" style="background:rgba(240,165,0,.2)">🖨️</div>
          <div class="preview-row-info">
            <div class="preview-row-name">Printer Canon</div>
            <div class="preview-row-sub">Stok: 3 unit</div>
          </div>
          <span class="preview-badge badge-yellow">Menipis</span>
        </div>
        <div class="preview-row">
          <div class="preview-icon" style="background:rgba(37,99,235,.2)">🪑</div>
          <div class="preview-row-info">
            <div class="preview-row-name">Kursi Ergonomis</div>
            <div class="preview-row-sub">Stok: 20 unit</div>
          </div>
          <span class="preview-badge badge-green">Aktif</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS STRIP -->
<div class="stats-strip">
  <div class="strip-item">
    <div class="strip-num">3</div>
    <div class="strip-label">Fitur Utama</div>
  </div>
  <div class="strip-item">
    <div class="strip-num">2</div>
    <div class="strip-label">Level Akses</div>
  </div>
  <div class="strip-item">
    <div class="strip-num">100%</div>
    <div class="strip-label">PHP Native</div>
  </div>
  <div class="strip-item">
    <div class="strip-num">∞</div>
    <div class="strip-label">Data Barang</div>
  </div>
</div>

<!-- FEATURES -->
<section class="features" id="features">
  <div>
    <span class="section-label">Fitur Unggulan</span>
    <h2 class="section-title">Semua yang Anda Butuhkan</h2>
    <p class="section-subtitle">Tiga fitur inti yang dirancang untuk memudahkan pengelolaan inventaris bisnis Anda dari A sampai Z.</p>
  </div>
  <div class="features-grid">
    <div class="feat-card">
      <div class="feat-icon orange">📦</div>
      <div class="feat-title">Manajemen Barang</div>
      <p class="feat-desc">Tambah, ubah, hapus, dan pantau semua data barang dengan informasi lengkap termasuk SKU, harga, stok, dan kategori.</p>
    </div>
    <div class="feat-card">
      <div class="feat-icon blue">🏷️</div>
      <div class="feat-title">Manajemen Kategori</div>
      <p class="feat-desc">Organisir barang Anda dengan kategori yang fleksibel. Buat, kelola, dan filter barang berdasarkan kategori dengan mudah.</p>
    </div>
    <div class="feat-card">
      <div class="feat-icon gold">🔄</div>
      <div class="feat-title">Transaksi Stok</div>
      <p class="feat-desc">Catat setiap perpindahan barang — masuk dan keluar — dengan riwayat lengkap yang dapat dilacak setiap saat.</p>
    </div>
  </div>
</section>

<!-- ROLES -->
<section class="roles" id="roles">
  <div>
    <span class="section-label">Sistem Peran</span>
    <h2 class="section-title">Akses Berbasis Role</h2>
    <p class="section-subtitle">Kontrol akses yang ketat memastikan setiap pengguna hanya dapat mengakses fitur yang sesuai dengan peran mereka.</p>
  </div>
  <div class="roles-grid">
    <div class="role-card admin">
      <span class="role-badge">Admin</span>
      <div class="role-name">Administrator</div>
      <p style="color:rgba(255,255,255,.55);font-size:.9rem">Akses penuh ke semua fitur sistem termasuk manajemen user.</p>
      <ul class="role-perms">
        <li><span class="perm-icon">✅</span> CRUD Barang (tambah, ubah, hapus)</li>
        <li><span class="perm-icon">✅</span> CRUD Kategori</li>
        <li><span class="perm-icon">✅</span> Kelola Transaksi Stok</li>
        <li><span class="perm-icon">✅</span> Manajemen User</li>
        <li><span class="perm-icon">✅</span> Lihat Semua Laporan</li>
      </ul>
    </div>
    <div class="role-card staff">
      <span class="role-badge">Staff</span>
      <div class="role-name">Staf Gudang</div>
      <p style="color:var(--text-muted);font-size:.9rem">Akses terbatas untuk operasional harian tanpa mengubah data master.</p>
      <ul class="role-perms" style="color:var(--ink)">
        <li><span class="perm-icon">✅</span> Lihat Daftar Barang</li>
        <li><span class="perm-icon">✅</span> Catat Transaksi Stok</li>
        <li><span class="perm-icon">✅</span> Lihat Kategori</li>
        <li><span class="perm-icon">❌</span> Hapus / Ubah Data Master</li>
        <li><span class="perm-icon">❌</span> Manajemen User</li>
      </ul>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <h2 class="cta-title">Siap Mulai Mengelola<br>Inventaris Anda?</h2>
  <p class="cta-subtitle">Login sekarang dan rasakan kemudahan manajemen barang yang sesungguhnya.</p>
  <div class="cta-buttons">
    <a href="login.php" class="btn-primary" style="font-size:1.1rem;padding:1rem 2.5rem">Masuk Sekarang →</a>
  </div>
  <p style="color:rgba(255,255,255,.3);font-size:.8rem;margin-top:1.5rem;position:relative">
    Demo: admin@inventory.com / admin123 &nbsp;|&nbsp; staff@inventory.com / staff123
  </p>
</section>

<footer>
  <div class="footer-logo">Inven<span>Track</span></div>
  <div>Sistem Manajemen Inventaris — PHP Native</div>
  <div>© 2025 InvenTrack</div>
</footer>

</body>
</html>
