# TechBay WMS – Fejlesztői dokumentáció

2026-09-22 · @Someone

## 1. Áttekintés

A TechBay WMS egy raktárkezelő webalkalmazás: termékeket, tárhelyeket, készletet, vevői rendeléseket és készletmozgásokat kezel két raktárban, négy szerepkörrel. A dokumentum a repó `HEAD` állapotát írja le; ahol a kód és a korábbi tervek eltérnek, az a 10. fejezetben szerepel.

### Csapat és felelősségi körök

| Csapattag | Terület | Fő fájlok |
| --- | --- | --- |
| Szendi Martin | Hitelesítés, felhasználók, raktárak, tárhelyek, naplózás, szerepkör-middleware, feladatfelületek (Tasks, Picking, Putaway, Transfer), menü | `AuthController`, `UserController`, `WarehouseController`, `LocationController`, `ActivityLogController`, `RoleMiddleware`, `pages/tasks`, `components/tasks`, `pages/locations`, `pages/activity-logs`, `AuthStore`, `AuthGuard`, `menu.mjs`, `stock.mjs` |
| Markovits Marcella | Rendelések, rendeléstételek, szállítási adatok, készletmozgások és tételeik, partnerek, panaszok, visszajelzések, dashboard | `OrderController`, `OrderItemController`, `ShippingDetailController`, `StockMovementController`, `StockMovementItemController`, `PartnerController`, `ComplaintController`, `FeedbackController`, `DashboardController` |
| Sándor Balázs | Projektváz és infrastruktúra (Docker, proxy, `start.sh`), nyelvi fájlok, közös frontend-alapok, termékek, kategóriák, készlet, készletriasztások, UI-komponensek | `ProductController`, `CategoryController`, `InventoryController`, `StockAlertController`, `SetLocale`, `http.mjs`, `router`, `components/ui` |

A felosztás a git-történetből készült: a fájlt létrehozó és legtöbbet módosító szerző szerint. A `routes/api.php` és a `DatabaseSeeder` közös fájl, mindhárman dolgoztak rajta.

### Technológiai stack

| Réteg | Technológia | Verzió |
| --- | --- | --- |
| Backend keretrendszer | Laravel | 12 |
| API-hitelesítés | Laravel Sanctum (Bearer token) | 4 |
| Adatbázis | MySQL | 9.3 |
| Frontend keretrendszer | Vue 3 (`<script setup>`) | 3.5 |
| Állapotkezelés | Pinia | 3.0 |
| Útválasztás | vue-router + unplugin-vue-router (fájl alapú) | 4.5 / 0.14 |
| Űrlapok | FormKit | 1.6 |
| Stílus | Tailwind CSS | 4.1 |
| Build | Vite | 7.0 |
| Backend tesztek | PHPUnit | 11.5 |
| Frontend tesztek | Vitest + jsdom, @vue/test-utils | 5.0 |
| Futtatókörnyezet | Docker Compose | – |

### Kódolási szabályok

A kód kezdőbarát szerkezetű: nincs service réteg és repository minta, az üzleti logika a controllerekben és a frontend oldalakban, illetve tiszta segédmodulokban (`src/utils`) él. A változónevek és a felhasználói felület angolok, a kódban nincs komment. Csapattárs fájljába csak akkor nyúlunk, ha az blokkol, és ilyenkor szólunk neki.

## 2. Fejlesztői környezet

A teljes rendszer Docker Compose alatt fut (`compose.yaml`), egyetlen `start.sh` indítja. Minden szolgáltatás a `fullstack` hálózaton van, kívülről csak a `proxy` érhető el a 80-as porton, hostnév alapján.

### Szolgáltatások

| Szolgáltatás | Image | Szerep | Cím a gazdagépről |
| --- | --- | --- | --- |
| `proxy` | nginx 1.29 | Hostnév szerinti továbbítás | – |
| `frontend` | idomi27/vue:26 | Vite fejlesztői szerver (5173) | `http://frontend.vm1.test` |
| `backend` | rcsnjszg/backend2025 | PHP-FPM, Laravel | – |
| `webserver` | nginx 1.29 | A backend HTTP-kiszolgálója | `http://backend.vm1.test` |
| – | – | Az API a `webserver` `/api/` útvonalán | `http://backend.vm1.test/api`, `http://api.vm1.test` |
| `db` | mysql 9.3 | Adatbázis, `mysql` kötetben | – |
| `phpmyadmin` | rcsnjszg/phpmyadmin | Adatbázis-kezelő | `http://pma.vm1.test` |
| `swagger` | swagger-ui 5.25 | Az `swagger/openapi.yaml` megjelenítése | `http://swagger.vm1.test` |
| `docs` | idomi27/docs:26 | A `docs/content` Markdown-oldalai | `http://docs.vm1.test` |
| `mailcatcher` | mailcatcher 0.9 | Kimenő levelek elfogása | `http://mailcatcher.vm1.test` |
| `jsonserver` | idomi27/json-server:26 | Mintaadat-szerver, a projekt nem használja | `http://jsonserver.vm1.test` |

A `*.vm1.test` neveket a gazdagép `hosts` fájljában kell a proxy IP-címére irányítani. A proxy `vm1`–`vm6` változatokat is elfogad, így több gépen futó példány is ugyanazzal a konfigurációval működik.

### Környezeti változók

A Compose és több konténer is a gyökérben lévő `.env` fájlt használja, ezért a `.env.example` a gyökérben van, nem a `backend` mappában. A frontend ugyanezt a fájlt kapja meg csak olvashatóan.

| Változó | Példaérték | Mire kell |
| --- | --- | --- |
| `APP_URL` | `http://backend.vm1.test` | A Laravel alap-URL-je |
| `VITE_BACKEND_URL` | `http://backend.vm1.test/api` | Az axios `baseURL`-je a frontendben |
| `VITE_FRONTEND_URL` | `frontend.vm1.test` | A Vite `allowedHosts` beállítása |
| `DB_HOST`, `DB_DATABASE` | `db`, `tech_bay_wms` | Adatbázis-kapcsolat |
| `TZ` | `Europe/Budapest` | Időzóna a konténerekben |

A `frontend/.env.example` egy régebbi sablon (`jsonserver` backend-címmel); a futó rendszer a gyökér `.env`-jét használja.

### Telepítés

1. A repó klónozása után `./start.sh`. A szkript létrehozza a `.env`-t (ha nincs), a két megosztott kötetet (`shared_pnpm`, `shared_composer`), telepíti a frontend-függőségeket, elindítja a konténereket, lefuttatja a `composer install`-t és a migrációt, és kulcsot generál.
2. Mintaadatok betöltése: `docker compose exec backend php artisan migrate:fresh --seed`.
3. Belépés a `http://frontend.vm1.test` címen valamelyik seedelt felhasználóval (lent).

