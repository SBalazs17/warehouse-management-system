# TechBay WMS – Felhasználói dokumentáció

2026-09-22 · @Someone

## 1. Bevezetés

A TechBay WMS egy böngészőből használható raktárkezelő rendszer. Nyilvántartja a termékeket, a raktárak tárhelyeit és a rajtuk lévő készletet, fogadja a vevői rendeléseket, és végigvezeti a raktári dolgozót az áru kiszedésén, betárolásán és raktárak közötti átrakásán.

A dokumentum a rendszer napi használóinak szól. Programozói ismeret nem kell hozzá; a fejezetek feladatok szerint haladnak, és mindegyik elején ott áll, melyik szerepkör végezheti.

### Szerepkörök röviden

| Szerepkör | Feladata a rendszerben |
| --- | --- |
| Admin | Mindenhez hozzáfér, egyedül ő törölhet adatot |
| Manager | Partnereket és rendeléseket rögzít, követi a folyamatokat |
| Warehouse manager (raktárvezető) | Kezeli a termékeket és a tárhelyeket, kiosztja a rendeléseket a dolgozóknak |
| Worker (raktári dolgozó) | Kiszedi a kiosztott rendeléseket, jelzi a hiányt |

A raktárvezető és a dolgozó egy raktárhoz tartozik; a rendszer ennek a raktárnak a készletével dolgozik náluk.

### Amire szükség van

- Egy mai böngésző (Chrome, Firefox, Edge vagy Safari legutóbbi változata). A felület telefonon és tableten is használható.
- A rendszer címe, amelyet a rendszergazda ad meg (fejlesztői környezetben `http://frontend.vm1.test`).
- Egy felhasználói fiók e-mail-címmel és jelszóval. Fiókot a rendszergazda hoz létre; regisztráció nincs.

A felület nyelve angol, ezért a gombok és menüpontok nevét a dokumentum is angolul, `ilyen` formában írja.

## 2. Belépés és kilépés

A rendszer minden oldala belépéshez kötött; bejelentkezés nélkül mindig a `Sign in` oldal jelenik meg.

### Belépés

1. Nyisd meg a rendszer címét.
2. Az `Email` mezőbe írd az e-mail-címedet, a `Password` mezőbe a jelszavadat.
3. Ha saját gépen dolgozol, és nem akarsz minden alkalommal belépni, jelöld be a `Remember me` négyzetet.
4. Kattints a `Sign in` gombra, vagy nyomj Entert.

Sikeres belépés után a Dashboard nyílik meg.

A `Remember me` nélkül a belépés csak addig él, amíg a böngészőlapot be nem zárod. Bejelölve a böngésző bezárása után is megmarad, de a biztonság kedvéért legfeljebb 8 óráig; utána újra be kell lépni. Közös gépen ne jelöld be.

### Hibás adatok és zárolás

Hibás e-mail vagy jelszó esetén piros üzenet jelenik meg, a jelszómező kiürül, alatta pedig az, hány próbálkozásod maradt. Az ötödik sikertelen próbálkozás után az űrlap 30 másodpercre zárolódik, és visszaszámlál. A szerver ennél szigorúbb is lehet: ugyanarról a gépről ugyanarra a címre sok hibás próbálkozás után akár 5 percig is elutasítja a belépést.

Ha a jelszavadat elfelejtetted, szólj a rendszergazdának; a rendszerben nincs önkiszolgáló jelszó-visszaállítás.

### Profil és kilépés

A jobb felső sarokban a neved kezdőbetűje látható. Rákattintva két lehetőség nyílik:

- `Profile`: a saját adataid (név, e-mail, szerepkör).
- `Log out`: kilépés. A rendszer érvényteleníti a belépésedet, és visszavisz a `Sign in` oldalra.

Munka végén, különösen közös gépen, mindig lépj ki.

## 3. A felület

