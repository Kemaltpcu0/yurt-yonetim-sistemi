<?php
// ============================================================
// DATA ACCESS LAYER (DAL) - Öğrenciler
// ============================================================

require_once __DIR__ . '/../config/database.php';

class OgrenciDAL {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function ekle(string $ad, string $soyad, string $tcNo, string $bolum, string $telefon, string $email): bool {
        $stmt = $this->db->prepare("CALL sp_OgrenciEkle(:ad, :soyad, :tc_no, :bolum, :telefon, :email)");
        $stmt->bindParam(':ad',      $ad,      PDO::PARAM_STR);
        $stmt->bindParam(':soyad',   $soyad,   PDO::PARAM_STR);
        $stmt->bindParam(':tc_no',   $tcNo,    PDO::PARAM_STR);
        $stmt->bindParam(':bolum',   $bolum,   PDO::PARAM_STR);
        $stmt->bindParam(':telefon', $telefon, PDO::PARAM_STR);
        $stmt->bindParam(':email',   $email,   PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function guncelle(int $id, string $ad, string $soyad, string $tcNo, string $bolum, string $telefon, string $email): bool {
        $stmt = $this->db->prepare("CALL sp_OgrenciGuncelle(:id, :ad, :soyad, :tc_no, :bolum, :telefon, :email)");
        $stmt->bindParam(':id',      $id,      PDO::PARAM_INT);
        $stmt->bindParam(':ad',      $ad,      PDO::PARAM_STR);
        $stmt->bindParam(':soyad',   $soyad,   PDO::PARAM_STR);
        $stmt->bindParam(':tc_no',   $tcNo,    PDO::PARAM_STR);
        $stmt->bindParam(':bolum',   $bolum,   PDO::PARAM_STR);
        $stmt->bindParam(':telefon', $telefon, PDO::PARAM_STR);
        $stmt->bindParam(':email',   $email,   PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function sil(int $id): bool {
        $stmt = $this->db->prepare("CALL sp_OgrenciSil(:id)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function listele(): array {
        $stmt = $this->db->prepare("CALL sp_OgrenciListele()");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