### Seedelt felhasználók

Minden jelszó `password123`.

| E-mail | Szerepkör | Raktár |
| --- | --- | --- |
| `admin@example.com` | admin | – |
| `manager@example.com` | manager | – |
| `warehousemanager@example.com` | warehouse\_manager | Central Warehouse |
| `worker@example.com` | worker | Central Warehouse |
| `bela@example.com` | worker | Central Warehouse |
| `karcsi@example.com` | worker | North Depot |

### Gyakori parancsok

| Feladat | Parancs |
| --- | --- |
| Backend tesztek | `docker compose exec backend php artisan test` |
| Egy tesztosztály | `docker compose exec backend php artisan test --filter=OrderStatusTest` |
| Adatbázis újraépítése mintaadatokkal | `docker compose exec backend php artisan migrate:fresh --seed` |
| Interaktív konzol | `docker compose exec backend php artisan tinker` |
| Útvonalak listája | `docker compose exec backend php artisan route:list --path=api` |
| Frontend tesztek | `docker compose exec frontend pnpm test` |
| Leállítás | `docker compose stop` |
| Teljes törlés adatokkal | `docker compose down -v` |

A frontend konténer BusyBox alapú: a `grep` például nem ismeri az `--include` kapcsolót.

## 3. Architektúra

A rendszer két, egymástól független alkalmazásból áll: egy Laravel REST API-ból és egy Vue egyoldalas alkalmazásból, amelyek csak HTTP-n, JSON-nal és Bearer tokennel kommunikálnak. A backend nem renderel oldalt; a `routes/web.php` csak a Laravel alapértelmezett nyitólapját adja.

```mermaid
flowchart LR
  B[Böngésző] --> P[proxy<br/>nginx :80]
  P -->|frontend.vm1.test| F[frontend<br/>Vite :5173]
  P -->|backend.vm1.test| W[webserver<br/>nginx]
  W --> L[backend<br/>Laravel PHP-FPM]
  L --> D[(db<br/>MySQL)]
```

A böngésző a Vue-alkalmazást a `frontend.vm1.test` címről tölti le, az API-kéréseket pedig közvetlenül a `backend.vm1.test/api` címre küldi.

### Egy API-kérés útja

```mermaid
sequenceDiagram
  participant V as Vue oldal
  participant A as axios (http.mjs)
  participant M as Middleware
  participant C as Controller
  participant DB as MySQL
  V->>A: api.patch('orders/5/status')
  A->>M: Authorization: Bearer token
  M->>M: auth:sanctum, role:...
  M->>C: FormRequest validáció
  C->>DB: tranzakció, lockForUpdate
  C->>DB: ActivityLog::create
  C-->>V: JSON Resource
```

1. Az oldal az `src/utils/http.mjs` közös `api` példányán keresztül hív. A kérés-interceptor a `localStorage` vagy `sessionStorage` tokenjét `Authorization: Bearer` fejlécként teszi rá.
2. A backendben az `auth:sanctum` ellenőrzi a tokent (401, ha hiányzik vagy lejárt), a `role:` middleware a szerepkört (403). A `SetLocale` az `Accept-Language` fejlécből (`hu`, `en`, `ru`) állítja a hibaüzenetek nyelvét.
3. A FormRequest validál; hiba esetén 422 és mezőnkénti `errors` objektum.
4. A controller végzi az üzleti logikát. Minden készletet érintő művelet `DB::transaction` és `lockForUpdate` alatt fut.
5. A módosító műveletek `activity_logs` bejegyzést írnak.
6. A válasz API Resource (`app/Http/Resources`); a gyűjtemények `data` kulcs alatt érkeznek.
7. A válasz-interceptor hibánál az `ErrorStore`-ba írja az üzenetet vagy a validációs hibákat, így az oldalak egységesen tudják megjeleníteni.

### Backend szerkezete

| Mappa | Tartalom |
| --- | --- |
| `app/Http/Controllers` | Egy controller erőforrásonként, benne az üzleti logika |
| `app/Http/Requests` | Validáció, `Store…Request` és `Update…Request` párokban |
| `app/Http/Resources` | A JSON-válaszok alakja |
| `app/Http/Middleware` | `RoleMiddleware` (szerepkör), `SetLocale` (nyelv) |
| `app/Models` | Eloquent modellek, kapcsolatok, globális szűrők |
| `database/migrations` | Séma |
| `database/factories`, `database/seeders` | Teszt- és mintaadatok |
| `routes/api.php` | Az összes végpont, szerepkör-csoportokba rendezve |
| `lang/{hu,en,ru}` | Hibaüzenetek (`messages.php`) és validációs szövegek |
| `tests/Feature`, `tests/Unit` | PHPUnit tesztek |

A `bootstrap/app.php` regisztrálja a `role` aliast és a `SetLocale` middleware-t, valamint JSON-választ ad a 401-es (`AuthenticationException`) és 404-es (`NotFoundHttpException`) hibákra.

### Frontend szerkezete

| Mappa | Tartalom |
| --- | --- |
| `src/pages` | Fájl alapú útvonalak (unplugin-vue-router): a fájl helye adja az URL-t, a `[id]` paraméter |
| `src/components` | Modulonként csoportosított komponensek, `ui/` alatt a reka-ui alapú elemek |
| `src/layouts` | `BaseLayout.vue`: fejléc, menü, lábléc |
| `src/stores` | Pinia store-ok erőforrásonként, plusz `AuthStore`, `ErrorStore`, `MenuStore` |
| `src/utils` | Tiszta, tesztelhető modulok: `http.mjs`, `menu.mjs`, `stock.mjs` |
| `src/router` | Router és a két globális guard |
| `src/locales` | `en` és `hu` szövegek |
| `tests` | Vitest tesztek |

Az importok aliasokkal működnek (`@`, `@components`, `@stores`, `@utils` stb.), ezeket a `vite.config.js` definiálja.

### Hitelesítés

A bejelentkezés tokenes, nem sütialapú. A `POST /api/login` helyes adatoknál `{ token, user }` választ ad; a token Sanctum personal access token, 480 perc után lejár (`config/sanctum.php`).

| Lépés | Hol | Mi történik |
| --- | --- | --- |
| Belépés | `AuthStore.login(email, password, remember)` | A token „Remember me” esetén `localStorage`-ba, egyébként `sessionStorage`-ba kerül |
| Oldalbetöltés | `main.js` | Ha van token, `GET /api/me` betölti a felhasználót, és csak utána csatolja az alkalmazást |
| Navigáció | `AuthGuard.mjs` | Token nélkül minden útvonal a `/` login oldalra visz; tokennel a `/` a `/dashboard`-ra |
| Kilépés | `AuthStore.logout()` | `POST /api/logout` törli az aktuális tokent, a kliens mindkét tárolót üríti |

