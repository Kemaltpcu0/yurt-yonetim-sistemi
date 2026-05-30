<?php
// ============================================================
// BUSINESS LAYER (BL) - İş Kuralları
// Görev: Veriyi doğrula, DAL'a ilet.
//        Buraya SQL kodu YAZILMAZ.
// ============================================================

require_once __DIR__ . '/../dal/BlokDAL.php';
require_once __DIR__ . '/../dal/OdaDAL.php';
require_once __DIR__ . '/../dal/PersonelDAL.php';
require_once __DIR__ . '/../dal/OgrenciDAL.php';
require_once __DIR__ . '/../dal/KayitDAL.php';
require_once __DIR__ . '/../dal/OdemeDAL.php';

// -------------------------------------------------------
// YARDIMCI: MySQL hata kodunu okunabilir mesaja çevirir
function pdoHataMesaji(Exception $e): string {
    $msg = $e->getMessage();
    // Duplicate entry (1062)
    if (strpos($msg, '1062') !== false) {
        if (strpos($msg, 'uq_blok_adi') !== false)    return 'Bu blok adı zaten kayıtlı.';
        if (strpos($msg, 'uq_blok_oda_no') !== false)  return 'Bu blokta aynı oda numarası zaten mevcut.';
        if (strpos($msg, 'uq_tc_no') !== false)        return 'Bu TC kimlik numarası zaten kayıtlı.';
        if (strpos($msg, 'uq_email') !== false)        return 'Bu e-posta adresi zaten kayıtlı.';
        return 'Bu kayıt zaten mevcut.';
    }
    // Foreign key (1451/1452)
    if (strpos($msg, '1451') !== false) return 'Bu kayda bağlı veriler olduğu için silinemez.';
    if (strpos($msg, '1452') !== false) return 'Seçilen ilişkili kayıt bulunamadı.';
    // Trigger signal (45000)
    if (strpos($msg, '45000') !== false) {
        // MySQL hata formatı: "...1644 Oda kapasitesi dolu! ..." 
        // Sondaki gerçek mesajı yakala
        if (preg_match("/message_text\s*=\s*'([^']+)'/i", $msg, $m)) {
            return $m[1];
        }
        if (preg_match("/1644\s+(.+)$/s", $msg, $m)) {
            return trim($m[1]);
        }
        if (preg_match("/45000[^:]*:\s*\d+\s+(.+)$/s", $msg, $m)) {
            return trim($m[1]);
        }
        return 'Oda kapasitesi dolu veya bir iş kuralı ihlal edildi.';
    }
    return 'Veritabanı hatası: ' . $msg;
}



// -------------------------------------------------------
class BlokBL {
    private BlokDAL $dal;
    public function __construct() { $this->dal = new BlokDAL(); }

    public function ekle(array $data): array {
        $blokAdi   = trim($data['blok_adi'] ?? '');
        $katSayisi = (int)($data['kat_sayisi'] ?? 0);

        if (empty($blokAdi))   return ['basari' => false, 'mesaj' => 'Blok adı boş olamaz.'];
        if ($katSayisi < 1)    return ['basari' => false, 'mesaj' => 'Kat sayısı en az 1 olmalıdır.'];

        try { $this->dal->ekle($blokAdi, $katSayisi); } catch (Exception $e) { return ['basari' => false, 'mesaj' => pdoHataMesaji($e)]; }
        return ['basari' => true, 'mesaj' => 'Blok başarıyla eklendi.'];
    }

    public function guncelle(array $data): array {
        $id        = (int)($data['blok_id'] ?? 0);
        $blokAdi   = trim($data['blok_adi'] ?? '');
        $katSayisi = (int)($data['kat_sayisi'] ?? 0);

        if ($id < 1)           return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        if (empty($blokAdi))   return ['basari' => false, 'mesaj' => 'Blok adı boş olamaz.'];
        if ($katSayisi < 1)    return ['basari' => false, 'mesaj' => 'Kat sayısı en az 1 olmalıdır.'];

        try { $this->dal->guncelle($id, $blokAdi, $katSayisi); } catch (Exception $e) { return ['basari' => false, 'mesaj' => pdoHataMesaji($e)]; }
        return ['basari' => true, 'mesaj' => 'Blok güncellendi.'];
    }