Minden oldal ugyanúgy épül fel: felül a fejléc a főmenüvel, alatta az almenü, középen az oldal tartalma, alul a lábléc.

### Fejléc és menü

- **Logó:** bármelyik oldalról visszavisz a Dashboardra.
- **Főmenü:** `Warehouse`, `Tasks`, `Orders`, `Partners`, `Activity Log`. Egy főmenüre kattintva alatta megjelennek az almenüpontjai.
- **Termékkereső:** a fejléc keresőmezőjébe (`Search by name, SKU or barcode...`) beírva a termékek név, cikkszám (SKU) vagy vonalkód (EAN) alapján listázódnak; egy találatra kattintva a termék adatlapja nyílik meg.
- **Felhasználói menü:** a jobb felső kör a neved kezdőbetűjével (2. fejezet).

Telefonon és keskeny ablakban a menü a bal felső sarok ☰ ikonja mögé kerül; a főmenük ott lenyíló csoportként jelennek meg.

### Ki mit lát a menüben

A menü csak azokat a pontokat mutatja, amelyekhez a szerepkörödnek köze van.

| Főmenü | Almenü | Admin | Manager | Raktárvezető | Dolgozó |
| --- | --- | --- | --- | --- | --- |
| Warehouse | Product List, Categories | ✓ | ✓ | ✓ | ✓ |
| Warehouse | Stock Alerts | ✓ | ✓ | ✓ | – |
| Warehouse | Storage Bins, Inventories | ✓ | ✓ | ✓ | ✓ |
| Tasks | Tasks, Putaway, Picking, Transfer | ✓ | – | ✓ | ✓ |
| Tasks | Movement History | ✓ | ✓ | ✓ | ✓ |
| Orders | Manage Orders | ✓ | ✓ | ✓ | ✓ |
| Partners | Manage Partners | ✓ | ✓ | ✓ | – |
| Activity Log | Activity Log | ✓ | ✓ | ✓ | – |

Attól, hogy egy oldal látható, még nem minden gomb működik mindenkinek. Például a dolgozó látja a termékeket, de nem szerkesztheti őket. Ha olyan műveletet próbálsz, amihez nincs jogod, a rendszer hibaüzenettel elutasítja, és semmi nem változik.

### Listák

A legtöbb menüpont egy listát nyit. A listák közös elemei:

- **Keresés és szűrők** a lista fölött, például a rendelésekhez azonosító (`ORD-92`), vevő és állapot szerint.
- **Rendezés:** az oszlopfejlécre kattintva, ahol ez elérhető.
- **Létrehozás:** a jobb felső `Create …` gomb (például `Create Product`), ha a szerepköröd engedi.
- **Sorra kattintva** a részletes adatlap nyílik meg, onnan érhető el a szerkesztés és a törlés.

Kisebb képernyőn a táblázatok helyett kártyák jelennek meg ugyanazokkal az adatokkal.

### Űrlapok

A kötelező mezők kitöltése nélkül az űrlap nem menthető; a hibás mező alatt piros üzenet mondja meg, mi a gond. Törlés előtt a rendszer megerősítést kér. A mentés vagy a művelet hibája az oldal tetején piros sávban jelenik meg.

## 4. Dashboard

A Dashboard a belépés utáni kezdőoldal: egy pillantással megmutatja, mi történik a raktárakban. A dolgozó a saját raktárára szűkített, egyszerűbb nézetet kap, mindenki más a teljes áttekintést.

### Áttekintés (admin, manager, raktárvezető)

