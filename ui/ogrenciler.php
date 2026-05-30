<?php
// PRESENTATION LAYER (UI) - Öğrenciler
session_start();
require_once __DIR__ . '/../bl/BusinessLayer.php';

$bl = new OgreciBL();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = $_POST['islem'] ?? '';
    try {
        if ($islem === 'ekle')         $sonuc = $bl->ekle($_POST);
        elseif ($islem === 'guncelle') $sonuc = $bl->guncelle($_POST);
        elseif ($islem === 'sil')      $sonuc = $bl->sil((int)$_POST['ogrenci_id']);
        else $sonuc = ['basari' => false, 'mesaj' => 'Geçersiz işlem.'];
    } catch (Exception $e) {
        $sonuc = ['basari' => false, 'mesaj' => 'Hata: ' . $e->getMessage()];
    }
    $_SESSION['mesaj']  = $sonuc['mesaj'];
    $_SESSION['mesajT'] = $sonuc['basari'] ? 'success' : 'danger';
    header('Location: ogrenciler.php');
    exit;
}

$liste = $bl->listele();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="section-title"><i class="bi bi-mortarboard me-2"></i>Öğrenciler</div>
<div class="section-sub">Öğrenci bilgilerini buradan yönetebilirsiniz.</div>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Yeni Öğrenci Ekle</div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="islem" value="ekle">
          <div class="mb-2"><label class="form-label">Ad</label><input type="text" name="ad" class="form-control" required></div>
          <div class="mb-2"><label class="form-label">Soyad</label><input type="text" name="soyad" class="form-control" required></div>
          <div class="mb-2">
            <label class="form-label">TC No</label>
            <input type="text" name="tc_no" class="form-control" maxlength="11" pattern="\d{11}" placeholder="11 haneli TC" required>
          </div>
          <div class="mb-2"><label class="form-label">Bölüm</label><input type="text" name="bolum" class="form-control" required></div>
          <div class="mb-2"><label class="form-label">Telefon</label><input type="text" name="telefon" class="form-control" maxlength="11" pattern="\d{11}" placeholder="11 haneli telefon" required></div>
          <div class="mb-3"><label class="form-label">E-posta</label><input type="email" name="email" class="form-control" required></div>
          <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save me-1"></i>Kaydet</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul me-1"></i> Öğrenci Listesi</span>
        <input type="text" id="aramaKutusu" class="form-control form-control-sm" style="width:240px"
          placeholder="🔍 Ad, soyad veya TC ile ara..." onkeyup="tabloAra()">
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead><tr><th>#</th><th>Ad Soyad</th><th>TC No</th><th>Bölüm</th><th>Telefon</th><th>E-posta</th><th style="width:100px">İşlem</th></tr></thead>
          <tbody id="tabloBody">
            <?php if (empty($liste)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">Kayıt bulunamadı.</td></tr>
            <?php else: foreach ($liste as $o): ?>
            <tr>
              <td><?= $o['ogrenci_id'] ?></td>
              <td><?= htmlspecialchars($o['ad'] . ' ' . $o['soyad']) ?></td>
              <td><?= htmlspecialchars($o['tc_no']) ?></td>
              <td><?= htmlspecialchars($o['bolum']) ?></td>
              <td><?= htmlspecialchars($o['telefon'] ?? '-') ?></td>
              <td><?= htmlspecialchars($o['email'] ?? '-') ?></td>
              <td>
                <button class="btn btn-sm btn-warning me-1"
                  onclick="guncelle(<?= htmlspecialchars(json_encode($o)) ?>)">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" class="d-inline"
                  onsubmit="return confirm('Öğrenciyi silmek istiyor musunuz?')">
                  <input type="hidden" name="islem"      value="sil">
                  <input type="hidden" name="ogrenci_id" value="<?= $o['ogrenci_id'] ?>">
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
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="islem"      value="guncelle">
        <input type="hidden" name="ogrenci_id" id="g_id">
        <div class="modal-header">
          <h5 class="modal-title">Öğrenci Güncelle</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-2">
          <div class="col-6"><label class="form-label">Ad</label><input type="text" name="ad" id="g_ad" class="form-control"></div>
          <div class="col-6"><label class="form-label">Soyad</label><input type="text" name="soyad" id="g_soyad" class="form-control"></div>
          <div class="col-6"><label class="form-label">TC No</label><input type="text" name="tc_no" id="g_tc" class="form-control" maxlength="11"></div>
          <div class="col-6"><label class="form-label">Bölüm</label><input type="text" name="bolum" id="g_bolum" class="form-control"></div>
          <div class="col-6"><label class="form-label">Telefon</label><input type="text" name="telefon" id="g_tel" class="form-control" maxlength="11" pattern="\d{11}"></div>
          <div class="col-6"><label class="form-label">E-posta</label><input type="email" name="email" id="g_email" class="form-control"></div>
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
  const satirlar = document.querySelectorAll('#tabloBody tr');
  satirlar.forEach(tr => {
    const metin = tr.textContent.toLowerCase();
    tr.style.display = metin.includes(q) ? '' : 'none';
  });
}

function guncelle(o) {
  document.getElementById('g_id').value    = o.ogrenci_id;
  document.getElementById('g_ad').value    = o.ad;
  document.getElementById('g_soyad').value = o.soyad;
  document.getElementById('g_tc').value    = o.tc_no;
  document.getElementById('g_bolum').value = o.bolum;
  document.getElementById('g_tel').value   = o.telefon || '';
  document.getElementById('g_email').value = o.email   || '';
  new bootstrap.Modal(document.getElementById('modalGuncelle')).show();
}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
