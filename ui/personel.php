<?php
// PRESENTATION LAYER (UI) - Personel
session_start();
require_once __DIR__ . '/../bl/BusinessLayer.php';

$bl = new PersonelBL();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = $_POST['islem'] ?? '';
    try {
        if ($islem === 'ekle')         $sonuc = $bl->ekle($_POST);
        elseif ($islem === 'guncelle') $sonuc = $bl->guncelle($_POST);
        elseif ($islem === 'sil')      $sonuc = $bl->sil((int)$_POST['personel_id']);
        else $sonuc = ['basari' => false, 'mesaj' => 'Geçersiz işlem.'];
    } catch (Exception $e) {
        $sonuc = ['basari' => false, 'mesaj' => 'Hata: ' . $e->getMessage()];
    }
    $_SESSION['mesaj']  = $sonuc['mesaj'];
    $_SESSION['mesajT'] = $sonuc['basari'] ? 'success' : 'danger';
    header('Location: personel.php');
    exit;
}

$liste   = $bl->listele();
$bloklar = $bl->blokListele();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="section-title"><i class="bi bi-person-badge me-2"></i>Personel</div>
<div class="section-sub">Yurt personelini buradan yönetebilirsiniz.</div>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Yeni Personel Ekle</div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="islem" value="ekle">
          <div class="mb-2">
            <label class="form-label">Blok</label>
            <select name="blok_id" class="form-select" required>
              <option value="">-- Seçiniz --</option>
              <?php foreach($bloklar as $b): ?>
                <option value="<?= $b['blok_id'] ?>"><?= htmlspecialchars($b['blok_adi']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2">
            <label class="form-label">Adı</label>
            <input type="text" name="adi" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Soyadı</label>
            <input type="text" name="soyadi" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Telefon</label>
            <input type="text" name="telefon" class="form-control" maxlength="11" pattern="\d{11}" placeholder="11 haneli telefon" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Görev</label>
            <input type="text" name="gorev" class="form-control" placeholder="Güvenlik, Temizlik..." required>
          </div>
          <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save me-1"></i>Kaydet</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul me-1"></i> Personel Listesi</span>
        <input type="text" id="aramaKutusu" class="form-control form-control-sm" style="width:240px"
          placeholder="🔍 Ad, soyad veya görev ile ara..." onkeyup="tabloAra()">
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead><tr><th>#</th><th>Adı Soyadı</th><th>Blok</th><th>Görev</th><th>Telefon</th><th style="width:100px">İşlem</th></tr></thead>
          <tbody id="tabloBody">
            <?php if (empty($liste)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">Kayıt bulunamadı.</td></tr>
            <?php else: foreach ($liste as $p): ?>
            <tr>
              <td><?= $p['personel_id'] ?></td>
              <td><?= htmlspecialchars($p['adi'] . ' ' . $p['soyadi']) ?></td>
              <td><?= htmlspecialchars($p['blok_adi']) ?></td>
              <td><?= htmlspecialchars($p['gorev']) ?></td>
              <td><?= htmlspecialchars($p['telefon']) ?></td>
              <td>
                <button class="btn btn-sm btn-warning me-1"
                  onclick="guncelle(<?= htmlspecialchars(json_encode($p)) ?>)">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" class="d-inline"
                  onsubmit="return confirm('Personeli silmek istiyor musunuz?')">
                  <input type="hidden" name="islem"       value="sil">
                  <input type="hidden" name="personel_id" value="<?= $p['personel_id'] ?>">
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

<div class="modal fade" id="modalGuncelle" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="islem"       value="guncelle">
        <input type="hidden" name="personel_id" id="g_id">
        <div class="modal-header">
          <h5 class="modal-title">Personel Güncelle</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">Blok</label>
            <select name="blok_id" id="g_blok_id" class="form-select">
              <?php foreach($bloklar as $b): ?>
                <option value="<?= $b['blok_id'] ?>"><?= htmlspecialchars($b['blok_adi']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2"><label class="form-label">Adı</label><input type="text" name="adi" id="g_adi" class="form-control"></div>
          <div class="mb-2"><label class="form-label">Soyadı</label><input type="text" name="soyadi" id="g_soyadi" class="form-control"></div>
          <div class="mb-2"><label class="form-label">Telefon</label><input type="text" name="telefon" id="g_telefon" class="form-control" maxlength="11" pattern="\d{11}"></div>
          <div class="mb-2"><label class="form-label">Görev</label><input type="text" name="gorev" id="g_gorev" class="form-control"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
          <button type="submit" class="btn btn-primary">Güncelle</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
function tabloAra() {
  const q = document.getElementById('aramaKutusu').value.toLowerCase();
  document.querySelectorAll('#tabloBody tr').forEach(tr => {
    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}

function guncelle(p) {
  document.getElementById('g_id').value      = p.personel_id;
  document.getElementById('g_blok_id').value = p.blok_id;
  document.getElementById('g_adi').value     = p.adi;
  document.getElementById('g_soyadi').value  = p.soyadi;
  document.getElementById('g_telefon').value = p.telefon;
  document.getElementById('g_gorev').value   = p.gorev;
  new bootstrap.Modal(document.getElementById('modalGuncelle')).show();
}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