| Elem | Mit mutat |
| --- | --- |
| `Total orders`, `Pending`, `Picking`, `Completed` | Az összes rendelés, illetve a rögzített, a szedés alatt álló és a lezárt rendelések száma |
| `Stock movements`, `Today's movements` | Az összes és a mai készletmozgások száma |
| `Products`, `Active partners` | Termékek és aktív partnerek száma |
| `Recent orders`, `Recent stock movements` | Az 5 legutóbbi rendelés és mozgás |
| `Stock alerts (low stock)` | Az 5 legutóbbi, még nem megoldott készletriasztás |
| `Warehouse Capacity & Zones` | Raktáranként és zónánként a tárhelyek foglaltsága százalékban |
| `Top 5 selling products` | A legtöbb rendelt darabszámú termékek |
| `Top 5 partners (income)` | A lezárt rendelések értéke alapján a legnagyobb vevők |
| `Top 5 warehouses (inventory quantity)` | A legtöbb készletet tartó tárhelyek |
| `Recently updated storage bins` | A legutóbb módosított tárhelyek |
| `Recent activity` | A napló 5 legfrissebb bejegyzése |

A kapacitás a tárhelyek „foglalt” jelzéséből számol, nem a tényleges készletből (lásd 6. fejezet).

### Dolgozói nézet

| Elem | Mit mutat |
| --- | --- |
| `Picking tasks` | A raktáradban szedés alatt álló rendelések száma |
| `Putaway tasks` | A raktáradba érkezett betárolások száma |
| `Orders to pick` | Az 5 legutóbb szedésbe került rendelés, kattintásra megnyílik |
| `Low stock products` | Termékek, amelyekből a raktáradban a minimális készletszintnél nincs több |
| `Recent activity` | A saját 5 legutóbbi műveleted |

## 5. Termékek, kategóriák és riasztások

A termékek és kategóriák a raktár törzsadatai: ezeket mindenki látja, de létrehozni és módosítani csak az admin és a raktárvezető tudja, törölni csak az admin.

### Termékek

Menü: `Warehouse` → `Product List`.

A listát név, SKU, egységár, minimális készlet és állapot szerint lehet szűrni. Új termék a `Create Product` gombbal vehető fel:

| Mező | Kötelező | Szabály |
| --- | --- | --- |
| `Name` | igen | 3–254 karakter |
| `SKU` | igen | Belső cikkszám, 8–13 karakter, egyedi |
| `EAN` | igen | Vonalkód, pontosan 13 számjegy, egyedi |
| `Category` | igen | Meglévő kategória |
| `Unit price` | igen | Nettó egységár |
| `Unit` | igen | Mértékegység, legfeljebb 5 karakter (például `pcs`) |
| `Minimum stock` | igen | Az a készletszint, ami alatt a termék „alacsony készletű” |
| `Status` | igen | Aktív vagy inaktív |
| `Description` | nem | Legalább 10 karakter, ha kitöltöd |

Hogy egy termékből hol mennyi van, azt a `Storage Bins` és az `Inventories` oldal mutatja (6. fejezet). Egy rendelésben már szereplő terméket nem érdemes törölni; inaktívvá tétellel kivezethető a használatból.

### Kategóriák

Menü: `Warehouse` → `Categories`.

A kategóriák fát alkotnak: egy kategóriának lehet szülőkategóriája (`Parent Category`). A lista a `View mode` választóval fa (`Tree`) vagy táblázat (`Table`) nézetben jeleníthető meg. Új kategóriánál a név 3–254 karakter, a leírás nem kötelező.

### Készletriasztások

Menü: `Warehouse` → `Stock Alerts`. Az admin, a manager és a raktárvezető látja; létrehozni és módosítani az admin és a raktárvezető tud.

Egy riasztás egy termékhez és egy raktárhoz tartozik, és szövegesen jelzi, hogy ott a készlet figyelmet igényel. Mezői: `Alert name`, `Product`, `Warehouse Name`, `Message` (legalább 10 karakter) és `Status`. Ha a problémát megoldottátok (például megérkezett az utánpótlás), állítsd a státuszt megoldottra; a Dashboard csak a megoldatlanokat mutatja.

## 6. Tárhelyek és készlet

A raktár tárhelyekre (polchelyekre) oszlik, a készlet pedig tárhelyenként van nyilvántartva: minden készletsor megmondja, melyik termékből hány darab van egy adott raktár egy adott tárhelyén.

