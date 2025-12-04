# 🔧 Mikrotik Connection Troubleshooting Guide

## Error: "Unable to establish socket session"

Error ini menandakan **masalah pada layer network/transport**, BUKAN masalah pada aplikasi web.

---

## 📋 Diagnostic Tools Tersedia

### 1. **Web-Based Diagnostic** (Recommended)

Buka di browser:

```
http://localhost/forbeenet/public/test_mikrotik_connection.php
```

Tool ini akan menampilkan:

-   ✅ DNS Resolution status
-   ✅ Network ping test
-   ✅ Port connectivity test
-   ✅ Response time
-   ✅ Detailed error messages
-   ✅ Recommendations

### 2. **Python Monitor** (Realtime)

Jalankan di terminal:

```bash
# Install dependencies
pip install colorama

# Run monitor
python mikrotik_monitor.py
```

Monitor akan check koneksi setiap 5 detik dan menampilkan status realtime.

### 3. **Built-in Diagnostic** (Di Aplikasi)

Klik tombol "Test Connection" di halaman Mikrotik untuk melihat diagnostic detail.

---

## 🔍 Cara Menentukan Penyebab

### Step 1: Jalankan Web Diagnostic

```
http://localhost/forbeenet/public/test_mikrotik_connection.php
```

Lihat hasil test:

#### ✅ **Jika SEMUA test PASSED (Ping ✓, Port ✓)**

**Kesimpulan:** Masalah pada **aplikasi/credential**, BUKAN network.

**Penyebab:**

-   Username atau password salah
-   User tidak punya permission API
-   Library RouterOS bermasalah

**Solusi:**

1. Login Mikrotik via Winbox
2. Cek user permission:
    ```
    /user print detail
    ```
3. Pastikan user punya group dengan policy: `api,read,write`
4. Test dengan user `admin` dulu untuk memastikan

---

#### ❌ **Jika Ping FAILED (✗ Host Unreachable)**

**Kesimpulan:** Masalah pada **Network Layer (Layer 3)** - Mikrotik tidak dapat dijangkau.

**Penyebab:**

-   Mikrotik mati/offline
-   Kabel network putus
-   IP address salah
-   Router/Switch bermasalah
-   Network routing salah

**Solusi:**

1. **Cek fisik Mikrotik:**

    - Lampu power nyala?
    - Lampu ethernet berkedip?
    - Mikrotik hang? Coba reboot

2. **Cek IP address:**

    ```bash
    # Ping dari Command Prompt
    ping 41.216.186.50
    ```

    Jika unreachable, IP salah atau Mikrotik offline

3. **Cek kabel network:**

    - Coba ganti kabel
    - Cek port switch

4. **Login via console/Winbox:**
    - Gunakan MAC address untuk connect via Winbox
    - Cek IP interface: `/ip address print`

---

#### ❌ **Jika Ping PASSED (✓) tapi Port FAILED (✗)**

**Kesimpulan:** Masalah pada **Transport Layer (Layer 4)** - Port tidak terbuka.

**Penyebab:**

-   API Service tidak aktif
-   Port salah (default: 8728)
-   Firewall memblokir
-   Router overload/hang

**Solusi:**

1. **Aktifkan API Service:**
   Login Mikrotik, jalankan:

    ```
    /ip service print
    /ip service set api disabled=no port=8728
    ```

2. **Cek port yang benar:**

    ```
    /ip service print where name=api
    ```

    Output harus:

    ```
    Flags: X - disabled
     #   NAME     PORT  ADDRESS
     0   api      8728  0.0.0.0/0
    ```

    (tidak ada flag X)

3. **Cek firewall:**

    ```
    /ip firewall filter print where chain=input
    ```

    Jika ada rule yang drop, tambahkan rule allow:

    ```
    /ip firewall filter add chain=input protocol=tcp dst-port=8728 action=accept place-before=0
    ```

4. **Allow dari semua IP (untuk testing):**

    ```
    /ip service set api address=0.0.0.0/0
    ```

5. **Test port dari Command Prompt:**
    ```bash
    telnet 41.216.186.50 8728
    ```
    Jika "Could not open connection", berarti port tertutup.

---

## 🛠️ Quick Fix Checklist

### Di Mikrotik (Login via Winbox/Console):

```bash
# 1. Enable API service
/ip service set api disabled=no port=8728

# 2. Allow all IP (testing only)
/ip service set api address=0.0.0.0/0

# 3. Disable firewall (testing only)
/ip firewall filter disable [find chain=input]

# 4. Cek resource (pastikan tidak overload)
/system resource print

# 5. Restart API service
/ip service set api disabled=yes
/ip service set api disabled=no
```

