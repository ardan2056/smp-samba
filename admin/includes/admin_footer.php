<?php
/**
 * Admin Layout Footer
 * SMP Sekolah Alam CMS
 */
?>
    </div> <!-- /.admin-content -->
  </div> <!-- /.admin-main -->

  <!-- Delete Confirmation Modal -->
  <div class="modal-overlay" id="confirmDeleteModal">
    <div class="modal-card">
      <div class="modal-icon">
        <i class="bi bi-trash3-fill"></i>
      </div>
      <h3 class="modal-title">Konfirmasi Hapus</h3>
      <p class="modal-desc">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
      <div class="modal-actions">
        <button type="button" class="btn-admin btn-admin-secondary" id="cancelDeleteBtn">Batal</button>
        <a href="#" class="btn-admin btn-admin-danger" id="confirmDeleteBtn">Ya, Hapus Data</a>
      </div>
    </div>
  </div>

  <!-- Custom Admin JS -->
  <script src="<?= BASE_URL ?>/assets/js/admin.js"></script>
</body>
</html>