    public function sil(int $id): array {
        if ($id < 1) return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        try { $this->dal->sil($id); } catch (Exception $e) { return ['basari' => false, 'mesaj' => pdoHataMesaji($e)]; }
        return ['basari' => true, 'mesaj' => 'Blok silindi.'];
    }

    public function listele(): array { return $this->dal->listele(); }
}

// -------------------------------------------------------
class OdaBL {
    private OdaDAL $dal;
    private BlokDAL $blokDal;
    public function __construct() {
        $this->dal     = new OdaDAL();
        $this->blokDal = new BlokDAL();
    }

    private static array $gecerliTipler = ['Tek Kisilik','Cift Kisilik','Uc Kisilik'];

    public function ekle(array $data): array {
        $blokId   = (int)($data['blok_id']  ?? 0);
        $odaNo    = trim($data['oda_no']    ?? '');
        $kat      = (int)($data['kat']      ?? 0);
        $kapasite = (int)($data['kapasite'] ?? 0);
        $odaTipi  = $data['oda_tipi']       ?? '';

        if ($blokId < 1)                              return ['basari' => false, 'mesaj' => 'Blok seçiniz.'];
        if (empty($odaNo))                            return ['basari' => false, 'mesaj' => 'Oda no boş olamaz.'];
        if ($kapasite < 1 || $kapasite > 4)           return ['basari' => false, 'mesaj' => 'Kapasite 1-4 arasında olmalıdır.'];
        if (!in_array($odaTipi, self::$gecerliTipler)) return ['basari' => false, 'mesaj' => 'Geçersiz oda tipi.'];

        try { $this->dal->ekle($blokId, $odaNo, $kat, $kapasite, $odaTipi); } catch (Exception $e) { return ['basari' => false, 'mesaj' => pdoHataMesaji($e)]; }
        return ['basari' => true, 'mesaj' => 'Oda başarıyla eklendi.'];
    }

    public function guncelle(array $data): array {
        $id       = (int)($data['oda_id']   ?? 0);
        $blokId   = (int)($data['blok_id']  ?? 0);
        $odaNo    = trim($data['oda_no']    ?? '');
        $kat      = (int)($data['kat']      ?? 0);
        $kapasite = (int)($data['kapasite'] ?? 0);
        $odaTipi  = $data['oda_tipi']       ?? '';

        if ($id < 1)                                  return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        if ($blokId < 1)                              return ['basari' => false, 'mesaj' => 'Blok seçiniz.'];
        if (empty($odaNo))                            return ['basari' => false, 'mesaj' => 'Oda no boş olamaz.'];
        if ($kapasite < 1 || $kapasite > 4)           return ['basari' => false, 'mesaj' => 'Kapasite 1-4 arasında olmalıdır.'];
        if (!in_array($odaTipi, self::$gecerliTipler)) return ['basari' => false, 'mesaj' => 'Geçersiz oda tipi.'];

        try { $this->dal->guncelle($id, $blokId, $odaNo, $kat, $kapasite, $odaTipi); } catch (Exception $e) { return ['basari' => false, 'mesaj' => pdoHataMesaji($e)]; }
        return ['basari' => true, 'mesaj' => 'Oda güncellendi.'];
    }

    public function sil(int $id): array {
        if ($id < 1) return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        $this->dal->sil($id);
        return ['basari' => true, 'mesaj' => 'Oda silindi.'];
    }

    public function listele(): array { return $this->dal->listele(); }
    public function blokListele(): array { return $this->blokDal->listele(); }
}

