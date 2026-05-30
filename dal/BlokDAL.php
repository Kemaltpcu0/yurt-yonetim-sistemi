<?php
// ============================================================
// DATA ACCESS LAYER (DAL) - Bloklar
// Kural: Sadece Stored Procedure çağrısı yapılır.
//        Hiçbir yerde SELECT/INSERT/UPDATE/DELETE YAZILMAZ.
// ============================================================

require_once __DIR__ . '/../config/database.php';

class BlokDAL {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function ekle(string $blokAdi, int $katSayisi): bool {
        $stmt = $this->db->prepare("CALL sp_BlokEkle(:blok_adi, :kat_sayisi)");
        $stmt->bindParam(':blok_adi',   $blokAdi,   PDO::PARAM_STR);
        $stmt->bindParam(':kat_sayisi', $katSayisi, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function guncelle(int $id, string $blokAdi, int $katSayisi): bool {
        $stmt = $this->db->prepare("CALL sp_BlokGuncelle(:id, :blok_adi, :kat_sayisi)");
        $stmt->bindParam(':id',         $id,        PDO::PARAM_INT);
        $stmt->bindParam(':blok_adi',   $blokAdi,   PDO::PARAM_STR);
        $stmt->bindParam(':kat_sayisi', $katSayisi, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function sil(int $id): bool {
        $stmt = $this->db->prepare("CALL sp_BlokSil(:id)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function listele(): array {
        $stmt = $this->db->prepare("CALL sp_BlokListele()");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
