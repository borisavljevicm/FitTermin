# FitTermin

**FitTermin** je veb aplikacija za rezervaciju mesta na grupnim treninzima u teretani.
Članovi pregledaju raspored, rezervišu mesto i otkazuju rezervaciju (najkasnije 2 sata pre početka).
Treneri upravljaju salama, tipovima treninga i terminima i evidentiraju prisustvo.
Aplikacija ima i javni REST API za termine.

Projekat iz predmeta „Uvod u softversko inženjerstvo", Laravel 13 + Breeze (Blade) + Blueprint.

---

## 1. Potrebni alati i verzije

| Alat | Verzija |
|---|---|
| PHP | 8.3 ili noviji (Laravel 13); testirano na PHP 8.4 (XAMPP 8.4 i CI) |
| Composer | 2.x |
| Node.js + npm | Node 20 ili noviji |
| Git | bilo koja novija verzija |
| Baza | MariaDB iz XAMPP-a (podrazumevano; testirano na XAMPP 8.4 sa MariaDB 10.11); rezervna varijanta SQLite (ne traži server) |

Potrebne PHP ekstenzije: `mbstring`, `openssl`, `fileinfo`, `curl`, `pdo_mysql` (MariaDB/MySQL) i `pdo_sqlite` (testovi).
U XAMPP-u 8.4 su sve već uključene. Proverite ih komandom `php -m`; ako neka nedostaje, uključite je u `php.ini`
(ukloniti `;` ispred `extension=...`).

## 2. Preuzimanje projekta

```bash
git clone https://github.com/borisavljevicm/FitTermin.git
cd FitTermin
```

## 3. Instaliranje zavisnosti

```bash
composer install
npm install
```

## 4. Konfiguracija i `.env` fajl

```bash
cp .env.example .env          # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

U `.env` fajlu su već podešeni naziv aplikacije, srpski jezik (`APP_LOCALE=sr`) i vremenska zona `Europe/Belgrade`.

## 5. Priprema baze i inicijalnih podataka

### Varijanta A – MariaDB iz XAMPP-a (podrazumevano)

1. Pokrenite bazu: XAMPP Control Panel → **MySQL** → **Start** (Apache nije potreban).
2. U `.env` su već podešeni podaci za XAMPP (iz `.env.example`):
   ```
   DB_CONNECTION=mariadb
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fittermin
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Napravite tabele i unesite demo podatke:
   ```bash
   php artisan migrate --seed
   ```
   Bazu `fittermin` ne morate da pravite unapred: pri prvom pokretanju Laravel javlja
   `The database 'fittermin' does not exist` i pita `Would you like to create it?` – odgovorite **yes**.

### Varijanta B – SQLite (rezervna, bez servera baze)

Ako MySQL u XAMPP-u ne radi, u `.env` zakomentarišite (`#` na početku reda) svih šest `DB_` linija iz varijante A
i otkomentarišite red `# DB_CONNECTION=sqlite` ispod njih, pa pokrenite `php artisan migrate --seed`.
Prazan fajl baze `database/database.sqlite` automatski pravi `composer install` (korak 3);
ako ga ipak nema, napravite ga komandom `php -r "touch('database/database.sqlite');"`.

Bazu u bilo kom trenutku možete vratiti na početne demo podatke:

```bash
php artisan migrate:fresh --seed
```

Napomena: demo termini se računaju u odnosu na trenutno vreme (od −7 do +10 dana), pa posle nekoliko dana treba ponovo pokrenuti `migrate:fresh --seed`.

## 6. Priprema frontend resursa

```bash
npm run build
```

(Tokom razvoja se umesto toga može koristiti `npm run dev`, koji automatski osvežava stilove.)

## 7. Pokretanje i zaustavljanje aplikacije

```bash
php artisan serve
```

Aplikacija je dostupna na **http://127.0.0.1:8000**. Zaustavljanje: `Ctrl + C` u terminalu u kom radi server.

