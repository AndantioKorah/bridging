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
