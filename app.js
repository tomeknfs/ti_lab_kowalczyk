// app.js - menu na telefonie, cennik i wykres z API, filtr na żywo

// --- Lab 2: menu na telefonie ---
const przycisk = document.querySelector('.menu-toggle');
const menu = document.querySelector('.menu');

przycisk.addEventListener('click', function () {
  const otwarte = menu.classList.toggle('menu--open');
  przycisk.setAttribute('aria-expanded', otwarte);
});

// --- Lab 4: cennik z API ---
// index.html (GitHub Pages) nie ma tabeli z API, więc dalsza część działa tylko na index.php
const lista = document.querySelector('#lista');
const statusInfo = document.querySelector('#status');
const wykres = document.querySelector('#wykres');
const poleMax = document.querySelector('#max');
const SVG_NS = 'http://www.w3.org/2000/svg';

let kontroler = null; // AbortController: anuluje starsze żądanie, gdy przyjdzie nowe

async function wczytajUslugi(max = '') {
  const adres = max === ''
    ? 'api.php'
    : 'api.php?max=' + encodeURIComponent(max);

  if (kontroler) kontroler.abort();
  kontroler = new AbortController();

  statusInfo.classList.remove('blad');
  statusInfo.innerHTML = '<span class="spinner" aria-hidden="true"></span>Wczytywanie…';

  try {
    const odpowiedz = await fetch(adres, { signal: kontroler.signal });
    if (!odpowiedz.ok) throw new Error('HTTP ' + odpowiedz.status);
    const uslugi = await odpowiedz.json();
    pokazTabele(uslugi);
    rysujWykres(uslugi);
    statusInfo.textContent = uslugi.length === 0
      ? 'Brak usług w tej cenie.'
      : 'Usług: ' + uslugi.length;
  } catch (blad) {
    if (blad.name === 'AbortError') return; // to żądanie zastąpiło nowsze
    statusInfo.classList.add('blad');
    statusInfo.textContent = 'Nie udało się wczytać cennika.';
  }
}

function pokazTabele(uslugi) {
  lista.replaceChildren();
  uslugi.forEach(function (usluga) {
    const tr = document.createElement('tr');
    const tdNazwa = document.createElement('td');
    tdNazwa.textContent = usluga.nazwa; // textContent, nie innerHTML - ochrona przed XSS
    const tdCena = document.createElement('td');
    tdCena.className = 'num';
    tdCena.textContent = usluga.cena + ' zł';
    tr.append(tdNazwa, tdCena);
    lista.append(tr);
  });
}

function rysujWykres(uslugi) {
  wykres.replaceChildren();
  wykres.setAttribute('viewBox', '0 0 500 ' + Math.max(40, uslugi.length * 40));
  const najwieksza = Math.max(1, ...uslugi.map(u => u.popularnosc));

  uslugi.forEach(function (usluga, i) {
    const dlugosc = usluga.popularnosc / najwieksza * 260;

    const etykieta = document.createElementNS(SVG_NS, 'text');
    etykieta.setAttribute('x', 0);
    etykieta.setAttribute('y', i * 40 + 19);
    etykieta.textContent = usluga.nazwa;

    const pasek = document.createElementNS(SVG_NS, 'rect');
    pasek.setAttribute('x', 180);
    pasek.setAttribute('y', i * 40);
    pasek.setAttribute('width', dlugosc);
    pasek.setAttribute('height', 28);

    const wartosc = document.createElementNS(SVG_NS, 'text');
    wartosc.setAttribute('x', 190 + dlugosc);
    wartosc.setAttribute('y', i * 40 + 19);
    wartosc.textContent = usluga.popularnosc;

    wykres.append(etykieta, pasek, wartosc);
  });
}

if (lista && statusInfo && wykres) {
  wczytajUslugi();

  // filtr na żywo z debounce: zapytanie dopiero po 300 ms ciszy
  let opoznienie;
  poleMax.addEventListener('input', function () {
    clearTimeout(opoznienie);
    opoznienie = setTimeout(function () {
      wczytajUslugi(poleMax.value.trim());
    }, 300);
  });
}
