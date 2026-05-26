<?php
require_once 'includes/auth.php';
if (isLoggedIn()) {
    header('Location: pages/dashboard.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (login($email, $password)) {
        header('Location: pages/dashboard.php');
        exit;
    } else {
        $error = 'Email atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — InvenTrack</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --ink: #0a0a0f; --accent: #e8500a; --surface: #f5f4f0;
    --white: #fff; --muted: #6b6b7b;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr;
    background: var(--ink);
  }
  .login-left {
    background: var(--ink); display: flex; flex-direction: column;
    justify-content: center; padding: 4rem;
    position: relative; overflow: hidden;
  }
  .login-left::before {
    content: ''; position: absolute;
    width: 500px; height: 500px; border-radius: 50%;
    background: radial-gradient(ellipse, rgba(232,80,10,.2) 0%, transparent 70%);
    top: -100px; right: -100px;
  }
  .login-left::after {
    content: ''; position: absolute;
    width: 300px; height: 300px; border-radius: 50%;
    background: radial-gradient(ellipse, rgba(37,99,235,.15) 0%, transparent 70%);
    bottom: -50px; left: -50px;
  }
  .left-content { position: relative; z-index: 1; }
  .brand {
    font-family: 'Syne', sans-serif; font-weight: 800;
    font-size: 2rem; color: #fff; text-decoration: none;
    display: inline-block; margin-bottom: 3rem;
  }
  .brand span { color: var(--accent); }
  .left-title {
    font-family: 'Syne', sans-serif; font-weight: 800;
    font-size: 2.8rem; color: #fff; line-height: 1.1;
    margin-bottom: 1rem; letter-spacing: -.02em;
  }
  .left-title em { color: var(--accent); font-style: normal; }
  .left-desc { color: rgba(255,255,255,.5); font-size: 1rem; line-height: 1.7; max-width: 380px; }
  .demo-accounts {
    margin-top: 2.5rem; padding: 1.2rem;
    background: rgba(255,255,255,.05); border-radius: .75rem;
    border: 1px solid rgba(255,255,255,.08);
  }
  .demo-title { color: rgba(255,255,255,.4); font-size: .75rem; text-transform: uppercase; letter-spacing: .08em; margin-bottom: .8rem; }
  .demo-item { margin-bottom: .5rem; font-size: .85rem; }
  .demo-item strong { color: var(--accent); }
  .demo-item span { color: rgba(255,255,255,.5); }

  .login-right {
    background: var(--surface); display: flex; align-items: center; justify-content: center;
    padding: 3rem;
  }
  .login-form-wrap { width: 100%; max-width: 400px; }
  .form-title {
    font-family: 'Syne', sans-serif; font-weight: 800;
    font-size: 2rem; color: var(--ink); margin-bottom: .5rem;
  }
  .form-subtitle { color: var(--muted); font-size: .95rem; margin-bottom: 2.5rem; }
  .form-group { margin-bottom: 1.2rem; }
  label { display: block; font-size: .85rem; font-weight: 500; color: var(--ink); margin-bottom: .4rem; }
  input[type=email], input[type=password] {
    width: 100%; padding: .85rem 1rem;
    border: 1.5px solid #ddd; border-radius: .6rem;
    font-family: 'DM Sans', sans-serif; font-size: 1rem;
    background: #fff; transition: border-color .2s, box-shadow .2s;
    outline: none;
  }
  input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(232,80,10,.12); }
  .btn-login {
    width: 100%; padding: .95rem; margin-top: .5rem;
    background: var(--accent); color: #fff; border: none;
    border-radius: .6rem; font-family: 'Syne', sans-serif;
    font-weight: 700; font-size: 1.05rem; cursor: pointer;
    transition: background .2s, transform .15s, box-shadow .2s;
    box-shadow: 0 4px 16px rgba(232,80,10,.3);
  }
  .btn-login:hover { background: #c8400a; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(232,80,10,.4); }
  .error-msg {
    background: #fef2f2; border: 1.5px solid #fecaca; color: #dc2626;
    padding: .75rem 1rem; border-radius: .5rem;
    font-size: .88rem; margin-bottom: 1.2rem;
  }
  .back-link {
    display: inline-flex; align-items: center; gap: .4rem;
    color: var(--muted); font-size: .85rem; text-decoration: none;
    margin-top: 1.5rem; transition: color .2s;
  }
  .back-link:hover { color: var(--ink); }

  @media (max-width: 768px) {
    body { grid-template-columns: 1fr; }
    .login-left { display: none; }
    .login-right { padding: 2rem 1.5rem; }
  }
</style>
</head>
<body>

<div class="login-left">
  <div class="left-content">
    <a href="index.php" class="brand">Inven<span>Track</span></a>
    <h1 class="left-title">Selamat<br>Datang <em>Kembali</em></h1>
    <p class="left-desc">Masuk ke sistem inventaris Anda dan mulai kelola barang dengan lebih efisien dan terorganisir.</p>
    <div class="demo-accounts">
      <div class="demo-title">Demo Akun</div>
      <div class="demo-item"><strong>Admin:</strong> <span>admin@inventory.com / admin123</span></div>
      <div class="demo-item"><strong>Staff:</strong> <span>staff@inventory.com / staff123</span></div>
    </div>
  </div>
</div>

<div class="login-right">
  <div class="login-form-wrap">
    <h2 class="form-title">Login</h2>
    <p class="form-subtitle">Masukkan kredensial akun Anda</p>

    <?php if ($error): ?>
    <div class="error-msg">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="nama@email.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn-login">Masuk ke Dashboard →</button>
    </form>

    <a href="index.php" class="back-link">← Kembali ke beranda</a>
  </div>
</div>

</body>
</html>
