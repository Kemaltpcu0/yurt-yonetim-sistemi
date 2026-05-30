<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// ENUM degerlerini ekranda Turkce gostermek icin yardimci fonksiyonlar
function trOdaTipi($v) {
    $map = [
        'Tek Kisilik'  => 'Tek Kişilik',
        'Cift Kisilik' => 'Çift Kişilik',
        'Uc Kisilik'   => 'Üç Kişilik',
    ];
    return $map[$v] ?? $v;
}
function trOdemeTuru($v) {
    $map = [
        'Nakit'           => 'Nakit',
        'Kredi Karti'     => 'Kredi Kartı',
        'Banka Transferi' => 'Banka Transferi',
    ];
    return $map[$v] ?? $v;
}


$aktifSayfa = basename($_SERVER['PHP_SELF'], '.php');

$mesaj  = $_SESSION['mesaj']  ?? null;
$mesajT = $_SESSION['mesajT'] ?? 'success';
unset($_SESSION['mesaj'], $_SESSION['mesajT']);

// index.php kök klasörde, ui/*.php alt klasörde — her ikisi için doğru yolu belirle
$inUI = strpos($_SERVER['PHP_SELF'], '/ui/') !== false;
$anasayfa = $inUI ? '../index.php' : 'index.php';
$uiBase   = $inUI ? '' : 'ui/';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Yurt Yönetim Sistemi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    body { background: #f4f6f9; }
    .sidebar { min-height: 100vh; background: #1a3a5c; padding-top: 20px; }
    .sidebar .nav-link { color: #cdd8e3; border-radius: 6px; margin: 2px 8px; padding: 10px 16px; font-size: 14px; }
    .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #2e6da4; color: #fff; }
    .sidebar .nav-link i { margin-right: 8px; }
    .brand { color: #fff; font-size: 16px; font-weight: 700; text-align: center; padding: 10px 16px 20px; border-bottom: 1px solid #2e4f6e; margin-bottom: 10px; }
    .main-content { padding: 28px 32px; }
    .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.07); }
    .card-header { background: #fff; border-bottom: 2px solid #e9ecef; border-radius: 12px 12px 0 0 !important; font-weight: 600; font-size: 15px; }
    .table thead th { background: #f0f4f8; font-size: 13px; border-top: none; }
    .btn-sm { font-size: 12px; }
    .form-label { font-size: 13px; font-weight: 500; }
    .section-title { font-size: 22px; font-weight: 700; color: #1a3a5c; margin-bottom: 6px; }
    .section-sub { color: #888; font-size: 13px; margin-bottom: 22px; }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <div class="col-md-2 px-0 sidebar">
      <div class="brand"><i class="bi bi-building"></i> Yurt Yönetimi</div>
      <nav class="nav flex-column">
        <a class="nav-link <?= $aktifSayfa==='index'?'active':'' ?>" href="<?= $anasayfa ?>">
          <i class="bi bi-speedometer2"></i> Anasayfa
        </a>
        <a class="nav-link <?= $aktifSayfa==='bloklar'?'active':'' ?>" href="<?= $uiBase ?>bloklar.php">
          <i class="bi bi-buildings"></i> Bloklar
        </a>
        <a class="nav-link <?= $aktifSayfa==='odalar'?'active':'' ?>" href="<?= $uiBase ?>odalar.php">
          <i class="bi bi-door-open"></i> Odalar
        </a>
        <a class="nav-link <?= $aktifSayfa==='personel'?'active':'' ?>" href="<?= $uiBase ?>personel.php">
          <i class="bi bi-person-badge"></i> Personel
        </a>
        <a class="nav-link <?= $aktifSayfa==='ogrenciler'?'active':'' ?>" href="<?= $uiBase ?>ogrenciler.php">
          <i class="bi bi-mortarboard"></i> Öğrenciler
        </a>
        <a class="nav-link <?= $aktifSayfa==='kayitlar'?'active':'' ?>" href="<?= $uiBase ?>kayitlar.php">
          <i class="bi bi-journal-check"></i> Kayıtlar
        </a>
        <a class="nav-link <?= $aktifSayfa==='odemeler'?'active':'' ?>" href="<?= $uiBase ?>odemeler.php">
          <i class="bi bi-cash-coin"></i> Ödemeler
        </a>
      </nav>
    </div>
    <div class="col-md-10 main-content">
      <?php if ($mesaj): ?>
        <div class="alert alert-<?= $mesajT === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
          <?= htmlspecialchars($mesaj) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>
