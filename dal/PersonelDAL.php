<?php
// ============================================================
// DATA ACCESS LAYER (DAL) - Personel
// ============================================================

require_once __DIR__ . '/../config/database.php';

class PersonelDAL {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function ekle(int $blokId, string $adi, string $soyadi, string $telefon, string $gorev): bool {
        $stmt = $this->db->prepare("CALL sp_PersonelEkle(:blok_id, :adi, :soyadi, :telefon, :gorev)");
        $stmt->bindParam(':blok_id', $blokId,  PDO::PARAM_INT);
        $stmt->bindParam(':adi',     $adi,     PDO::PARAM_STR);
        $stmt->bindParam(':soyadi',  $soyadi,  PDO::PARAM_STR);
        $stmt->bindParam(':telefon', $telefon, PDO::PARAM_STR);
        $stmt->bindParam(':gorev',   $gorev,   PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function guncelle(int $id, int $blokId, string $adi, string $soyadi, string $telefon, string $gorev): bool {
        $stmt = $this->db->prepare("CALL sp_PersonelGuncelle(:id, :blok_id, :adi, :soyadi, :telefon, :gorev)");
        $stmt->bindParam(':id',      $id,      PDO::PARAM_INT);
        $stmt->bindParam(':blok_id', $blokId,  PDO::PARAM_INT);
        $stmt->bindParam(':adi',     $adi,     PDO::PARAM_STR);
        $stmt->bindParam(':soyadi',  $soyadi,  PDO::PARAM_STR);
        $stmt->bindParam(':telefon', $telefon, PDO::PARAM_STR);
        $stmt->bindParam(':gorev',   $gorev,   PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function sil(int $id): bool {
        $stmt = $this->db->prepare("CALL sp_PersonelSil(:id)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function listele(): array {
        $stmt = $this->db->prepare("CALL sp_PersonelListele()");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
