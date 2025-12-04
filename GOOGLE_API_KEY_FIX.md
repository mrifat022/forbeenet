# 🔑 CARA MENDAPATKAN GOOGLE MAPS API KEY YANG PASTI WORK

## ⚠️ PENTING - Jika Muncul Authentication Error

Jika muncul error **"Google Maps API Error: Authentication failed"**, ikuti langkah berikut:

---

## 📝 STEP-BY-STEP LENGKAP (Dijamin Work!)

### STEP 1: Buat Project Baru

1. Buka: https://console.cloud.google.com/
2. Login dengan akun Google Anda
3. Klik dropdown **Project** di bagian atas
4. Klik **"NEW PROJECT"**
5. Nama project: `ForbeeNetMaps` (atau nama lain)
6. Klik **"CREATE"**
7. **Tunggu 30 detik** sampai project selesai dibuat
8. Pastikan project yang baru sudah terpilih (lihat di dropdown atas)

---

### STEP 2: Enable Billing Account (WAJIB!)

> Google Maps API GRATIS tapi HARUS enable billing untuk verifikasi

1. Buka: https://console.cloud.google.com/billing
2. Klik **"Link a billing account"**
3. Jika belum punya billing account:
    - Klik **"CREATE BILLING ACCOUNT"**
    - Isi informasi (nama, alamat)
    - Masukkan kartu kredit/debit untuk verifikasi
    - **JANGAN KHAWATIR**: Tidak akan di-charge jika di bawah quota gratis
4. Link billing account ke project `ForbeeNetMaps`
5. Klik **"SET ACCOUNT"**

**✅ Billing Account Status harus: "Active"**

---

### STEP 3: Enable APIs yang Diperlukan

1. Buka: https://console.cloud.google.com/apis/library
2. Pastikan project **ForbeeNetMaps** terpilih
3. Search dan Enable API berikut (satu per satu):

    **a. Maps JavaScript API**

    - Search: "Maps JavaScript API"
    - Klik hasil pertama
    - Klik **"ENABLE"**
    - Tunggu sampai muncul "API enabled"

    **b. Geocoding API**

    - Klik **"Go to API Library"** atau back
    - Search: "Geocoding API"
    - Klik hasil pertama
    - Klik **"ENABLE"**
    - Tunggu sampai muncul "API enabled"

**✅ Kedua API harus status: "Enabled"**

---

### STEP 4: Buat API Key BARU

1. Buka: https://console.cloud.google.com/apis/credentials
2. Pastikan project **ForbeeNetMaps** terpilih
3. Klik **"+ CREATE CREDENTIALS"**
4. Pilih **"API key"**
5. API key akan muncul → **COPY** key tersebut
6. **JANGAN CLOSE** popup dulu!

---

### STEP 5: Set API Key Restrictions (PENTING!)

Masih di popup API key:

1. Klik **"EDIT API KEY"** atau "SHOW KEY"
2. Di bagian **"API restrictions"**:

    - Pilih **"Restrict key"**
    - Centang **HANYA** 2 API ini:
        - ✅ Maps JavaScript API
        - ✅ Geocoding API
    - Jangan centang yang lain

3. Di bagian **"Application restrictions"**:

    - **UNTUK TESTING**: Pilih **"None"**
    - **UNTUK PRODUCTION**: Pilih "HTTP referrers (web sites)" lalu tambahkan:
        ```
        http://localhost/*
        http://localhost:8080/*
        http://127.0.0.1/*
        http://yourdomain.com/*
        ```

4. Klik **"SAVE"**
5. **COPY API KEY** sekali lagi untuk memastikan

---

### STEP 6: Pasang API Key di Kode

1. Buka file: `app/Views/pelanggan/index.php`
2. Cari bagian kode ini (sekitar baris 1523):
    ```javascript
    const GOOGLE_MAPS_CONFIG = {
        apiKey: 'AIzaSyAcoY52P01UFCH3mADMMPKKhYeqZkWuaz4',
    ```
3. **GANTI** dengan API key yang baru:
    ```javascript
    const GOOGLE_MAPS_CONFIG = {
        apiKey: 'YOUR_NEW_API_KEY_HERE',
    ```
4. **SAVE** file

---

### STEP 7: Tunggu dan Test

1. **TUNGGU 5-10 MENIT** (propagasi API key)
2. **CLEAR BROWSER CACHE**:
    - Chrome: Ctrl+Shift+Delete → Clear cache
    - Atau gunakan Incognito mode
3. **RESTART SERVER** (jika pakai development server)
4. **REFRESH** halaman pelanggan
5. Klik **"Tambah Pelanggan"**
6. Map seharusnya sudah muncul! ✅

---

## 🔍 VERIFIKASI API KEY

Cek apakah API key valid dengan cara:

1. Buka URL ini di browser (ganti YOUR_API_KEY):

    ```
    https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap
    ```

2. Jika valid, akan muncul kode JavaScript
3. Jika invalid, akan muncul error message

---

## ❌ TROUBLESHOOTING

### Error: "This API project is not authorized to use this API"

**Solusi:**

-   Enable Maps JavaScript API dan Geocoding API
-   Tunggu 5 menit
-   Refresh halaman

### Error: "The provided API key is invalid"

**Solusi:**

-   Generate API key baru
-   Copy paste dengan hati-hati (no extra spaces)
-   Pastikan tidak ada typo

### Error: "Google Maps API error: ApiNotActivatedMapError"

**Solusi:**

-   Buka: https://console.cloud.google.com/apis/library
-   Enable "Maps JavaScript API"

### Error: "Google Maps API error: ApiProjectMapError"

**Solusi:**

-   Enable billing account
-   Ini masalah paling umum!

### Masih Error Setelah Semua Langkah?

**Solusi Ultimate:**

1. Hapus project lama
2. Buat project BARU dari awal
3. Ikuti SEMUA langkah di atas dengan teliti
4. Jangan skip billing account!

---

## 💰 BIAYA

| Penggunaan | Gratis Tier           | Setelah Gratis |
| ---------- | --------------------- | -------------- |
| Map Loads  | 28,500/bulan          | $7 per 1000    |
| Geocoding  | 40,000 requests/bulan | $5 per 1000    |

**Untuk aplikasi kecil-menengah, seharusnya GRATIS selamanya!**

---

## ✅ CHECKLIST FINAL

Sebelum test, pastikan:

-   [ ] Project baru sudah dibuat
-   [ ] Billing account sudah linked dan active
-   [ ] Maps JavaScript API sudah enabled
-   [ ] Geocoding API sudah enabled
-   [ ] API key sudah dibuat dan di-copy
-   [ ] API restrictions: Restrict to 2 APIs (Maps JS & Geocoding)
-   [ ] Application restrictions: None (untuk testing)
-   [ ] API key sudah dipasang di kode
-   [ ] Sudah tunggu 5-10 menit
-   [ ] Browser cache sudah di-clear
-   [ ] Halaman sudah di-refresh

Jika semua sudah ✅, **PASTI WORK!** 🎉

---

## 📞 BANTUAN TAMBAHAN

Jika masih error, ambil screenshot dari:

1. Console browser (F12 → Console tab)
2. Network tab (F12 → Network → filter "maps")
3. Error message yang muncul

Lalu tanyakan dengan detail error tersebut.
