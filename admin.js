// admin.js - panel bez przeładowania (dodawanie i usuwanie przez API)
const formularz = document.querySelector('#form-dodaj');
const listaUslug = document.querySelector('#lista-uslug');
const komunikat = document.querySelector('#komunikat');

function pokazKomunikat(tekst, typ) {
  const div = document.createElement('div');
  div.className = 'alert alert-' + typ;
  div.textContent = tekst;
  komunikat.replaceChildren(div);
}

async function bladZApi(odpowiedz) {
  try {
    const dane = await odpowiedz.json();
    return dane.blad || ('Błąd HTTP ' + odpowiedz.status);
  } catch {
    return 'Błąd HTTP ' + odpowiedz.status;
  }
}

function przyciskUsun(id) {
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'btn btn-sm btn-outline-danger';
  button.dataset.id = id;
  button.textContent = 'Usuń';
  return button;
}

function dopiszWiersz(usluga) {
  const tr = document.createElement('tr');

  const tdNazwa = document.createElement('td');
  tdNazwa.textContent = usluga.nazwa; // textContent - ochrona przed XSS

  const tdCena = document.createElement('td');
  tdCena.className = 'text-end';
  tdCena.textContent = usluga.cena + ' zł';

  const tdAkcje = document.createElement('td');
  tdAkcje.className = 'text-end';
  const edytuj = document.createElement('a');
  edytuj.className = 'btn btn-sm btn-outline-primary me-1';
  edytuj.href = 'edytuj.php?id=' + encodeURIComponent(usluga.id);
  edytuj.textContent = 'Edytuj';
  tdAkcje.append(edytuj, przyciskUsun(usluga.id));

  tr.append(tdNazwa, tdCena, tdAkcje);
  listaUslug.append(tr);
}

// dodawanie: zamiast zwykłego wysłania formularza - fetch POST z JSON
formularz.addEventListener('submit', async function (event) {
  event.preventDefault();
  const nazwa = formularz.nazwa.value.trim();
  const cena = Number(formularz.cena.value);

  try {
    const odpowiedz = await fetch('api.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ nazwa, cena }),
    });
    if (odpowiedz.status === 201) {
      dopiszWiersz(await odpowiedz.json());
      formularz.reset();
      formularz.nazwa.focus();
      pokazKomunikat('Usługa dodana.', 'success');
    } else if (odpowiedz.status === 401) {
      window.location.href = 'login.php';
    } else {
      pokazKomunikat(await bladZApi(odpowiedz), 'danger');
    }
  } catch {
    pokazKomunikat('Brak połączenia z serwerem.', 'danger');
  }
});

// formularze "Usuń" z PHP zamieniamy na przyciski obsługiwane przez API (metoda DELETE)
listaUslug.querySelectorAll('form').forEach(function (form) {
  form.replaceWith(przyciskUsun(form.querySelector('[name="id"]').value));
});

listaUslug.addEventListener('click', async function (event) {
  const button = event.target.closest('button[data-id]');
  if (!button) return;
  if (!confirm('Usunąć tę usługę?')) return;

  try {
    const odpowiedz = await fetch('api.php?id=' + encodeURIComponent(button.dataset.id), {
      method: 'DELETE',
    });
    if (odpowiedz.status === 204) {
      button.closest('tr').remove();
      pokazKomunikat('Usługa usunięta.', 'success');
    } else if (odpowiedz.status === 401) {
      window.location.href = 'login.php';
    } else {
      pokazKomunikat(await bladZApi(odpowiedz), 'danger');
    }
  } catch {
    pokazKomunikat('Brak połączenia z serwerem.', 'danger');
  }
});
