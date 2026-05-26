<?php
require_once '../includes/auth.php';
requireLogin();

$db = getDB();
$action = $_GET['action'] ?? 'list';
$msg = ''; $msgType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add') {
    $itemId = (int)$_POST['item_id'];
    $type = $_POST['type'];
    $qty = (int)$_POST['quantity'];
    $notes = trim($_POST['notes']);

    if ($itemId && in_array($type,['in','out']) && $qty > 0) {
        $item = $db->prepare("SELECT * FROM items WHERE id=?");
        $item->execute([$itemId]); $item = $item->fetch();
        if ($item) {
            if ($type === 'out' && $item['quantity'] < $qty) {
                $msg = '❌ Stok tidak cukup! Stok tersedia: '.$item['quantity'].' '.$item['unit'];
                $msgType = 'danger';
            } else {
                $db->prepare("INSERT INTO transactions (item_id,user_id,type,quantity,notes) VALUES (?,?,?,?,?)")
                   ->execute([$itemId, $_SESSION['user_id'], $type, $qty, $notes]);
                $newQty = $type === 'in' ? $item['quantity']+$qty : $item['quantity']-$qty;
                $db->prepare("UPDATE items SET quantity=? WHERE id=?")->execute([$newQty, $itemId]);
                header('Location: transactions.php?msg=added');exit;
            }
        }
    } else { $msg='Data tidak lengkap atau tidak valid!'; $msgType='danger'; }
}

if ($action === 'delete' && isAdmin()) {
    $id = (int)$_GET['id'];
    // Reverse the quantity change
    $t = $db->prepare("SELECT * FROM transactions WHERE id=?");
    $t->execute([$id]); $t = $t->fetch();
    if ($t) {
        $delta = $t['type']==='in' ? -$t['quantity'] : $t['quantity'];
        $db->prepare("UPDATE items SET quantity = quantity + ? WHERE id=?")->execute([$delta, $t['item_id']]);
        $db->prepare("DELETE FROM transactions WHERE id=?")->execute([$id]);
    }
    header('Location: transactions.php?msg=deleted');exit;
}

if (isset($_GET['msg'])) {
    $msgs = ['added'=>'✅ Transaksi berhasil dicatat!','deleted'=>'✅ Transaksi berhasil dihapus!'];
    $msg = $msgs[$_GET['msg']] ?? ''; $msgType='success';
}

$items = $db->query("SELECT * FROM items WHERE status='active' ORDER BY name")->fetchAll();