### Tárhelykódok

Minden tárhelynek kódja van `ZÓNA-POLC-HELY` formában:

| Kódrész | Jelentés | Példa (`B-2-3`) |
| --- | --- | --- |
| Zóna | A raktár egy területe, betűvel jelölve | B zóna |
| Polc | A polcsor szintje, alulról felfelé számozva (1 = legalsó) | 2. szint |
| Hely | A hely sorszáma a polcon, balról jobbra | 3. hely |

A mintarendszerben a Central Warehouse-ban A, B és C zóna van (24 tárhely), a North Depotban D és E (10 tárhely).

### Tárhelyek kezelése

Menü: `Warehouse` → `Storage Bins`. Mindenki látja; létrehozni, módosítani és törölni az admin és a raktárvezető tud.

- A lista raktáronként és zónánként mutatja a tárhelyeket, fölötte a `Capacity` sáv zónánként a foglaltság arányát.
- Egy tárhelyre kattintva megnyílik az adatlapja, alatta a `Products on this location` táblázattal: melyik termékből mennyi van ott (`QUANTITY`), abból mennyi van rendelésekhez lefoglalva (`RESERVED`), és mennyi szabad (`AVAILABLE`).
- Új tárhelynél (`New location`) meg kell adni a raktárat (`Warehouse`), a zónát (`Zone`) és a kódot (`Code`). A kódnak az egész rendszerben egyedinek kell lennie.

A `Reserved` / `Free` jelzés kézzel állítható, és nem a készletből számolódik: egy tárhely lehet „Reserved” jelöléssel üres, vagy „Free” jelöléssel tele. Betárolás vagy kiürítés után ezért érdemes átállítani.

### Készlet

Menü: `Warehouse` → `Inventories`. Mindenki látja; kézzel módosítani az admin, a manager és a raktárvezető tud.

| Oszlop | Jelentés |
| --- | --- |
| `PRODUCT` | A termék |
| `WAREHOUSE`, `LOCATION` | Hol van |
| `QUANTITY` | Fizikailag a polcon lévő darabszám |
| `RESERVED QUANTITY` | Ebből nyitott rendelésekhez lefoglalt darabszám |

**Szabad készlet = mennyiség − foglalt mennyiség.** Új rendelés csak szabad készletet foglalhat le. A foglalás darabszámot köt le, nem konkrét polcot: szedéskor a dolgozó bármelyik polcról veheti az árut, amíg a darabszám stimmel.

A készletet a napi munkában nem kézzel, hanem a feladatok változtatják: a betárolás növeli, a szedés lezárása csökkenti, az átrakás áthelyezi (8. fejezet). Kézi módosításra leltáreltérés javításakor van szükség. Ilyenkor a raktárnak egyeznie kell a tárhely raktárával, a mennyiség legalább 1, a foglalt mennyiség pedig nem lehet nagyobb a mennyiségnél.

## 7. Partnerek és rendelések

Egy vevői rendelés útja: a manager rögzíti, a raktárvezető kiosztja egy dolgozónak, a dolgozó kiszedi és lezárja. Ez a fejezet az első kettőt írja le, a szedést a 8. fejezet.

### Partnerek

Menü: `Partners` → `Manage Partners`. Az admin, a manager és a raktárvezető látja; létrehozni és módosítani az admin és a manager tud.

A partner lehet vevő (`Customer`) vagy beszállító (`Supplier`). A lista szűrhető típusra, országra és állapotra (`Active` / `Inactive`), és kereshető. Egy partner adatai: név, kapcsolattartó, e-mail (egyedi), telefon, adószám (egyedi), cím és megjegyzés. Rendelést csak aktív vevőnek lehet felvenni; a beszállítók a betárolásnál szerepelnek.

### Rendelés rögzítése

Menü: `Orders` → `Manage Orders`. Mindenki látja a rendeléseket; újat az admin és a manager vehet fel.

