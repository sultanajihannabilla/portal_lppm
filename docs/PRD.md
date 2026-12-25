# PRD Portal LPPM (Project 21)

## 1. Latar belakang
LPPM butuh portal untuk menyampaikan profil, berita, pengumuman, dan info hibah penelitian serta pengabdian.

## 2. Pengguna dan hak akses
| Peran | Hak akses |
|---|---|
| Pengunjung | Melihat halaman publik tanpa login |
| Admin | Login, lalu tambah, lihat, ubah, hapus data hibah |

## 3. Fitur publik
Hero, sambutan Kepala LPPM, berita, pengumuman, visi-misi, program studi, fasilitas, footer, dan daftar hibah (bisa difilter: penelitian / pengabdian).

## 4. Fitur admin
Login, logout, CRUD hibah dengan validasi.

## 5. Data (tabel grants)
id, title, type (penelitian/pengabdian), funder, amount, deadline, description, created_at, updated_at

## 6. Kriteria selesai
- Halaman publik tampil rapi di 360 px dan 1366 px
- Data hibah yang ditambah admin muncul di halaman publik
- Halaman admin tidak bisa dibuka tanpa login
- Website online di Vercel, database di Supabase
- .env dan password tidak ada di GitHub
