<?php
// PRESENTATION LAYER (UI) - Odalar
session_start();
require_once __DIR__ . '/../bl/BusinessLayer.php';

$bl = new OdaBL();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = $_POST['islem'] ?? '';
    try {
        if ($islem === 'ekle')         $sonuc = $bl->ekle($_POST);
        elseif ($islem === 'guncelle') $sonuc = $bl->guncelle($_POST);
        elseif ($islem === 'sil')      $sonuc = $bl->sil((int)$_POST['oda_id']);
        else $sonuc = ['basari' => false, 'mesaj' => 'Geçersiz işlem.'];
    } catch (Exception $e) {
        $sonuc = ['basari' => false, 'mesaj' => 'Hata: ' . $e->getMessage()];
    }
    $_SESSION['mesaj']  = $sonuc['mesaj'];
    $_SESSION['mesajT'] = $sonuc['basari'] ? 'success' : 'danger';
    header('Location: odalar.php');
    exit;
}

$liste   = $bl->listele();
$bloklar = $bl->blokListele();

// Oda tipi → kapasite eşleşmesi
$tipler = [
    'Tek Kisilik'  => 1,
    'Cift Kisilik' => 2,
    'Uc Kisilik'   => 3,
];

// Blok bilgilerini JS için hazırla (kat_sayisi dahil)
$bloklarJson = json_encode(array_column($bloklar, null, 'blok_id'), JSON_UNESCAPED_UNICODE);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="section-title"><i class="bi bi-door-open me-2"></i>Odalar</div>
<div class="section-sub">Oda bilgilerini buradan yönetebilirsiniz.</div>

<div class="row g-3">
  <!-- EKLEME FORMU -->
  <div class="col-md-4">
    <div class="card">
      <div class="card-header"><i class="bi bi-plus-circle me-1"></i> Yeni Oda Ekle</div>
      <div class="card-body">
        <form method="POST" id="formEkle">
          <input type="hidden" name="islem"    value="ekle">
          <input type="hidden" name="kapasite" id="kapasite_ekle" value="1">

          <div class="mb-2">
            <label class="form-label">Blok <span class="text-danger">*</span></label>
            <select name="blok_id" id="blok_id_ekle" class="form-select" required onchange="blokKatGuncelle('ekle')">
              <option value="">-- Seçiniz --</option>
              <?php foreach($bloklar as $b): ?>
                <option value="<?= $b['blok_id'] ?>" data-kat="<?= $b['kat_sayisi'] ?>">
                  <?= htmlspecialchars($b['blok_adi']) ?> (<?= $b['kat_sayisi'] ?> kat)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-2">
            <label class="form-label">Oda No <span class="text-danger">*</span></label>
            <input type="text" name="oda_no" class="form-control" placeholder="101" required>
          </div>

          <div class="mb-2">
            <label class="form-label">Kat <span class="text-danger">*</span>
              <small class="text-muted" id="kat_bilgi_ekle"></small>
            </label>
            <input type="number" name="kat" id="kat_ekle" class="form-control" min="0" max="999" value="1" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Oda Tipi <span class="text-danger">*</span></label>
            <select name="oda_tipi" id="oda_tipi_ekle" class="form-select" required onchange="odaTipiDegis('ekle')">
              <option value="">-- Seçiniz --</option>
              <?php foreach($tipler as $tip => $kap): ?>
                <option value="<?= $tip ?>" data-kapasite="<?= $kap ?>">
                  <?= trOdaTipi($tip) ?> (<?= $kap ?> kişi)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="alert alert-info py-2 small mb-3" id="kapasite_goster_ekle" style="display:none">
            <i class="bi bi-info-circle me-1"></i> Kapasite: <strong id="kapasite_text_ekle"></strong> kişi
          </div>

          <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save me-1"></i>Kaydet</button>
        </form>
      </div>
    </div>
  </div>

  <!-- LİSTE -->
  <div class="col-md-8">
    <div class="card">
      <div class="card-header"><i class="bi bi-list-ul me-1"></i> Oda Listesi</div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th>#</th><th>Blok</th><th>Oda No</th><th>Kat</th>
              <th>Doluluk</th><th>Tip</th><th style="width:100px">İşlem</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($liste)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">Kayıt bulunamadı.</td></tr>
            <?php else: foreach ($liste as $o): ?>
            <tr>
              <td><?= $o['oda_id'] ?></td>
              <td><?= htmlspecialchars($o['blok_adi']) ?></td>
              <td><?= htmlspecialchars($o['oda_no']) ?></td>
              <td><?= $o['kat'] ?></td>
              <td>
                <?php
                  $dolu = (int)($o['dolu_kisi'] ?? 0);
                  $kap  = (int)$o['kapasite'];
                  $yuzde = $kap > 0 ? round($dolu / $kap * 100) : 0;
                  $renk = $dolu >= $kap ? 'bg-danger' : ($dolu > 0 ? 'bg-warning' : 'bg-success');
                ?>
                <div class="d-flex align-items-center gap-2">
                  <div class="progress flex-grow-1" style="height:14px; min-width:70px">
                    <div class="progress-bar <?= $renk ?>"
                         style="width:<?= $yuzde ?>%"></div>
                  </div>
                  <span class="small fw-bold <?= $dolu>=$kap?'text-danger':'' ?>">
                    <?= $dolu ?>/<?= $kap ?>
                  </span>
                </div>
              </td>
              <td>
                <?php if (!empty($o['oda_tipi'])): ?>
                  <span class="badge bg-info text-dark"><?= htmlspecialchars(trOdaTipi($o['oda_tipi'])) ?></span>
                <?php else: ?>
                  <span class="badge bg-danger">Tip Girilmemiş</span>
                <?php endif; ?>
              </td>
              <td>
                <button class="btn btn-sm btn-warning me-1"
                  onclick="guncelle(<?= htmlspecialchars(json_encode($o)) ?>)">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" class="d-inline"
                  onsubmit="return confirm('Bu odayı silmek istiyor musunuz?')">
                  <input type="hidden" name="islem"  value="sil">
                  <input type="hidden" name="oda_id" value="<?= $o['oda_id'] ?>">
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
        <input type="hidden" name="oda_id"   id="g_oda_id">
        <input type="hidden" name="kapasite" id="g_kapasite">
        <div class="modal-header">
          <h5 class="modal-title">Oda Güncelle</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-2">
          <div class="col-12">
            <label class="form-label">Blok</label>
            <select name="blok_id" id="g_blok_id" class="form-select" onchange="blokKatGuncelle('g')">
              <?php foreach($bloklar as $b): ?>
                <option value="<?= $b['blok_id'] ?>" data-kat="<?= $b['kat_sayisi'] ?>">
                  <?= htmlspecialchars($b['blok_adi']) ?> (<?= $b['kat_sayisi'] ?> kat)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label">Oda No</label>
            <input type="text" name="oda_no" id="g_oda_no" class="form-control" required>
          </div>
          <div class="col-6">
            <label class="form-label">Kat <small class="text-muted" id="kat_bilgi_g"></small></label>
            <input type="number" name="kat" id="g_kat" class="form-control" min="0" required>
          </div>
          <div class="col-12">
            <label class="form-label">Oda Tipi</label>
            <select name="oda_tipi" id="g_oda_tipi" class="form-select" onchange="odaTipiDegis('g')">
              <?php foreach($tipler as $tip => $kap): ?>
                <option value="<?= $tip ?>" data-kapasite="<?= $kap ?>"><?= trOdaTipi($tip) ?> (<?= $kap ?> kişi)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12">
            <div class="alert alert-info py-2 small mb-0">
              <i class="bi bi-info-circle me-1"></i> Kapasite: <strong id="g_kapasite_text"></strong> kişi
            </div>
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
const bloklar = <?= $bloklarJson ?>;
const tipiKapasite = <?= json_encode(array_combine(array_keys($tipler), array_values($tipler))) ?>;

