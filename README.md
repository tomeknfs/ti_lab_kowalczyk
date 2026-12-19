# Pracownia Rowerowa Szprycha - projekt semestralny

Technologie internetowe, UKW Bydgoszcz. Autor: Tomasz Kowalczyk.

Strona dla (fikcyjnego) klienta, rozbudowana na laboratoriach 1-4 do prostego CMS-a z API.

## Uruchomienie (Codespaces albo lokalnie, PHP 8)

```
php setup.php          # tworzy bazę szprycha.sqlite, 4 usługi i konto admin
php -S 0.0.0.0:8000
```

Strona: `index.php`, panel: `login.php` (login `admin`, hasło ustawione w `php setup.php`).
Własne hasło: `php setup.php TwojeHaslo` (przy pustej bazie).

## Pliki

| Plik | Lab | Co robi |
|---|---|---|
| index.html, style.css | 1 | statyczna strona (GitHub Pages) |
| app.js | 2, 4 | menu na telefonie; cennik i wykres SVG z API, filtr na żywo |
| index.php | 2-4 | front: stopka z PHP, cennik z bazy, logo SVG, powitanie z `?imie=` |
| baza.php, setup.php | 3 | połączenie PDO z SQLite, tabele i dane startowe |
| login.php, auth.php, wyloguj.php | 3 | logowanie (password_hash, sesja), strażnik panelu |
| admin.php, edytuj.php, csrf.php | 3 | panel CMS w Bootstrapie: lista, dodawanie, edycja, usuwanie, token CSRF |
| api.php | 4 | JSON: GET (filtr `?max=`), POST (401/415/400/201), DELETE (204/404), inne 405 |
| admin.js | 4 | dodawanie i usuwanie w panelu bez przeładowania |
| react.html | 4 | bonus: cennik z tego samego API w React |

## Bezpieczeństwo

- SQL injection: wszystkie zapytania z danymi użytkownika przez `prepare()` + `execute()`
- XSS: `htmlspecialchars()` w PHP, `textContent` w JS
- hasła: `password_hash()` / `password_verify()`, ten sam komunikat dla złego loginu i hasła
- CSRF: token w formularzach panelu, API przyjmuje zapisy tylko jako `application/json`
