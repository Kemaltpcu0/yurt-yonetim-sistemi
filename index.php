<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/bl/BusinessLayer.php';

$bloklar    = (new BlokBL())->listele();
$odalar     = (new OdaBL())->listele();
$ogrenciler = (new OgreciBL())->listele();
$kayitlar   = (new KayitBL())->listele();
$odemeler   = (new OdemeBL())->listele();

$aktifKayit = array_filter($kayitlar, fn($k) => $k['durum'] === 'Aktif');
$toplamOdeme = array_sum(array_column($odemeler, 'tutar'));
?>

<div class="section-title">Anasayfa</div>
<div class="section-sub">Yurt Yönetim Sistemine Hoş Geldiniz</div>

<div class="row g-3 mb-4">
  <div class="col-md-2">
    <div class="card text-center p-3">
      <i class="bi bi-buildings fs-2 text-primary"></i>
      <div class="fs-1 fw-bold"><?= count($bloklar) ?></div>
      <div class="text-muted small">Blok</div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card text-center p-3">
      <i class="bi bi-door-open fs-2 text-success"></i>
      <div class="fs-1 fw-bold"><?= count($odalar) ?></div>
      <div class="text-muted small">Oda</div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card text-center p-3">
      <i class="bi bi-mortarboard fs-2 text-warning"></i>
      <div class="fs-1 fw-bold"><?= count($ogrenciler) ?></div>
      <div class="text-muted small">Öğrenci</div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card text-center p-3">
      <i class="bi bi-journal-check fs-2 text-info"></i>
      <div class="fs-1 fw-bold"><?= count($aktifKayit) ?></div>
      <div class="text-muted small">Aktif Kayıt</div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card text-center p-3">
      <i class="bi bi-person-badge fs-2 text-secondary"></i>
      <div class="fs-1 fw-bold"><?= count((new PersonelBL())->listele()) ?></div>
      <div class="text-muted small">Personel</div>
    </div>
  </div>
  <div class="col-md-2">
    <div class="card text-center p-3">
      <i class="bi bi-cash-coin fs-2 text-danger"></i>
      <div class="fw-bold fs-6 mt-2"><?= number_format($toplamOdeme, 2, ',', '.') ?> ₺</div>
      <div class="text-muted small">Toplam Ödeme</div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header"><i class="bi bi-journal-check me-2"></i>Son Kayıtlar</div>
      <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
          <thead><tr><th>Öğrenci</th><th>Blok / Oda</th><th>Giriş</th><th>Durum</th></tr></thead>
          <tbody>
            <?php foreach(array_slice($kayitlar, 0, 8) as $k): ?>
            <tr>
              <td><?= htmlspecialchars($k['ogrenci_ad_soyad']) ?></td>
              <td><?= htmlspecialchars($k['blok_adi']) ?> / <?= htmlspecialchars($k['oda_no']) ?></td>
              <td><?= htmlspecialchars($k['giris_tarihi']) ?></td>
              <td>
                <span class="badge <?= $k['durum']==='Aktif' ? 'bg-success' : 'bg-secondary' ?>">
                  <?= $k['durum'] ?>
                </span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-header"><i class="bi bi-cash-coin me-2"></i>Son Ödemeler</div>
      <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
          <thead><tr><th>Öğrenci</th><th>Tutar</th><th>Tür</th><th>Tarih</th></tr></thead>
          <tbody>
            <?php foreach(array_slice($odemeler, 0, 8) as $o): ?>
            <tr>
              <td><?= htmlspecialchars($o['ogrenci_ad_soyad']) ?></td>
              <td><?= number_format($o['tutar'],2,',','.') ?> ₺</td>
              <td><span class="badge bg-primary"><?= htmlspecialchars(trOdemeTuru($o['odeme_turu'])) ?></span></td>
              <td><?= htmlspecialchars($o['odeme_tarihi']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
