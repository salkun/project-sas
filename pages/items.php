<?php
require_once '../includes/auth.php';
requireLogin();

$db = getDB();
$action = $_GET['action'] ?? 'list';
$msg = ''; $msgType = 'success';

// HANDLE FORM SUBMISSIONS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add' && isAdmin()) {
        $name = trim($_POST['name']);
        $sku = trim($_POST['sku']);
        $cat = (int)$_POST['category_id'];
        $qty = (int)$_POST['quantity'];
        $unit = trim($_POST['unit']);
        $price = (float)$_POST['price'];
        $desc = trim($_POST['description']);
        $status = $_POST['status'];
        try {
            $stmt = $db->prepare("INSERT INTO items (name,sku,category_id,quantity,unit,price,description,status,created_by) VALUES (?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$name,$sku,$cat?$cat:null,$qty,$unit,$price,$desc,$status,$_SESSION['user_id']]);
            header('Location: items.php?msg=added');exit;
        } catch(PDOException $e) {
            $msg = 'Gagal: SKU sudah digunakan atau data tidak valid.'; $msgType = 'danger';
        }
    }
    if ($action === 'edit' && isAdmin()) {
        $id = (int)$_GET['id'];
        $name = trim($_POST['name']);
        $sku = trim($_POST['sku']);
        $cat = (int)$_POST['category_id'];
        $qty = (int)$_POST['quantity'];
        $unit = trim($_POST['unit']);
        $price = (float)$_POST['price'];
        $desc = trim($_POST['description']);
        $status = $_POST['status'];
        try {
            $stmt = $db->prepare("UPDATE items SET name=?,sku=?,category_id=?,quantity=?,unit=?,price=?,description=?,status=? WHERE id=?");
            $stmt->execute([$name,$sku,$cat?$cat:null,$qty,$unit,$price,$desc,$status,$id]);
            header('Location: items.php?msg=updated');exit;
        } catch(PDOException $e) {
            $msg = 'Gagal memperbarui barang.'; $msgType = 'danger';
        }
    }
}

// DELETE
if ($action === 'delete' && isAdmin()) {
    $id = (int)$_GET['id'];
    $db->prepare("DELETE FROM items WHERE id=?")->execute([$id]);
    header('Location: items.php?msg=deleted');exit;
}

// LOAD DATA
$categories = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Messages
if (isset($_GET['msg'])) {
    $msgs = ['added'=>'✅ Barang berhasil ditambahkan!','updated'=>'✅ Barang berhasil diperbarui!','deleted'=>'✅ Barang berhasil dihapus!'];
    $msg = $msgs[$_GET['msg']] ?? ''; $msgType = 'success';
}

// EDIT: load item
$editItem = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $editItem = $db->prepare("SELECT * FROM items WHERE id=?");
    $editItem->execute([(int)$_GET['id']]);
    $editItem = $editItem->fetch();
    if (!$editItem) { header('Location: items.php');exit; }
}