1. Új rendelésnél válaszd ki a vevőt (`Partner`) és a várható teljesítés napját (`Expected date`; legkorábban ma).
2. Add meg a szállítási módot (`Delivery method`): házhoz szállítás (`Home delivery`) vagy csomagautomata, illetve átvevőpont (`GLS Box`, `Foxpost Box`, `Packeta Z-Box`, `Packeta Pickup Point`). Automatánál a `Pickup point code` kell, házhoz szállításnál a teljes cím. A név, telefon és e-mail mindig kötelező.
3. Vedd fel a tételeket: válassz terméket (`Product`), adj meg darabszámot (`Qty`), és kattints az `Add` gombra.
4. Mentsd a rendelést.

Mentéskor a rendszer minden tételhez lefoglalja a szükséges darabszámot egy olyan készletsoron, ahol egyben megvan a teljes szabad mennyiség. Ha egy termékből nincs elég szabad készlet, a mentés hibával leáll („No stock available…” vagy „Insufficient stock… (available: N)”), és a rendelés nem jön létre. Az egységár a mentés pillanatában érvényes termékár.

A rendelés azonosítója a listában `ORD-` előtaggal jelenik meg, így is kereshető (például `ORD-92`).

### A rendelés állapotai

| Állapot | Jelentés | Honnan lép tovább |
| --- | --- | --- |
| `Pending` | Rögzítve, még nincs kiosztva | Kiosztással `Confirmed` lesz, vagy sztornózható |
| `Confirmed` | Kiosztva egy dolgozónak, szedésre vár | A dolgozó elindítja a szedést (`Picking`), vagy sztornózható |
| `Picking` | A dolgozó éppen szedi | Lezárással `Done`, hiányjelentéssel vissza `Confirmed` |
| `Done` | Kiszedve, a készlet levonva | Végállapot |
| `Cancelled` | Sztornózva, a foglalás felszabadult | Végállapot |

A rendelés adatai (vevő, tételek) csak `Pending` állapotban módosíthatók. Törölni csak az admin tud, és csak `Pending` rendelést.

### Kiosztás dolgozónak (raktárvezető)

Menü: `Tasks` → `Tasks`. A raktárvezető itt látja az `Assign orders` listát a kiosztatlan rendelésekkel.

1. A rendelés mellett a `Select worker...` listából válassz dolgozót. Csak annak a raktárnak a dolgozói jelennek meg, ahol a rendelés tételei vannak.
2. Kattints az `Assign` gombra. A rendelés `Confirmed` állapotba kerül, és megjelenik a dolgozó Picking listáján.

Ha egy rendelés tételei több raktárban vannak, nem jelenik meg választható dolgozó. Ilyenkor előbb az átrakással egy raktárba kell hozni a tételeket (8.4).

Az `Orders in progress` lista a kiosztott és szedés alatt álló rendeléseket mutatja. Innen egy rendelés sztornózható (`Cancel`), egy szedés alatt álló pedig visszaküldhető (`Send back`). A `Reported shortages` lista a dolgozók által hiány miatt visszaküldött rendeléseket gyűjti (8.2).

## 8. Raktári feladatok

A `Tasks` menü a raktár napi munkáját fogja össze: a szedést (kiadás), a betárolást (beérkezés) és a raktárak közötti átrakást.

### 8.1 Szedés (dolgozó)

Menü: `Tasks` → `Picking`. A szedéshez a fiókodnak raktárhoz kell tartoznia. A raktárvezető nem szed; ő kiosztja a rendeléseket.

A lista a neked kiosztott rendeléseket mutatja:

| Címke | Jelentés |
| --- | --- |
| `Ready to pick` | Kiosztva, elkezdheted |
| `In progress` | A szedést már elindítottad |
| `Waiting for stock` csoport | A raktáradban nincs elég készlet hozzá, előbb árunak kell érkeznie |

