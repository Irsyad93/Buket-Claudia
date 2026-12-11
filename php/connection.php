<?php
$db = mysqli_connect('localhost', 'root', '');

if (!$db) {
    die('Unable to connect to MySQL. Make sure MySQL in XAMPP is running.');
}

$databaseName = 'db_userdata';
$databaseSql = "CREATE DATABASE IF NOT EXISTS `$databaseName`
                CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";

if (!mysqli_query($db, $databaseSql)) {
    die('Unable to create database db_userdata: ' . mysqli_error($db));
}

if (!mysqli_select_db($db, $databaseName)) {
    die('Unable to select database db_userdata: ' . mysqli_error($db));
}

$createUsersTable = "CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    age INT NULL,
    address VARCHAR(255) NULL,
    contact VARCHAR(50) NULL,
    gender VARCHAR(20) NULL,
    PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!mysqli_query($db, $createUsersTable)) {
    die('Unable to create users table: ' . mysqli_error($db));
}
?>