// LIST
$search = trim($_GET['q'] ?? '');
$catFilter = (int)($_GET['cat'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page-1)*$perPage;

$where = "WHERE 1=1";
$params = [];
if ($search) { $where .= " AND (i.name LIKE ? OR i.sku LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($catFilter) { $where .= " AND i.category_id = ?"; $params[] = $catFilter; }

$total = $db->prepare("SELECT COUNT(*) FROM items i $where");
$total->execute($params); $total = (int)$total->fetchColumn();
$totalPages = max(1, ceil($total/$perPage));

$stmt = $db->prepare("SELECT i.*, c.name as cat_name FROM items i LEFT JOIN categories c ON i.category_id=c.id $where ORDER BY i.created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$items = $stmt->fetchAll();

$pageTitle = 'Manajemen Barang';
$activePage = 'items';
include '../includes/layout.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msgType ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<?php if (in_array($action, ['add','edit'])): ?>
<!-- FORM ADD/EDIT -->
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem">
  <a href="items.php" class="btn btn-secondary">← Kembali</a>
  <h2 style="font-family:'Syne',sans-serif;font-weight:700"><?= $action==='add'?'Tambah Barang Baru':'Edit Barang' ?></h2>
</div>

<div class="form-card">
  <form method="POST">
    <div class="form-grid">
      <div class="form-group">
        <label class="form-label">Nama Barang *</label>
        <input type="text" name="name" class="form-control" required
               value="<?= htmlspecialchars($editItem['name'] ?? '') ?>" placeholder="Nama lengkap barang">
      </div>
      <div class="form-group">
        <label class="form-label">SKU / Kode *</label>
        <input type="text" name="sku" class="form-control" required
               value="<?= htmlspecialchars($editItem['sku'] ?? '') ?>" placeholder="Contoh: LPT-001">
      </div>
      <div class="form-group">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-control">
          <option value="">-- Pilih Kategori --</option>
          <?php foreach ($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= ($editItem['category_id']??'')==$c['id']?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <option value="active" <?= ($editItem['status']??'active')==='active'?'selected':'' ?>>Aktif</option>
          <option value="inactive" <?= ($editItem['status']??'')==='inactive'?'selected':'' ?>>Nonaktif</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Stok / Kuantitas *</label>
        <input type="number" name="quantity" class="form-control" required min="0"
               value="<?= htmlspecialchars($editItem['quantity'] ?? 0) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Satuan</label>
        <input type="text" name="unit" class="form-control"
               value="<?= htmlspecialchars($editItem['unit'] ?? '') ?>" placeholder="unit, buah, kg, dll">
      </div>
      <div class="form-group full">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="price" class="form-control" min="0" step="100"
               value="<?= htmlspecialchars($editItem['price'] ?? 0) ?>">
      </div>
      <div class="form-group full">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" placeholder="Deskripsi singkat barang..."><?= htmlspecialchars($editItem['description'] ?? '') ?></textarea>
      </div>
    </div>
    <div style="display:flex;gap:.75rem;margin-top:.5rem">
      <button type="submit" class="btn btn-primary">💾 <?= $action==='add'?'Simpan Barang':'Perbarui Barang' ?></button>
      <a href="items.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>

<?php else: ?>
<!-- LIST VIEW -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.2rem">
  <div></div>
  <?php if (isAdmin()): ?>
  <a href="items.php?action=add" class="btn btn-primary">+ Tambah Barang</a>
  <?php endif; ?>
</div>

<form method="GET" class="search-bar" style="margin-bottom:1.2rem">
  <input type="text" name="q" class="search-input" placeholder="🔍  Cari nama atau SKU barang..." value="<?= htmlspecialchars($search) ?>">
  <select name="cat" class="form-control" style="width:auto;min-width:160px">
    <option value="">Semua Kategori</option>
    <?php foreach ($categories as $c): ?>
    <option value="<?= $c['id'] ?>" <?= $catFilter==$c['id']?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit" class="btn btn-primary">Filter</button>
  <?php if ($search || $catFilter): ?><a href="items.php" class="btn btn-secondary">Reset</a><?php endif; ?>
</form>

<div class="table-card">
  <div class="table-card-header">
    <span class="table-card-title">📦 Daftar Barang <span style="color:var(--muted);font-weight:400;font-size:.85rem">(<?= $total ?> barang)</span></span>
  </div>
  <?php if (empty($items)): ?>
  <div class="empty-state">
    <div class="empty-icon">📦</div>
    <div class="empty-title">Tidak ada barang</div>
    <p><?= $search || $catFilter ? 'Coba ubah filter pencarian' : 'Mulai tambahkan barang baru' ?></p>
  </div>
  <?php else: ?>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Barang</th>
        <th>SKU</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th>Harga</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $i => $item): ?>
      <tr>
        <td style="color:var(--muted)"><?= $offset+$i+1 ?></td>
        <td><strong><?= htmlspecialchars($item['name']) ?></strong></td>
        <td><code style="background:var(--surface);padding:.15rem .4rem;border-radius:.3rem;font-size:.82rem"><?= htmlspecialchars($item['sku']) ?></code></td>
        <td><?= htmlspecialchars($item['cat_name'] ?? '—') ?></td>
        <td>
          <span style="font-weight:600;color:<?= $item['quantity']<=5?'var(--warning)':'inherit' ?>">
            <?= number_format($item['quantity']) ?> <?= htmlspecialchars($item['unit']??'') ?>
          </span>
          <?php if ($item['quantity']<=5): ?><span style="font-size:.7rem;color:var(--warning)"> ⚠️</span><?php endif; ?>
        </td>
        <td>Rp <?= number_format($item['price'],0,',','.') ?></td>
        <td><span class="badge badge-<?= $item['status']==='active'?'success':'danger' ?>"><?= $item['status']==='active'?'Aktif':'Nonaktif' ?></span></td>
        <td>
          <div style="display:flex;gap:.4rem">
            <?php if (isAdmin()): ?>
            <a href="items.php?action=edit&id=<?= $item['id'] ?>" class="btn btn-sm btn-secondary">✏️</a>
            <button class="btn btn-sm btn-danger" onclick="confirmDelete('items.php?action=delete&id=<?= $item['id'] ?>', '<?= htmlspecialchars(addslashes($item['name'])) ?>')">🗑️</button>
            <?php else: ?>
            <span style="color:var(--muted);font-size:.8rem">Read-only</span>
            <?php endif; ?>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <!-- PAGINATION -->
  <?php if ($totalPages > 1): ?>
  <div style="padding:1rem 1.5rem">
    <div class="pagination">
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
      <a href="?page=<?= $p ?>&q=<?= urlencode($search) ?>&cat=<?= $catFilter ?>" class="page-link <?= $p===$page?'active':'' ?>"><?= $p ?></a>
      <?php endfor; ?>
    </div>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php include '../includes/layout_end.php'; ?>
