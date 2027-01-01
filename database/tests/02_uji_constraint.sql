-- Jalankan SATU PER SATU. Semua perintah di bawah ini HARUS GAGAL.
USE siar_db;

-- UJI 7: email ganda (harus error Duplicate entry)
INSERT INTO users (nama, email, password, role) VALUES ('Tes','admin@dummy.siar.test','x','admin');

-- UJI 8: rating kedua pada arsip yang sama (harus error Duplicate entry)
INSERT INTO rating (user_id, arsip_id, bintang) VALUES (4,1,3);

-- UJI 9: bintang di luar 1-5 (harus error constraint chk_rating_bintang)
INSERT INTO rating (user_id, arsip_id, bintang) VALUES (5,3,6);

-- UJI 10: mata kuliah tidak ada (harus error foreign key)
INSERT INTO arsip (judul,nama_file,path_file,tipe_file,kategori_id,mata_kuliah_id,semester,tahun,pengunggah_id)
VALUES ('Tes','a.pdf','storage/a.pdf','pdf',1,999,'ganjil',2025,1);

-- UJI 11: hapus kategori yang masih dipakai (harus error foreign key)
DELETE FROM kategori_arsip WHERE id = 1;
