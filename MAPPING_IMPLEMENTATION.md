# IMPLEMENTASI FITUR MAPPING LOKASI PELANGGAN

## ✅ Yang Sudah Diimplementasikan:

### 1. Database

-   ✅ Menambahkan kolom `alamat` (TEXT)
-   ✅ Menambahkan kolom `latitude` (VARCHAR 50)
-   ✅ Menambahkan kolom `longitude` (VARCHAR 50)
-   File SQL: `add_location_fields.sql`

### 2. Model (PelangganModel.php)

-   ✅ Menambahkan `alamat`, `latitude`, `longitude` ke allowedFields

### 3. View (pelanggan/index.php)

#### CSS:

-   ✅ Style untuk container map (#map, #edit_map)
-   ✅ Style untuk location info display
-   ✅ Height 350px untuk tampilan optimal

#### Modal Tambah Pelanggan:

-   ✅ Field Alamat (textarea, auto-fill dari maps)
-   ✅ Google Maps container dengan marker
-   ✅ Hidden input untuk latitude & longitude
-   ✅ Location display (menampilkan koordinat & alamat)

#### Modal Edit Pelanggan:

-   ✅ Field Alamat (textarea, auto-fill dari maps)
-   ✅ Google Maps container dengan marker terpisah
-   ✅ Hidden input untuk latitude & longitude
-   ✅ Location display (menampilkan koordinat & alamat)
-   ✅ Auto-load lokasi existing saat edit

#### JavaScript Functions:

-   ✅ `initMap()` - Initialize 2 maps (tambah & edit)
-   ✅ `placeMarker()` - Place marker dan ambil alamat via Geocoding
-   ✅ Click listener pada map untuk pilih lokasi
-   ✅ Drag listener pada marker untuk pindah lokasi
-   ✅ Auto-center ke lokasi user (geolocation)
-   ✅ Map resize saat modal dibuka
-   ✅ Update marker position saat edit data existing

### 4. Fitur Utama:

#### Tambah Pelanggan:

1. User klik "Tambah Pelanggan"
2. Modal muncul dengan Google Maps
3. User klik pada peta untuk pilih lokasi
4. Marker ditempatkan, koordinat & alamat otomatis terisi
5. User bisa drag marker untuk adjust lokasi
6. Data disimpan ke database saat submit

#### Edit Pelanggan:

1. User klik tombol Edit
2. Modal muncul dengan Google Maps
3. Jika pelanggan sudah punya lokasi, marker muncul di posisi tersebut
4. User bisa klik peta atau drag marker untuk update lokasi
5. Alamat otomatis terupdate
6. Data diupdate saat submit

#### Fitur Tambahan:

-   🌍 Reverse Geocoding (koordinat → alamat)
-   📍 Draggable marker
-   🎯 Auto-center ke lokasi user
-   📱 Responsive map size
-   🔄 Map resize otomatis saat modal show

## 🔧 Setup Yang Diperlukan:

### 1. Google Maps API Key

-   Baca instruksi lengkap di: `GOOGLE_MAPS_SETUP.md`
-   Dapatkan API key gratis di Google Cloud Console
-   Enable: Maps JavaScript API & Geocoding API
-   Ganti `YOUR_GOOGLE_MAPS_API_KEY` di view

### 2. Database

Jalankan SQL query:

```sql
ALTER TABLE `pelanggan`
ADD COLUMN `alamat` TEXT NULL AFTER `no_hp`,
ADD COLUMN `latitude` VARCHAR(50) NULL AFTER `alamat`,
ADD COLUMN `longitude` VARCHAR(50) NULL AFTER `latitude`;
```

## 📋 Cara Penggunaan:

### Tambah Pelanggan Baru:

1. Klik "Tambah Pelanggan"
2. Isi data pelanggan (nama, paket, dll)
3. Scroll ke bagian "Lokasi Pelanggan"
4. Klik pada peta di lokasi pelanggan
5. Alamat otomatis terisi
6. Klik "Simpan"

### Edit Lokasi Pelanggan:

1. Klik tombol Edit pada data pelanggan
2. Scroll ke bagian "Lokasi Pelanggan"
3. Map akan menampilkan lokasi existing (jika ada)
4. Klik pada peta atau drag marker untuk update
5. Klik "Update"

### Lihat Lokasi di Detail:

-   Lokasi tersimpan di database
-   Bisa digunakan untuk fitur lain (misal: peta semua pelanggan)
-   Data koordinat akurat untuk navigasi

## 🎨 Tampilan:

-   Map dengan ukuran 350px x 100% (responsive)
-   Border radius 8px untuk tampilan modern
-   Info display menampilkan: Lat, Lng, dan Alamat lengkap
-   Green marker untuk lokasi terpilih
-   Draggable marker untuk kemudahan adjust

## 💡 Tips:

1. Pastikan koneksi internet aktif (untuk load Google Maps)
2. Zoom in/out untuk akurasi lokasi lebih baik
3. Gunakan satellite view untuk identifikasi bangunan
4. Drag marker untuk penyesuaian presisi
5. Double check alamat yang terisi otomatis

## 🔐 Keamanan:

-   Restrict API key ke domain Anda saja
-   Jangan commit API key ke public repository
-   Monitor penggunaan API di Google Cloud Console
-   Set quota limit jika perlu

## 📊 Data Tersimpan:

```
pelanggan_id | nama_pelanggan | alamat              | latitude    | longitude
-------------|----------------|---------------------|-------------|------------
251204001    | John Doe       | Jl. Raya Segang...  | -6.887020   | 112.616665
```

Semua data lokasi tersimpan dan siap digunakan untuk:

-   Peta semua pelanggan
-   Routing teknisi
-   Analisis coverage area
-   Dan fitur lainnya
