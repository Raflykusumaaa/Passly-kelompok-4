# Passly

> Website pemesanan tiket event (olahraga, pameran, bazar, musik, seminar) yang merekomendasikan hotel terdekat dari lokasi acara.

**Tautan repositori:** https://github.com/Raflykusumaaa/Passly-kelompok-4
**Mata kuliah:** Technopreneurship, Pertemuan 12 (Implementasi MVP)

---

## 1. Anggota Tim dan Kartu Sprint

| Anggota | Akun GitHub | Kartu Sprint | Branch | Pull Request |
|---|---|---|---|---|
| [Nama Rafly] | Raflykusumaaa | [Nama kartu 1] | `fitur-...` | [tautan PR] |
| [Nama anggota 2] | bintangpermana1140-netizen | [Nama kartu 2] | `fitur-...` | [tautan PR] |
| [Nama anggota 3] | firdiyansyahmohaziz-blip | [Nama kartu 3] | `fitur-...` | [tautan PR] |

**Sprint Goal:** [Tulis dari Pertemuan 11. Contoh: pengguna dapat mencatat pengeluaran sampai melihat jatah harian.]

---

## 2. Bentuk MVP

**Asumsi paling berisiko:** [Satu kalimat. Contoh: Mahasiswa mau mencatat pengeluaran setiap hari jika caranya sangat singkat.]

**Bentuk MVP yang dipilih:** MVP fungsional satu alur utama (dibangun dengan Laravel)

**Alasan:** [Dua sampai tiga kalimat. Jelaskan mengapa bentuk ini paling murah untuk menguji asumsi di atas dan apa yang akan diukur.]

---

## 3. Cara Menjalankan atau Membuka MVP

**Tautan MVP (jika diterbitkan):** [tautan]

**Atau jalankan secara lokal:**

```bash
git clone https://github.com/Raflykusumaaa/Passly-kelompok-4.git
cd Passly-kelompok-4
cd passly
composer install
cp .env.example .env   # Windows CMD: copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=PasslySeeder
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
| [contoh: Login akun] | [contoh: Tidak diperlukan untuk menguji asumsi utama] |
| [contoh: Notifikasi] | [Masuk Product Backlog Sprint berikutnya] |

---

## 7. Papan Kerja

[Tautan Trello / Jira / Notion]

---

## 8. Bukti Alur Utama

[Satu rekaman layar atau tiga tangkapan layar yang memperlihatkan alur utama.]

![Tangkapan layar 1](docs/screenshot-1.png)
![Tangkapan layar 2](docs/screenshot-2.png)
![Tangkapan layar 3](docs/screenshot-3.png)

**Rekaman layar:** [tautan, jika ada]

---

## 9. Akses Dosen

Akun `sugacode` sudah diundang sebagai collaborator pada repositori ini.
