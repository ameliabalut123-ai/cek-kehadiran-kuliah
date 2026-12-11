# HadirKu — Cek Kehadiran Kuliah

**HadirKu** (*Pantau kehadiran, aman sampai UAS*) adalah aplikasi web PHP sederhana untuk mengecek apakah kehadiran kuliah masih memenuhi syarat ikut UAS.

## Masalah

Mahasiswa sering baru menyadari kehadirannya kurang saat mendekati UAS. Syarat ikut UAS umumnya kehadiran minimal **75%** dari total pertemuan satu semester, tetapi tidak ada yang menghitung **sisa jatah absen**. Aplikasi ini menjawab dua pertanyaan sekaligus: apakah kehadiran masih aman, dan berapa kali lagi boleh absen.

## Fitur

Satu fitur: **Cek kelayakan ikut UAS.**

Masukan:

1. Total pertemuan satu semester (1–32)
2. Pertemuan yang sudah berlangsung (0–total)
3. Jumlah pertemuan yang dihadiri (0–berlangsung)

Aturan perhitungan (bilangan bulat, tanpa galat pembulatan):

- `min_hadir = ceil(75% × total)` = `intdiv(total × 3 + 3, 4)`
- `maks_absen = total − min_hadir`
- `absen = berlangsung − hadir`
- `sisa_absen = maks_absen − absen`
- `persen = hadir / berlangsung × 100` (satu angka desimal, `0` jika belum ada pertemuan)

Status:

| Kondisi | Status |
| --- | --- |
| `sisa_absen < 0` | `tidak_layak` |
| `sisa_absen = 0` | `kritis` |
| `sisa_absen = 1` | `waspada` |
| `sisa_absen ≥ 2` | `aman` |

Masukan di luar rentang ditolak dengan pesan error yang jelas, tanpa menghitung.

Formulir sudah terisi contoh: total 16, berlangsung 8, hadir 7 → status **aman**, minimal hadir 12, sisa absen 3, persen 87.5. Tersedia juga tombol contoh untuk status waspada, kritis, dan tidak layak yang langsung mengirim formulir.

## Cara Menjalankan

Butuh PHP 7.4 atau lebih baru.

```bash
php -S localhost:8000
```

Buka <http://localhost:8000> di browser.

## Struktur Folder

```
.
├── index.php              # Antarmuka dan alur formulir
├── includes/
│   └── kehadiran.php      # Fungsi murni cek_kelayakan_uas($total, $berjalan, $hadir)
├── README.md
└── .gitignore
```

Fungsi `cek_kelayakan_uas()` mengembalikan array dengan kunci `ok`, `pesan`, `status`, `persen`, `min_hadir`, dan `sisa_absen`. Fungsi ini tidak membaca `$_POST` dan tidak mencetak apa pun sehingga mudah diuji.
