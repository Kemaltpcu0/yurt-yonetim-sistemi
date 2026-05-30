<?php
// PRESENTATION LAYER (UI) - Bloklar
session_start();
require_once __DIR__ . '/../bl/BusinessLayer.php';

$bl = new BlokBL();

// POST işlemleri
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = $_POST['islem'] ?? '';
    try {
        if ($islem === 'ekle') {
            $sonuc = $bl->ekle($_POST);
        } elseif ($islem === 'guncelle') {
            $sonuc = $bl->guncelle($_POST);
        } elseif ($islem === 'sil') {
            $sonuc = $bl->sil((int)$_POST['blok_id']);
        } else {
            $sonuc = ['basari' => false, 'mesaj' => 'Geçersiz işlem.'];
        }
    } catch (Exception $e) {
        $sonuc = ['basari' => false, 'mesaj' => 'Hata: ' . $e->getMessage()];
    }
    $_SESSION['mesaj']  = $sonuc['mesaj'];
    $_SESSION['mesajT'] = $sonuc['basari'] ? 'success' : 'danger';
    header('Location: bloklar.php');
    exit;
}

$liste = $bl->listele();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="section-title"><i class="bi bi-buildings me-2"></i>Bloklar</div>
<div class="section-sub">Yurt bloklarını buradan yönetebilirsiniz.</div>

<div class="row g-3">
  <!-- EKLEME FORMU -->
  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Yeni Blok Ekle</div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="islem" value="ekle">
          <div class="mb-3">
            <label class="form-label">Blok Adı</label>
            <input type="text" name="blok_adi" class="form-control" placeholder="A Blok" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Kat Sayısı</label>
            <input type="number" name="kat_sayisi" class="form-control" min="1" value="4" required>
          </div>
          <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save me-1"></i>Kaydet</button>
        </form>
      </div>
    </div>
  </div>

  <!-- LİSTE -->
  <div class="col-md-8">
    <div class="card">
      <div class="card-header"><i class="bi bi-list-ul me-1"></i> Blok Listesi</div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead>
            <tr><th>#</th><th>Blok Adı</th><th>Kat Sayısı</th><th style="width:130px">İşlemler</th></tr>
          </thead>
          <tbody>
            <?php if (empty($liste)): ?>
              <tr><td colspan="4" class="text-center text-muted py-4">Kayıt bulunamadı.</td></tr>
            <?php else: foreach ($liste as $b): ?>
            <tr>
              <td><?= $b['blok_id'] ?></td>
              <td><?= htmlspecialchars($b['blok_adi']) ?></td>
              <td><?= $b['kat_sayisi'] ?></td>
              <td>
                <button class="btn btn-sm btn-warning me-1"
                  onclick="guncelle(<?= $b['blok_id'] ?>, '<?= addslashes($b['blok_adi']) ?>', <?= $b['kat_sayisi'] ?>)">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" class="d-inline"
                  onsubmit="return confirm('Bu bloğu silmek istediğinize emin misiniz?')">
                  <input type="hidden" name="islem"   value="sil">
                  <input type="hidden" name="blok_id" value="<?= $b['blok_id'] ?>">
                  <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- GÜNCELLEME MODAL -->
<div class="modal fade" id="modalGuncelle" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="islem"   value="guncelle">
        <input type="hidden" name="blok_id" id="g_blok_id">
        <div class="modal-header">
          <h5 class="modal-title">Blok Güncelle</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Blok Adı</label>
            <input type="text" name="blok_adi" id="g_blok_adi" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Kat Sayısı</label>
            <input type="number" name="kat_sayisi" id="g_kat_sayisi" class="form-control" min="1" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
          <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Güncelle</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function guncelle(id, adi, kat) {
  document.getElementById('g_blok_id').value   = id;
  document.getElementById('g_blok_adi').value  = adi;
  document.getElementById('g_kat_sayisi').value = kat;
  new bootstrap.Modal(document.getElementById('modalGuncelle')).show();
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
