<?php
$firma = 'Szprycha';
$rok = date('Y');
$imie = $_GET['imie'] ?? 'Gościu';

require 'baza.php';
$cennik = $pdo->query('SELECT nazwa, cena, popularnosc FROM uslugi ORDER BY cena')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Szprycha - serwis rowerowy</title>
  <link rel="stylesheet" href="style.css">
  <script src="app.js" defer></script>
</head>
<body>
  <header class="site-header">
    <a class="logo" href="#">
      <svg viewBox="0 0 120 64" width="72" height="38" role="img" aria-labelledby="logo-tytul">
        <title id="logo-tytul">Szprycha</title>
        <circle cx="28" cy="42" r="18" fill="none" stroke="#4426FF" stroke-width="5"/>
        <circle cx="92" cy="42" r="18" fill="none" stroke="#4426FF" stroke-width="5"/>
        <polyline points="28,42 48,14 80,14 92,42" fill="none" stroke="#1d1d2c" stroke-width="5" stroke-linejoin="round"/>
        <polyline points="48,14 60,42 80,14" fill="none" stroke="#1d1d2c" stroke-width="5" stroke-linejoin="round"/>
      </svg>
      <span><?= $firma ?></span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
    <nav class="menu" id="menu">
      <a href="#uslugi">Usługi</a>
      <a href="#cennik">Cennik</a>
      <a href="#kontakt">Kontakt</a>
    </nav>
  </header>

  <main>
    <h1>Pracownia Rowerowa Szprycha</h1>
    <p class="greeting">Cześć, <?= htmlspecialchars($imie) ?>!</p>
    <p class="lead">Serwis rowerów w Bydgoszczy. Szybko, solidnie i bez zbędnych kosztów.</p>

    <section id="uslugi">
      <h2>Usługi</h2>
      <div class="cards">
        <article class="card">
          <h3>Przegląd</h3>
          <p>Regulacja hamulców i przerzutek, kontrola napędu.</p>
          <p class="card__price">od 120 zł</p>
        </article>
        <article class="card card--highlight">
          <p class="card__badge">Najczęściej wybierane</p>
          <h3>Wymiana dętki</h3>
          <p>Wymiana dętki lub opony od ręki, także w rowerach z przerzutką w piaście.</p>
          <p class="card__price">od 40 zł</p>
        </article>
        <article class="card">
          <h3>Serwis pełny</h3>
          <p>Rozebranie, czyszczenie i smarowanie wszystkich elementów roweru.</p>
          <p class="card__price">od 350 zł</p>
        </article>
      </div>
    </section>

    <section id="cennik">
      <h2>Cennik</h2>
      <div class="filter">
        <label for="max">Pokaż usługi do ceny (zł):</label>
        <input id="max" type="number" min="0" inputmode="numeric" placeholder="np. 100">
      </div>
      <p id="status" role="status"></p>
      <table class="price-table">
        <thead>
          <tr><th>Usługa</th><th class="num">Cena</th></tr>
        </thead>
        <tbody id="lista">
<?php foreach ($cennik as $usluga): ?>
          <tr>
            <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
            <td class="num"><?= $usluga['cena'] ?> zł</td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>

      <h3>Popularność usług</h3>
<?php $najwieksza = max([1, ...array_column($cennik, 'popularnosc')]); ?>
      <svg id="wykres" class="chart" viewBox="0 0 500 <?= count($cennik) * 40 ?>" role="img" aria-label="Wykres popularności usług">
<?php foreach ($cennik as $i => $usluga): ?>
        <text x="0" y="<?= $i * 40 + 19 ?>"><?= htmlspecialchars($usluga['nazwa']) ?></text>
        <rect x="180" y="<?= $i * 40 ?>" width="<?= round($usluga['popularnosc'] / $najwieksza * 260) ?>" height="28"/>
        <text x="<?= 190 + round($usluga['popularnosc'] / $najwieksza * 260) ?>" y="<?= $i * 40 + 19 ?>"><?= $usluga['popularnosc'] ?></text>
<?php endforeach; ?>
      </svg>
    </section>
  </main>

  <footer id="kontakt">
    <h2>Kontakt</h2>
    <address>
      <p>ul. Gdańska 12, 85-005 Bydgoszcz</p>
      <p>Telefon: <a href="tel:+48500100200">500 100 200</a></p>
      <p>E-mail: <a href="mailto:kontakt@szprycha.pl">kontakt@szprycha.pl</a></p>
    </address>
    <p>&copy; <?= $rok ?> <?= $firma ?></p>
  </footer>
</body>
</html>
