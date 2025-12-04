# CARA MENDAPATKAN GOOGLE MAPS API KEY

## Langkah-langkah:

1. **Buka Google Cloud Console**

    - Kunjungi: https://console.cloud.google.com/

2. **Buat Project Baru atau Pilih Project**

    - Klik dropdown project di bagian atas
    - Klik "NEW PROJECT"
    - Masukkan nama project (contoh: "ForbeeNet")
    - Klik "CREATE"

3. **Enable Google Maps JavaScript API**

    - Di menu samping, pilih "APIs & Services" > "Library"
    - Cari "Maps JavaScript API"
    - Klik dan tekan "ENABLE"
    - Ulangi untuk "Geocoding API" (untuk convert koordinat ke alamat)

4. **Buat API Key**

    - Di menu samping, pilih "APIs & Services" > "Credentials"
    - Klik "CREATE CREDENTIALS" > "API key"
    - Copy API key yang muncul

5. **Restrict API Key (Opsional tapi Disarankan)**

    - Klik API key yang baru dibuat
    - Di "Application restrictions", pilih "HTTP referrers"
    - Tambahkan:
        - http://localhost/\*
        - http://127.0.0.1/*
        - http://yourdomain.com/* (ganti dengan domain Anda)
    - Di "API restrictions", pilih "Restrict key"
    - Centang:
        - Maps JavaScript API
        - Geocoding API
    - Klik "SAVE"

6. **Pasang API Key**
    - Buka file: app/Views/pelanggan/index.php
    - Cari baris: `<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap&libraries=places" async defer></script>`
    - Ganti `YOUR_GOOGLE_MAPS_API_KEY` dengan API key Anda

## Contoh:

```html
<script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx&callback=initMap&libraries=places"
    async
    defer
></script>
```

## Catatan Penting:

-   Google Maps API gratis untuk 28,500 map loads per bulan
-   Jika lebih, akan dikenakan biaya
-   Sebaiknya set billing account untuk menghindari error saat limit gratis habis
-   Pastikan API key tidak dibagikan secara publik (jangan commit ke GitHub public repo)

## Testing:

1. Jalankan query SQL: `add_location_fields.sql`
2. Refresh halaman pelanggan
3. Klik "Tambah Pelanggan"
4. Peta Google Maps akan muncul
5. Klik pada peta untuk memilih lokasi
6. Alamat akan otomatis terisi

## Troubleshooting:

### "Oops! Something went wrong" Error:

#### 1. **Billing Not Enabled** (Penyebab Paling Umum)

-   Buka: https://console.cloud.google.com/billing
-   Pastikan project Anda linked ke billing account
-   Google Maps API GRATIS untuk 28,500 map loads/bulan
-   HARUS enable billing meskipun gratis
-   Solusi:
    -   Klik "Link a billing account"
    -   Buat billing account baru (perlu kartu kredit/debit)
    -   Link ke project Anda
    -   Tidak akan di-charge kecuali melebihi quota gratis

#### 2. **API Restrictions Terlalu Ketat**

-   Buka: https://console.cloud.google.com/apis/credentials
-   Klik API key Anda
-   Di "Application restrictions":
    -   Pilih "None" untuk testing
    -   Atau "HTTP referrers" lalu tambahkan:
        ```
        http://localhost/*
        http://127.0.0.1/*
        ```
-   Di "API restrictions":
    -   Pilih "Don't restrict key" untuk testing
    -   Atau centang: Maps JavaScript API & Geocoding API
-   Klik "SAVE"
-   Tunggu 5 menit untuk propagasi

#### 3. **API Belum Di-Enable**

-   Buka: https://console.cloud.google.com/apis/library
-   Pastikan sudah ENABLE:
    -   ✅ Maps JavaScript API
    -   ✅ Geocoding API
-   Jika belum, klik "ENABLE"

#### 4. **API Key Salah atau Kadaluarsa**

-   Generate API key baru
-   Copy paste dengan hati-hati (no spaces)
-   Ganti di file index.php

#### 5. **Cek Console Browser**

-   Tekan F12 untuk buka Developer Tools
-   Klik tab "Console"
-   Lihat error message:
    -   `ApiNotActivatedMapError`: Enable Maps JavaScript API
    -   `ApiProjectMapError`: Enable billing
    -   `InvalidKeyMapError`: API key salah
    -   `RefererNotAllowedMapError`: HTTP referrer restriction issue
    -   `REQUEST_DENIED`: Geocoding API belum di-enable

### Quick Fix Checklist:

-   [ ] Billing account enabled di Google Cloud Console
-   [ ] Maps JavaScript API enabled
-   [ ] Geocoding API enabled
-   [ ] API key restrictions tidak terlalu ketat
-   [ ] API key sudah benar di kode
-   [ ] Tunggu 5 menit setelah perubahan settings
-   [ ] Clear browser cache dan refresh
-   [ ] Cek console browser untuk error spesifik

### Solusi Cepat - Disable All Restrictions:

1. Buka Credentials → Edit API key
2. Set "Application restrictions" → "None"
3. Set "API restrictions" → "Don't restrict key"
4. Save dan tunggu 5 menit
5. Refresh halaman

**Jika masih error, 99% karena billing belum di-enable!**
