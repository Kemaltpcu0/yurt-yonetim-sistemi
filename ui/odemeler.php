<?php
// PRESENTATION LAYER (UI) - Ödemeler
session_start();
require_once __DIR__ . '/../bl/BusinessLayer.php';

$bl = new OdemeBL();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = $_POST['islem'] ?? '';
    try {
        if ($islem === 'ekle')         $sonuc = $bl->ekle($_POST);
        elseif ($islem === 'guncelle') $sonuc = $bl->guncelle($_POST);
        elseif ($islem === 'sil')      $sonuc = $bl->sil((int)$_POST['odeme_id']);
        else $sonuc = ['basari' => false, 'mesaj' => 'Geçersiz işlem.'];
    } catch (Exception $e) {
        $sonuc = ['basari' => false, 'mesaj' => 'Hata: ' . $e->getMessage()];
    }
    $_SESSION['mesaj']  = $sonuc['mesaj'];
    $_SESSION['mesajT'] = $sonuc['basari'] ? 'success' : 'danger';
    header('Location: odemeler.php');
    exit;
}

// Oda tipine göre sabit fiyatlar
$fiyatlar = [
    'Tek Kisilik'  => 5000,
    'Cift Kisilik' => 3000,
    'Uc Kisilik'   => 2000,
];

$liste    = $bl->listele();
$kayitlar = $bl->kayitListele(); // artık oda_tipi de dönüyor
$turler   = ['Nakit','Kredi Karti','Banka Transferi'];
$aylar    = ['','Ocak','Şubat','Mart','Nisan','Mayıs','Haziran',
             'Temmuz','Ağustos','Eylül','Ekim','Kasım','Aralık'];

