<?php
// ============================================================
// DATA ACCESS LAYER (DAL) - Odalar
// ============================================================

require_once __DIR__ . '/../config/database.php';

class OdaDAL {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function ekle(int $blokId, string $odaNo, int $kat, int $kapasite, string $odaTipi): bool {
        $stmt = $this->db->prepare("CALL sp_OdaEkle(:blok_id, :oda_no, :kat, :kapasite, :oda_tipi)");
        $stmt->bindParam(':blok_id',  $blokId,   PDO::PARAM_INT);
        $stmt->bindParam(':oda_no',   $odaNo,    PDO::PARAM_STR);
        $stmt->bindParam(':kat',      $kat,      PDO::PARAM_INT);
        $stmt->bindParam(':kapasite', $kapasite, PDO::PARAM_INT);
        $stmt->bindParam(':oda_tipi', $odaTipi,  PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function guncelle(int $id, int $blokId, string $odaNo, int $kat, int $kapasite, string $odaTipi): bool {
        $stmt = $this->db->prepare("CALL sp_OdaGuncelle(:id, :blok_id, :oda_no, :kat, :kapasite, :oda_tipi)");
        $stmt->bindParam(':id',       $id,       PDO::PARAM_INT);
        $stmt->bindParam(':blok_id',  $blokId,   PDO::PARAM_INT);
        $stmt->bindParam(':oda_no',   $odaNo,    PDO::PARAM_STR);
        $stmt->bindParam(':kat',      $kat,      PDO::PARAM_INT);
        $stmt->bindParam(':kapasite', $kapasite, PDO::PARAM_INT);
        $stmt->bindParam(':oda_tipi', $odaTipi,  PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function sil(int $id): bool {
        $stmt = $this->db->prepare("CALL sp_OdaSil(:id)");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function listele(): array {
        $stmt = $this->db->prepare("CALL sp_OdaListele()");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
