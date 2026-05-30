# Yurt Yönetim Sistemi - PHP Web Uygulaması

## Proje Yapısı (N-Katmanlı Mimari)

```
yurt_projesi/
│
├── config/
│   └── database.php        ← Veritabanı bağlantısı (PDO)
│
├── dal/                    ← DATA ACCESS LAYER
│   ├── BlokDAL.php         ← Sadece Stored Procedure çağırır
│   ├── OdaDAL.php
│   ├── PersonelDAL.php
│   ├── OgrenciDAL.php
│   ├── KayitDAL.php
│   └── OdemeDAL.php
│
├── bl/                     ← BUSINESS LAYER
│   └── BusinessLayer.php   ← Doğrulama ve iş kuralları
│
├── ui/                     ← PRESENTATION LAYER
│   ├── bloklar.php
│   ├── odalar.php
│   ├── personel.php
│   ├── ogrenciler.php
│   ├── kayitlar.php
│   └── odemeler.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
└── index.php               ← Anasayfa / Dashboard
```

## Kurulum

1. XAMPP'ı çalıştır (Apache + MySQL)
2. `yurt_projesi` klasörünü `C:/xampp/htdocs/` içine kopyala
3. phpMyAdmin'de `yurt_veritabani.sql` dosyasını import et
4. Tarayıcıda `http://localhost/yurt_projesi/` adresine git

## Mimari Kural

> **Hiçbir katmanda doğrudan SQL (SELECT/INSERT/UPDATE/DELETE) YAZILMAZ.**
> Tüm veritabanı işlemleri **DAL** içinde **Stored Procedure** üzerinden yapılır.

| Katman | Dosya | Görev |
|--------|-------|-------|
| DAL | `dal/*.php` | SP çağrısı |
| BL  | `bl/BusinessLayer.php` | Doğrulama |
| UI  | `ui/*.php` | Form & tablo |
