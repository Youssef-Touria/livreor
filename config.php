<?php
// ---- Paramètres de connexion ----
$db_host = 'localhost';
$db_user = 'root';      // en local : souvent 'root'
$db_pass = '';          // en local : souvent vide
$db_name = 'livreor';   // nom de ta base

// ---- Connexion MySQLi ----
$mysqli = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$mysqli) {
    die('Erreur de connexion MySQL : ' . mysqli_connect_error());
}
mysqli_set_charset($mysqli, 'utf8mb4');

// ---- Session ----
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- Helper: redirection ----
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
