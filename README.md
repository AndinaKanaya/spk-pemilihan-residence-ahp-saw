# SPK Pemilihan Residence (AHP + SAW)

Aplikasi web untuk memilih residence terbaik. Bobot kriteria dihitung dengan AHP (CR harus 0,1 atau kurang), lalu residence diurutkan dengan SAW.
Dibuat dengan CodeIgniter 3 dan MySQL.

## Cara menjalankan
1. Import `spk_ahp_saw_ci.sql` ke MySQL (nama database: `spk_ahp_saw_ci`).
2. Cek `application/config/database.php` (user dan password MySQL).
3. Taruh folder proyek di `htdocs` (XAMPP) atau `www` (Laragon), lalu buka di browser.
4. Login: `admin` / `admin123`.

## Menu
Data Kriteria, Data Sub Kriteria, Data Residence, Data Penilaian, Perhitungan AHP-SAW, Hasil Perangkingan (bisa cetak PDF), Analisis Sensitivitas.
