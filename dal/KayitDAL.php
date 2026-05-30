<?php
// ============================================================
// DATA ACCESS LAYER (DAL) - Kayıtlar
// ============================================================

require_once __DIR__ . '/../config/database.php';

class KayitDAL {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function ekle(int $ogrenciId, int $odaId, string $girisTarihi): bool {
        $stmt = $this->db->prepare("CALL sp_KayitEkle(:ogrenci_id, :oda_id, :giris_tarihi)");
        $stmt->bindParam(':ogrenci_id',   $ogrenciId,   PDO::PARAM_INT);
        $stmt->bindParam(':oda_id',       $odaId,       PDO::PARAM_INT);
        $stmt->bindParam(':giris_tarihi', $girisTarihi, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function guncelle(int $id, int $odaId, string $cikisTarihi, string $durum): bool {
        $cikisTarihi = $cikisTarihi ?: null;
        $stmt = $this->db->prepare("CALL sp_KayitGuncelle(:id, :oda_id, :cikis_tarihi, :durum)");
        $stmt->bindParam(':id',            $id,          PDO::PARAM_INT);
        $stmt->bindParam(':oda_id',        $odaId,       PDO::PARAM_INT);
        $stmt->bindParam(':cikis_tarihi',  $cikisTarihi, PDO::PARAM_STR);
        $stmt->bindParam(':durum',         $durum,       PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function sil(int $id): bool {
        $stmt = $this->db->prepare("CALL sp_KayitSil(:id)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function listele(): array {
        $stmt = $this->db->prepare("CALL sp_KayitListele()");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
