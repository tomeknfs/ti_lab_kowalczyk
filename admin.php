<?php
require 'auth.php';   // 1. strażnik
require 'baza.php';
require 'csrf.php';

$bledy = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {   // 2. obsługa formularzy
    csrf_sprawdz();
    $akcja = $_POST['akcja'] ?? '';

    if ($akcja === 'dodaj') {
        $nazwa = trim($_POST['nazwa'] ?? '');
        $cena = (int) ($_POST['cena'] ?? 0);
        if ($nazwa === '' || mb_strlen($nazwa) > 100) {
            $bledy[] = 'Podaj nazwę usługi (maks. 100 znaków).';
        }
        if ($cena <= 0) {
            $bledy[] = 'Cena musi być większa od zera.';
        }
        if (!$bledy) {
            $z = $pdo->prepare('INSERT INTO uslugi (nazwa, cena) VALUES (:nazwa, :cena)');
            $z->execute(['nazwa' => $nazwa, 'cena' => $cena]);
            header('Location: admin.php?ok=dodano');
            exit;
        }
    }

    if ($akcja === 'usun') {
        $z = $pdo->prepare('DELETE FROM uslugi WHERE id = :id');
        $z->execute(['id' => (int) ($_POST['id'] ?? 0)]);
        header('Location: admin.php?ok=usunieto');
        exit;
    }
}

// 3. lista usług do tabeli
$uslugi = $pdo->query('SELECT id, nazwa, cena FROM uslugi ORDER BY nazwa')->fetchAll();

$komunikaty = [
    'dodano' => 'Usługa dodana.',
    'usunieto' => 'Usługa usunięta.',
    'zapisano' => 'Zmiany zapisane.',
];
$ok = $komunikaty[$_GET['ok'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panel Szprychy</title>
  <script src="admin.js" defer></script>
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">
</head>
<body>
  <nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="admin.php">Panel Szprychy</a>
      <div class="d-flex gap-2 align-items-center">
        <span class="navbar-text">Zalogowany: <?= htmlspecialchars($_SESSION['uzytkownik']) ?></span>
        <a class="btn btn-sm btn-outline-light" href="index.php">Strona</a>
        <a class="btn btn-sm btn-light" href="wyloguj.php">Wyloguj</a>
      </div>
    </div>
  </nav>

  <main class="container">
    <div id="komunikat" role="status">
<?php if ($ok !== ''): ?>
      <div class="alert alert-success"><?= htmlspecialchars($ok) ?></div>
<?php endif; ?>
<?php foreach ($bledy as $blad): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($blad) ?></div>
<?php endforeach; ?>
    </div>

    <div class="row g-4">
      <div class="col-lg-8">
        <h1 class="h4">Usługi</h1>
        <table class="table table-striped align-middle">
          <thead>
            <tr><th>Usługa</th><th class="text-end">Cena</th><th class="text-end">Akcje</th></tr>
          </thead>
          <tbody id="lista-uslug">
<?php foreach ($uslugi as $usluga): ?>
            <tr>
              <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
              <td class="text-end"><?= (int) $usluga['cena'] ?> zł</td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary me-1" href="edytuj.php?id=<?= (int) $usluga['id'] ?>">Edytuj</a>
                <form method="post" class="d-inline">
                  <?= csrf_pole() ?>
                  <input type="hidden" name="akcja" value="usun">
                  <input type="hidden" name="id" value="<?= (int) $usluga['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger">Usuń</button>
                </form>
              </td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="col-lg-4">
        <h2 class="h4">Dodaj usługę</h2>
        <form method="post" id="form-dodaj" class="card card-body">
          <?= csrf_pole() ?>
          <input type="hidden" name="akcja" value="dodaj">
          <div class="mb-3">
            <label for="nazwa" class="form-label">Nazwa</label>
            <input id="nazwa" name="nazwa" class="form-control" required maxlength="100">
          </div>
          <div class="mb-3">
            <label for="cena" class="form-label">Cena (zł)</label>
            <input id="cena" name="cena" type="number" min="1" class="form-control" required>
          </div>
          <button class="btn btn-primary">Dodaj</button>
        </form>
      </div>
    </div>
  </main>
</body>
</html>
