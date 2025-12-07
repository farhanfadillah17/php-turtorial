<?php
 $host = 'localhost';
 $dbname = 'turtorialphp';
 $username = 'root';
 $password = '';

try {
    //membuat koneksi ke database pdo
    $pdo = new PDO("mysql:host=$host;
    dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("koeksi databae gagal :" . $e->getMessage());
}


?>