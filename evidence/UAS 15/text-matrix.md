# Matriks Pengujian Aplikasi KursusKu

Berdasarkan dokumen UAS, berikut adalah tabel pengujian fitur beserta hasil yang diharapkan dan status implementasinya pada aplikasi.

| No | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- |
| 1 | Visitor membuka form pendaftaran | Berhasil tanpa login | ✅ Berhasil |
| 2 | Visitor mendaftar Course open | Berhasil | ✅ Berhasil |
| 3 | Visitor mencoba Course closed | Ditolak | ✅ Ditolak (Validasi server-side mencegah pendaftaran ke kursus closed) |
| 4 | Email baru | Participant baru dibuat | ✅ Berhasil (Menggunakan `firstOrCreate`) |
| 5 | Email lama | Participant lama digunakan | ✅ Berhasil (Menggunakan `firstOrCreate`) |