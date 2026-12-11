# HadirKu — Cek Kehadiran Kuliah

**HadirKu** (*Pantau kehadiran, aman sampai UAS*) adalah aplikasi web PHP sederhana untuk mengecek apakah kehadiran kuliah masih memenuhi syarat ikut UAS.

## Tautan

- Aplikasi (bisa dicoba langsung tanpa login): <http://hadirku.ct.ws>
- Repositori: <https://github.com/ameliabalut123-ai/cek-kehadiran-kuliah>

## Masalah

**Yang mengalami:** mahasiswa.

Mahasiswa sering baru menyadari kehadirannya kurang saat mendekati UAS. Syarat ikut UAS umumnya kehadiran minimal **75%** dari total pertemuan satu semester, tetapi tidak ada yang menghitung **sisa jatah absen**. Aplikasi ini membantu mahasiswa mengetahui dengan cepat apakah kehadirannya masih aman dan berapa kali lagi boleh absen.

## Fitur

Satu fitur utama: **Cek kelayakan ikut UAS.**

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

Formulir sudah terisi data contoh: total 16, berlangsung 8, hadir 7, sehingga status **aman**, minimal hadir 12, sisa absen 3, persen 87.5. Tersedia juga tombol contoh untuk status waspada, kritis, dan tidak layak yang langsung mengirim formulir.

## Cara Menjalankan

Butuh PHP 7.4 atau lebih baru.

```bash
php -S localhost:8000
```

Buka <http://localhost:8000> di browser. Tidak perlu login dan tidak memakai database.

## Struktur Folder

```
.
├── index.php              # Antarmuka dan alur formulir
├── includes/
│   └── kehadiran.php      # Fungsi murni cek_kelayakan_uas($total, $berjalan, $hadir)
├── docs/
│   ├── chat-tugas.md      # Salinan sesi chat yang dipakai untuk Tugas
│   └── bukti/             # Tangkapan layar pengujian
├── README.md
└── .gitignore
```

Fungsi `cek_kelayakan_uas()` mengembalikan array dengan kunci `ok`, `pesan`, `status`, `persen`, `min_hadir`, dan `sisa_absen`. Fungsi ini tidak membaca `$_POST` dan tidak mencetak apa pun sehingga mudah diuji.

## Bukti Fitur Berjalan

Tangkapan layar pengujian di <http://hadirku.ct.ws> ada di folder `docs/bukti/`.

| Masukan (total, berlangsung, hadir) | Hasil yang diharapkan |
| --- | --- |
| 16, 8, 7 | Aman, 87.5%, minimal hadir 12, sisa absen 3 |
| 16, 8, 5 | Waspada, sisa absen 1 |
| 16, 8, 4 | Kritis, sisa absen 0 |
| 16, 8, 3 | Tidak layak (sisa absen -1) |
| 33, 1, 1 | Pesan error, tanpa perhitungan |

## Penggunaan LLM

Aplikasi ini dibuat dengan bantuan Freebuff (model DeepSeek V4.1 Flash), dengan panduan langkah demi langkah dari Claude. Salinan sesi chat ada di [`docs/chat-tugas.md`](docs/chat-tugas.md).