## 8. Demo korisnici

Lozinka za sve naloge je **`password`**.

| Uloga | Ime | E-pošta |
|---|---|---|
| Trener | Jelena Petrović | jelena@fittermin.test |
| Trener | Marko Ilić | marko@fittermin.test |
| Član | Milica Jovanović | milica@fittermin.test |
| Član | Nikola Marković | nikola@fittermin.test |
| Član | Ana, Stefan, Jovana, Luka, Teodora | ana@, stefan@, jovana@, luka@, teodora@fittermin.test |

Svaki novi korisnik registrovan kroz formu „Registracija" dobija ulogu **član**. Treneri nastaju samo preko seedera.

Demo podaci sadrže: popunjen termin sutra u 7:00 (HIIT), termin koji počinje za ~90 minuta (otkazivanje više nije moguće)
i prošle termine sa rezervacijama u svim stanjima (aktivna, otkazana, prisustvovao, nije došao).

## 9. Automatizovani testovi

Testovi koriste SQLite bazu u memoriji (podešeno u `phpunit.xml`), pa ne diraju vašu bazu.
Pre prvog pokretanja treba izvršiti `npm run build` (pogledi koriste Vite manifest).

| Komanda | Šta radi |
|---|---|
| `php artisan test` | svi testovi |
| `php artisan test --testsuite=Unit` | samo unit testovi |
| `php artisan test tests/Feature/Http/Controllers/BookingControllerTest.php` | jedan test fajl |
| `php artisan test --filter=test_member_cannot_book_full_session` | jedan test metod |
| `vendor/bin/pint --test` | provera stila koda (bez izmena) |
| `vendor/bin/pint` | automatsko ispravljanje stila |

Na Windows-u: `vendor\bin\pint --test`.

Putanja test fajla prati putanju klase koju testira (npr. `app/Http/Controllers/BookingController.php` →
`tests/Feature/Http/Controllers/BookingControllerTest.php`). Najvažniji testovi:

| Test fajl | Šta proverava |
|---|---|
| `tests/Unit/Services/BookingRulesTest.php` | poslovna pravila iz `app/Services/BookingRules.php` (slobodna mesta, rok za otkazivanje, prisustvo) |
| `tests/Feature/Http/Controllers/BookingControllerTest.php` | UC1 rezervacija (referentni slučaj upotrebe) sa svim alternativnim tokovima, UC2 otkazivanje, UC3 evidentiranje prisustva, pregled rezervacija |
| `tests/Feature/Http/Controllers/Api/TrainingSessionControllerTest.php` | REST API (GET, POST, PUT, PATCH, DELETE; statusi 200, 201, 204, 404, 422) |
| `tests/Feature/Http/Controllers/TrainingSessionControllerTest.php` | raspored, detalji termina, prošli termini, forma za novi termin |
| `tests/Feature/Http/Controllers/RoomControllerTest.php`, `TrainingTypeControllerTest.php` | upravljanje salama i tipovima treninga |
| `tests/Feature/Http/Middleware/EnsureUserHasRoleTest.php` | član ne može da otvori rute za trenera (403) |
| `tests/Feature/Auth/RegistrationTest.php` | registracija (Breeze) i to da registracija ne može da postavi ulogu trenera |

Testove `tests/Feature/Auth/*` i `tests/Feature/ProfileTest.php` napravio je Breeze i ostali su na svojim mestima.

## 10. REST API – `/api/training-sessions`

API je **javan, bez autentifikacije** – svesno pojednostavljenje za lokalno razvojno okruženje.
Odgovori su uvek u JSON formatu (i greške, čak i bez zaglavlja `Accept`).

| Metoda | URI | Uspeh | Greške |
|---|---|---|---|
| GET | `/api/training-sessions` | 200 – kolekcija termina | – |
| GET | `/api/training-sessions/{id}` | 200 | 404 |
| POST | `/api/training-sessions` | 201 | 422 |
| PUT / PATCH | `/api/training-sessions/{id}` | 200 | 404, 422 |
| DELETE | `/api/training-sessions/{id}` | 204 (prazno telo) | 404 |