Sikertelen belépésnél a backend 422-t ad. Ugyanarról az e-mail–IP párosról 5 sikertelen próbálkozás után 300 másodpercre 429-et, a route szintjén pedig percenként legfeljebb 10 kérést enged. A belépés, a kilépés, a sikertelen és a blokkolt próbálkozás is naplózódik.

A router guard csak a bejelentkezést vizsgálja, a szerepkört nem. Hogy ki mit lát, azt a menü (`menu.mjs`) és az egyes oldalak döntik el, a tényleges védelmet pedig a backend `role:` middleware-je adja.

## 4. Adatbázis

Az adatbázis 16 üzleti táblából áll (plusz a Laravel saját `sessions`, `cache`, `jobs` és `personal_access_tokens` táblái). A séma középpontja az `inventories`: egy sor egy termék mennyisége egy raktár egy tárhelyén.

### A készlet és a rendelések kapcsolatai

```mermaid
erDiagram
  warehouses ||--o{ locations : "tárhelyei"
  warehouses ||--o{ inventories : ""
  locations ||--o{ inventories : ""
  products ||--o{ inventories : ""
  categories ||--o{ products : ""
  partners ||--o{ orders : "vevő"
  users ||--o{ orders : "felelős"
  orders ||--o{ order_items : ""
  orders ||--o| shipping_details : ""
  inventories ||--o{ order_items : "foglalás helye"
  orders ||--o{ stock_movements : "kivezetés"
  stock_movements ||--o{ stock_movement_items : ""
```

A diagramon kívül: a `stock_alerts` termékhez és raktárhoz, a `complaints` partnerhez, rendeléshez és tételhez, a `feedback` partnerhez és opcionálisan termékhez, az `activity_logs` felhasználóhoz és raktárhoz kapcsolódik. A `categories` önhivatkozó (`parent_category_id`), így fát alkot.

### Táblák

| Tábla | Fontos mezők | Megjegyzés | Felelős |
| --- | --- | --- | --- |
| `users` | `role` (enum: admin, manager, warehouse\_manager, worker), `warehouse_id` | Soft delete; a `warehouse_id`-n nincs idegenkulcs-megszorítás | Martin |
| `warehouses` | `name`, `address` | Seed: Central Warehouse, North Depot | Martin |
| `locations` | `warehouse_id`, `zone` (max. 5), `code`, `is_occupied` | Egyedi: (`warehouse_id`, `code`); raktár törlésekor kaszkád | Martin |
| `activity_logs` | `user_id`, `warehouse_id`, `action`, `model_type`, `model_id`, `old_values`, `new_values` (JSON), `description` | Lásd 7.9 | Martin |
| `inventories` | `product_id`, `warehouse_id`, `location_id`, `quantity`, `reserved_quantity` | Nincs soft delete; a raktárnak egyeznie kell a tárhely raktárával | Balázs |
| `products` | `sku` (13, egyedi), `ean` (13, egyedi), `unit_price`, `unit`, `min_stock`, `is_active` | Soft delete | Balázs |
| `categories` | `name`, `parent_category_id`, `created_by` | Soft delete, fa szerkezet | Balázs |
| `stock_alerts` | `product_id`, `warehouse_id`, `message`, `is_resolved` | – | Balázs |
| `partners` | `type` (supplier / customer), `email` (egyedi), `tax_number` (egyedi), cím, `is_active` | Soft delete | Marcella |
| `orders` | `partner_id`, `user_id`, `status`, `expected_date`, `notes` | Soft delete; `status` enum: pending, confirmed, picking, done, cancelled | Marcella |
| `order_items` | `order_id`, `product_id`, `inventory_id`, `quantity`, `unit_price` | Az ár a rendeléskori termékár másolata | Marcella |
| `shipping_details` | `order_id` (egyedi), `delivery_method`, `pickup_point_code`, név, telefon, e-mail, cím | Rendelésenként legfeljebb egy | Marcella |
| `stock_movements` | `type` (inbound, outbound, transfer, return), `reference_number` (egyedi), `source_warehouse_id`, `target_warehouse_id`, `partner_id`, `order_id`, `user_id` | Soft delete | Marcella |
| `stock_movement_items` | `stock_movement_id`, `product_id`, `quantity`, `unit_price` | Mozgás törlésekor kaszkád | Marcella |
| `complaints` | `type`, `status` (open, in\_review, resolved, rejected), `subject`, `description`, `resolution` | Soft delete | Marcella |
| `feedback` | `type` (service / product), `rating`, `comment` | Soft delete | Marcella |

### Mezők jelentése, amik elsőre félreérthetők

- **`inventories.quantity` és `reserved_quantity`.** A `quantity` a polcon fizikailag lévő darabszám, a `reserved_quantity` ebből a nyitott rendelésekhez lefoglalt rész. Szabad készlet = `quantity − reserved_quantity`. A foglalás darabszámot köt le, nem polcot.
- **`order_items.inventory_id`.** A foglalás helye, vagyis az a készletsor, amelyen a rendelés létrehozásakor a `reserved_quantity` megnőtt. Nem feltétlenül az a polc, ahonnan a dolgozó végül kiszedi az árut.
- **`orders.user_id`.** Létrehozáskor a rendelést rögzítő felhasználó. Amikor a raktárvezető kiosztja a rendelést (ManagerTasks), ez a mező a kijelölt dolgozóra változik, és innentől a felelőst jelenti.
- **`orders.notes`.** Szabad szöveges megjegyzés, de hiányjelentéskor a rendszer is ide ír (`Shortage reported: …`, lásd 7.5).
- **`locations.is_occupied`.** Kézzel állított jelző, nincs a készlethez kötve: egy tárhely lehet foglaltnak jelölve üresen, és fordítva.
- **`locations.code`.** Formátuma `ZÓNA-POLC-HELY`, például `B-2-3` a B zóna 2. polcának 3. helye. A polcok alulról felfelé számozódnak (1 = legalsó). A seed a Central Warehouse-ba A, B, C zónát (24 tárhely), a North Depotba D és E zónát (10 tárhely) tölt.

### Ellenőrző lekérdezés

A készletsor raktára és a tárhely raktára nem térhet el. Az alábbinak `0`-t kell adnia (tinkerben):

```php
Inventory::join('locations', 'inventories.location_id', '=', 'locations.id')
    ->whereColumn('inventories.warehouse_id', '!=', 'locations.warehouse_id')
    ->count();
```

### Globális szűrő

Az `Order` modell `onlyCustomers` globális szűrője csak `customer` típusú partner rendeléseit engedi látni. Minden `Order::` lekérdezés és az útvonal-modellkötés is ezen megy át, ezért egy beszállítói partnerhez tartozó rendelés 404-et ad.

## 5. Szerepkörök és jogosultságok

