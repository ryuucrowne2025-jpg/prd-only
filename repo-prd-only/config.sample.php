<?php
// Salin file ini menjadi config.php lalu isi bila memakai MySQL.
// Tanpa config.php, aplikasi otomatis memakai SQLite (folder data/ harus dapat ditulis).
define('DB_DRIVER', 'mysql');   // 'mysql' atau 'sqlite'
define('DB_HOST', 'localhost');
define('DB_NAME', 'nama_database');
define('DB_USER', 'user_database');
define('DB_PASS', 'password_database');