```mermaid
flowchart LR
  A[Rendelés megnyitása] --> B[Start picking]
  B --> C[Tárhelyek kiválasztása<br/>tételenként]
  C --> D{Minden tétel<br/>megvan?}
  D -->|igen| E[Done]
  D -->|nem| F[Report shortage<br/>& send back]
```

1. Kattints a rendelésre, majd a `Start picking` gombra. Ha a gomb hibát ad arról, hogy nincs szállítási adat, szólj a managernek: szállítási adat nélkül a rendelés nem szedhető.
2. Az `Items to collect` listában minden tétel mellett gombként látszanak a tárhelyek, ahol a termékből van, zárójelben az onnan elvehető darabszámmal, például `A-1-1 (4 pcs)`.
3. Kattints egy tárhelyre. A rendszer annyit „vesz el” onnan, amennyi a tételből még hiányzik, de legfeljebb amennyi ott van. A gomb zöldre vált, és mutatja az elvett mennyiséget (`A-1-1 −4`). Ha egy tárhely nem elég, kattints a következőre is.
4. Ha tévedtél, kattints újra a zöld tárhelyre: a választás visszavonódik.
5. Egy tétel akkor van kész, ha mellette zöld pipa jelenik meg, alatta pedig az, honnan mennyit vettél (`4 from A-1-1 + 1 from A-2-1`).
6. Ha minden tétel kész, a `Done` gomb aktív lesz. Kattints rá: a rendelés lezárul, a raktár készlete csökken, és visszakerülsz a listára.

A kattintások a te munkádat segítik: a rendszer a lezáráskor a rendelt mennyiséget vonja le a készletből. Ha a lezárás hibát ad (például mert közben elfogyott a készlet), a rendelés nyitva marad, és semmi nem változik.

### 8.2 Hiányjelentés (dolgozó)

Ha egy tételből a raktáradban nincs elég, a sor sárgára vált, alatta pedig ez áll: hány darab hiányzik, és ha más raktárban van belőle, ott mennyi (`Elsewhere: North Depot 12 pcs`). Ilyenkor a rendelés nem zárható le.

1. Kattints a `Report shortage & send back` gombra.
2. A rendelés visszakerül `Confirmed` állapotba, a megjegyzésébe pedig bekerül, miből mennyi hiányzik, például `Shortage reported: Laptop stand (3/5)`.
3. A raktárvezető a `Reported shortages` listában látja, és dönt: átrakatja a hiányzó árut, megvárja a beérkezést vagy sztornózza a rendelést. Ha megoldotta, törli a jelzést, és a rendelés újra szedhető.

### 8.3 Betárolás (raktárvezető)

Menü: `Tasks` → `Putaway`. A beszállítótól érkezett áru tárhelyekre helyezése.

1. Válaszd ki a raktárat (`Select warehouse`) és a beszállítót (`Select supplier`).
2. Keresd meg a terméket név, SKU vagy vonalkód alapján (`Search product`).
3. A `Storage bins` rácsban kattints a tárhelyre, ahova teszed. A rács zónánként, a legfelső polccal kezdve mutatja a tárhelyeket, ahogy a raktárban állsz előttük.
4. Add meg a darabszámot (`Quantity`), és vedd fel a tételt az `Items to put away` listára. Ismételd minden termékre.
5. Kattints a `Put away …` gombra.

A rendszer tárhelyenként növeli a készletet (vagy új készletsort nyit), és rögzít egy beérkezés típusú készletmozgást `INB-` kezdetű hivatkozási számmal. A `Put away in this session` lista mutatja, mit tároltál be. A menü a dolgozónak is mutatja az oldalt, de dolgozói fiókkal a mentés jelenleg jogosultsági hibát ad.

### 8.4 Átrakás raktárak között (raktárvezető)

Menü: `Tasks` → `Transfer`.

**Kézi átrakás** (`Warehouse transfer`):

