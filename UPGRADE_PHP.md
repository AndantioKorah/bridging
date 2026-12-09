# Catatan Upgrade ke PHP 7.2

Framework: CodeIgniter 3.1.9 (sudah mendukung PHP 7.2, folder `system/` tidak diubah).

## Perubahan

1. **application/helpers/General_helper.php**
   - `encrypt_custom()` dan `decrypt_custom()`: ekstensi `mcrypt` dihapus di PHP 7.2,
     diganti `openssl_encrypt/openssl_decrypt` (AES-256-CBC, zero padding).
     Format hasil sama persis dengan versi mcrypt (base64 dari IV + ciphertext),
     jadi data lama tetap bisa didekripsi.
   - `mergeParents()`: `count($d['children'])` diganti `!empty(...) && is_array(...)`
     agar tidak muncul warning "count(): Parameter must be an array..." di PHP 7.2.

2. **application/libraries/TteLib.php**
   - `signPdfNikPass()` dan `verifPdf()` memanggil `postCurl($url, $data, 'POST')`,
     padahal `postCurl()` menerima satu array `$params`. Di PHP 7.1+ ini memicu
     warning "Illegal string offset". Pemanggilan disesuaikan menjadi array
     (`url`, `data`, `method`, `username`, `password`).

3. **composer.json**
   - `"php": ">=7.2"`, PHPUnit dinaikkan ke `^6.5 || ^7.5`,
     saran `random_compat` (khusus PHP 5) dihapus.

## Langkah di server

1. Pasang PHP 7.2 dengan ekstensi: `mysqli`, `openssl`, `curl`, `mbstring`, `json`.
2. Jalankan `composer install` (folder `vendor/` tidak ada di repositori, padahal
   dibutuhkan oleh `chriskacerguis/codeigniter-restserver` untuk `ws/C_Tte`).
3. Pastikan `$config['sess_save_path']` di `application/config/config.php` mengarah
   ke folder yang bisa ditulis (saat ini `NULL`, memakai `session.save_path` dari php.ini).
4. Uji login, halaman utama, dan endpoint `ws/C_Tte`.

---

# Catatan Upgrade ke PHP 8 (8.0 – 8.3)

Diterapkan setelah patch PHP 7.2. Hasilnya tetap bisa berjalan di PHP 7.2.

1. **Folder `system/` dinaikkan dari CodeIgniter 3.1.9 ke 3.1.13** (versi CI 3 terakhir,
   memperbaiki kompatibilitas PHP 8.0/8.1). Modifikasi lokal proyek ini diterapkan ulang:
   - `system/core/Exceptions.php`: pemanggilan `throwException($er)` tetap ada.
   - `system/libraries/Session/Session.php`: empat `ini_set('session.*')` tetap dinonaktifkan.
   - `system/libraries/Session/Session_bu.php` tetap disimpan.
2. **`#[AllowDynamicProperties]`** ditambahkan pada semua kelas di `system/` (138 kelas).
   Tanpa ini PHP 8.2+ memunculkan peringatan "Creation of dynamic property ... is deprecated"
   di setiap halaman. Di PHP 7.x atribut ini dianggap komentar.
3. **`system/core/Exceptions.php`**: `throwException()` dipanggil hanya jika fungsinya sudah ada
   (`function_exists`). Sebelumnya, error yang muncul sebelum helper dimuat berubah menjadi
   fatal error "Call to undefined function throwException()".
4. **`application/libraries/General_Library.php`**: `$_SERVER["REDIRECT_QUERY_STRING"]` dicek
   dengan `isset()` (PHP 8 memberi Warning untuk indeks yang tidak ada, dan `substr(null)`
   deprecated di 8.1).
5. **`composer.json`**: `"php": "^7.2 || ^8.0"`.

## Catatan untuk server Linux

Nama file berbeda huruf besar/kecil dengan yang dipanggil di `config/autoload.php`.
Di Windows tidak masalah, tetapi di Linux file tidak akan ditemukan:
- `general_helper` → file `General_helper.php` (seharusnya `general_helper.php`)
- `general_library` → file `General_Library.php` (seharusnya `General_library.php`)
- `ttelib` → file `TteLib.php` (seharusnya `Ttelib.php`)

---

# Catatan Upgrade ke PHP 8.4

Diterapkan setelah patch PHP 8. Hasilnya tetap berjalan di PHP 7.2 – 8.3.

1. **`system/core/Exceptions.php`**: konstanta `E_STRICT` (dihapus di PHP 8.4) diganti
   nilai angkanya `2048`. Inilah penyebab error
   "Constant E_STRICT is deprecated since 8.4" di baris 77.
2. **`index.php`, `index_bu.php`, `tests/Bootstrap.php`**: `~E_STRICT` dihapus dari
   `error_reporting()` (di PHP 8 level ini sudah tidak dipakai).
3. **`system/libraries/Session/Session.php`**: CodeIgniter tidak lagi mengubah
   `session.sid_length` lewat `ini_set()` di PHP 8.4+, karena pengaturan itu deprecated.
   Panjang session ID memakai bawaan PHP.
4. **`system/database/drivers/mysqli/mysqli_driver.php`**: `mysqli::ping()` (deprecated
   di 8.4) diganti `SELECT 1` pada fungsi `reconnect()` untuk PHP 8.4+.
5. **`system/libraries/Encryption.php`**: parameter `array $params = NULL` diubah menjadi
   `?array $params = NULL` (parameter nullable implisit deprecated di 8.4).

Belum diubah: library XML-RPC CodeIgniter (`Xmlrpc.php`, `Xmlrpcs.php`) memakai
`xml_set_object()` yang deprecated di 8.4, tetapi library itu tidak dipakai aplikasi ini.
