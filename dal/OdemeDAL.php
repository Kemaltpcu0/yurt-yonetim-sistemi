<?php
// ============================================================
// DATA ACCESS LAYER (DAL) - Ödemeler
// ============================================================

require_once __DIR__ . '/../config/database.php';

class OdemeDAL {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function ekle(int $kayitId, string $odemeTarihi, float $tutar, string $odemeTuru, int $ay): bool {
        $stmt = $this->db->prepare("CALL sp_OdemeEkle(:kayit_id, :odeme_tarihi, :tutar, :odeme_turu, :ay)");
        $stmt->bindParam(':kayit_id',     $kayitId,     PDO::PARAM_INT);
        $stmt->bindParam(':odeme_tarihi', $odemeTarihi, PDO::PARAM_STR);
        $stmt->bindParam(':tutar',        $tutar,       PDO::PARAM_STR);
        $stmt->bindParam(':odeme_turu',   $odemeTuru,   PDO::PARAM_STR);
        $stmt->bindParam(':ay',           $ay,          PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function guncelle(int $id, string $odemeTarihi, float $tutar, string $odemeTuru, int $ay): bool {
        $stmt = $this->db->prepare("CALL sp_OdemeGuncelle(:id, :odeme_tarihi, :tutar, :odeme_turu, :ay)");
        $stmt->bindParam(':id',           $id,          PDO::PARAM_INT);
        $stmt->bindParam(':odeme_tarihi', $odemeTarihi, PDO::PARAM_STR);
        $stmt->bindParam(':tutar',        $tutar,       PDO::PARAM_STR);
        $stmt->bindParam(':odeme_turu',   $odemeTuru,   PDO::PARAM_STR);
        $stmt->bindParam(':ay',           $ay,          PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function sil(int $id): bool {
        $stmt = $this->db->prepare("CALL sp_OdemeSil(:id)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function listele(): array {
        $stmt = $this->db->prepare("CALL sp_OdemeListele()");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