A jogosultságot a backend dönti el: minden védett végpont az `auth:sanctum` csoportban van, és a módosító végpontok egy `role:` middleware-csoport alatt. A frontend menüje ezt csak követi, védelmet nem ad.

### Szerepkörök

| Szerepkör | Kicsoda | Raktárhoz kötött |
| --- | --- | --- |
| `admin` | Rendszergazda, mindenhez hozzáfér, egyedül ő töröl | nem |
| `manager` | Üzleti vezető: partnerek, rendelések felvétele, riportok | nem |
| `warehouse_manager` | Raktárvezető: törzsadatok, tárhelyek, rendelések kiosztása | igen |
| `worker` | Raktári dolgozó: szedés, betárolás, átrakás | igen |

### API-jogosultságok

Minden bejelentkezett felhasználó olvashatja: termékek, kategóriák, készlet, raktárak (és kapacitásuk), partnerek, tárhelyek, készletmozgások és tételeik, rendelések és tételeik, szállítási adatok, visszajelzések, a dashboard és a saját adatai (`/me`).

A módosító végpontok (A = admin, M = manager, WM = warehouse\_manager, W = worker):

| Végpont | Művelet | A | M | WM | W |
| --- | --- | --- | --- | --- | --- |
| `orders/{id}/status` | PATCH (szedés, lezárás, sztornó) | ✓ | – | ✓ | ✓ saját |
| `stock-movements`, `stock-movement-items` | POST | ✓ | – | ✓ | ✓ |
| `orders`, `order-items` | POST | ✓ | ✓ | – | – |
| `orders`, `order-items` | PUT | ✓ | ✓ | ✓ | – |
| `orders/{id}/shipping-details` | POST, PUT | ✓ | ✓ | ✓ | – |
| `inventories` | POST, PUT | ✓ | ✓ | ✓ | – |
| `complaints`, `feedback` | POST, PUT | ✓ | ✓ | ✓ | – |
| `stock_alerts`, `complaints` | GET (lista, részlet) | ✓ | ✓ | ✓ | – |
| `activity-logs`, `users` | GET | ✓ | ✓ | ✓ | – |
| `warehouses`, `categories`, `products`, `stock_alerts` | POST, PUT | ✓ | – | ✓ | – |
| `locations` | POST, PUT, DELETE | ✓ | – | ✓ | – |
| `stock-movement-items` | PUT | ✓ | – | ✓ | – |
| `partners` | POST, PUT | ✓ | ✓ | – | – |
| `stock-movements` | PUT, DELETE | ✓ | – | – | – |
| Minden más DELETE | DELETE | ✓ | – | – | – |

Kiegészítő szabályok a controllerekben:

- A worker csak azt a rendelést léptetheti, amelynek `user_id`-ja ő maga, különben 403 (`This order is not assigned to you.`).
- A warehouse manager a naplóban csak a saját raktárához kötött bejegyzéseket látja.
- A `stock_alerts` workernek szándékosan tiltott (403).

### Felületek

A menü (`src/utils/menu.mjs`) szerepkörönként szűri a menüpontokat. A router nem vizsgál szerepkört, így egy menüben nem látható oldal URL-ről megnyitható; ilyenkor a backend utasítja el a tiltott kéréseket, illetve néhány oldal maga is ellenőrzi a szerepkört.

| Oldal | Menüben látja | Megjegyzés |
| --- | --- | --- |
| Products, Categories, Storage Bins, Inventories | mindenki | – |
| Stock Alerts | A, M, WM | – |
| Tasks | A, WM, W | Admin nézetválasztóval; WM → ManagerTasks, W → WorkerTasks, M → SupervisorTasks |
| Picking | A, WM, W | Az oldal WM-nek nem enged szedni, és raktár nélküli felhasználónak sem |
| Putaway, Transfer | A, WM, W | – |
| Movement History, Orders | mindenki | – |
| Partners | A, M, WM | – |
| Activity Log | A, M, WM | – |

## 6. API

Az API REST-szerű, alapcíme `http://backend.vm1.test/api`, minden kérés és válasz JSON. A pontos, mindig aktuális lista: `php artisan route:list --path=api`. A `swagger/openapi.yaml` jelenleg csak a sablon `/hello` végpontját tartalmazza, ezért ez a fejezet a referencia, amíg a Swagger-leírás el nem készül.

### Konvenciók

| Téma | Szabály |
| --- | --- |
| Kérés fejlécei | `Accept: application/json`, `Content-Type: application/json`, `Authorization: Bearer <token>` |
| Nyelv | `Accept-Language: hu`, `en` vagy `ru`; a hibaüzenetek ennek megfelelően jönnek |
| Azonosítók | Az útvonal-paraméterek csak számot fogadnak (`whereNumber`) |
| Egy elem | `{ "data": { … } }` |
| Lista | `{ "data": [ … ] }`, lapozás nélkül; kivétel a `partners` (`per_page`, alapból 20, `meta.last_page`, `meta.stats`) |
| Törlés | 204 üres válasz (néhány controllernél 200 és üzenet) |
| Soft delete | Rendelés, tétel, partner, termék, kategória, mozgás, felhasználó: törléskor csak `deleted_at` kap értéket |

A frontend a lapozott és a lapozás nélküli választ egyformán kezeli: a `loadAll(endpoint, params)` addig kéri a következő oldalt, amíg el nem éri a `meta.last_page`-et.

### Hibakódok

| Kód | Mikor | Válasz |
| --- | --- | --- |
| 401 | Hiányzó vagy lejárt token | `{ "message": "…" }` (`messages.unauthenticated`) |
| 403 | A szerepkör nem jogosult, vagy a worker más rendelését módosítaná | `{ "message": "…" }` |
| 404 | Nem létező azonosító, vagy a globális szűrő kiszűrte | `{ "message": "…" }` (`messages.not_found`) |
| 422 | Validációs hiba | `{ "message": "…", "errors": { "mező": ["…"] } }` |
| 422 | Üzleti szabály sérül (`abort(422, …)`) | `{ "message": "…" }`, `errors` nélkül |
| 429 | Túl sok sikertelen belépés | `{ "message": "…", "retry_after": másodperc }` |

### Végpontok

