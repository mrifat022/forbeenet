# SETUP MIKROTIK INTEGRATION

## Langkah-langkah Setup:

### 1. Enable Extension Sockets di PHP

Edit file `php.ini` di XAMPP:

-   Lokasi: `C:\xampp\php\php.ini`
-   Cari baris: `;extension=sockets`
-   Hapus `;` (uncomment) menjadi: `extension=sockets`
-   Restart Apache di XAMPP Control Panel

### 2. Import Database Table

Jalankan SQL file yang sudah dibuat:

```bash
mysql -u root -p forbee_db < create_mikrotik_table.sql
```

Atau via phpMyAdmin:

-   Buka: http://localhost/phpmyadmin
-   Pilih database: `forbee_db`
-   Klik tab "Import"
-   Pilih file: `create_mikrotik_table.sql`
-   Klik "Go"

### 3. Pastikan Encryption Key Sudah Diset

Edit file `.env`:

```
encryption.key = YOUR_ENCRYPTION_KEY_HERE
```

Jika belum ada, generate key baru:

```bash
php spark key:generate
```

### 4. Konfigurasi Mikrotik

Di router Mikrotik, pastikan API Service sudah aktif:

```
/ip service print
/ip service set api disabled=no
/ip service set api port=8728
```

Buat user khusus untuk API (opsional):

```
/user add name=api-user group=full password=your-password
```

### 5. Test Koneksi

1. Buka halaman Mikrotik: http://localhost/forbeenet/mikrotik
2. Klik "Tambah Mikrotik"
3. Isi form:
    - Nama Server: Main Server
    - Host: [IP Mikrotik] (contoh: 192.168.88.1)
    - Port: 8728
    - Username: admin (atau user yang dibuat)
    - Password: [password mikrotik]
4. Klik "Simpan"
5. Klik tombol "Test Koneksi" (ikon plug)

### 6. Fitur yang Tersedia

-   **Tambah Server**: Menyimpan konfigurasi server Mikrotik
-   **Edit Server**: Mengubah konfigurasi server
-   **Hapus Server**: Menghapus server dari database
-   **Test Koneksi**: Menguji koneksi ke Mikrotik
-   **Info Server**: Melihat informasi system resource Mikrotik

### 7. Troubleshooting

**Error: Extension sockets tidak tersedia**

-   Pastikan sudah enable extension sockets di php.ini
-   Restart Apache setelah edit php.ini

**Error: Gagal terhubung**

-   Pastikan IP Mikrotik benar dan dapat di-ping
-   Pastikan API Service aktif di Mikrotik
-   Pastikan port 8728 tidak diblok firewall
-   Pastikan username dan password benar

**Error: Login gagal**

-   Periksa username dan password
-   Pastikan user memiliki hak akses API

**Error: Timeout**

-   Pastikan network antara server dan Mikrotik lancar
-   Coba increase timeout di MikrotikAPI.php (default: 5 detik)

### 8. Security Notes

-   Password disimpan dengan enkripsi AES-256
-   Gunakan user khusus dengan permission minimal di Mikrotik
-   Batasi akses IP yang bisa mengakses API Mikrotik
-   Gunakan VPN jika Mikrotik di remote location

### 9. Pengembangan Selanjutnya

Fitur yang bisa ditambahkan:

-   Monitor bandwidth real-time
-   Manage PPPoE users
-   Manage hotspot users
-   Backup & restore configuration
-   Queue management
-   Firewall rules management
-   DHCP lease management

## File yang Dibuat:

1. `app/Models/MikrotikModel.php` - Model untuk database
2. `app/Libraries/MikrotikAPI.php` - Library untuk komunikasi API
3. `app/Controllers/Mikrotik.php` - Controller dengan CRUD
4. `app/Views/mikrotik/index.php` - View dengan form
5. `create_mikrotik_table.sql` - SQL untuk create table

## Routes yang Tersedia:

-   `GET /mikrotik` - Halaman utama
-   `POST /mikrotik/save` - Simpan server baru
-   `GET /mikrotik/find/{id}` - Get data server
-   `POST /mikrotik/update/{id}` - Update server
-   `POST /mikrotik/delete` - Hapus server
-   `POST /mikrotik/testConnection` - Test koneksi
-   `GET /mikrotik/getServerInfo/{id}` - Get info server

Selamat! Sistem integrasi Mikrotik sudah siap digunakan! 🚀
