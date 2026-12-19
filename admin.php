<?php
require 'auth.php';
?>
<!DOCTYPE html>
<html lang="pl">
<head><meta charset="UTF-8"><title>Panel Szprychy</title></head>
<body>
  <p>Witaj, <?= htmlspecialchars($_SESSION['uzytkownik']) ?></p>
  <p><a href="wyloguj.php">Wyloguj</a></p>
</body>
</html>