| Erőforrás | Végpontok | Lista-paraméterek | Felelős |
| --- | --- | --- | --- |
| Auth | `POST login`, `POST logout`, `GET me` | – | Martin |
| Warehouses | CRUD, `GET warehouses/{id}/capacity` (zónánként összes és foglalt tárhely) | – | Martin |
| Locations | CRUD | `warehouse_id`, `zone`, `is_occupied` | Martin |
| Users | `GET users` (a törölteket is visszaadja) | – | Martin |
| Activity logs | `GET activity-logs` | `user_id`, `action`, `model_type` | Martin |
| Products, Categories | CRUD | – | Balázs |
| Inventories | CRUD | – | Balázs |
| Stock alerts | CRUD a `stock_alerts` útvonalon (aláhúzással) | – | Balázs |
| Dashboard | `GET dashboard` (workernek külön, szűkített válasz) | – | Marcella |
| Partners | CRUD, `GET partners/countries`, `GET partners/customers` | `search`, `type`, `country`, `is_active`, `sort_by`, `sort`, `per_page`, `export` | Marcella |
| Orders | CRUD, `PATCH orders/{id}/status` | `search`, `status`, `partner_id`, `user_id`, `expected_date_from`, `sort_by`, `sort` | Marcella |
| Order items | CRUD | – | Marcella |
| Shipping details | `GET`, `POST`, `PUT`, `DELETE orders/{id}/shipping-details` | – | Marcella |
| Stock movements | CRUD | `search`, `type`, `partner_id`, `warehouse_id`, `sort_by`, `sort` | Marcella |
| Stock movement items | CRUD | – | Marcella |
| Complaints | CRUD | `search`, `status`, `type`, `partner_id`, `order_id`, `sort` | Marcella |
| Feedback | CRUD | `search`, `type`, `rating`, `partner_id`, `sort` | Marcella |

### Példa: szedés lezárása

```http
PATCH /api/orders/12/status
Authorization: Bearer 7|Qx…
Content-Type: application/json

{ "status": "done" }
```

Sikeres válasz: 200 és a frissített rendelés (`data.status = "done"`). Ha a raktárban nincs elég készlet: 422, `{ "message": "Not enough inventory quantity." }`, és semmi nem változik. A szabályokat a 7.4 írja le.

### Validáció

A szabályok a `app/Http/Requests` osztályokban vannak. Néhány, ami az üzleti logikát is érinti:

| Request | Mező | Szabály |
| --- | --- | --- |
| `LoginRequest` | `email`, `password` | kötelező, e-mail formátum |
| `StoreOrderRequest` | `partner_id` | létező, aktív, `customer` típusú partner |
| `StoreOrderRequest` | `expected_date` | dátum, legkorábban ma |
| `StoreOrderRequest` | `items.*.quantity` | egész, legalább 1 |
| `UpdateStatusRequest` | `status` | `confirmed`, `picking`, `done` vagy `cancelled` |
| `UpdateStatusRequest` | `notes` | opcionális szöveg |
| `Store/UpdateInventoryRequest` | `quantity` | egész, legalább 1 |
| `Store/UpdateInventoryRequest` | `reserved_quantity` | egész, 0 és `quantity` között |
| `StoreLocationRequest` | `code` | 3–20 karakter, egyedi az egész táblában |
| `StoreLocationRequest` | `zone` | 1–5 karakter |

## 7. Üzleti szabályok

A rendszer legfontosabb szabálya, hogy a készlet két számból áll: a polcon lévő mennyiségből és az ebből rendelésekhez lefoglalt részből. Minden alábbi folyamat ezt a kettőt mozgatja, és minden készletet érintő backend-művelet tranzakcióban, sorzárolással fut.

### 7.1 Készlet és foglalás

- Szabad készlet = `quantity − reserved_quantity`. Új rendelés csak szabad készletet foglalhat.
- Egy készletsor mindig egy termék, egy raktár és egy tárhely hármasa. A sor `warehouse_id`-jának egyeznie kell a tárhely raktárával.
- A foglalás darabszámot köt le, nem polcot. A `order_items.inventory_id` azt mutatja, melyik soron nőtt a `reserved_quantity`, nem azt, honnan kell kiszedni.

### 7.2 Rendelés létrehozása

A `POST /orders` (admin, manager) egy tranzakcióban:

1. Létrehozza a rendelést `pending` állapotban; a `user_id` a rögzítő felhasználó.
2. Tételenként megkeresi az első olyan készletsort bármelyik raktárban, amelyen a szabad készlet legalább a kért mennyiség, és azon megnöveli a `reserved_quantity`-t. Egy tétel foglalása tehát nem oszlik szét több sor között.
3. Ha nincs ilyen sor: 422, „No stock available…” (nincs szabad készlet) vagy „Insufficient stock… (available: N)” (van, de egy soron sincs elég). Ilyenkor az egész rendelés visszagördül.
4. A tétel egységára a termék aktuális `unit_price`-a.
5. `created` naplóbejegyzés.

### 7.3 A rendelés állapotai

```mermaid
stateDiagram-v2
  [*] --> pending
  pending --> confirmed
  pending --> cancelled
  confirmed --> picking: van shipping detail
  confirmed --> cancelled
  picking --> done
  picking --> confirmed: hiányjelentés
  done --> [*]
  cancelled --> [*]
```

A `done` és a `cancelled` végállapot, ezekből nincs továbblépés (422, „Order status cannot be changed anymore.”). Minden más, a diagramon nem szereplő átmenet 422 („Invalid order status transition.”). A `picking` állapotba csak akkor lehet lépni, ha a rendelésnek van szállítási adata.

Az állapotot két végpont váltja:

| Végpont | Ki hívja | Mire |
| --- | --- | --- |
| `PUT /orders/{id}` | ManagerTasks, rendelésszerkesztő | Kiosztás (`user_id` + `confirmed`), adatok módosítása, bármely átmenet |
| `PATCH /orders/{id}/status` | Picking oldal, ManagerTasks | Szedés indítása, lezárás, hiányjelentés, sztornó |

A partner csak `pending` állapotban módosítható. Törölni (`DELETE`, csak admin) szintén csak `pending` rendelést lehet; ilyenkor a foglalások felszabadulnak, és a tételek is törlődnek.

### 7.4 Szedés lezárása (`done`)

A Picking oldal a `PATCH /orders/{id}/status` végpontot hívja `{ "status": "done" }` törzzsel. A backend egy tranzakcióban:

1. Ellenőrzi, hogy a rendelésnek van tétele (különben 422).
2. Létrehoz egy `outbound` készletmozgást `OUT-` + négyjegyű véletlen szám hivatkozási számmal, forrásraktárként az első tétel foglalásának raktárával, a rendelés partnerével és a lezáró felhasználóval.
3. Tételenként felvesz egy mozgástételt a rendelt mennyiséggel és egységárral.
4. Tételenként a foglalás során (`inventory_id`) csökkenti a `quantity`-t és a `reserved_quantity`-t is a tétel mennyiségével. Ha ezen a soron a mennyiség vagy a foglalás kevesebb a tételnél: 422, és minden visszagördül.
5. Átállítja az állapotot, és `updated` naplóbejegyzést ír a régi és új értékekkel.

A `PUT /orders/{id}` `done` ága ettől eltér: a foglalás raktárában több készletsorról is levon (először a foglalás soráról, utána a legtöbb készletű sorokról), és 422-t ad, ha a raktárban összesen sincs elég. A két megvalósítás egységesítése nyitott feladat (10. fejezet).

