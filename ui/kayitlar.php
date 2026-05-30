<?php
// PRESENTATION LAYER (UI) - Kayıtlar
session_start();
require_once __DIR__ . '/../bl/BusinessLayer.php';

$bl = new KayitBL();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = $_POST['islem'] ?? '';
    try {
        if ($islem === 'ekle')         $sonuc = $bl->ekle($_POST);
        elseif ($islem === 'guncelle') $sonuc = $bl->guncelle($_POST);
        elseif ($islem === 'sil')      $sonuc = $bl->sil((int)$_POST['kayit_id']);
        else $sonuc = ['basari' => false, 'mesaj' => 'Geçersiz işlem.'];
    } catch (Exception $e) {
        $sonuc = ['basari' => false, 'mesaj' => 'Hata: ' . $e->getMessage()];
    }
    $_SESSION['mesaj']  = $sonuc['mesaj'];
    $_SESSION['mesajT'] = $sonuc['basari'] ? 'success' : 'danger';
    header('Location: kayitlar.php');
    exit;
}

$liste      = $bl->listele();
$ogrenciler = $bl->ogrenciListele();
$odalar     = $bl->odaListele();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="section-title"><i class="bi bi-journal-check me-2"></i>Kayıtlar</div>
<div class="section-sub">Öğrenci oda kayıtlarını buradan yönetebilirsiniz.</div>

<div class="row g-3">
  <!-- EKLEME FORMU -->
  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Yeni Kayıt Ekle</div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="islem" value="ekle">
          <div class="mb-2">
            <label class="form-label">Öğrenci <span class="text-danger">*</span></label>
            <select name="ogrenci_id" class="form-select" required>
              <option value="">-- Seçiniz --</option>
              <?php foreach($ogrenciler as $o): ?>
                <option value="<?= $o['ogrenci_id'] ?>">
                  <?= htmlspecialchars($o['ad'] . ' ' . $o['soyad']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2">
            <label class="form-label">Oda <span class="text-danger">*</span></label>
            <select name="oda_id" class="form-select" required>
              <option value="">-- Seçiniz --</option>
              <?php foreach($odalar as $o):
                $dolu = (int)($o['dolu_kisi'] ?? 0);
                $kap  = (int)$o['kapasite'];
                $doluMu = $dolu >= $kap;
              ?>
                <option value="<?= $o['oda_id'] ?>" <?= $doluMu ? 'disabled' : '' ?>>
                  <?= htmlspecialchars($o['blok_adi'] . ' - ' . $o['oda_no'] . ' (' . trOdaTipi($o['oda_tipi']) . ')') ?>
                  — <?= $dolu ?>/<?= $kap ?><?= $doluMu ? ' DOLU' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Giriş Tarihi <span class="text-danger">*</span></label>
            <input type="date" name="giris_tarihi" class="form-control"
              value="<?= date('Y-m-d') ?>" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-save me-1"></i>Kaydet
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- LİSTE -->
  <div class="col-md-8">
    <div class="card">
      <div class="card-header"><i class="bi bi-list-ul me-1"></i> Kayıt Listesi</div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th>#</th><th>Öğrenci</th><th>Blok / Oda</th><th>Oda Tipi</th>
              <th>Giriş</th><th>Çıkış</th><th>Durum</th>
              <th style="width:110px">İşlem</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($liste)): ?>
              <tr><td colspan="8" class="text-center text-muted py-4">Kayıt bulunamadı.</td></tr>
            <?php else: foreach ($liste as $k): ?>
            <tr>
              <td><?= $k['kayit_id'] ?></td>
              <td><?= htmlspecialchars($k['ogrenci_ad_soyad']) ?></td>
              <td><?= htmlspecialchars($k['blok_adi'] . ' / ' . $k['oda_no']) ?></td>
              <td>
                <?php if (!empty($k['oda_tipi'])): ?>
                  <span class="badge bg-info text-dark"><?= htmlspecialchars(trOdaTipi($k['oda_tipi'])) ?></span>
                <?php else: ?>
                  <span class="badge bg-secondary">-</span>
                <?php endif; ?>
              </td>
              <td><?= htmlspecialchars($k['giris_tarihi']) ?></td>
              <td><?= htmlspecialchars($k['cikis_tarihi'] ?? '-') ?></td>
              <td>
                <span class="badge <?= $k['durum']==='Aktif' ? 'bg-success' : 'bg-secondary' ?>">
                  <?= $k['durum'] ?>
                </span>
              </td>
              <td>
                <button class="btn btn-sm btn-warning me-1"
                  onclick="guncelle(<?= htmlspecialchars(json_encode($k)) ?>)">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" class="d-inline"
                  onsubmit="return confirm('Kaydı silmek istiyor musunuz?')">
                  <input type="hidden" name="islem"    value="sil">
                  <input type="hidden" name="kayit_id" value="<?= $k['kayit_id'] ?>">
                  <button type="submit" class="btn btn-sm btn-danger">
                    <i class="bi bi-trash"></i>
                  </button>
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
        <input type="hidden" name="islem"    value="guncelle">
        <input type="hidden" name="kayit_id" id="g_id">
        <div class="modal-header">
          <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Kayıt Güncelle</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Oda <span class="text-danger">*</span></label>
            <select name="oda_id" id="g_oda_id" class="form-select" required>
              <option value="">-- Seçiniz --</option>
              <?php foreach($odalar as $o):
                $dolu = (int)($o['dolu_kisi'] ?? 0);
                $kap  = (int)$o['kapasite'];
              ?>
                <option value="<?= $o['oda_id'] ?>">
                  <?= htmlspecialchars($o['blok_adi'] . ' - ' . $o['oda_no'] . ' (' . trOdaTipi($o['oda_tipi']) . ')') ?>
                  — <?= $dolu ?>/<?= $kap ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Çıkış Tarihi</label>
            <input type="date" name="cikis_tarihi" id="g_cikis" class="form-control">
            <small class="text-muted">Çıkış yapılmıyorsa boş bırakınız.</small>
          </div>
          <div class="mb-3">
            <label class="form-label">Durum</label>
            <select name="durum" id="g_durum" class="form-select">
              <option value="Aktif">Aktif</option>
              <option value="Pasif">Pasif</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i>Güncelle
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function guncelle(k) {
  document.getElementById('g_id').value    = k.kayit_id;
  document.getElementById('g_oda_id').value = k.oda_id || '';
  document.getElementById('g_cikis').value = k.cikis_tarihi || '';
  document.getElementById('g_durum').value = k.durum;
  new bootstrap.Modal(document.getElementById('modalGuncelle')).show();
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