// -------------------------------------------------------
class PersonelBL {
    private PersonelDAL $dal;
    private BlokDAL $blokDal;
    public function __construct() {
        $this->dal     = new PersonelDAL();
        $this->blokDal = new BlokDAL();
    }

    public function ekle(array $data): array {
        $blokId  = (int)($data['blok_id'] ?? 0);
        $adi     = trim($data['adi']      ?? '');
        $soyadi  = trim($data['soyadi']   ?? '');
        $telefon = trim($data['telefon']  ?? '');
        $gorev   = trim($data['gorev']    ?? '');

        if ($blokId < 1)    return ['basari' => false, 'mesaj' => 'Blok seçiniz.'];
        if (empty($adi))    return ['basari' => false, 'mesaj' => 'Ad boş olamaz.'];
        if (empty($soyadi)) return ['basari' => false, 'mesaj' => 'Soyad boş olamaz.'];
        if (empty($gorev))  return ['basari' => false, 'mesaj' => 'Görev boş olamaz.'];

        $this->dal->ekle($blokId, $adi, $soyadi, $telefon, $gorev);
        return ['basari' => true, 'mesaj' => 'Personel eklendi.'];
    }

    public function guncelle(array $data): array {
        $id      = (int)($data['personel_id'] ?? 0);
        $blokId  = (int)($data['blok_id']     ?? 0);
        $adi     = trim($data['adi']           ?? '');
        $soyadi  = trim($data['soyadi']        ?? '');
        $telefon = trim($data['telefon']       ?? '');
        $gorev   = trim($data['gorev']         ?? '');

        if ($id < 1)        return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        if ($blokId < 1)    return ['basari' => false, 'mesaj' => 'Blok seçiniz.'];
        if (empty($adi))    return ['basari' => false, 'mesaj' => 'Ad boş olamaz.'];
        if (empty($soyadi)) return ['basari' => false, 'mesaj' => 'Soyad boş olamaz.'];

        $this->dal->guncelle($id, $blokId, $adi, $soyadi, $telefon, $gorev);
        return ['basari' => true, 'mesaj' => 'Personel güncellendi.'];
    }

    public function sil(int $id): array {
        if ($id < 1) return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        $this->dal->sil($id);
        return ['basari' => true, 'mesaj' => 'Personel silindi.'];
    }

    public function listele(): array { return $this->dal->listele(); }
    public function blokListele(): array { return $this->blokDal->listele(); }
}

// -------------------------------------------------------
class OgreciBL {
    private OgrenciDAL $dal;
    public function __construct() { $this->dal = new OgrenciDAL(); }

    public function ekle(array $data): array {
        $ad      = trim($data['ad']      ?? '');
        $soyad   = trim($data['soyad']   ?? '');
        $tcNo    = trim($data['tc_no']   ?? '');
        $bolum   = trim($data['bolum']   ?? '');
        $telefon = trim($data['telefon'] ?? '');
        $email   = trim($data['email']   ?? '');

        if (empty($ad))             return ['basari' => false, 'mesaj' => 'Ad boş olamaz.'];
        if (empty($soyad))          return ['basari' => false, 'mesaj' => 'Soyad boş olamaz.'];
        if (strlen($tcNo) !== 11)   return ['basari' => false, 'mesaj' => 'TC No 11 haneli olmalıdır.'];
        if (!ctype_digit($tcNo))    return ['basari' => false, 'mesaj' => 'TC No sadece rakam içermelidir.'];
        if (empty($bolum))          return ['basari' => false, 'mesaj' => 'Bölüm boş olamaz.'];
        if (empty($telefon))        return ['basari' => false, 'mesaj' => 'Telefon boş olamaz.'];
        if (empty($email))          return ['basari' => false, 'mesaj' => 'E-posta boş olamaz.'];

        try { $this->dal->ekle($ad, $soyad, $tcNo, $bolum, $telefon, $email); } catch (Exception $e) { return ['basari' => false, 'mesaj' => pdoHataMesaji($e)]; }
        return ['basari' => true, 'mesaj' => 'Öğrenci eklendi.'];
    }