A frontend oldalon a dolgozó tárhelyenként gyűjti össze a tételeket: egy tárhelyre kattintva annyit vesz el, amennyi a tételből még hiányzik, de legfeljebb a tárhely szabad készletét; újrakattintásra visszavonja. A tárhelyek listája a tétel saját foglalását is elérhetőnek számolja. A Done gomb csak akkor aktív, ha minden tétel össze van szedve. A kattintott tárhelyek nem jutnak el a backendhez: a mennyiség stimmel, a konkrét polc eltérhet.

### 7.5 Hiányjelentés

Ha a dolgozó raktárában valamelyik tételből nincs elég, a Picking oldal nem engedi lezárni a rendelést, helyette „Report shortage & send back” gombot mutat. Ez `confirmed` állapotba küldi vissza a rendelést, a `notes` mezőbe pedig ezt írja:

```text
Shortage reported: <termék> (<meglévő>/<szükséges>), <termék> (<meglévő>/<szükséges>)
```

A foglalás megmarad. A ManagerTasks a `Shortage reported:` előtagról ismeri fel a visszaküldött rendeléseket, és a raktárvezető innen törölheti a megjegyzést, újra kioszthatja vagy áthelyezheti a készletet (Transfer).

### 7.6 Sztornó

`cancelled` állapotba `pending` és `confirmed` rendelés léptethető. A backend a tételek foglalását a foglalás során (`inventory_id`) csökkenti a tétel mennyiségével.

### 7.7 Betárolás (Putaway)

A Putaway oldal egy beszállítótól érkező szállítmányt tárol be a kiválasztott raktárba. Tételenként: ha a termékből már van készletsor a választott tárhelyen, annak `quantity`-je nő, különben új sor jön létre `reserved_quantity = 0`-val. A végén egy `inbound` készletmozgás jön létre `INB-` hivatkozási számmal és a tételekkel. A lépések a frontendről, egymás utáni kérésekként futnak.

### 7.8 Átrakás (Transfer)

A Transfer oldal készletet visz át két raktár között. Szabályai:

- A forrásból csak szabad készlet vihető.
- A listán lévő azonos termékek mennyisége összeadódik.
- A célraktárban a termék oda kerül, ahol már van belőle; ha nincs, az első üres tárhelyre; ha nincs üres, az elsőre.
- Forrásraktár váltásakor a lista kiürül.
- A végén `transfer` típusú készletmozgás jön létre.

A „Consolidating order” funkció egy rendelés más raktárban lévő tételeit a rendelés fő raktárába (ahol a legtöbb tétele van) hozza át, és a tételek `inventory_id`-ját az új sorra állítja, vagyis a foglalást is átköltözteti. Ez is a frontendről, tranzakció nélkül fut.

### 7.9 Naplózás

Minden módosító művelet az `activity_logs` táblába ír. A `old_values` és `new_values` JSON-ban tárolja a változás előtti és utáni állapotot.

| `action` | Mikor |
| --- | --- |
| `created`, `updated`, `deleted` | Erőforrás létrehozása, módosítása, törlése; a `model_type` és `model_id` mutatja, mit |
| `login`, `logout` | Sikeres be- és kilépés |
| `login_failed` | Hibás e-mail vagy jelszó; ismert e-mailnél a `user_id` is kitöltődik |
| `login_blocked` | A próbálkozási korlát elérése |

A `warehouse_id` a tárhely-, raktár- és készletműveleteknél töltődik ki, a rendelés-, felhasználó- és belépési bejegyzéseknél `null`. Mivel a warehouse manager csak a saját raktárának bejegyzéseit látja, ezeket nem látja.

## 8. Frontend

A frontend fájl alapú útvonalakkal dolgozik: a `src/pages` alatti fájl helye maga az URL, a `[id]` mappanév útvonal-paraméter. Az oldal címét a fájl végi `<route>` blokk `meta.title` mezője adja, amit a `SetTitleGuard` a böngésző fülére ír.

### Útvonalak

| URL | Fájl | Tartalom |
| --- | --- | --- |
| `/` | `pages/index.vue` | Bejelentkezés |
| `/dashboard` | `pages/dashboard/index.vue` | Összesítők, grafikonok; workernek saját nézet |
| `/me` | `pages/me.vue` | Saját adatok |
| `/products`, `/categories`, `/partners`, `/orders`, `/inventories`, `/locations`, `/stock_alerts` | `pages/<modul>/index.vue` | Lista |
| `/<modul>/create` | `pages/<modul>/create.vue` | Új elem |
| `/<modul>/:id` | `pages/<modul>/[id]/index.vue` | Részletek |
| `/<modul>/:id/edit` | `pages/<modul>/[id]/edit.vue` | Szerkesztés |
| `/stock_movements`, `/stock_movements/:id` | `pages/stock_movements/…` | Mozgástörténet (létrehozás a Tasks oldalakon) |
| `/activity-logs` | `pages/activity-logs/index.vue` | Napló |
| `/tasks` | `pages/tasks/index.vue` | Szerepkör szerinti feladatlista |
| `/tasks/picking`, `/tasks/picking/:id` | `pages/tasks/picking/…` | Kiosztott rendelések, szedés |
| `/tasks/putaway` | `pages/tasks/putaway/index.vue` | Betárolás |
| `/tasks/transfer` | `pages/tasks/transfer/index.vue` | Átrakás raktárak között |

### Feladatnézetek

A `/tasks` oldal szerepkör szerint egy komponenst mutat; az admin egy legördülővel bármelyiket választhatja.

| Komponens | Szerepkör | Tartalom |
| --- | --- | --- |
| `WorkerTasks.vue` | worker | Saját feladatok, legutóbbi mozgások |
| `ManagerTasks.vue` | warehouse\_manager | Rendelések kiosztása dolgozóknak, visszaküldött (hiányos) rendelések, állapotváltás |
| `SupervisorTasks.vue` | manager | Áttekintés: rendelések, dolgozók, mozgások, raktárak |

A ManagerTasks a `confirmed` rendeléseket teszi előre, azon belül csökkenő azonosító szerint. Egy rendelés akkor számít visszaküldöttnek, ha a `notes` mezője `Shortage reported:` előtaggal kezdődik.

### Állapotkezelés (Pinia)

| Store | Szerep |
| --- | --- |
| `AuthStore` | Token, bejelentkezett felhasználó, `login`, `logout`, `fetchUser` |
| `ErrorStore` | Utolsó API-hiba és validációs hibák; a `http.mjs` interceptorja tölti |
| `MenuStore` | A menü nyitott állapota |
| `CategoryStore`, `ProductStore`, `PartnerStore`, `OrderStore`, `OrderItemStore`, `InventoryStore`, `LocationStore`, `StockAlertStore`, `StockMovementStore`, `StockMovementItemStore` | Erőforrásonként a lista, az aktuális elem és a CRUD-hívások |
| `DashboardStore` | A dashboard adatai |