// Blok değişince kat max'ını güncelle
function blokKatGuncelle(prefix) {
  const sel = document.getElementById(prefix === 'ekle' ? 'blok_id_ekle' : 'g_blok_id');
  const katInput = document.getElementById(prefix === 'ekle' ? 'kat_ekle' : 'g_kat');
  const bilgi = document.getElementById('kat_bilgi_' + prefix);
  const blokId = sel.value;
  if (!blokId) return;
  const kat = sel.options[sel.selectedIndex].dataset.kat;
  katInput.max = kat;
  katInput.value = Math.min(katInput.value || 1, kat);
  bilgi.textContent = '(max: ' + kat + ')';
}

// Oda tipi değişince kapasite güncelle
function odaTipiDegis(prefix) {
  const sel = document.getElementById(prefix === 'ekle' ? 'oda_tipi_ekle' : 'g_oda_tipi');
  const kap = sel.options[sel.selectedIndex]?.dataset.kapasite || 0;
  if (prefix === 'ekle') {
    document.getElementById('kapasite_ekle').value = kap;
    document.getElementById('kapasite_text_ekle').textContent = kap;
    document.getElementById('kapasite_goster_ekle').style.display = kap ? 'block' : 'none';
  } else {
    document.getElementById('g_kapasite').value = kap;
    document.getElementById('g_kapasite_text').textContent = kap;
  }
}

function guncelle(o) {
  document.getElementById('g_oda_id').value  = o.oda_id;
  document.getElementById('g_oda_no').value  = o.oda_no;
  document.getElementById('g_kat').value     = o.kat;
  document.getElementById('g_blok_id').value = o.blok_id;
  document.getElementById('g_oda_tipi').value = o.oda_tipi;
  document.getElementById('g_kapasite').value = o.kapasite;
  document.getElementById('g_kapasite_text').textContent = o.kapasite;
  blokKatGuncelle('g');
  new bootstrap.Modal(document.getElementById('modalGuncelle')).show();
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