POST i PUT šalju sva polja termina, a PATCH samo polja koja se menjaju (ostala ostaju ista).
Pravila validacije: `trainer_id` mora biti korisnik sa ulogom trener, `ends_at` mora biti posle `starts_at`,
kapacitet termina ne sme biti veći od kapaciteta sale, a pri izmeni ni manji od broja zauzetih mesta;
pri kreiranju `starts_at` mora biti u budućnosti.
Vreme se šalje kao lokalno vreme (`Europe/Belgrade`), npr. `2027-12-15 18:00`. Ako ima oznaku vremenske zone
(npr. `2027-12-15T17:00:00Z`), pretvara se u lokalno vreme.

### Primeri (`curl`)

Komande se kucaju u drugom terminalu (u prvom radi `php artisan serve`), iz foldera projekta.
Napisane su tako da rade isto u Windows PowerShell-u, cmd-u i bash-u:

- `curl.exe` – u PowerShell-u je `curl` alias za drugu komandu, pa se piše `curl.exe` (u bash-u može i samo `curl`);
- JSON telo za POST, PUT i PATCH je u fajlovima u folderu `api-examples/` i šalje se opcijom `--data-binary "@putanja"`,
  jer PowerShell ume da pokvari navodnike u JSON-u napisanom direktno u komandi.

```bash
# Kolekcija (200)
curl.exe -i http://127.0.0.1:8000/api/training-sessions

# Jedan termin (200)
curl.exe -i http://127.0.0.1:8000/api/training-sessions/1

# Nepostojeći termin (404)
curl.exe -i http://127.0.0.1:8000/api/training-sessions/9999

# Kreiranje (201) – telo: api-examples/novi-termin.json; posle migrate:fresh --seed novi termin dobija id 39
curl.exe -i -X POST http://127.0.0.1:8000/api/training-sessions -H "Content-Type: application/json" -H "Accept: application/json" --data-binary "@api-examples/novi-termin.json"

# Izmena svih polja (200) – telo: api-examples/izmena-termina.json
curl.exe -i -X PUT http://127.0.0.1:8000/api/training-sessions/39 -H "Content-Type: application/json" -H "Accept: application/json" --data-binary "@api-examples/izmena-termina.json"

# Izmena samo kapaciteta (200) – telo: api-examples/izmena-kapaciteta.json
curl.exe -i -X PATCH http://127.0.0.1:8000/api/training-sessions/39 -H "Content-Type: application/json" -H "Accept: application/json" --data-binary "@api-examples/izmena-kapaciteta.json"

# Brisanje (204)
curl.exe -i -X DELETE http://127.0.0.1:8000/api/training-sessions/39

# Greška validacije (422) – prazno telo
curl.exe -i -X POST http://127.0.0.1:8000/api/training-sessions -H "Accept: application/json"
```

Opcija `-i` prikazuje i statusni red odgovora (npr. `HTTP/1.1 201 Created`), a ispod njega JSON.

Kojim zahtevima su dobijeni statusi (provereno posle `php artisan migrate:fresh --seed`, komandama iznad):

| Status | Zahtev |
|---|---|
| 201 Created | `POST /api/training-sessions` sa telom `api-examples/novi-termin.json` |
| 204 No Content | `DELETE /api/training-sessions/39` |
| 404 Not Found | `GET /api/training-sessions/9999`, kao i `DELETE /api/training-sessions/39` ponovljen posle brisanja |
| 422 Unprocessable Content | `POST /api/training-sessions` sa praznim telom |

Isti zahtevi mogu da se pošalju i iz Thunder Client-a (VS Code) ili Postman-a: izabere se metoda, upiše URL,
u kartici **Headers** doda `Accept: application/json`, a za POST, PUT i PATCH telo se upiše u kartici **Body → JSON**.
Kolekcija se može otvoriti i u pregledaču: http://127.0.0.1:8000/api/training-sessions

