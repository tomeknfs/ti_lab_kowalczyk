<?php
// api.php - cennik w JSON
require 'baza.php';
header('Content-Type: application/json; charset=utf-8');

function odpowiedz(int $kod, ?array $dane = null): void
{
    http_response_code($kod);
    if ($dane !== null) {
        echo json_encode($dane, JSON_UNESCAPED_UNICODE);
    }
    exit;
}

$metoda = $_SERVER['REQUEST_METHOD'];

// GET - lista usług, opcjonalnie filtr api.php?max=100
if ($metoda === 'GET') {
    $max = trim($_GET['max'] ?? '');
    if ($max === '') {
        $uslugi = $pdo->query('SELECT id, nazwa, cena, popularnosc FROM uslugi ORDER BY cena')->fetchAll();
    } else {
        if (!ctype_digit($max)) {
            odpowiedz(400, ['blad' => 'Parametr max musi być liczbą całkowitą.']);
        }
        $z = $pdo->prepare('SELECT id, nazwa, cena, popularnosc FROM uslugi WHERE cena <= :max ORDER BY cena');
        $z->execute(['max' => (int) $max]);
        $uslugi = $z->fetchAll();
    }
    odpowiedz(200, $uslugi);
}

// POST i DELETE zmieniają dane - tylko dla zalogowanych
if ($metoda === 'POST' || $metoda === 'DELETE') {
    session_start();
    if (empty($_SESSION['uzytkownik'])) {
        odpowiedz(401, ['blad' => 'Musisz się zalogować.']);
    }
}

// POST - dodanie usługi, treść w JSON: {"nazwa": "...", "cena": 50}
if ($metoda === 'POST') {
    if (!str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
        odpowiedz(415, ['blad' => 'Wymagany Content-Type: application/json.']);
    }
    $dane = json_decode(file_get_contents('php://input'), true);
    if (!is_array($dane)) {
        odpowiedz(400, ['blad' => 'Niepoprawny JSON.']);
    }
    $nazwa = trim((string) ($dane['nazwa'] ?? ''));
    $cena = filter_var($dane['cena'] ?? null, FILTER_VALIDATE_INT);
    if ($nazwa === '' || mb_strlen($nazwa) > 100) {
        odpowiedz(400, ['blad' => 'Podaj nazwę usługi (maks. 100 znaków).']);
    }
    if ($cena === false || $cena <= 0) {
        odpowiedz(400, ['blad' => 'Cena musi być liczbą większą od zera.']);
    }
    $z = $pdo->prepare('INSERT INTO uslugi (nazwa, cena) VALUES (:nazwa, :cena)');
    $z->execute(['nazwa' => $nazwa, 'cena' => $cena]);
    odpowiedz(201, [
        'id' => (int) $pdo->lastInsertId(),
        'nazwa' => $nazwa,
        'cena' => $cena,
        'popularnosc' => 0,
    ]);
}

// DELETE - usunięcie usługi: api.php?id=3
if ($metoda === 'DELETE') {
    $z = $pdo->prepare('DELETE FROM uslugi WHERE id = :id');
    $z->execute(['id' => (int) ($_GET['id'] ?? 0)]);
    if ($z->rowCount() === 0) {
        odpowiedz(404, ['blad' => 'Nie ma takiej usługi.']);
    }
    odpowiedz(204);
}

// każda inna metoda
header('Allow: GET, POST, DELETE');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);
