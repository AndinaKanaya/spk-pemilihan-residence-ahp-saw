# SPK Pemilihan Residence (AHP + SAW)

CodeIgniter 3 + MySQL. Bobot kriteria dihitung dengan AHP (uji konsistensi CR ≤ 0,1), perangkingan dengan SAW.

## Menjalankan
1. Import `spk_ahp_saw_ci.sql` ke MySQL (database `spk_ahp_saw_ci`).
2. Sesuaikan `application/config/database.php` bila perlu.
3. Taruh folder di `htdocs` (XAMPP) lalu buka `http://localhost/<nama-folder>/`.
4. Login awal: `admin` / `admin123` (password otomatis di-hash ulang saat login pertama).

## Menu
Kriteria (perbandingan AHP) · Sub Kriteria · Residence · Penilaian · Perhitungan AHP-SAW (semua tahapan) · Hasil Perangkingan (+ cetak PDF) · Analisis Sensitivitas.