Primer odgovora (`GET /api/training-sessions/1`, status `200 OK`; ovde je formatiran radi čitljivosti –
curl ga prikazuje u jednom redu, a slova kao „ć" kao `\u0107`, što je ispravan JSON zapis):

```json
{
  "data": {
    "id": 1,
    "training_type": { "id": 1, "name": "Joga" },
    "room": { "id": 1, "name": "Velika sala" },
    "trainer": { "id": 1, "name": "Jelena Petrović" },
    "starts_at": "2026-12-12T09:00:00+01:00",
    "ends_at": "2026-12-12T10:00:00+01:00",
    "capacity": 10,
    "booked_count": 3,
    "available_spots": 7
  }
}
```

Primer greške validacije – POST sa praznim telom `{}` (`422 Unprocessable Content`):

```json
{
  "message": "Polje tip treninga je obavezno. (i još 5 grešaka)",
  "errors": {
    "training_type_id": ["Polje tip treninga je obavezno."],
    "room_id": ["Polje sala je obavezno."],
    "trainer_id": ["Polje trener je obavezno."],
    "starts_at": ["Polje početak je obavezno."],
    "ends_at": ["Polje kraj je obavezno."],
    "capacity": ["Polje kapacitet je obavezno."]
  }
}
```

## 11. Struktura projekta (najvažnije)

| Putanja | Namena |
|---|---|
| `draft.yaml` | Blueprint specifikacija iz koje su generisani modeli, migracije, fabrike, seederi, kontroleri, form request-i i pogledi |
| `app/Models` | Eloquent modeli: `User`, `Room`, `TrainingType`, `TrainingSession`, `Booking` |
| `app/Services/BookingRules.php` | poslovna pravila rezervacija (čiste metode, bez baze) |
| `app/Http/Controllers` | web kontroleri (`BookingController` sadrži UC1–UC3) |
| `app/Http/Controllers/Api/TrainingSessionController.php` | REST API |
| `app/Http/Requests` | validacija (Form Request) |
| `app/Http/Middleware/EnsureUserHasRole.php` | middleware `role:trainer` |
| `app/Policies/BookingPolicy.php` | ko sme šta da radi sa rezervacijom |
| `routes/web.php`, `routes/api.php` | rute |
| `database/migrations`, `database/seeders`, `database/factories` | šema baze, demo podaci, fabrike za testove |
| `resources/views` | Blade pogledi (Breeze + ekrani aplikacije) |
| `lang/sr`, `lang/sr.json` | prevod interfejsa na srpski |
| `tests/Unit`, `tests/Feature` | automatizovani testovi |
| `api-examples/` | JSON tela za primere API poziva (POST, PUT) |
| `.github/workflows/ci.yml` | GitHub Actions (Pint + testovi) |

## 12. Kontinuirana integracija

Workflow `.github/workflows/ci.yml` se pokreće pri svakom `push`-u na **bilo koju granu** i pri svakom `pull request`-u,
a može se pokrenuti i ručno: GitHub → kartica **Actions** → **CI** → **Run workflow**.
Rezultat se vidi na kartici Actions (zelena kvačica – uspeh, crveni krstić – neuspeh; klikom na job vidi se koji korak je pao).
Ima dva posla (job-a), sa istim nazivima kao u materijalu sa predmeta:

- **Testovi** – PHP 8.4, `composer install`, `npm ci` i `npm run build`, priprema `.env` fajla, pa korak
  **Pokretanje testova** (`php artisan test`);
- **Provera stila koda (Pint)** – PHP 8.4, `composer install`, pa korak **Pint provera (bez izmene koda)**
  (`vendor/bin/pint --test`).

Ako neki test padne ili stil koda nije ispravan, odgovarajući posao i ceo workflow dobijaju status „failed".

## 13. Licenca

MIT – videti fajl [LICENSE](LICENSE).
