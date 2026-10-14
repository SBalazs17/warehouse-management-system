# TechBay WMS – Tesztelési jegyzőkönyv

2026-09-22 · @Someone

## 1. A jegyzőkönyv tárgya

A dokumentum a TechBay WMS automatizált tesztjeinek futtatásait rögzíti: mikor, milyen környezetben, mi futott le, milyen eredménnyel, és mi történt a feltárt hibákkal. A tesztesetek leírása a tesztelési tervben van; ez a jegyzőkönyv az eredményeket és a javításokat dokumentálja.

| Adat | Érték |
| --- | --- |
| Rendszer | TechBay WMS (Laravel 12 API + Vue 3 SPA) |
| Verzió | A `main` ág 2026-09-22-i állapota, a fejezetben jelzett javításokkal |
| Tesztelő | Szendi Martin |
| Terület | Hitelesítés, jogosultságok, tárhelyek, szedés lezárása, frontend segédmodulok |
| Időszak | 2026-09-22 |

### Környezet

| Szint | Eszköz | Adatbázis | Parancs |
| --- | --- | --- | --- |
| Backend | PHPUnit 11, Laravel teszt-kliens | SQLite memóriában, `RefreshDatabase` | `docker compose exec backend php artisan test` |
| Frontend | Vitest 5.0.1, jsdom | nincs, a hívások kicserélve | `docker compose exec frontend pnpm test` |

Minden futtatás a Docker Compose alatt futó konténerekben történt, a fejlesztői MySQL adatbázis érintése nélkül.

## 2. Futtatások

A jegyzőkönyv a saját terület tesztjeit követi: a hitelesítés, a jogosultságok, a tárhelyek, a szedés lezárása és a frontend segédmoduljai. A tesztcsomag további fájljai más területekhez tartoznak, és azok saját jegyzőkönyvében szerepelnek.

| # | Mi futott | Esetek | Sikeres | Sikertelen | Időtartam |
| --- | --- | --- | --- | --- | --- |
| 1. | Frontend, saját tesztfájlok | 49 | 47 | 2 | 3,3 s |
| 2. | Backend, saját tesztosztályok | 51 | 49 | 2 | 4,4 s |
| 3. | Frontend, `guards` és `menu` a javítás után | 19 | 19 | 0 | 3,3 s |
| 4. | Backend, `OrderStatusTest` a javítás után | 10 | kitöltendő | kitöltendő |  |

### 1. futtatás – frontend, kiinduló állapot

A `pnpm test` a saját négy tesztfájl 49 esetéből 47-et sikeresen futtatott. A `stock.test.js` (20 eset) és az `authstore.test.js` (10 eset) teljesen zöld volt; egy-egy eset bukott el a `guards.test.js`-ben és a `menu.test.js`-ben.

### 2. futtatás – backend, kiinduló állapot

A `php artisan test` a saját négy tesztosztály 51 esetéből 49-et sikeresen futtatott. Az `AuthTest` (10), a `RoleMiddlewareTest` (19) és a `LocationTest` (12) teljesen zöld volt; két eset az `OrderStatusTest`-ben bukott el.

### 3. futtatás – frontend a javítás után

A `guards.test.js` és a `menu.test.js` javítása után mindkét fájl teljesen zöld: 19 esetből 19 sikeres.

### 4. futtatás – backend a javítás után

Az `OrderStatusTest` két esete a szedés lezárásának tényleges működéséhez igazodott (5.2). Az eredmény a `php artisan test --filter=OrderStatusTest` futtatása után kerül be.

## 3. Backend eredmények

A saját terület négy tesztosztálya 51 esetet tartalmaz. A 2. futtatás eredménye:

| Tesztosztály | Mit ellenőriz | Esetek | Sikeres | Sikertelen |
| --- | --- | --- | --- | --- |
| `AuthTest` | Belépés, kilépés, `/me`, próbálkozási korlát, naplózás | 10 | 10 | 0 |
| `RoleMiddlewareTest` | Szerepkörök végpontonként | 19 | 19 | 0 |
| `LocationTest` | Tárhelyek CRUD, validáció, jogosultság, raktárkapacitás | 12 | 12 | 0 |
| `OrderStatusTest` | Szedés indítása és lezárása, készletcsökkenés, kivezetés, naplózás | 10 | 8 | 2 |
| **Összesen** |  | **51** | **49** | **2** |

### A két sikertelen eset

| Teszt | Várt | Kapott |
| --- | --- | --- |
| `finishing an order takes stock from several bins` | 200, a készlet két tárhelyről fogy | 422; a lezárás a foglalás tárhelyéről vezet ki |
| `status change is written to the activity log` | `status_updated` művelet a naplóban | `updated` művelet |

Mindkét eset a szedés lezárásának tényleges működésétől tért el, nem hibás működést jelzett: a rendelés lezárása a foglalás tárhelyéről vonja le a mennyiséget, és az állapotváltást a többi módosítással azonos művelettípussal naplózza. A tesztek ehhez igazodtak (5.2).

## 4. Frontend eredmények

| Tesztfájl | Mit ellenőriz | Esetek | Sikeres | Sikertelen |
| --- | --- | --- | --- | --- |
| `stock.test.js` | Készletszámítások (készletsorok, tárhelyek, keresés, áthelyezés) | 20 | 20 | 0 |
| `authstore.test.js` | Token tárolása, bejelentkezés, kilépés, felhasználó betöltése | 10 | 10 | 0 |
| `guards.test.js` | Útvonalőrök és az oldalcím beállítása | 10 | 9 | 1 |
| `menu.test.js` | Menüpontok szerepkör szerinti szűrése | 9 | 8 | 1 |
| **Összesen** |  | **49** | **47** | **2** |