A Tasks oldalak nem store-on keresztül, hanem közvetlenül az `api` példánnyal és a `loadAll` függvénnyel dolgoznak, mert egyszerre több erőforrást olvasnak és írnak.

### Segédmodulok (`src/utils`)

A tesztelhető logika tiszta függvényekben van, Vue-függőség nélkül.

**`http.mjs`** – a közös axios példány (`api`), a token- és hibakezelő interceptorok, valamint a `loadAll(endpoint, params)`.

**`menu.mjs`** – a menü szerkezete szerepkörökkel, a `useMenu()` (a bejelentkezett szerepkör számára látható menü) és a `findMenuKey(path)` (melyik főmenühöz tartozik egy útvonal).

**`stock.mjs`** – a készletszámítások:

| Függvény | Mit ad vissza |
| --- | --- |
| `sameId(a, b)` | Azonos-e két azonosító, számként összehasonlítva |
| `productIdOf(item)`, `warehouseIdOf(inventory)` | A termék, illetve raktár azonosítója, beágyazott objektumból vagy a kulcsból |
| `findInventory(inventories, productId, locationId)` | A termék készletsora egy tárhelyen, vagy `undefined` |
| `locationsOfProduct(inventories, productId, warehouseId)` | Tárhelykódok, ahol a terméknek van készlete |
| `stockInWarehouse(inventories, productId, warehouseId)` | A termék teljes készlete egy raktárban |
| `binsForItem(item, inventories, warehouseId)` | A tétel tárhelyei `{ id, code, available }` alakban, csökkenő elérhetőség szerint; a tétel saját foglalását elérhetőnek számolja |
| `stockElsewhere(item, inventories, warehouseId)` | Szabad készlet a többi raktárban, raktárnév szerint |
| `shortageOf(item, inventories, warehouseId)` | Hány darab hiányzik a tételből a raktárban |
| `missingItemsOf(items, inventories, warehouseId)` | A hiányos tételek listája |
| `searchProducts(products, text)` | Szűrés névre, SKU-ra, EAN-ra, kis- és nagybetűtől függetlenül |
| `mainWarehouseOf(items)` | A raktár, ahol a legtöbb tétel van |
| `itemsToMove(items, targetWarehouseId)` | A célraktáron kívüli tételek |
| `canBeMoved(items)` | Minden tétel áthelyezhető-e |
| `pickableQuantity(inventory)` | `min(quantity, reserved_quantity)`; jelenleg csak a teszt használja |

### Űrlapok és nyelv

Az űrlapok FormKittel készülnek; a globális osztályokat a `main.js` állítja be, a mentés gomb a FormKit sajátja helyett az oldal saját gombja. A felület angol, a `src/locales` alatt `en` és `hu` szövegek vannak.

## 9. Tesztelés

A backendben 165 PHPUnit teszt van 14 osztályban, a frontendben 64 Vitest teszt fut le, ebből 58 zöld. A böngészős (Selenium, Playwright) tesztek jelenleg nem futtathatók. A részletes eset–bemenet–várt eredmény táblázatok a külön tesztelési tervben lesznek; ez a fejezet a szerkezetet, a futtatást és az ismert állapotot írja le.

### Backend

A tesztek `tests/Feature` és `tests/Unit` alatt vannak, SQLite memóriaadatbázison, `RefreshDatabase`-szel futnak, így a fejlesztői MySQL-t nem érintik.

| Osztály | Tesztek | Mit ellenőriz | Szerző |
| --- | --- | --- | --- |
| `RoleMiddlewareTest` | 19 | Szerepkörök végpontonként | Martin |
| `LocationTest` | 12 | Tárhelyek CRUD, validáció, jogosultság | Martin |
| `AuthTest` | 10 | Belépés, kilépés, `/me`, korlátozás | Martin |
| `OrderStatusTest` | 10 | Szedés indítása és lezárása, készletcsökkenés, kivezetés, naplózás | Martin |
| `PartnerApiTest` | 34 | Partnerek CRUD, szűrés, lapozás, jogosultság | Marcella |
| `StockMovementApiTest` | 20 | Készletmozgások | Marcella |
| `StockMovementItemApiTest` | 5 | Mozgástételek | Marcella |
| `PartnerUnitTest` | 5 | Partner modell | Marcella |
| `ProductTest` | 15 | Termékek | Balázs |
| `CategoryTest` | 12 | Kategóriák | Balázs |
| `InventoryTest` | 11 | Készletsorok | Balázs |
| `StockAlertTest` | 11 | Riasztások | Balázs |
| `ExampleTest` (Feature, Unit) | 2 | Laravel sablon | – |

Futtatás: `docker compose exec backend php artisan test`, egy osztály: `--filter=OrderStatusTest`.

Az `OrderStatusTest` a `HEAD`-ben lévő `OrderController`-nél újabb viselkedést vár el (`status_updated` naplóművelet, lezárás több tárhelyről, más rendelések foglalásának érintetlenül hagyása). Amíg a controller frissítése nincs commitolva, ezek a tesztek pirosak (10. fejezet).

### Frontend

A tesztek `frontend/tests` alatt vannak, Vitest + jsdom környezetben. A `vite.config.js` csak a `tests/**/*.test.js` mintát futtatja.

| Fájl | Tesztek | Eredmény | Ok | Szerző |
| --- | --- | --- | --- | --- |
| `stock.test.js` | 20 | zöld | – | Martin |
| `authstore.test.js` | 10 | zöld | – | Martin |
| `guards.test.js` | 10 | 9 zöld, 1 piros | A `VITE_APP_NAME` tesztkörnyezetben nincs beállítva | Martin |
| `menu.test.js` | 9 | 8 zöld, 1 piros | A teszt szerint a worker nem látja az Orders menüt, a `menu.mjs` szerint mindenki látja | Martin |
| `components/inventories/InventoryCard.test.js` | 9 | zöld | – | Balázs |
| `components/categories/CategorySwitch.test.js` | 6 | 2 zöld, 4 piros | A komponens és a teszt nem egyezik | Balázs |
| `selenium/*.test.js` (4 fájl) | – | nem fut | Mocha-teszt, a Vitest futtatja jsdom alatt; a `selenium-webdriver` és a `mocha` nincs a függőségek között | Balázs |
| `components/**/*.spec.js`, `unit/stores/*.spec.js` (17 fájl) | – | nem fut | A `.spec.js` végződést a Vitest-konfiguráció kihagyja | Balázs |
| `e2e/*.spec.js` (4 fájl) | – | nem fut | Playwright-teszt; a `@playwright/test` nincs telepítve, a jelszó `password` helyett `password123` | Balázs |

