# Passly

> Website pemesanan tiket event (olahraga, pameran, bazar, musik, seminar) yang merekomendasikan hotel terdekat dari lokasi acara.

**Tautan repositori:** https://github.com/Raflykusumaaa/Passly-kelompok-4
**Mata kuliah:** Technopreneurship, Pertemuan 12 (Implementasi MVP)

---

## 1. Anggota Tim dan Kartu Sprint

| Anggota | Akun GitHub | Kartu Sprint | Branch | Pull Request |
|---|---|---|---|---|
| Rafly Kusuma Adisetiawan | Raflykusumaaa | Setup proyek, daftar dan detail event, checkout, Smart Journey dan Tiket Saya, pencarian hotel terdekat lewat API, tampilan (banner dan tata letak), data dan poster event | `setup-laravel`, `fitur-beranda-event`, `fitur-api-hotel`, `tampilan-lebar` | [PR #2](https://github.com/Raflykusumaaa/Passly-kelompok-4/pull/2), [PR #4](https://github.com/Raflykusumaaa/Passly-kelompok-4/pull/4) |
| Bintang Permana putra | bintangpermana1140-netizen | Uji pengguna, dokumentasi, dan papan kerja | `docs-uji-pengguna` | [tautan PR] |
| Moh Aziz Firdiyansyah | firdiyansyahmohaziz-blip | Link hotel: tombol ke OTA dan pencatat klik (commit `e155dcc`) | `fitur-link-hotel` | [PR #3](https://github.com/Raflykusumaaa/Passly-kelompok-4/pull/3) |

**Sprint Goal:** Pengguna dapat memilih event, membeli tiket (simulasi), lalu melihat hotel terdekat dari lokasi event dan menyimpannya ke Tiket Saya.

---

## 2. Bentuk MVP

**Asumsi paling berisiko:** Pembeli tiket event mau melihat dan mempertimbangkan hotel terdekat lewat Passly, bukan mencarinya sendiri di tempat lain.

**Bentuk MVP yang dipilih:** MVP fungsional satu alur utama (dibangun dengan Laravel)

**Alasan:** Nilai Passly baru terlihat ketika pengguna menjalani alur sungguhan dari memilih tiket sampai melihat hotel terdekat, sehingga MVP fungsional satu alur utama paling tepat. Pemesanan hotel tidak dibuat sendiri, melainkan diarahkan ke situs reservasi (OTA), karena itu jauh lebih murah dan tetap cukup untuk menguji asumsi. Yang diukur: pengguna menyelesaikan tugas tanpa bantuan dan jumlah klik pada tombol hotel.

---

## 3. Cara Menjalankan atau Membuka MVP

**Syarat menjalankan lokal:** PHP 8.3 atau lebih baru, Composer, Git, dan koneksi internet (untuk `composer install` dan pencarian hotel).

**Atau jalankan secara lokal:**

```bash
git clone https://github.com/Raflykusumaaa/Passly-kelompok-4.git
cd Passly-kelompok-4
cd passly
composer install
cp .env.example .env   # Windows CMD: copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan hotels:sync
php artisan serve
# buka http://127.0.0.1:8000
```

**Prototipe Figma (jika ada):** [tautan Figma, pastikan "anyone with the link can view"]

---

## 4. Definition of Done

Sebuah kartu dianggap Done jika:

- [ ] Kode (atau berkas desain) sudah digabung ke branch `main` lewat Pull Request
- [ ] Pull Request sudah direview oleh satu teman satu tim
- [ ] Sudah dicoba di browser dan di ponsel
- [ ] Sesuai prototipe / rancangan
- [ ] Sudah dilihat Product Owner
- [ ] Tidak ada API key atau kata sandi di kode

---

## 5. Catatan Uji Pengguna

Diuji pada [jumlah] orang di luar tim. Tugas yang diberikan: "[tulis tugasnya]". Peneliti tidak membantu selama pengujian.

| Pengguna | Tugas | Berhasil? | Hambatan yang terlihat | Perbaikan yang direncanakan |
|---|---|---|---|---|
| P1 | [tugas] | Ya/Tidak | [di mana ragu, apa kata pengguna] | [rencana perbaikan] |
| P2 | [tugas] | Ya/Tidak | | |
| P3 | [tugas] | Ya/Tidak | | |

**Ringkasan:** [contoh: 2 dari 3 pengguna berhasil menyelesaikan tugas tanpa bantuan.]

---

## 6. Hal yang Sengaja Belum Dibuat

| Fitur | Alasan |
|---|---|
| Login akun dan riwayat pesanan lintas perangkat | Tidak diperlukan untuk menguji asumsi utama. Tiket Saya memakai session browser |
| Pembayaran sungguhan dan pemesanan hotel langsung | Butuh kerja sama penyelenggara dan hotel. Hotel diarahkan ke OTA, pembayaran tiket hanya simulasi |
| Harga per malam dan foto hotel | API pencarian hotel tidak menyediakannya. Pengguna diarahkan ke Agoda, Traveloka, dan Tiket.com lewat tombol di kartu hotel |
| Notifikasi dan panel admin | Masuk Product Backlog Sprint berikutnya |

---

## 7. Sumber Data dan Gambar

| Data | Sumber |
|---|---|
| Hotel terdekat (radius 3 km dari titik lokasi event) | OpenStreetMap lewat Overpass API, data © OpenStreetMap contributors (lisensi ODbL). Jarak dihitung dari koordinat event |
| Nama, tanggal, harga, dan poster event | [isi: sumber tiap event, misalnya akun resmi penyelenggara, beserta tanggal pengambilan] |
| Foto banner Beranda (`konser.jpg`, `lari.jpg`, `pameran.jpg`) | [isi: sumber dan lisensi tiap foto] |

Poster dan foto dipakai untuk keperluan tugas kuliah non-komersial dengan mencantumkan sumbernya.

---

## 8. Papan Kerja

[Tautan Trello / Jira / Notion]

---

## 9. Bukti Alur Utama

[Satu rekaman layar atau tiga tangkapan layar yang memperlihatkan alur utama.]

![Tangkapan layar 1](docs/screenshot-1.png)
![Tangkapan layar 2](docs/screenshot-2.png)
![Tangkapan layar 3](docs/screenshot-3.png)

**Rekaman layar:** [tautan, jika ada]

---

## 10. Akses Dosen

Akun `sugacode` sudah diundang sebagai collaborator pada repositori ini.