1. Válaszd ki a forrásraktárat (`From warehouse`) és a célraktárat (`To warehouse`).
2. Keress terméket, adj meg darabszámot, és vedd fel az `Items to transfer` listára. Csak szabad (le nem foglalt) készlet vihető át; ha több a kért mennyiség, a rendszer jelzi. Ugyanaz a termék többször felvéve összeadódik.
3. Ha kell, írj megjegyzést (`Notes`), majd kattints a `Create transfer` gombra.

A célraktárban az áru arra a tárhelyre kerül, ahol a termékből már van; ha sehol nincs, az első üres tárhelyre. A forrásraktár cseréjekor a lista kiürül. Sikeres átrakás után megjelenik a hivatkozási szám (`Transfer completed: …`), a tétel pedig a `Recent transfers` listában.

**Rendelés összevonása** (`Orders stored in several warehouses`): ez a lista azokat a rendeléseket mutatja, amelyek tételei több raktárban vannak lefoglalva. A `Move stock` gomb a tételeket abba a raktárba hozza át, ahol a rendelés tételeinek többsége van, és a foglalást is átviszi. Ezután a rendelés kiosztható egy dolgozónak.

## 9. Készletmozgások

Menü: `Tasks` → `Movement History`. Mindenki látja. Minden árumozgás egy bejegyzés ebben a listában. Ezeket nem kézzel kell felvenni: a feladatok hozzák létre őket.

| Típus | Mi hozza létre | Hivatkozási szám |
| --- | --- | --- |
| `Inbound` | Betárolás (8.3) | `INB-…` |
| `Outbound` | Szedés lezárása (8.1) | `OUT-…` |
| `Transfer` | Átrakás vagy rendelés összevonása (8.4) | `TRF-…` |
| `Return` | Visszáru | `RET-…` |

A lista kereshető (`Search movements...`), és szűrhető típusra, partnerre és raktárra. Egy mozgásra kattintva megjelenik a részletes adatlap: a forrás- és célraktár, a partner, ki rögzítette és mikor, a tételek darabszámmal és egységárral, valamint az összérték.

Kiszedett rendelésnél az `Outbound` mozgás megjegyzése megmondja, melyik rendeléshez tartozik (`Outbound movement for Order #12`). Ha egy rendelés sorsára vagy egy készlethiány okára vagy kíváncsi, ez az első hely, ahol érdemes keresni.

## 10. Tevékenységnapló

Menü: `Activity Log`. Az admin, a manager és a raktárvezető látja. A rendszer minden fontos műveletet naplóz: ki, mikor, mit csinált, és mi változott.

| Oszlop | Jelentés |
| --- | --- |
| `Date` | A művelet időpontja |
| `User` | Aki végezte; automatikus bejegyzésnél `System` |
| `Action` | A művelet típusa (lent) |
| `Model` | Amin történt: rendelés, tárhely, raktár, készlet stb. |
| `Description` | Rövid leírás, például `Updated order #12 (Status: done)` |
| `Old values`, `New values` | A módosítás előtti és utáni adatok |

| Művelet | Mikor keletkezik |
| --- | --- |
| `created`, `updated`, `deleted` | Létrehozás, módosítás, törlés |
| `login`, `logout` | Be- és kilépés |
| `login_failed` | Hibás e-mail vagy jelszó |
| `login_blocked` | Túl sok sikertelen próbálkozás miatti tiltás |

A napló szűrhető felhasználóra, műveletre és modellre, és kereshető a leírásban vagy a felhasználó nevében (`Description or user...`).

A raktárvezető csak a saját raktárához kötött bejegyzéseket látja: a tárhely-, raktár- és készletműveleteket. A rendelésekhez, felhasználókhoz és belépésekhez tartozó bejegyzések nem kötődnek raktárhoz, ezért ezeket csak az admin és a manager látja.

## 11. Hibaüzenetek és gyakori kérdések

