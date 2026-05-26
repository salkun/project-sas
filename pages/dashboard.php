<?php
require_once '../includes/auth.php';
requireLogin();
$pageTitle = 'Dashboard';
$activePage = 'dashboard';
$stats = getDashboardStats();

function formatRupiah($num) {
    return 'Rp ' . number_format($num, 0, ',', '.');
}
include '../includes/layout.php';
?>

<?php if (isset($_GET['error']) && $_GET['error'] === 'unauthorized'): ?>
<div class="alert alert-danger">⚠️ Anda tidak memiliki akses ke halaman tersebut.</div>
<?php endif; ?>

<!-- STAT CARDS -->
<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(232,80,10,.1)">📦</div>
    <div class="stat-value" style="color:var(--accent)"><?= number_format($stats['total_items']) ?></div>
    <div class="stat-label">Total Barang Aktif</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(37,99,235,.1)">🏷️</div>
    <div class="stat-value" style="color:var(--accent2)"><?= number_format($stats['total_categories']) ?></div>
    <div class="stat-label">Kategori</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(240,165,0,.1)">⚠️</div>
    <div class="stat-value" style="color:var(--gold)"><?= number_format($stats['low_stock']) ?></div>
    <div class="stat-label">Stok Menipis (≤5)</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(16,185,129,.1)">💰</div>
    <div class="stat-value" style="color:var(--success);font-size:1.2rem"><?= formatRupiah($stats['total_value']) ?></div>
    <div class="stat-label">Nilai Total Inventaris</div>
  </div>
</div>

<!-- RECENT TRANSACTIONS -->
<div class="table-card">
  <div class="table-card-header">
    <span class="table-card-title">🔄 Transaksi Terbaru</span>
    <a href="transactions.php" class="btn btn-secondary btn-sm">Lihat Semua</a>
  </div>
  <?php if (empty($stats['recent_transactions'])): ?>
  <div class="empty-state">
    <div class="empty-icon">📋</div>
    <div class="empty-title">Belum ada transaksi</div>
    <p>Mulai catat transaksi stok barang Anda</p>
  </div>
  <?php else: ?>
  <table>
    <thead>
      <tr>
        <th>Barang</th>
        <th>Tipe</th>
        <th>Jumlah</th>
        <th>Oleh</th>
        <th>Waktu</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($stats['recent_transactions'] as $t): ?>
      <tr>
        <td><strong><?= htmlspecialchars($t['item_name'] ?? '-') ?></strong></td>
        <td>
          <span class="badge badge-<?= $t['type'] ?>">
            <?= $t['type'] === 'in' ? '⬆️ Masuk' : '⬇️ Keluar' ?>
          </span>
        </td>
        <td><?= number_format($t['quantity']) ?></td>
        <td><?= htmlspecialchars($t['user_name'] ?? '-') ?></td>
        <td style="color:var(--muted);font-size:.82rem"><?= date('d M Y H:i', strtotime($t['created_at'])) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<!-- QUICK ACTIONS -->
<div style="margin-top:1.5rem;display:grid;grid-template-columns:1fr 1fr;gap:1rem">
  <div class="table-card" style="padding:1.5rem">
    <div style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:1rem">Aksi Cepat</div>
    <div style="display:flex;flex-direction:column;gap:.6rem">
      <?php if (isAdmin()): ?>
      <a href="items.php?action=add" class="btn btn-primary">+ Tambah Barang Baru</a>
      <a href="categories.php?action=add" class="btn btn-secondary">+ Tambah Kategori</a>
      <?php endif; ?>
      <a href="transactions.php?action=add" class="btn btn-success">+ Catat Transaksi</a>
    </div>
  </div>
  <div class="table-card" style="padding:1.5rem">
    <div style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:1rem">⚠️ Stok Menipis</div>
    <?php
    $db = getDB();
    $lowItems = $db->query("SELECT name, quantity, unit FROM items WHERE quantity <= 5 AND status='active' ORDER BY quantity ASC LIMIT 5")->fetchAll();
    ?>
    <?php if (empty($lowItems)): ?>
    <p style="color:var(--muted);font-size:.88rem">Semua stok dalam kondisi aman 👍</p>
    <?php else: ?>
    <?php foreach ($lowItems as $li): ?>
    <div style="display:flex;justify-content:space-between;align-items:center;padding:.4rem 0;border-bottom:1px solid var(--surface-alt);font-size:.88rem">
      <span><?= htmlspecialchars($li['name']) ?></span>
      <span class="badge badge-warning"><?= $li['quantity'] ?> <?= htmlspecialchars($li['unit']??'') ?></span>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?php include '../includes/layout_end.php'; ?>
