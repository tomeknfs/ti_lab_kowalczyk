<?php
// auth.php - strażnik panelu: bez sesji odsyła do logowania
session_start();
if (empty($_SESSION['uzytkownik'])) {
    header('Location: login.php');
    exit;
}
