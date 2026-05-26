<?php
require_once '../includes/auth.php';
requireLogin();

$db = getDB();
$action = $_GET['action'] ?? 'list';
$msg = ''; $msgType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add' && isAdmin()) {
        $name = trim($_POST['name']);
        $desc = trim($_POST['description']);
        if ($name) {
            $db->prepare("INSERT INTO categories (name,description) VALUES (?,?)")->execute([$name,$desc]);
            header('Location: categories.php?msg=added');exit;
        } else { $msg='Nama kategori wajib diisi!';$msgType='danger'; }
    }
    if ($action === 'edit' && isAdmin()) {
        $id = (int)$_GET['id'];
        $name = trim($_POST['name']);
        $desc = trim($_POST['description']);
        $db->prepare("UPDATE categories SET name=?,description=? WHERE id=?")->execute([$name,$desc,$id]);
        header('Location: categories.php?msg=updated');exit;
    }
}

if ($action === 'delete' && isAdmin()) {
    $id = (int)$_GET['id'];
    $count = $db->prepare("SELECT COUNT(*) FROM items WHERE category_id=?");
    $count->execute([$id]); $count = $count->fetchColumn();
    if ($count > 0) {
        $msg = "❌ Tidak bisa hapus: masih ada $count barang di kategori ini!"; $msgType = 'danger';
        $action = 'list';
    } else {
        $db->prepare("DELETE FROM categories WHERE id=?")->execute([$id]);
        header('Location: categories.php?msg=deleted');exit;
    }
}

if (isset($_GET['msg'])) {
    $msgs = ['added'=>'✅ Kategori berhasil ditambahkan!','updated'=>'✅ Kategori berhasil diperbarui!','deleted'=>'✅ Kategori berhasil dihapus!'];
    $msg = $msgs[$_GET['msg']] ?? ''; $msgType='success';
}

$editCat = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $s = $db->prepare("SELECT * FROM categories WHERE id=?");
    $s->execute([(int)$_GET['id']]); $editCat = $s->fetch();
    if (!$editCat) { header('Location: categories.php');exit; }
}

$categories = $db->query("SELECT c.*, COUNT(i.id) as item_count FROM categories c LEFT JOIN items i ON c.id=i.category_id GROUP BY c.id ORDER BY c.name")->fetchAll();

$pageTitle = 'Manajemen Kategori';
$activePage = 'categories';
include '../includes/layout.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msgType ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<?php if (in_array($action,['add','edit']) && isAdmin()): ?>
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem">
  <a href="categories.php" class="btn btn-secondary">← Kembali</a>
  <h2 style="font-family:'Syne',sans-serif;font-weight:700"><?= $action==='add'?'Tambah Kategori':'Edit Kategori' ?></h2>
</div>
<div class="form-card" style="max-width:520px">
  <form method="POST">
    <div class="form-group">
      <label class="form-label">Nama Kategori *</label>
      <input type="text" name="name" class="form-control" required
             value="<?= htmlspecialchars($editCat['name']??'') ?>" placeholder="Contoh: Elektronik">
    </div>
    <div class="form-group">
      <label class="form-label">Deskripsi</label>
      <textarea name="description" class="form-control" placeholder="Deskripsi singkat kategori..."><?= htmlspecialchars($editCat['description']??'') ?></textarea>
    </div>
    <div style="display:flex;gap:.75rem">
      <button type="submit" class="btn btn-primary">💾 <?= $action==='add'?'Simpan':'Perbarui' ?></button>
      <a href="categories.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>

<?php else: ?>
<div style="display:flex;justify-content:flex-end;margin-bottom:1.2rem">
  <?php if (isAdmin()): ?>
  <a href="categories.php?action=add" class="btn btn-primary">+ Tambah Kategori</a>
  <?php endif; ?>
</div>

<div class="table-card">
  <div class="table-card-header">
    <span class="table-card-title">🏷️ Daftar Kategori</span>
  </div>
  <?php if (empty($categories)): ?>
  <div class="empty-state">
    <div class="empty-icon">🏷️</div>
    <div class="empty-title">Belum ada kategori</div>
  </div>
  <?php else: ?>
  <table>
    <thead>
      <tr><th>#</th><th>Nama Kategori</th><th>Deskripsi</th><th>Jumlah Barang</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $i => $cat): ?>
      <tr>
        <td style="color:var(--muted)"><?= $i+1 ?></td>
        <td><strong><?= htmlspecialchars($cat['name']) ?></strong></td>
        <td style="color:var(--muted);font-size:.88rem"><?= htmlspecialchars($cat['description']??'—') ?></td>
        <td><span class="badge badge-info"><?= $cat['item_count'] ?> barang</span></td>
        <td>
          <?php if (isAdmin()): ?>
          <div style="display:flex;gap:.4rem">
            <a href="categories.php?action=edit&id=<?= $cat['id'] ?>" class="btn btn-sm btn-secondary">✏️ Edit</a>
            <button class="btn btn-sm btn-danger" onclick="confirmDelete('categories.php?action=delete&id=<?= $cat['id'] ?>', '<?= htmlspecialchars(addslashes($cat['name'])) ?>')">🗑️</button>
          </div>
          <?php else: ?>
          <span style="color:var(--muted);font-size:.8rem">Read-only</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php endif; ?>

<?php include '../includes/layout_end.php'; ?>