// Kayıt → oda_tipi eşlemesi JS için
$kayitOdaTipi = [];
foreach ($kayitlar as $k) {
    if ($k['durum'] === 'Aktif') {
        $kayitOdaTipi[$k['kayit_id']] = $k['oda_tipi'] ?? '';
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="section-title"><i class="bi bi-cash-coin me-2"></i>Ödemeler</div>
<div class="section-sub">Aylık ödeme takibini buradan yönetebilirsiniz.</div>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Yeni Ödeme Ekle</div>
      <div class="card-body">
        <form method="POST">
          <input type="hidden" name="islem" value="ekle">

          <div class="mb-2">
            <label class="form-label">Kayıt (Öğrenci) <span class="text-danger">*</span></label>
            <select name="kayit_id" id="kayit_id_sel" class="form-select" required onchange="tutarBelirle()">
              <option value="">-- Seçiniz --</option>
              <?php foreach($kayitlar as $k): if($k['durum']==='Aktif'): ?>
                <option value="<?= $k['kayit_id'] ?>"
                  data-odatipi="<?= htmlspecialchars($k['oda_tipi'] ?? '') ?>">
                  #<?= $k['kayit_id'] ?> - <?= htmlspecialchars($k['ogrenci_ad_soyad']) ?>
                  (<?= htmlspecialchars($k['blok_adi'].'/'.$k['oda_no']) ?>
                   — <?= htmlspecialchars(trOdaTipi($k['oda_tipi'] ?? '')) ?>)
                </option>
              <?php endif; endforeach; ?>
            </select>
          </div>

          <div class="mb-2">
            <label class="form-label">Ödeme Tarihi <span class="text-danger">*</span></label>
            <input type="date" name="odeme_tarihi" id="odeme_tarihi_inp"
              class="form-control" value="<?= date('Y-m-d') ?>" required
              onchange="tarihtenAyBelirle()">
          </div>

          <div class="mb-2">
            <label class="form-label">Tutar (₺)</label>
            <input type="number" step="0.01" name="tutar" id="tutar_input"
              class="form-control bg-light" readonly>
            <small class="text-muted">Oda tipine göre otomatik belirlenir.</small>
          <div id="tutar_uyari" class="text-danger small mt-1" style="display:none">
            ⚠ Bu odanın tipi girilmemiş. Önce Odalar sayfasından oda tipini güncelleyiniz.
          </div>
          </div>

          <div class="mb-2">
            <label class="form-label">Ödeme Türü <span class="text-danger">*</span></label>
            <select name="odeme_turu" class="form-select" required>
              <option value="">-- Seçiniz --</option>
              <?php foreach($turler as $t): ?>
                <option value="<?= $t ?>"><?= trOdemeTuru($t) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Ay</label>
            <input type="text" id="ay_goster" class="form-control bg-light" readonly
              value="<?= $aylar[(int)date('n')] ?>">
            <input type="hidden" name="ay" id="ay_hidden" value="<?= date('n') ?>">
            <small class="text-muted">Ödeme tarihinden otomatik belirlenir.</small>
          </div>

          <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save me-1"></i>Kaydet</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Fiyat Tablosu -->
  <div class="col-md-4 col-lg-3">
    <div class="card">
      <div class="card-header"><i class="bi bi-tag me-1"></i> Oda Ücret Tablosu</div>
      <div class="card-body p-0">
        <table class="table table-sm mb-0">
          <thead><tr><th>Oda Tipi</th><th>Aylık Ücret</th></tr></thead>
          <tbody>
            <?php foreach($fiyatlar as $tip => $fiyat): ?>
            <tr>
              <td><?= trOdaTipi($tip) ?></td>
              <td class="fw-bold"><?= number_format($fiyat,0,',','.') ?> ₺</td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Ödeme Listesi -->
  <div class="col-12">
    <div class="card">
      <div class="card-header"><i class="bi bi-list-ul me-1"></i> Ödeme Listesi</div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead>
            <tr><th>#</th><th>Öğrenci</th><th>Blok/Oda</th><th>Tarih</th><th>Tutar</th><th>Tür</th><th>Ay</th><th style="width:100px">İşlem</th></tr>
          </thead>
          <tbody>
            <?php if (empty($liste)): ?>
              <tr><td colspan="8" class="text-center text-muted py-4">Kayıt bulunamadı.</td></tr>
            <?php else: foreach ($liste as $o): ?>
            <tr>
              <td><?= $o['odeme_id'] ?></td>
              <td><?= htmlspecialchars($o['ogrenci_ad_soyad']) ?></td>
              <td><?= htmlspecialchars($o['blok_adi'].'/'.$o['oda_no']) ?></td>
              <td><?= htmlspecialchars($o['odeme_tarihi']) ?></td>
              <td class="fw-bold text-success"><?= number_format($o['tutar'],2,',','.') ?> ₺</td>
              <td><span class="badge bg-primary"><?= htmlspecialchars(trOdemeTuru($o['odeme_turu'])) ?></span></td>
              <td><?= $aylar[(int)$o['ay']] ?></td>
              <td>
                <button class="btn btn-sm btn-warning me-1"
                  onclick="guncelle(<?= htmlspecialchars(json_encode($o)) ?>)">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" class="d-inline"
                  onsubmit="return confirm('Ödemeyi silmek istiyor musunuz?')">
                  <input type="hidden" name="islem"    value="sil">
                  <input type="hidden" name="odeme_id" value="<?= $o['odeme_id'] ?>">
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
        <input type="hidden" name="islem"    value="guncelle">
        <input type="hidden" name="odeme_id" id="g_id">
        <div class="modal-header">
          <h5 class="modal-title">Ödeme Güncelle</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-2">
          <div class="col-6">
            <label class="form-label">Ödeme Tarihi</label>
            <input type="date" name="odeme_tarihi" id="g_tarih" class="form-control" required
              onchange="modalTarihtenAy()">
          </div>
          <div class="col-6">
            <label class="form-label">Tutar (₺)</label>
            <input type="number" step="0.01" name="tutar" id="g_tutar" class="form-control bg-light" readonly>
          </div>
          <div class="col-6">
            <label class="form-label">Ödeme Türü</label>
            <select name="odeme_turu" id="g_tur" class="form-select" required>
              <?php foreach($turler as $t): ?>
                <option value="<?= $t ?>"><?= trOdemeTuru($t) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label">Ay</label>
            <input type="text" id="g_ay_goster" class="form-control bg-light" readonly>
            <input type="hidden" name="ay" id="g_ay">
          </div>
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
const fiyatlar = <?= json_encode($fiyatlar, JSON_UNESCAPED_UNICODE) ?>;

function tutarBelirle() {
  const sel = document.getElementById('kayit_id_sel');
  const odaTipi = sel.options[sel.selectedIndex]?.dataset.odatipi || '';
  const tutar = fiyatlar[odaTipi] || 0;
  document.getElementById('tutar_input').value = tutar;
  const uyari = document.getElementById('tutar_uyari');
  if (sel.value && tutar === 0) {
    uyari.style.display = 'block';
  } else {
    uyari.style.display = 'none';
  }
}

const ayAdlari = <?= json_encode(array_values($aylar), JSON_UNESCAPED_UNICODE) ?>;

function tarihtenAyBelirle() {
  const tarih = document.getElementById('odeme_tarihi_inp').value;
  if (!tarih) return;
  const ay = new Date(tarih).getMonth() + 1;
  document.getElementById('ay_hidden').value  = ay;
  document.getElementById('ay_goster').value  = ayAdlari[ay];
}

function modalTarihtenAy() {
  const tarih = document.getElementById('g_tarih').value;
  if (!tarih) return;
  const ay = new Date(tarih).getMonth() + 1;
  document.getElementById('g_ay').value       = ay;
  document.getElementById('g_ay_goster').value = ayAdlari[ay];
}

function guncelle(o) {
  document.getElementById('g_id').value    = o.odeme_id;
  document.getElementById('g_tarih').value = o.odeme_tarihi;
  document.getElementById('g_tutar').value = o.tutar;
  document.getElementById('g_tur').value   = o.odeme_turu;
  document.getElementById('g_ay').value    = o.ay;
  document.getElementById('g_ay_goster').value = ayAdlari[parseInt(o.ay)] || '';
  new bootstrap.Modal(document.getElementById('modalGuncelle')).show();
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
