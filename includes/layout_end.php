  </div><!-- /content -->
</main>

<div class="modal-overlay" id="confirmModal">
  <div class="modal">
    <div class="modal-title" id="modalTitle">Konfirmasi Hapus</div>
    <div class="modal-body" id="modalBody">Apakah Anda yakin ingin menghapus item ini? Tindakan ini tidak dapat dibatalkan.</div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal()">Batal</button>
      <a href="#" id="modalConfirmBtn" class="btn btn-danger">Hapus</a>
    </div>
  </div>
</div>

<script>
function confirmDelete(url, name) {
  document.getElementById('modalBody').textContent = 'Apakah Anda yakin ingin menghapus "' + name + '"? Tindakan ini tidak dapat dibatalkan.';
  document.getElementById('modalConfirmBtn').href = url;
  document.getElementById('confirmModal').classList.add('open');
}
function closeModal() {
  document.getElementById('confirmModal').classList.remove('open');
}
document.getElementById('confirmModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});
</script>
</body>
</html>
