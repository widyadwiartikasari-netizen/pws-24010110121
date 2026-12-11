# REST API Wilayah: Province, City, dan District

- **Nama:** Widya Dwi Artika Sari
- **NIM:** 24010110121

## Perhitungan Nomor Provinsi
Berdasarkan dua digit terakhir NIM (`21`):
$$\text{Nomor Provinsi} = (21 \bmod 38) + 1 = 21 + 1 = 22$$

- **Provinsi:** Kalimantan Selatan (Kode Wilayah Kemendagri: `63`, Kode Singkatan: `KALSEL`)

## Daftar Endpoint API

### Province
- `GET /api/provinces` — Daftar seluruh provinsi (paginasi)
- `GET /api/provinces/{province}` — Detail provinsi
- `POST /api/provinces` — Tambah provinsi baru
- `PUT / PATCH /api/provinces/{province}` — Ubah data provinsi
- `DELETE /api/provinces/{province}` — Hapus provinsi (soft delete, ditolak `409` jika masih memiliki kota)

### City
- `GET /api/cities` — Daftar seluruh kota/kabupaten (paginasi 10 per halaman, urut `code`)
- `GET /api/provinces/{province}/cities` — Daftar kota/kabupaten pada satu provinsi
- `GET /api/cities/{city}` — Detail kota/kabupaten beserta data induk `province`
- `POST /api/cities` — Tambah kota/kabupaten baru
- `PUT / PATCH /api/cities/{city}` — Ubah data kota/kabupaten (`PUT` wajib lengkap, `PATCH` boleh sebagian)
- `DELETE /api/cities/{city}` — Hapus kota/kabupaten (soft delete, ditolak `409` jika masih memiliki kecamatan)

### District
- `GET /api/districts` — Daftar seluruh kecamatan (paginasi 10 per halaman, urut `code`)
- `GET /api/cities/{city}/districts` — Daftar kecamatan pada satu kota/kabupaten
- `GET /api/districts/{district}` — Detail kecamatan beserta data induk `city`
- `POST /api/districts` — Tambah kecamatan baru
- `PUT / PATCH /api/districts/{district}` — Ubah data kecamatan (`PUT` wajib lengkap, `PATCH` boleh sebagian)
- `DELETE /api/districts/{district}` — Hapus kecamatan (soft delete)