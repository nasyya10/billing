<?php
$pdo = new PDO('mysql:host=localhost', 'root', 'pasya');
$pdo->exec('DROP DATABASE IF EXISTS billing_db');
$pdo->exec('CREATE DATABASE billing_db');
$pdo->exec('USE billing_db');
$sql = file_get_contents('database/billing_db.sql');
$pdo->exec($sql);
echo "Import done!\n";
