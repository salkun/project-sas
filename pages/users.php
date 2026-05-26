<?php
require_once '../includes/auth.php';
requireAdmin();

$db = getDB();
$action = $_GET['action'] ?? 'list';
$msg = ''; $msgType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $pass = $_POST['password'];
        $role = $_POST['role'];
        if ($name && $email && $pass) {
            try {
                $db->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)")
                   ->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),$role]);
                header('Location: users.php?msg=added');exit;
            } catch(PDOException $e) { $msg='Email sudah digunakan!';$msgType='danger'; }
        } else { $msg='Semua field wajib diisi!';$msgType='danger'; }
    }
    if ($action === 'edit') {
        $id = (int)$_GET['id'];
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $role = $_POST['role'];
        $pass = $_POST['password'];
        try {
            if ($pass) {
                $db->prepare("UPDATE users SET name=?,email=?,role=?,password=? WHERE id=?")
                   ->execute([$name,$email,$role,password_hash($pass,PASSWORD_DEFAULT),$id]);
            } else {
                $db->prepare("UPDATE users SET name=?,email=?,role=? WHERE id=?")->execute([$name,$email,$role,$id]);
            }
            header('Location: users.php?msg=updated');exit;
        } catch(PDOException $e) { $msg='Email sudah digunakan!';$msgType='danger'; }
    }
}

if ($action === 'delete') {
    $id = (int)$_GET['id'];
    if ($id == $_SESSION['user_id']) { $msg='Tidak bisa hapus akun sendiri!';$msgType='danger'; }
    else { $db->prepare("DELETE FROM users WHERE id=?")->execute([$id]); header('Location: users.php?msg=deleted');exit; }
}

if (isset($_GET['msg'])) {
    $msgs=['added'=>'✅ Pengguna berhasil ditambahkan!','updated'=>'✅ Pengguna berhasil diperbarui!','deleted'=>'✅ Pengguna berhasil dihapus!'];
    $msg=$msgs[$_GET['msg']]??'';$msgType='success';
}

$editUser = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $s=$db->prepare("SELECT * FROM users WHERE id=?");$s->execute([(int)$_GET['id']]);$editUser=$s->fetch();
    if (!$editUser){header('Location: users.php');exit;}
}

$users = $db->query("SELECT u.*,COUNT(i.id) as item_count FROM users u LEFT JOIN items i ON u.id=i.created_by GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();

$pageTitle = 'Manajemen Pengguna';
$activePage = 'users';
include '../includes/layout.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msgType ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<?php if (in_array($action,['add','edit'])): ?>
<div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem">
  <a href="users.php" class="btn btn-secondary">← Kembali</a>
  <h2 style="font-family:'Syne',sans-serif;font-weight:700"><?= $action==='add'?'Tambah Pengguna':'Edit Pengguna' ?></h2>
</div>
<div class="form-card" style="max-width:520px">
  <form method="POST">
    <div class="form-group">
      <label class="form-label">Nama Lengkap *</label>
      <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($editUser['name']??'') ?>">
    </div>
    <div class="form-group">
      <label class="form-label">Email *</label>
      <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($editUser['email']??'') ?>">
    </div>
    <div class="form-group">
      <label class="form-label"><?= $action==='edit'?'Password Baru (kosongkan jika tidak diubah)':'Password *' ?></label>
      <input type="password" name="password" class="form-control" <?= $action==='add'?'required':'' ?> placeholder="<?= $action==='edit'?'Biarkan kosong jika tidak diubah':'Min 6 karakter' ?>">
    </div>
    <div class="form-group">
      <label class="form-label">Role *</label>
      <select name="role" class="form-control" required>
        <option value="staff" <?= ($editUser['role']??'staff')==='staff'?'selected':'' ?>>Staff</option>
        <option value="admin" <?= ($editUser['role']??'')==='admin'?'selected':'' ?>>Admin</option>
      </select>
    </div>
    <div style="display:flex;gap:.75rem">
      <button type="submit" class="btn btn-primary">💾 <?= $action==='add'?'Tambah Pengguna':'Perbarui' ?></button>
      <a href="users.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>

<?php else: ?>
<div style="display:flex;justify-content:flex-end;margin-bottom:1.2rem">
  <a href="users.php?action=add" class="btn btn-primary">+ Tambah Pengguna</a>
</div>
<div class="table-card">
  <div class="table-card-header">
    <span class="table-card-title">👥 Daftar Pengguna</span>
  </div>
  <table>
    <thead>
      <tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Barang Dibuat</th><th>Bergabung</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php foreach ($users as $i => $u): ?>
      <tr>
        <td style="color:var(--muted)"><?= $i+1 ?></td>
        <td>
          <div style="display:flex;align-items:center;gap:.6rem">
            <div style="width:32px;height:32px;border-radius:50%;background:<?= $u['role']==='admin'?'var(--accent)':'var(--accent2)' ?>;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.8rem"><?= strtoupper(substr($u['name'],0,1)) ?></div>
            <strong><?= htmlspecialchars($u['name']) ?></strong>
            <?php if ($u['id']==$_SESSION['user_id']):?><span style="font-size:.7rem;color:var(--muted)">(Anda)</span><?php endif;?>
          </div>
        </td>
        <td style="color:var(--muted)"><?= htmlspecialchars($u['email']) ?></td>
        <td><span class="badge <?= $u['role']==='admin'?'badge-danger':'badge-info' ?>"><?= ucfirst($u['role']) ?></span></td>
        <td><?= $u['item_count'] ?> barang</td>
        <td style="color:var(--muted);font-size:.82rem"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
        <td>
          <div style="display:flex;gap:.4rem">
            <a href="users.php?action=edit&id=<?= $u['id'] ?>" class="btn btn-sm btn-secondary">✏️ Edit</a>
            <?php if ($u['id']!=$_SESSION['user_id']):?>
            <button class="btn btn-sm btn-danger" onclick="confirmDelete('users.php?action=delete&id=<?= $u['id'] ?>', '<?= htmlspecialchars(addslashes($u['name'])) ?>')">🗑️</button>
            <?php endif;?>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?php include '../includes/layout_end.php'; ?>