### Di Server Web:

```bash
# 1. Test ping
ping 41.216.186.50

# 2. Test port dengan telnet
telnet 41.216.186.50 8728

# 3. Run diagnostic
http://localhost/forbeenet/public/test_mikrotik_connection.php
```

---

## 📊 Interpretasi Error Messages

### Error: "Connection timeout"

-   **Layer:** Network (Layer 3)
-   **Penyebab:** Host tidak dapat dijangkau
-   **Fix:** Cek ping, IP address, kabel network

### Error: "Connection refused"

-   **Layer:** Transport (Layer 4)
-   **Penyebab:** Port tertutup atau service tidak running
-   **Fix:** Aktifkan API service, cek port number

### Error: "Cannot read from socket"

-   **Layer:** Application (Layer 7)
-   **Penyebab:** Koneksi terputus saat read
-   **Fix:** Cek Mikrotik tidak overload, restart service

### Error: "Login failed"

-   **Layer:** Application (Layer 7)
-   **Penyebab:** Username/password salah atau permission kurang
-   **Fix:** Cek credential dan user permission

---

## 🔄 Troubleshooting Workflow

```
┌─────────────────────────────┐
│  Koneksi Mikrotik GAGAL     │
└──────────┬──────────────────┘
           │
           ▼
    ┌──────────────┐
    │ Run Web      │
    │ Diagnostic   │
    └──────┬───────┘
           │
           ▼
    ┌──────────────────┐
    │ Ping Test?       │
    └──────┬───────────┘
           │
      ┌────┴────┐
      │         │
    PASS      FAIL
      │         │
      │         ▼
      │    ┌─────────────────┐
      │    │ NETWORK PROBLEM │
      │    │ - Cek Mikrotik  │
      │    │ - Cek IP        │
      │    │ - Cek Kabel     │
      │    └─────────────────┘
      │
      ▼
┌──────────────────┐
│ Port Test?       │
└──────┬───────────┘
       │
  ┌────┴────┐
  │         │
PASS      FAIL
  │         │
  │         ▼
  │    ┌─────────────────┐
  │    │ SERVICE PROBLEM │
  │    │ - Enable API    │
  │    │ - Cek Firewall  │
  │    │ - Cek Port      │
  │    └─────────────────┘
  │
  ▼
┌──────────────────┐
│ APP/AUTH PROBLEM │
│ - Cek Credential │
│ - Cek Permission │
│ - Test Library   │
└──────────────────┘
```

---

## 💡 Best Practices

### Development/Testing:

1. **Disable firewall sementara** untuk isolasi masalah
2. **Allow semua IP** di service API (address=0.0.0.0/0)
3. **Gunakan port default** (8728) untuk menghindari konflik
4. **Monitor logs** di Mikrotik: `/log print where topics~"api"`

### Production:

1. **Enable firewall** dengan rule allow spesifik untuk IP server web
2. **Restrict IP** di service API (address=192.168.1.100)
3. **Gunakan SSL** jika memungkinkan (port 8729)
4. **Set timeout** yang wajar di aplikasi (5-10 detik)
5. **Implement retry logic** untuk handle koneksi terputus
6. **Monitor uptime** dengan cron job

---

## 📞 Emergency Contact

Jika semua diagnostic menunjukkan OK tapi tetap gagal:

1. **Restart Mikrotik:**

    ```
    /system reboot
    ```

2. **Reset API service:**

    ```
    /ip service set api disabled=yes
    /system scheduler add name=enable-api on-event="/ip service set api disabled=no" start-time=startup interval=5s
    /system reboot
    ```

3. **Backup config dan upgrade RouterOS** ke versi terbaru

4. **Test dengan Postman/cURL** untuk memastikan API endpoint reachable

---

## 📝 Logging & Monitoring

### Enable API Logging di Mikrotik:

```bash
/system logging add topics=api action=memory
/log print where topics~"api"
```

### Monitor di Aplikasi Web:

File: `writable/logs/log-*.php`

Cek error log untuk detail koneksi gagal.

---

## ✅ Success Indicators

Koneksi **BERHASIL** jika:

-   ✅ Ping response time < 100ms
-   ✅ Port open dengan response time < 500ms
-   ✅ API login success
-   ✅ `/system/identity/print` mengembalikan data
-   ✅ Status di database berubah jadi 'aktif'

---

**Last Updated:** 2025-12-05  
**Version:** 1.0  
**Author:** ForBeeNet Development Team
