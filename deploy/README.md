# Ekraf Badung di server

Aplikasi berjalan di `/srv/ekraftbadung` dengan URL https://hikari.my.id/ekraftbadung/. Apache memuat `httpd-ekraftbadung.conf` di dalam kedua VirtualHost hikari.my.id untuk port 80 dan 443. Cloudflare Tunnel meneruskan skema melalui X-Forwarded-Proto dari localhost.

## Memulihkan konfigurasi pada checkout baru

Setelah `composer install --no-dev`, jalankan perintah berikut dari direktori proyek dengan akun yang memiliki kunci produksi.

```bash
umask 077
LARAVEL_ENV_ENCRYPTION_KEY="$(cat "$HOME/.config/ekraftbadung/env.key")" php artisan env:decrypt
```

Simpan salinan kunci secara terpisah di tempat aman. Jangan commit kunci atau file .env. Database dan akun MariaDB harus sudah tersedia. File unggahan perlu dipulihkan terpisah dari Git.

Jalankan `php artisan storage:link` jika tautan belum tersedia. Pastikan PHP-FPM dapat menulis ke storage dan bootstrap/cache. Jalankan `php artisan config:cache` dan `php artisan view:cache` dengan pengguna PHP-FPM setelah konfigurasi berubah.
