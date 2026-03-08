# SCSS Watch Service (auto-run di server)

Agar `watch:scss` jalan otomatis dan ikut nyala setelah server restart.

## 1. Install service systemd

Jalankan dengan **root** (atau sudo):

```bash
# Copy service ke systemd
sudo cp /var/www/html/abifateknikindonesia/deploy/abifa-watch-scss.service /etc/systemd/system/

# Reload daemon
sudo systemctl daemon-reload

# Aktifkan agar jalan saat boot
sudo systemctl enable abifa-watch-scss

# Jalankan sekarang (tanpa perlu reboot)
sudo systemctl start abifa-watch-scss

# Cek status
sudo systemctl status abifa-watch-scss
```

## 2. Perintah berguna

```bash
# Stop
sudo systemctl stop abifa-watch-scss

# Restart
sudo systemctl restart abifa-watch-scss

# Lihat log
sudo journalctl -u abifa-watch-scss -f
```

## 3. Jika pakai NVM / Node custom path

Edit service dan uncomment/sesuaikan `Environment=PATH=...` dengan path ke `node`/`npx` Anda, lalu:

```bash
sudo systemctl daemon-reload
sudo systemctl restart abifa-watch-scss
```

## 4. User/Group

Default pakai `www-data` agar file CSS hasil compile bisa dibaca web server. Jika user lain (mis. `deploy`), edit baris `User=` dan `Group=` di file `.service`, lalu `daemon-reload` dan `restart`.