A hibaüzenet mindig azt jelenti, hogy a művelet nem történt meg, és az adatok változatlanok. Az alábbi táblázat a leggyakoribbakat magyarázza.

### Hibaüzenetek

| Üzenet | Mit jelent | Mit tegyél |
| --- | --- | --- |
| `Unauthenticated.` | Lejárt vagy megszűnt a belépésed | Lépj be újra |
| `Forbidden` | A szerepköröd nem végezheti ezt a műveletet | Kérd meg azt, akinek van rá joga (3. fejezet) |
| `The requested resource was not found.` | A keresett elem nem létezik, vagy törölték | Frissítsd a listát |
| `This item cannot be deleted because other data are linked to it.` | Más adat hivatkozik rá (például rendelés a termékre) | Törlés helyett tedd inaktívvá |
| `No stock available for …` | A termékből sehol nincs szabad készlet | Várd meg a beérkezést, vagy csökkentsd a mennyiséget |
| `Insufficient stock for … (available: N)` | Van szabad készlet, de egy helyen sincs meg a teljes mennyiség | Csökkentsd a mennyiséget, vagy rakasd egy helyre az árut (8.4) |
| `Cannot start picking: order has no shipping details yet.` | A rendelésnek nincs szállítási adata | A manager vegye fel a szállítási adatokat |
| `This order is not assigned to you.` | Más dolgozó rendelését próbálod szedni | Csak a neked kiosztott rendelésekkel dolgozz |
| `Not enough inventory quantity.` | Lezáráskor nincs elég áru a raktárban | Jelentsd a hiányt (8.2) |
| `Order status cannot be changed anymore.` | A rendelés már lezárt vagy sztornózott | Nincs teendő; új rendelés kell |
| `Invalid order status transition.` | Ebből az állapotból nem lehet oda lépni | Nézd meg az állapotok táblázatát (7. fejezet) |
| `Order details can only be modified while the order is pending.` | A kiosztott rendelés adatai már nem módosíthatók | Szükség esetén sztornó és új rendelés |
| `Only pending orders can be deleted.` | Csak kiosztás előtti rendelés törölhető | Sztornózd |
| `Please select a worker first.` | Kiosztáskor nincs kiválasztva dolgozó | Válassz a listából |
| `Not enough free stock at the source warehouse for …` | Átrakásnál több a kért mennyiség a szabad készletnél | Csökkentsd a mennyiséget |
| `No bin available in the target warehouse.` | A célraktárban nincs tárhely | A raktárvezető vegyen fel tárhelyet |
| `Too many failed attempts. Try again in N seconds.` | Túl sok hibás belépés | Várj, majd próbáld újra (2. fejezet) |

### Gyakori kérdések

**Miért nem látok egy menüpontot?** A menü a szerepköröd szerint szűr (3. fejezet). Ha szerinted szükséged van rá, szólj a rendszergazdának.

**A Picking listám üres, pedig van rendelés.** A dolgozó csak a neki kiosztott rendeléseket látja. A kiosztás a raktárvezető feladata (7. fejezet).

**Miért nem aktív a `Done` gomb?** Csak akkor lesz aktív, ha minden tétel mellett zöld pipa van. Ha valamelyik sor sárga, abból nincs elég: jelentsd a hiányt (8.2).

**Egy tárhely „Reserved”, de üres.** A jelzés kézi, nem a készletből számolódik (6. fejezet). A raktárvezető átállíthatja.

**Van készlet, mégsem tudok rendelést felvenni.** Valószínűleg le van foglalva más rendelésekhez. A szabad készlet a mennyiség és a foglalt mennyiség különbsége (6. fejezet).

**Hogyan tudom meg, ki módosított valamit?** A tevékenységnaplóban (10. fejezet), a modellre és a felhasználóra szűrve.

**Elfelejtettem a jelszavam.** Önkiszolgáló visszaállítás nincs; a rendszergazda tud újat adni.