    public function guncelle(array $data): array {
        $id      = (int)($data['ogrenci_id'] ?? 0);
        $ad      = trim($data['ad']          ?? '');
        $soyad   = trim($data['soyad']       ?? '');
        $tcNo    = trim($data['tc_no']       ?? '');
        $bolum   = trim($data['bolum']       ?? '');
        $telefon = trim($data['telefon']     ?? '');
        $email   = trim($data['email']       ?? '');

        if ($id < 1)                return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        if (empty($ad))             return ['basari' => false, 'mesaj' => 'Ad boş olamaz.'];
        if (empty($soyad))          return ['basari' => false, 'mesaj' => 'Soyad boş olamaz.'];
        if (strlen($tcNo) !== 11)   return ['basari' => false, 'mesaj' => 'TC No 11 haneli olmalıdır.'];
        if (!ctype_digit($tcNo))    return ['basari' => false, 'mesaj' => 'TC No sadece rakam içermelidir.'];
        if (empty($telefon))        return ['basari' => false, 'mesaj' => 'Telefon boş olamaz.'];
        if (strlen($telefon) !== 11 || !ctype_digit($telefon)) return ['basari' => false, 'mesaj' => 'Telefon 11 haneli ve sadece rakam olmalıdır.'];
        if (empty($email))          return ['basari' => false, 'mesaj' => 'E-posta boş olamaz.'];

        $this->dal->guncelle($id, $ad, $soyad, $tcNo, $bolum, $telefon, $email);
        return ['basari' => true, 'mesaj' => 'Öğrenci güncellendi.'];
    }

    public function sil(int $id): array {
        if ($id < 1) return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        $this->dal->sil($id);
        return ['basari' => true, 'mesaj' => 'Öğrenci silindi.'];
    }

    public function listele(): array { return $this->dal->listele(); }
}

// -------------------------------------------------------
class KayitBL {
    private KayitDAL $dal;
    private OgrenciDAL $ogrenciDal;
    private OdaDAL $odaDal;
    public function __construct() {
        $this->dal        = new KayitDAL();
        $this->ogrenciDal = new OgrenciDAL();
        $this->odaDal     = new OdaDAL();
    }

    public function ekle(array $data): array {
        $ogrenciId   = (int)($data['ogrenci_id']   ?? 0);
        $odaId       = (int)($data['oda_id']       ?? 0);
        $girisTarihi = trim($data['giris_tarihi']  ?? '');

        if ($ogrenciId < 1)     return ['basari' => false, 'mesaj' => 'Öğrenci seçiniz.'];
        if ($odaId < 1)         return ['basari' => false, 'mesaj' => 'Oda seçiniz.'];
        if (empty($girisTarihi)) return ['basari' => false, 'mesaj' => 'Giriş tarihi boş olamaz.'];

        try { $this->dal->ekle($ogrenciId, $odaId, $girisTarihi); } catch (Exception $e) { return ['basari' => false, 'mesaj' => pdoHataMesaji($e)]; }
        return ['basari' => true, 'mesaj' => 'Kayıt oluşturuldu.'];
    }

    public function guncelle(array $data): array {
        $id          = (int)($data['kayit_id']     ?? 0);
        $odaId       = (int)($data['oda_id']       ?? 0);
        $cikisTarihi = trim($data['cikis_tarihi']  ?? '');
        $durum       = $data['durum']              ?? 'Aktif';

        if ($id < 1)    return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        if ($odaId < 1) return ['basari' => false, 'mesaj' => 'Oda seçiniz.'];

        try {
            $this->dal->guncelle($id, $odaId, $cikisTarihi, $durum);
        } catch (\PDOException $e) {
            if ($e->getCode() === '45000') {
                preg_match('/\d{4} (.+)/', $e->getMessage(), $m);
                return ['basari' => false, 'mesaj' => $m[1] ?? 'Güncelleme başarısız.'];
            }
            throw $e;
        }
        return ['basari' => true, 'mesaj' => 'Kayıt güncellendi.'];
    }

