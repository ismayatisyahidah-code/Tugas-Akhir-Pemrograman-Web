USE siar_db;

-- UJI 1: semua tabel terbentuk (12 tabel)
SHOW TABLES;

-- UJI 2: jumlah data dummy
SELECT 'users' AS tabel, COUNT(*) AS jumlah FROM users
UNION ALL SELECT 'mata_kuliah', COUNT(*) FROM mata_kuliah
UNION ALL SELECT 'arsip', COUNT(*) FROM arsip
UNION ALL SELECT 'pengajuan_arsip', COUNT(*) FROM pengajuan_arsip;

-- UJI 3: katalog arsip (JOIN)
SELECT a.id, a.judul, mk.nama AS mata_kuliah, k.nama AS kategori,
       a.semester, a.tahun, u.nama AS pengunggah
FROM arsip a
JOIN mata_kuliah mk ON mk.id = a.mata_kuliah_id
JOIN kategori_arsip k ON k.id = a.kategori_id
JOIN users u ON u.id = a.pengunggah_id
WHERE a.status_publikasi = 'dipublikasikan'
ORDER BY a.id;

-- UJI 4: pencarian + filter
SELECT a.judul, mk.nama AS mata_kuliah, a.tahun
FROM arsip a JOIN mata_kuliah mk ON mk.id = a.mata_kuliah_id
WHERE (a.judul LIKE '%basis data%' OR mk.nama LIKE '%basis data%')
  AND a.tahun = 2025;

-- UJI 5: rata-rata rating dan jumlah unduhan
SELECT a.judul,
  (SELECT ROUND(AVG(bintang),1) FROM rating r WHERE r.arsip_id = a.id) AS rata_rating,
  (SELECT COUNT(*) FROM riwayat_unduhan d WHERE d.arsip_id = a.id) AS total_unduhan
FROM arsip a ORDER BY a.id;

-- UJI 6: pengajuan yang menunggu verifikasi
SELECT p.id, p.judul, u.nama AS pengaju, p.status
FROM pengajuan_arsip p JOIN users u ON u.id = p.pengaju_id
WHERE p.status = 'menunggu';