$page = max(1,(int)($_GET['page']??1)); $perPage=15; $offset=($page-1)*$perPage;
$filterType = $_GET['type'] ?? '';
$where = $filterType ? "WHERE t.type='$filterType'" : "";
$total = (int)$db->query("SELECT COUNT(*) FROM transactions t $where")->fetchColumn();
$totalPages = max(1,ceil($total/$perPage));
$txs = $db->query("SELECT t.*,i.name as item_name,i.unit,u.name as user_name FROM transactions t LEFT JOIN items i ON t.item_id=i.id LEFT JOIN users u ON t.user_id=u.id $where ORDER BY t.created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();

$pageTitle = 'Transaksi Stok';
$activePage = 'transactions';
include '../includes/layout.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msgType ?>"><?= $msg ?></div>
<?php endif; ?>

<?php if ($action === 'add'): ?>
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem">
  <a href="transactions.php" class="btn btn-secondary">← Kembali</a>
  <h2 style="font-family:'Syne',sans-serif;font-weight:700">Catat Transaksi Stok</h2>
</div>
<div class="form-card" style="max-width:560px">
  <form method="POST">
    <div class="form-group">
      <label class="form-label">Pilih Barang *</label>
      <select name="item_id" class="form-control" required>
        <option value="">-- Pilih Barang --</option>
        <?php foreach ($items as $item): ?>
        <option value="<?= $item['id'] ?>">
          <?= htmlspecialchars($item['name']) ?> (Stok: <?= $item['quantity'] ?> <?= htmlspecialchars($item['unit']??'') ?>)
        </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Tipe Transaksi *</label>
        <select name="type" class="form-control" required>
          <option value="">-- Pilih --</option>
          <option value="in">⬆️ Barang Masuk</option>
          <option value="out">⬇️ Barang Keluar</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Jumlah *</label>
        <input type="number" name="quantity" class="form-control" required min="1" placeholder="0">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Catatan</label>
      <textarea name="notes" class="form-control" placeholder="Keterangan tambahan..."></textarea>
    </div>
    <div style="display:flex;gap:.75rem">
      <button type="submit" class="btn btn-primary">💾 Catat Transaksi</button>
      <a href="transactions.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>

<?php else: ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.2rem">
  <div style="display:flex;gap:.5rem">
    <a href="transactions.php" class="btn btn-sm <?= !$filterType?'btn-primary':'btn-secondary' ?>">Semua</a>
    <a href="transactions.php?type=in" class="btn btn-sm <?= $filterType==='in'?'btn-success':'btn-secondary' ?>">⬆️ Masuk</a>
    <a href="transactions.php?type=out" class="btn btn-sm <?= $filterType==='out'?'btn-danger':'btn-secondary' ?>">⬇️ Keluar</a>
  </div>
  <a href="transactions.php?action=add" class="btn btn-primary">+ Catat Transaksi</a>
</div>

<div class="table-card">
  <div class="table-card-header">
    <span class="table-card-title">🔄 Riwayat Transaksi <span style="color:var(--muted);font-weight:400;font-size:.85rem">(<?= $total ?> transaksi)</span></span>
  </div>
  <?php if (empty($txs)): ?>
  <div class="empty-state">
    <div class="empty-icon">🔄</div>
    <div class="empty-title">Belum ada transaksi</div>
  </div>
  <?php else: ?>
  <table>
    <thead>
      <tr><th>#</th><th>Barang</th><th>Tipe</th><th>Jumlah</th><th>Catatan</th><th>Dicatat Oleh</th><th>Waktu</th><?php if(isAdmin()):?><th>Aksi</th><?php endif;?></tr>
    </thead>
    <tbody>
      <?php foreach ($txs as $i => $t): ?>
      <tr>
        <td style="color:var(--muted)"><?= $offset+$i+1 ?></td>
        <td><strong><?= htmlspecialchars($t['item_name']??'—') ?></strong></td>
        <td>
          <span class="badge badge-<?= $t['type'] ?>">
            <?= $t['type']==='in'?'⬆️ Masuk':'⬇️ Keluar' ?>
          </span>
        </td>
        <td style="font-weight:600;color:<?= $t['type']==='in'?'var(--success)':'var(--danger)' ?>">
          <?= $t['type']==='in'?'+':'-' ?><?= number_format($t['quantity']) ?> <?= htmlspecialchars($t['unit']??'') ?>
        </td>
        <td style="color:var(--muted);font-size:.85rem"><?= htmlspecialchars($t['notes']??'—') ?></td>
        <td><?= htmlspecialchars($t['user_name']??'—') ?></td>
        <td style="color:var(--muted);font-size:.82rem"><?= date('d M Y H:i', strtotime($t['created_at'])) ?></td>
        <?php if(isAdmin()):?>
        <td>
          <button class="btn btn-sm btn-danger" onclick="confirmDelete('transactions.php?action=delete&id=<?= $t['id'] ?>', 'transaksi #<?= $t['id'] ?>')">🗑️</button>
        </td>
        <?php endif;?>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php if ($totalPages > 1): ?>
  <div style="padding:1rem 1.5rem">
    <div class="pagination">
      <?php for ($p=1;$p<=$totalPages;$p++): ?>
      <a href="?page=<?= $p ?>&type=<?= $filterType ?>" class="page-link <?= $p===$page?'active':'' ?>"><?= $p ?></a>
      <?php endfor; ?>
    </div>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php include '../includes/layout_end.php'; ?>
