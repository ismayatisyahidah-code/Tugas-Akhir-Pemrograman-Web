-- UJI 12: hapus arsip -> favorit, riwayat, rating, laporan ikut terhapus.
-- Diakhiri ROLLBACK supaya data dummy kembali. Jalankan seluruh file sekaligus.
USE siar_db;
START TRANSACTION;
SELECT 'sebelum' AS waktu,
  (SELECT COUNT(*) FROM favorit WHERE arsip_id=1) AS favorit,
  (SELECT COUNT(*) FROM riwayat_unduhan WHERE arsip_id=1) AS riwayat,
  (SELECT COUNT(*) FROM rating WHERE arsip_id=1) AS rating;
DELETE FROM arsip WHERE id = 1;
SELECT 'sesudah' AS waktu,
  (SELECT COUNT(*) FROM favorit WHERE arsip_id=1) AS favorit,
  (SELECT COUNT(*) FROM riwayat_unduhan WHERE arsip_id=1) AS riwayat,
  (SELECT COUNT(*) FROM rating WHERE arsip_id=1) AS rating;
ROLLBACK;
