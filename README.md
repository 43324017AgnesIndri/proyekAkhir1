\# Website HKBP Tiberias



Website gereja HKBP Tiberias (PHP + MySQL) dengan dashboard admin.



\## Cara menjalankan

1\. Install XAMPP, lalu jalankan Apache dan MySQL.

2\. Salin folder proyek ke `C:\\xampp\\htdocs\\PA1\_HKBP-Tiberias`.

3\. Buka `http://localhost/phpmyadmin`, buat database bernama `admin\_db`.

4\. Pilih database tersebut, klik Import, lalu pilih file `database/admin\_db.sql`.

5\. Cek pengaturan koneksi di `php/config/koneksi.php` (default: user `root`, password kosong).

6\. Buka `http://localhost/PA1\_HKBP-Tiberias/` di browser.

7\. Login admin lewat `http://localhost/PA1\_HKBP-Tiberias/php/auth/login.php`.

