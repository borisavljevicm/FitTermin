# FitTermin

**FitTermin** je veb aplikacija za rezervaciju mesta na grupnim treninzima u teretani.
Članovi pregledaju raspored, rezervišu mesto i otkazuju rezervaciju (najkasnije 2 sata pre početka).
Treneri upravljaju salama, tipovima treninga i terminima i evidentiraju prisustvo.
Aplikacija ima i javni REST API za termine.

Projekat iz predmeta „Uvod u softversko inženjerstvo", Laravel 12 + Breeze (Blade) + Blueprint.

---

## 1. Potrebni alati i verzije

| Alat | Verzija |
|---|---|
| PHP | 8.2 ili noviji (testirano na 8.2 u CI-ju i 8.4 lokalno), sa ekstenzijama `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip` (za MySQL još i `pdo_mysql`) |
| Composer | 2.x |
| Node.js + npm | Node 20 ili noviji |
| Git | bilo koja novija verzija |
| Baza | SQLite (podrazumevano, ne treba server) **ili** MySQL/MariaDB (npr. iz XAMPP-a) |

Ekstenzije proverite komandom `php -m`. Ako neka nedostaje, uključite je u `php.ini` (ukloniti `;` ispred `extension=...`).

## 2. Preuzimanje projekta

```bash
git clone https://github.com/[POPUNITI: korisnik]/fittermin.git
cd fittermin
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

### Varijanta A – SQLite (podrazumevano)

```bash
php artisan migrate --seed
```

Ako fajl `database/database.sqlite` ne postoji, Laravel pita da li da ga napravi – odgovorite `yes`.

### Varijanta B – MySQL / MariaDB (XAMPP)

1. Pokrenite MySQL (XAMPP Control Panel → MySQL → Start).
2. Napravite praznu bazu `fittermin` (phpMyAdmin ili `CREATE DATABASE fittermin;`).
3. U `.env` zakomentarišite `DB_CONNECTION=sqlite` i otkomentarišite MySQL linije:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fittermin
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. `php artisan migrate --seed`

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
| `php artisan test tests/Feature/BookingTest.php` | jedan test fajl |
| `php artisan test --filter=test_member_cannot_book_full_session` | jedan test metod |
| `vendor/bin/pint --test` | provera stila koda (bez izmena) |
| `vendor/bin/pint` | automatsko ispravljanje stila |

Na Windows-u: `vendor\bin\pint --test`.

Najvažniji testovi:
- `tests/Unit/BookingRulesTest.php` – poslovna pravila (slobodna mesta, rok za otkazivanje, prisustvo);
- `tests/Feature/BookingTest.php` – UC1 rezervacija (referentni slučaj upotrebe) sa svim alternativnim tokovima;
- `tests/Feature/CancelBookingTest.php` – UC2 otkazivanje;
- `tests/Feature/AttendanceTest.php` – UC3 evidentiranje prisustva;
- `tests/Feature/Api/TrainingSessionApiTest.php` – REST API;
- `tests/Feature/AccessControlTest.php`, `tests/Feature/ScreensTest.php` – prava pristupa i prikaz ekrana.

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

Pravila validacije (POST i PUT/PATCH šalju sva polja): `trainer_id` mora biti korisnik sa ulogom trener,
`ends_at` mora biti posle `starts_at`, kapacitet termina ne sme biti veći od kapaciteta sale,
a pri kreiranju `starts_at` mora biti u budućnosti.

### Primeri (`curl`)

> U **Windows PowerShell-u** kucajte `curl.exe` umesto `curl` (jer je `curl` tamo alias za drugu komandu).
> JSON telo je najlakše sačuvati u fajl i poslati sa `--data-binary "@telo.json"`.

```bash
# Kolekcija
curl -i http://127.0.0.1:8000/api/training-sessions

# Jedan termin
curl -i http://127.0.0.1:8000/api/training-sessions/1

# Kreiranje
curl -i -X POST http://127.0.0.1:8000/api/training-sessions \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"training_type_id":1,"room_id":2,"trainer_id":1,"starts_at":"2027-01-15 18:00","ends_at":"2027-01-15 19:00","capacity":12}'

# Izmena
curl -i -X PUT http://127.0.0.1:8000/api/training-sessions/39 \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"training_type_id":1,"room_id":2,"trainer_id":1,"starts_at":"2027-01-15 18:00","ends_at":"2027-01-15 19:30","capacity":14}'

# Brisanje
curl -i -X DELETE http://127.0.0.1:8000/api/training-sessions/39
```

Primer odgovora (`GET /api/training-sessions/1`, status `200 OK`):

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
| `.github/workflows/ci.yml` | GitHub Actions (Pint + testovi) |

## 12. Kontinuirana integracija

Workflow `.github/workflows/ci.yml` se pokreće pri svakom `push`-u na **bilo koju granu** i pri svakom `pull request`-u.
Ima dva posla (job-a): **Pint** (`vendor/bin/pint --test`) i **PHPUnit** (`php artisan test`).
Ako stil koda nije ispravan ili neki test padne, odgovarajući job i ceo workflow dobijaju status „failed".

## 13. Licenca

MIT – videti fajl [LICENSE](LICENSE).