Futtatás: `docker compose exec frontend pnpm test`.

### A szedés véglegesítésének tesztje

A vizsgakiírás „foglalás véglegesítése” része nálunk a szedés lezárása. Ehhez a szedési logika egy tiszta modulba (`src/utils/picking.mjs`) kerül, benne a `validatePicking({ order, picks, bins, warehouseId })` függvénnyel, amely `{ success, errors }` objektummal tér vissza; a Picking oldal a Done előtt meghívja, és kiírja az eredményt. A hozzá tartozó `tests/picking.test.js` 46 sikeres és sikertelen esetet fed le. Ezek a fájlok még nincsenek a repóban.

### Megbízhatósági tanulságok

Ezek okoztak véletlenszerűen piros teszteket; új teszteknél kerülni kell őket.

1. **Globális szűrő.** Az `Order` csak `customer` partnerrel látszik, a `PartnerFactory` viszont véletlenül sorsol típust. Rendelés-tesztben mindig `Partner::factory()->create(['type' => 'customer'])`.
2. **Dátumsorsolás délre kerekítve.** A `dateTimeBetween('-1 year', 'now')->format('Y-m-d 12:00:00')` minta délelőtt jövőbeli időpontot adhat, amire a következő sorsolás kivételt dob. A felső határ legyen `'-1 day'`. Ez a seedelést is véletlenszerűen eltöri.
3. **Statikus gyorsítótár factoryban.** Tesztek között megmarad, és elavult azonosítókat ad.
4. **`unique()->numberBetween(1, 99)`.** Egy futáson belül legfeljebb 99 értéket tud adni, utána kivételt dob.
5. **Egy teszt kimenetele nem múlhat véletlen adaton.** Ami az eredményt befolyásolja (típus, állapot, mennyiség, raktár), azt a tesztben meg kell adni.

## 10. Ismert korlátok és továbbfejlesztés

A `HEAD` állapotban három hiba adatot ronthat vagy 500-as hibát ad; ezeket a leadás előtt javítani kell. A többi tudatos egyszerűsítés vagy kisebb következetlenség.

### Javítandó hibák

| Súlyosság | Hiba | Hol | Felelős |
| --- | --- | --- | --- |
| magas | Ugyanarra az állapotra küldött `PATCH …/status` (`done` → `done`, `cancelled` → `cancelled`) átugorja az átmenet-ellenőrzést, és újra lefuttatja a levonást, illetve a foglalás-felszabadítást. Kettős készletcsökkenés vagy negatív foglalás lehet a vége. | `OrderController::updateStatus` | Marcella |
| magas | A `PUT /orders/{id}/status` útvonal a nem létező `updateOrderStatus` metódusra mutat, meghívása 500-as hibát ad. | `routes/api.php` | Marcella |
| magas | A szedés lezárásának két eltérő megvalósítása van (`update()` és `updateStatus()`), és az `OrderStatusTest` egy harmadik, még nem commitolt változatot vár el. | `OrderController` | Martin, Marcella |
| közepes | A menü a workernek is mutatja a Putaway és Transfer oldalt, de ezek `inventories` POST/PUT hívásait a backend workernek 403-mal utasítja el. Vagy a menüből kell kivenni, vagy a jogosultságot bővíteni. | `menu.mjs`, `routes/api.php` | Martin |
| közepes | A `complaints` index és show kétszer van regisztrálva; a második felülírja az elsőt, így a worker nem olvashatja a panaszokat. Ha ez szándékos, az első regisztráció törlendő. | `routes/api.php` | Martin |
| közepes | A tárhelykód egyediségét a request az egész táblára nézi, az adatbázis raktáranként. Két raktárban nem lehet azonos kódú tárhely, pedig a séma engedné. | `StoreLocationRequest` | Martin |
| közepes | Új készletsornál nincs ellenőrizve, hogy a megadott raktár egyezik-e a tárhely raktárával. | `StoreInventoryRequest` | Balázs |
| alacsony | Az `UpdateInventoryRequest` minden mezőt kötelezőnek vesz, és a `quantity` legalább 1, így egy készletsor nem nullázható. | `UpdateInventoryRequest` | Balázs |

### Tudatos korlátok

- **A betárolás és az átrakás a frontendről, tranzakció nélkül fut.** Egymás utáni API-hívások hozzák létre a készletsorokat és a mozgást; ha közben egy kérés elbukik, a korábbiak megmaradnak.
- **A szedett tárhelyek nem jutnak el a backendhez.** A dolgozó által kattintott polcok csak a felületen léteznek; a backend a foglalás során vonja le a mennyiséget.
- **A foglalás egy sorhoz kötött.** Rendeléskor egy tétel csak egy olyan készletsort foglalhat, amelyen egyben megvan a teljes mennyiség, akár másik raktárban is.
- **Az `is_occupied` kézi jelző**, nincs a tárhely készletéhez kötve.
- **Felhasználókezelés csak seederből.** A `UserController`-ben van `store`, `update`, `destroy`, de nincs hozzájuk útvonal; a `GET /users` a törölt felhasználókat is visszaadja, és nem szűr szerepkörre.
- **A napló nincs lapozva**, és a warehouse manager nem látja a raktár nélküli bejegyzéseket (rendelések, felhasználók, belépések).
- **Kivezetési hivatkozási szám.** Az `OUT-` után négyjegyű véletlen szám áll, legfeljebb 9000 kivezetésig egyedi.
- **Kettős belépési korlát.** A route-on percenként 10 kérés, a controllerben 5 hibás próbálkozás után 5 perc tiltás.

### Dokumentáció és tesztkörnyezet

- A `swagger/openapi.yaml` üres (csak a sablon végpontja), az API leírása ebben a dokumentumban van.
- A frontend tesztkonfiguráció a `.spec.js` fájlokat nem futtatja, a Selenium-teszteket viszont hibásan futtatja; a böngészős teszteknek külön konfiguráció és függőségek kellenek (9. fejezet).
- A `frontend/.env.example` elavult, a `jsonserver`-re mutat.
- Az `InventoryController::destroy` magyar nyelvű kommenteket tartalmaz, ami ellentmond a kódolási szabálynak.
- A `users.warehouse_id` mezőn nincs idegenkulcs-megszorítás.

### Továbbfejlesztési lehetőségek

- A szedett tárhelyek elküldése a backendnek, hogy a levonás a ténylegesen szedett polcokról történjen.
- A betárolás és az átrakás egy-egy backend-végpontba költöztetése, egyetlen tranzakcióval.
- Foglalás több készletsorra bontva, raktárpreferenciával.
- Az `is_occupied` automatikus számítása a készletből.
- Felhasználókezelő felület az admin számára.
- Lapozás és dátumszűrő a naplóban.
- OpenAPI-leírás a végpontokhoz.
