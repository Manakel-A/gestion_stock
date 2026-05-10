<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$db = new PDO(
    "mysql:host=localhost;dbname=gestock;charset=utf8",
    "root",
    "",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]
);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

