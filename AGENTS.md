# Aturan bersama untuk agen (Antigravity, Claude Code, dan lainnya)

Situs PT Hexa Multi Energi: PHP native tanpa framework dan tanpa proses build. Lokal: http://localhost/websitehme/ (XAMPP).
Repo ini **publik**: jangan menulis kata sandi, alamat server, atau data pribadi di file mana pun.

## Kerja bergantian

- Hanya satu agen yang mengedit folder ini pada satu waktu.
- Sebelum mulai, jalankan `git status`. Perubahan yang belum di-commit mungkin milik agen atau orang lain: jangan ditimpa, dibatalkan, atau ikut di-commit tanpa bertanya.
- Selesaikan dengan ringkasan singkat: apa yang diubah, apa yang sudah dicek, apa yang belum.
- Branch kerja: `website`. Commit, push, dan deploy hanya kalau pengguna memintanya.
- Deploy belum disiapkan. Jangan mengunggah apa pun ke hosting tanpa perintah yang jelas.

## Struktur

| Lokasi | Isi |
|---|---|
| `index.php`, `pages/` | Router dan halaman |
| `includes/components/` | Potongan tampilan |
| `includes/data/` | Isi halaman (teks, gambar, angka) |
| `includes/translations/` | `id.php`, `en.php`, dan overlay `data/en/` |
| `assets/css/`, `assets/js/` | Gaya dan skrip |
| `assets/images/wp/` | Foto; setelah menambah foto jalankan `tools/make-variants.php` |
| `assets/dist/` | Bundel CSS otomatis, jangan diedit tangan |

`config.php` tidak boleh berisi rahasia; pakai `config.local.php` (tidak masuk git). `storage/leads/` berisi data pengunjung, jangan pernah di-commit.

## Bahasa

- Indonesia di `/`, Inggris di `/en/`. Setiap teks baru harus ada dalam dua bahasa.
- Bahasa Indonesia penuh mengikuti KBBI/PUEBI (Anda, andal, surel, unduh, pemantauan). Yang boleh tetap: nama merek, klien, dan proyek, satuan, singkatan (PLTS, EPC, O&M, PLN), istilah teknis (inverter, lifeline, Tier-1), serta On-Grid, Off-Grid, Hybrid.
- Cek: `C:\xampp\php\php.exe tools\check-translations.php`

## Beranda (bagian depan)

- File: `includes/components/energy-hero.php`, `includes/data/energy.php`, `assets/js/energy.js`, `assets/css/energy.css`. Pilihan `opening` ada di `includes/data/hero-tour.php`.
- Aliran listrik mengikuti simulator company profile (`assets/company-profile/presentation/scene.js`): panel dulu, lalu baterai, lalu PLN. Warna: kuning dari panel, biru muda ke beban, ungu dari baterai, merah dari PLN, hijau mengisi baterai atau mengirim ke PLN.
- Angka simulasi harus diberi keterangan di layar.
- Jalur kabel digambar di atas `assets/hero/energy-factory.webp`. Kalau gambar diganti, bingkainya harus sama atau jalurnya digambar ulang.

## Foto dan visual

- Tampilan realistis, bukan kartun atau 3D generik.
- Proyek HME hanya ditunjukkan dengan foto asli HME. Ilustrasi atau karya pihak lain tidak boleh ditampilkan seolah proyek HME.

## Company profile

`assets/company-profile/presentation/` disinkronkan dari branch `origin/victor`. Riwayatnya terpisah, jadi **jangan `git merge`**; gabungkan per file dengan `git merge-file`. Langkahnya ada di `docs/multilingual.md`.

## Sebelum menyatakan selesai

1. `php -l` untuk file PHP yang diubah, lalu cek terjemahan.
2. Buka halamannya di browser, lebar desktop dan ponsel, tanpa error di konsol.
