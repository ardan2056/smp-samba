<?php
/**
 * CMS Create FAQ
 * SMP Sekolah Alam
 */

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = sanitizeInput($_POST['question'] ?? '');
    $answer = sanitizeInput($_POST['answer'] ?? '');
    $order_num = (int)($_POST['order_num'] ?? 0);

    if (empty($question) || empty($answer)) {
        setFlash('danger', 'Pertanyaan dan jawaban wajib diisi!');
    } else {
        try {
            $pdo = getDBConnection();
            $stmt = $pdo->prepare("INSERT INTO faq (question, answer, order_num) VALUES (:question, :answer, :order_num)");
            $stmt->execute([
                ':question'  => $question,
                ':answer'    => $answer,
                ':order_num' => $order_num
            ]);

            logActivity($_SESSION['admin_username'], "Menambah FAQ: $question", 'FAQ', 'Success');
            setFlash('success', 'FAQ baru berhasil ditambahkan!');
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            setFlash('danger', 'Gagal menyimpan FAQ: ' . $e->getMessage());
        }
    }
}

$pageTitle = 'Tambah Pertanyaan FAQ Baru';
$activeMenu = 'faq';

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card">
  <div class="card-header">
    <div class="card-title"><i class="bi bi-plus-circle"></i> Form Tambah FAQ Baru</div>
    <a href="index.php" class="btn-admin btn-admin-secondary btn-admin-sm">&larr; Kembali</a>
  </div>
  <div class="card-body">
    <form action="" method="POST">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        <div style="grid-column: span 2;">
          <label style="display:block; font-weight:600; margin-bottom:8px;">Pertanyaan *</label>
          <input type="text" name="question" class="form-control" placeholder="Contoh: Apa keunggulan utama SMP Sekolah Alam?" required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>

        <div style="grid-column: span 2;">
          <label style="display:block; font-weight:600; margin-bottom:8px;">Jawaban *</label>
          <textarea name="answer" class="form-control" rows="4" placeholder="Tuliskan jawaban lengkap..." required style="width:100%; padding:12px; border-radius:8px; border:1px solid var(--admin-border);"></textarea>
        </div>

        <div>
          <label style="display:block; font-weight:600; margin-bottom:8px;">Urutan Tampilan</label>
          <input type="number" name="order_num" class="form-control" value="1" style="width:100%; padding:10px; border-radius:8px; border:1px solid var(--admin-border);">
        </div>
      </div>

      <div style="margin-top:30px;">
        <button type="submit" class="btn-admin btn-admin-primary">
          <i class="bi bi-save"></i> Simpan FAQ
        </button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
