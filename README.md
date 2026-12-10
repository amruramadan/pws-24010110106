# Tugas 1 & 2 Pemrograman Web Service — REST API Wilayah (City & District)

## Identitas Mahasiswa
- **Nama:** Amru Ramadhan *(sesuaikan dengan nama lengkap di SIAKAD)*
- **NIM:** 24010110106

## Perhitungan Nomor Provinsi
Rumus: `(dua digit terakhir NIM mod 38) + 1`

- **NIM:** `24010110106`
- **Dua digit terakhir:** `06`
- **Perhitungan:** `(6 mod 38) + 1 = 6 + 1 = 7`
- **Provinsi:** Bengkulu (Kode Kemendagri: `17`)

## Daftar Endpoint

Semua endpoint diawali dengan `/api` dan menggunakan header `Accept: application/json`.

### 1. City
| Method | Endpoint | Keterangan | Status |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/cities` | Daftar kota (paginasi 10 per halaman, urut berdasarkan `code`) | `200` |
| `GET` | `/api/provinces/{province}/cities` | Daftar kota dalam satu provinsi | `200` / `404` |
| `GET` | `/api/cities/{city}` | Detail kota beserta data induk (`province`) | `200` / `404` |
| `POST` | `/api/cities` | Tambah kota baru | `201` / `422` |
| `PUT` | `/api/cities/{city}` | Ubah data kota (wajib lengkap) | `200` / `422` |
| `PATCH` | `/api/cities/{city}` | Ubah sebagian data kota | `200` / `422` |
| `DELETE` | `/api/cities/{city}` | Hapus kota (*soft delete*; ditolak jika masih memiliki kecamatan) | `204` / `409` |

### 2. District
| Method | Endpoint | Keterangan | Status |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/districts` | Daftar kecamatan (paginasi 10 per halaman, urut berdasarkan `code`) | `200` |
| `GET` | `/api/cities/{city}/districts` | Daftar kecamatan dalam satu kota | `200` / `404` |
| `GET` | `/api/districts/{district}` | Detail kecamatan beserta data induk (`city`) | `200` / `404` |
| `POST` | `/api/districts` | Tambah kecamatan baru | `201` / `422` |
| `PUT` | `/api/districts/{district}` | Ubah data kecamatan (wajib lengkap) | `200` / `422` |
| `PATCH` | `/api/districts/{district}` | Ubah sebagian data kecamatan | `200` / `422` |
| `DELETE` | `/api/districts/{district}` | Hapus kecamatan (*soft delete*) | `204` |