    public function sil(int $id): array {
        if ($id < 1) return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        $this->dal->sil($id);
        return ['basari' => true, 'mesaj' => 'Kayıt silindi.'];
    }

    public function listele(): array { return $this->dal->listele(); }
    public function ogrenciListele(): array { return $this->ogrenciDal->listele(); }
    public function odaListele(): array { return $this->odaDal->listele(); }
}

// -------------------------------------------------------
class OdemeBL {
    private OdemeDAL $dal;
    private KayitDAL $kayitDal;
    public function __construct() {
        $this->dal      = new OdemeDAL();
        $this->kayitDal = new KayitDAL();
    }

    private static array $gecerliTurler = ['Nakit','Kredi Karti','Banka Transferi'];

    public function ekle(array $data): array {
        $kayitId     = (int)($data['kayit_id']     ?? 0);
        $odemeTarihi = trim($data['odeme_tarihi']  ?? '');
        $tutar       = (float)($data['tutar']      ?? 0);
        $odemeTuru   = $data['odeme_turu']         ?? '';
        $ay          = (int)($data['ay']           ?? 0);

        if ($kayitId < 1)                              return ['basari' => false, 'mesaj' => 'Kayıt seçiniz.'];
        if (empty($odemeTarihi))                       return ['basari' => false, 'mesaj' => 'Ödeme tarihi boş olamaz.'];
        if ($tutar <= 0)                               return ['basari' => false, 'mesaj' => 'Tutar 0\'dan büyük olmalıdır.'];
        if (!in_array($odemeTuru, self::$gecerliTurler)) return ['basari' => false, 'mesaj' => 'Geçersiz ödeme türü.'];
        if ($ay < 1 || $ay > 12)                       return ['basari' => false, 'mesaj' => 'Ay 1-12 arasında olmalıdır.'];

        try {
            $this->dal->ekle($kayitId, $odemeTarihi, $tutar, $odemeTuru, $ay);
        } catch (\PDOException $e) {
            if ($e->getCode() === '45000') {
                preg_match("/SQLSTATE\[45000\]: .+: \d+ (.+)/", $e->getMessage(), $m);
                $hata = $m[1] ?? 'Ödeme işlemi başarısız.';
                return ['basari' => false, 'mesaj' => $hata];
            }
            throw $e;
        }
        return ['basari' => true, 'mesaj' => 'Ödeme eklendi.'];
    }

    public function guncelle(array $data): array {
        $id          = (int)($data['odeme_id']     ?? 0);
        $odemeTarihi = trim($data['odeme_tarihi']  ?? '');
        $tutar       = (float)($data['tutar']      ?? 0);
        $odemeTuru   = $data['odeme_turu']         ?? '';
        $ay          = (int)($data['ay']           ?? 0);

        if ($id < 1)    return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        if ($tutar <= 0) return ['basari' => false, 'mesaj' => 'Tutar 0\'dan büyük olmalıdır.'];

        $this->dal->guncelle($id, $odemeTarihi, $tutar, $odemeTuru, $ay);
        return ['basari' => true, 'mesaj' => 'Ödeme güncellendi.'];
    }

    public function sil(int $id): array {
        if ($id < 1) return ['basari' => false, 'mesaj' => 'Geçersiz ID.'];
        $this->dal->sil($id);
        return ['basari' => true, 'mesaj' => 'Ödeme silindi.'];
    }

    public function listele(): array { return $this->dal->listele(); }
    public function kayitListele(): array { return $this->kayitDal->listele(); }
}