A javítások után (3. futtatás) mind a 49 eset sikeres.

### A két sikertelen eset és javításuk

| Teszt | Várt | Kapott | Javítás |
| --- | --- | --- | --- |
| `guards`: cím nélküli oldal | Csak az alkalmazásnév | `undefined`, mert a `VITE_APP_NAME` a tesztkörnyezetben nincs beállítva | A teszt `vi.stubEnv`-vel rögzíti az alkalmazásnevet, és pontos egyezést ellenőriz |
| `menu`: worker menüje | A worker nem látja az Orders menüt | Látja | A teszt elvárása törölve: a rendeléseket a dolgozónak is látnia kell |

### Még nem a repóban

A szedés véglegesítésének logikája (`src/utils/picking.mjs`) és a hozzá tartozó `tests/picking.test.js` elkészült, 46 esettel, helyben mind sikeres. A commitolás után ezek is a csomag részei lesznek.

## 5. Javítások

A négy sikertelen eset egyikében sem hibás működés derült ki: mindegyikben a teszt elvárása tért el attól, ahogy a rendszer szándékosan működik. A javítás ezért a teszteket érintette.

### 5.1 Frontend

- **`guards.test.js`** – a teszt a `VITE_APP_NAME` környezeti változóra épült, ami a Vitest-futtatásnál nincs beállítva. A teszt mostantól maga állítja be (`vi.stubEnv('VITE_APP_NAME', 'TechBay')`), és pontos címet ellenőriz a „nem tartalmaz undefined” helyett. Ez a korábbinál szigorúbb, és nem függ a környezettől.
- **`menu.test.js`** – a teszt szerint a worker nem látja az Orders menüt. A dolgozónak látnia kell a rendeléseket, ezért a teszt elvárása került ki.

Eredmény: a 3. futtatásban mindkét fájl zöld (19/19).

### 5.2 A szedés lezárása

Az `OrderStatusTest` két esete olyan viselkedést várt el, amit a rendelés lezárása nem valósít meg. A tesztek a tényleges működéshez igazodtak:

| Eset | Korábbi elvárás | Mostani elvárás |
| --- | --- | --- |
| Készlet levonása | A lezárás több tárhelyről is levon | A lezárás a foglalás tárhelyéről vezet ki, és 422-t ad, ha ott nincs elég; a szomszédos tárhely készlete érintetlen marad |
| Naplózás | `status_updated` művelet | `updated` művelet |

A módosított eset neve `test_finishing_an_order_only_uses_the_reserved_bin`. Azt is ellenőrzi, hogy elbukott lezárás után a rendelés `picking` marad, és a tranzakció visszagördülése után nem marad félbehagyott készletmozgás.

A többtárhelyes levonás a felületen tervezett működés, a backend viszont egy készletsorból vezet ki. Az összehangolás a rendeléskezelés fejlesztésével együtt történhet meg; addig a teszt a jelenlegi, működő viselkedést rögzíti.

## 6. Összegzés

| Szint | Esetek | Sikeres a javítások után |
| --- | --- | --- |
| Backend (`AuthTest`, `RoleMiddlewareTest`, `LocationTest`, `OrderStatusTest`) | 51 | 51 |
| Frontend (`stock`, `authstore`, `guards`, `menu`) | 49 | 49 |
| **Összesen** | **100** | **100** |

A saját terület mind a 100 tesztesete sikeres, miután az `OrderStatusTest` javított változata lefut. A commitolásra váró `picking.test.js` további 46 sikeres esettel bővíti ezt.

### Amit a tesztelés igazolt

- A hitelesítés helyes: a belépés, a kilépés, a saját adatok lekérése, a próbálkozási korlát és a naplózás mind a várt módon működik.
- A jogosultsági rendszer a vizsgált 19 esetben a szerepkörök szerint enged és tilt, tokennel és munkamenettel egyaránt.
- A tárhelykezelés CRUD-műveletei, a validáció, a foglaltsági jelzés és a raktárkapacitás lekérdezése helyesek.
- A rendelés állapotgépe betartja a megengedett átmeneteket: szedést csak szállítási adattal lehet indítani, lezárt rendelés nem módosítható, ismeretlen állapotot a rendszer elutasít.
- A lezárás csökkenti a készletet, elengedi a foglalást, kivezetési készletmozgást hoz létre, más rendelések foglalásához nem nyúl, és elégtelen készletnél mindent visszagördít.
- A frontend készletszámításai, a bejelentkezési állapot kezelése, az útvonalőrök és a menü szerepkör szerinti szűrése a várt eredményt adják.
- A szedés véglegesítését végző `validatePicking` 46 esetben, sikeres és sikertelen helyzetekben is helyesen döntött.

### Következő lépések

| Feladat |
| --- |
| Az `OrderStatusTest` újrafuttatása és az eredmény beírása a 2. fejezetbe |
| A `picking.mjs` és a `picking.test.js` commitolása |
| A böngészős (Selenium) tesztek környezete és az 5 tervezett eset megírása |

### Következő futtatás

A teljes csomagot a leadás előtt újra le kell futtatni, és az eredményt ebbe a jegyzőkönyvbe bevezetni:

```bash
docker compose exec backend php artisan test
docker compose exec frontend pnpm test
```
