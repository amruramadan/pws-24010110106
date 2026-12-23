# Tugas 1 & 2 Pemrograman Web Service — REST API Wilayah (City & District)

# Tugas 1, 2 & 3 Pemrograman Web Service — REST API Wilayah (Province, City & District)

## Identitas Mahasiswa

- **Nama:** Amru Ramadhan _(sesuaikan dengan nama lengkap di SIAKAD)_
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

| Method   | Endpoint                           | Keterangan                                                        | Status        |
| :------- | :--------------------------------- | :---------------------------------------------------------------- | :------------ |
| `GET`    | `/api/cities`                      | Daftar kota (paginasi 10 per halaman, urut berdasarkan `code`)    | `200`         |
| `GET`    | `/api/provinces/{province}/cities` | Daftar kota dalam satu provinsi                                   | `200` / `404` |
| `GET`    | `/api/cities/{city}`               | Detail kota beserta data induk (`province`)                       | `200` / `404` |
| `POST`   | `/api/cities`                      | Tambah kota baru                                                  | `201` / `422` |
| `PUT`    | `/api/cities/{city}`               | Ubah data kota (wajib lengkap)                                    | `200` / `422` |
| `PATCH`  | `/api/cities/{city}`               | Ubah sebagian data kota                                           | `200` / `422` |
| `DELETE` | `/api/cities/{city}`               | Hapus kota (_soft delete_; ditolak jika masih memiliki kecamatan) | `204` / `409` |

### 2. District

| Method   | Endpoint                       | Keterangan                                                          | Status        |
| :------- | :----------------------------- | :------------------------------------------------------------------ | :------------ |
| `GET`    | `/api/districts`               | Daftar kecamatan (paginasi 10 per halaman, urut berdasarkan `code`) | `200`         |
| `GET`    | `/api/cities/{city}/districts` | Daftar kecamatan dalam satu kota                                    | `200` / `404` |
| `GET`    | `/api/districts/{district}`    | Detail kecamatan beserta data induk (`city`)                        | `200` / `404` |
| `POST`   | `/api/districts`               | Tambah kecamatan baru                                               | `201` / `422` |
| `PUT`    | `/api/districts/{district}`    | Ubah data kecamatan (wajib lengkap)                                 | `200` / `422` |
| `PATCH`  | `/api/districts/{district}`    | Ubah sebagian data kecamatan                                        | `200` / `422` |
| `DELETE` | `/api/districts/{district}`    | Hapus kecamatan (_soft delete_)                                     | `204`         |

## 3. Autentikasi (JWT)

API menggunakan JSON Web Token (JWT) untuk mengamankan endpoint wilayah.

| Method | Endpoint            | Keterangan                                  | Status        |
| :----- | :------------------ | :------------------------------------------ | :------------ |
| `POST` | `/api/auth/login`   | Login dan mendapatkan token                 | `200` / `401` |
| `GET`  | `/api/auth/me`      | Mendapatkan data pengguna yang sedang login | `200` / `401` |
| `POST` | `/api/auth/refresh` | Memperbarui token                           | `200` / `401` |
| `POST` | `/api/auth/logout`  | Logout dan menghapus token aktif            | `200` / `401` |

Endpoint wilayah memerlukan header:

```http
Accept: application/json
Authorization: Bearer {token}
```

## 4. Hak Akses Berdasarkan Role

API memiliki tiga role pengguna, yaitu `admin`, `operator`, dan `user`.

| Aktivitas                              | Admin | Operator | User |
| :------------------------------------- | :---: | :------: | :--: |
| Melihat Province, City, District       |   ✓   |    ✓     |  ✓   |
| Menambah, mengubah, menghapus Province |   ✓   |    ✗     |  ✗   |
| Menambah, mengubah, menghapus City     |   ✓   |    ✓     |  ✗   |
| Menambah, mengubah, menghapus District |   ✓   |    ✓     |  ✗   |
| Restore City dan District              |   ✓   |    ✗     |  ✗   |

Semua endpoint Province, City, dan District wajib menggunakan autentikasi JWT.

## 5. Endpoint Restore

Endpoint restore digunakan untuk mengembalikan data yang sebelumnya dihapus menggunakan soft delete.

| Method | Endpoint                      | Keterangan                  | Status                |
| :----- | :---------------------------- | :-------------------------- | :-------------------- |
| `POST` | `/api/cities/{id}/restore`    | Mengembalikan data City     | `200` / `404` / `409` |
| `POST` | `/api/districts/{id}/restore` | Mengembalikan data District | `200` / `404` / `409` |

Ketentuan restore:

- Hanya admin yang dapat melakukan restore.
- Jika data tidak ditemukan atau sudah aktif, API mengembalikan `404 Data not found.`
- Jika Province induk sudah dihapus, restore City mengembalikan `409 Province is deleted.`
- Jika City induk sudah dihapus, restore District mengembalikan `409 City is deleted.`

### Contoh Respons Restore Berhasil

Status: `200 OK`

```json
{
    "data": {
        "id": 5,
        "province_id": 3,
        "code": "17.72",
        "name": "Kota Uji Operator"
    }
}
```

### Contoh Respons Restore Gagal

Status: `409 Conflict`

```json
{
    "message": "Province is deleted."
}
```

## 6. Akun Pengujian

| Role     | Email                  | Password      |
| :------- | :--------------------- | :------------ |
| Admin    | `admin@example.com`    | `admin123`    |
| Operator | `operator@example.com` | `operator123` |
| User     | `user@example.com`     | `user123`     |

Akun tersebut digunakan untuk menguji autentikasi dan pembatasan hak akses API.
