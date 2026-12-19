<?php
require 'auth.php';
require 'baza.php';
require 'csrf.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$z = $pdo->prepare('SELECT id, nazwa, cena FROM uslugi WHERE id = :id');
$z->execute(['id' => $id]);
$usluga = $z->fetch();
if (!$usluga) {
    header('Location: admin.php');
    exit;
}

$bledy = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_sprawdz();
    $nazwa = trim($_POST['nazwa'] ?? '');
    $cena = (int) ($_POST['cena'] ?? 0);
    if ($nazwa === '' || mb_strlen($nazwa) > 100) {
        $bledy[] = 'Podaj nazwę usługi (maks. 100 znaków).';
    }
    if ($cena <= 0) {
        $bledy[] = 'Cena musi być większa od zera.';
    }
    if (!$bledy) {
        $z = $pdo->prepare('UPDATE uslugi SET nazwa = :nazwa, cena = :cena WHERE id = :id');
        $z->execute(['nazwa' => $nazwa, 'cena' => $cena, 'id' => $id]);
        header('Location: admin.php?ok=zapisano');
        exit;
    }
    $usluga['nazwa'] = $nazwa;
    $usluga['cena'] = $cena;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edycja usługi - panel Szprychy</title>
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">
</head>
<body>
  <main class="container py-4" style="max-width: 520px;">
    <h1 class="h4 mb-3">Edycja usługi</h1>
<?php foreach ($bledy as $blad): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($blad) ?></div>
<?php endforeach; ?>
    <form method="post" class="card card-body">
      <?= csrf_pole() ?>
      <input type="hidden" name="id" value="<?= (int) $usluga['id'] ?>">
      <div class="mb-3">
        <label for="nazwa" class="form-label">Nazwa</label>
        <input id="nazwa" name="nazwa" class="form-control" required maxlength="100"
          value="<?= htmlspecialchars($usluga['nazwa']) ?>">
      </div>
      <div class="mb-3">
        <label for="cena" class="form-label">Cena (zł)</label>
        <input id="cena" name="cena" type="number" min="1" class="form-control" required
          value="<?= (int) $usluga['cena'] ?>">
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary">Zapisz</button>
        <a class="btn btn-outline-secondary" href="admin.php">Anuluj</a>
      </div>
    </form>
  </main>
</body>
</html>
