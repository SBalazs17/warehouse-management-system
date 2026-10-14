<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'Az :attribute mezőt el kell fogadni.',
    'accepted_if' => 'Az :attribute mezőt el kell fogadni, ha :other értéke :value.',
    'active_url' => 'Az :attribute mezőnek érvényes URL-nek kell lennie.',
    'after' => 'Az :attribute mezőnek a :date után egy dátumnak kell lennie.',
    'after_or_equal' => 'Az :attribute mezőnek a :date dátumot követő vagy azzal egyező dátumnak kell lennie.',
    'alpha' => 'Az :attribute mező csak betűket tartalmazhat.',
    'alpha_dash' => 'Az :attribute mező csak betűket, számokat, kötőjeleket és aláhúzásjeleket tartalmazhat.',
    'alpha_num' => 'Az :attribute mező csak betűket és számokat tartalmazhat.',
    'array' => 'Az :attribute mezőnek tömbnek kell lennie.',
    'ascii' => 'Az :attribute mező csak egybájtos alfanumerikus karaktereket és szimbólumokat tartalmazhat.',
    'before' => 'Az :attribute mezőnek dátumnak kell lennie a :date előtt.',
    'before_or_equal' => 'Az :attribute mezőnek a :date mezővel megegyező vagy annál korábbi dátumnak kell lennie.',
    'between' => [
        'array' => 'Az :attribute mezőnek :min és :max közötti elemekkel kell rendelkeznie.',
        'file' => 'Az :attribute mezőnek :min és :max kilobájt között kell lennie.',
        'numeric' => 'Az :attribute mezőnek :min és :max között kell lennie.',
        'string' => 'Az :attribute mezőnek :min és :max karakter között kell lennie.',
    ],
    'boolean' => 'Az :attribute mezőnek igaznak vagy hamisnak kell lennie.',
    'can' => 'Az :attribute mező nem engedélyezett értéket tartalmaz.',
    'confirmed' => 'Az :attribute mező megerősítése nem egyezik.',
    'contains' => 'Az :attribute mezőben hiányzik egy kötelező érték.',
    'current_password' => 'A jelszó helytelen.',
    'date' => 'Az :attribute mezőnek érvényes dátumnak kell lennie.',
    'date_equals' => 'Az :attribute mezőnek a :date mezővel megegyező dátumnak kell lennie.',
    'date_format' => 'Az :attribute mezőnek meg kell felelnie a :format formátumnak.',
    'decimal' => 'Az :attribute mezőnek :decimal tizedesjegyűnek kell lennie.',
    'declined' => 'The :attribute field must be declined.',
    'declined_if' => 'Az :attribute mezőt el kell utasítani, ha :other értéke :value.',
    'different' => 'Az :attribute mezőnek és az :other mezőnek különböznie kell egymástól.',
    'digits' => 'Az :attribute mezőnek :digits számjegyűnek kell lennie.',
    'digits_between' => 'Az :attribute mezőnek :min és :max számjegy között kell lennie.',
    'dimensions' => 'Az :attribute mező kép méretei érvénytelenek.',
    'distinct' => 'Az :attribute mezőben duplikált érték található.',
    'doesnt_end_with' => 'Az :attribute mező nem végződhet a következő értékek egyikével: :values.',
    'doesnt_start_with' => 'Az :attribute mező nem kezdődhet a következő értékek egyikével: :values.',
    'email' => 'A(z) :attribute mezőnek érvényes e-mail címnek kell lennie.',
    'ends_with' => 'A(z) :attribute mezőnek a következőkkel kell végződnie: :values.',
    'enum' => 'A kiválasztott :attribute érvénytelen.',
    'exists' => 'A kiválasztott :attribute érvénytelen.',
    'extensions' => 'A(z) :attribute mezőnek a következő kiterjesztések egyikével kell rendelkeznie: :values.',
    'file' => 'A(z) :attribute mezőnek fájlnak kell lennie.',
    'filled' => 'A(z) :attribute mező kitöltése kötelező.',

    'gt' => [
        'array' => 'A(z) :attribute mezőnek több mint :value elemet kell tartalmaznia.',
        'file' => 'A(z) :attribute mérete nagyobb kell legyen, mint :value kilobájt.',
        'numeric' => 'A(z) :attribute nagyobb kell legyen, mint :value.',
        'string' => 'A(z) :attribute hosszabb kell legyen, mint :value karakter.',
    ],
    'gte' => [
        'array' => 'A(z) :attribute mezőnek legalább :value elemet kell tartalmaznia.',
        'file' => 'A(z) :attribute mérete legalább :value kilobájt kell legyen.',
        'numeric' => 'A(z) :attribute legalább :value kell legyen.',
        'string' => 'A(z) :attribute legalább :value karakter kell legyen.',
    ],
    'hex_color' => 'A(z) :attribute mezőnek érvényes hexadecimális színkódnak kell lennie.',
    'image' => 'A(z) :attribute mezőnek képnek kell lennie.',
    'in' => 'A kiválasztott :attribute érvénytelen.',
    'in_array' => 'A(z) :attribute mezőnek szerepelnie kell a(z) :other mezőben.',
    'integer' => 'A(z) :attribute mezőnek egész számnak kell lennie.',
    'ip' => 'A(z) :attribute mezőnek érvényes IP-címnek kell lennie.',
    'ipv4' => 'A(z) :attribute mezőnek érvényes IPv4-címnek kell lennie.',
    'ipv6' => 'A(z) :attribute mezőnek érvényes IPv6-címnek kell lennie.',
    'json' => 'A(z) :attribute mezőnek érvényes JSON szövegnek kell lennie.',
    'list' => 'A(z) :attribute mezőnek listának kell lennie.',
    'lowercase' => 'A(z) :attribute mezőnek kisbetűsnek kell lennie.',

    'lt' => [
        'array' => 'A(z) :attribute mezőnek kevesebb mint :value elemet kell tartalmaznia.',
        'file' => 'A(z) :attribute mérete kisebb kell legyen, mint :value kilobájt.',
        'numeric' => 'A(z) :attribute kisebb kell legyen, mint :value.',
        'string' => 'A(z) :attribute rövidebb kell legyen, mint :value karakter.',
    ],
    'lte' => [
        'array' => 'A(z) :attribute mező nem tartalmazhat több mint :value elemet.',
        'file' => 'A(z) :attribute mérete legfeljebb :value kilobájt lehet.',
        'numeric' => 'A(z) :attribute legfeljebb :value lehet.',
        'string' => 'A(z) :attribute legfeljebb :value karakter lehet.',
    ],
    'mac_address' => 'A(z) :attribute mezőnek érvényes MAC-címnek kell lennie.',

    'max' => [
        'array' => 'A(z) :attribute mező nem tartalmazhat több mint :max elemet.',
        'file' => 'A(z) :attribute mérete nem lehet nagyobb, mint :max kilobájt.',
        'numeric' => 'A(z) :attribute nem lehet nagyobb, mint :max.',
        'string' => 'A(z) :attribute nem lehet hosszabb, mint :max karakter.',
    ],
    'max_digits' => 'A(z) :attribute mező nem tartalmazhat több mint :max számjegyet.',
    'mimes' => 'A(z) :attribute mezőnek a következő típusú fájl kell legyen: :values.',
    'mimetypes' => 'A(z) :attribute mezőnek a következő típusú fájl kell legyen: :values.',

    'min' => [
        'array' => 'A(z) :attribute mezőnek legalább :min elemet kell tartalmaznia.',
        'file' => 'A(z) :attribute mérete legalább :min kilobájt kell legyen.',
        'numeric' => 'A(z) :attribute legalább :min kell legyen.',
        'string' => 'A(z) :attribute legalább :min karakter kell legyen.',
    ],
    'min_digits' => 'A(z) :attribute mezőnek legalább :min számjegyet kell tartalmaznia.',

    'missing' => 'A(z) :attribute mezőnek hiányoznia kell.',
    'missing_if' => 'A(z) :attribute mezőnek hiányoznia kell, ha a(z) :other értéke :value.',
    'missing_unless' => 'A(z) :attribute mezőnek hiányoznia kell, kivéve, ha a(z) :other értéke :value.',
    'missing_with' => 'A(z) :attribute mezőnek hiányoznia kell, ha a(z) :values jelen van.',
    'missing_with_all' => 'A(z) :attribute mezőnek hiányoznia kell, ha a(z) :values jelen vannak.',

    'multiple_of' => 'A(z) :attribute mezőnek a(z) :value többszörösének kell lennie.',
    'not_in' => 'A kiválasztott :attribute érvénytelen.',
    'not_regex' => 'A(z) :attribute mező formátuma érvénytelen.',
    'numeric' => 'A(z) :attribute mezőnek számnak kell lennie.',

    'password' => [
        'letters' => 'A(z) :attribute mezőnek tartalmaznia kell legalább egy betűt.',
        'mixed' => 'A(z) :attribute mezőnek tartalmaznia kell legalább egy nagybetűt és egy kisbetűt.',
        'numbers' => 'A(z) :attribute mezőnek tartalmaznia kell legalább egy számot.',
        'symbols' => 'A(z) :attribute mezőnek tartalmaznia kell legalább egy szimbólumot.',
        'uncompromised' => 'A megadott :attribute adatvédelmi incidensben szerepelt. Kérlek, válassz másik :attribute mezőt.',
    ],

    'present' => 'A(z) :attribute mezőnek jelen kell lennie.',
    'present_if' => 'A(z) :attribute mezőnek jelen kell lennie, ha :other értéke :value.',
    'present_unless' => 'A(z) :attribute mezőnek jelen kell lennie, kivéve, ha :other értéke :value.',
    'present_with' => 'A(z) :attribute mezőnek jelen kell lennie, ha a(z) :values jelen van.',
    'present_with_all' => 'A(z) :attribute mezőnek jelen kell lennie, ha a(z) :values jelen vannak.',

    'prohibited' => 'A(z) :attribute mező használata tiltott.',
    'prohibited_if' => 'A(z) :attribute mező használata tiltott, ha a(z) :other értéke :value.',
    'prohibited_unless' => 'A(z) :attribute mező használata tiltott, kivéve, ha a(z) :other értéke szerepel a következőkben: :values.',
    'prohibits' => 'A(z) :attribute mező megakadályozza a(z) :other mező jelenlétét.',

    'regex' => 'A(z) :attribute mező formátuma érvénytelen.',
    'required' => 'A(z) :attribute mező kitöltése kötelező.',
    'required_array_keys' => 'A(z) :attribute mezőnek tartalmaznia kell a következő kulcsokat: :values.',
    'required_if' => 'A(z) :attribute mező kitöltése kötelező, ha :other értéke :value.',
    'required_if_accepted' => 'A(z) :attribute mező kitöltése kötelező, ha a(z) :other el van fogadva.',
    'required_if_declined' => 'A(z) :attribute mező kitöltése kötelező, ha a(z) :other el van utasítva.',
    'required_unless' => 'A(z) :attribute mező kitöltése kötelező, kivéve, ha :other szerepel a következőkben: :values.',
    'required_with' => 'A(z) :attribute mező kitöltése kötelező, ha a(z) :values jelen van.',
    'required_with_all' => 'A(z) :attribute mező kitöltése kötelező, ha a(z) :values jelen vannak.',
    'required_without' => 'A(z) :attribute mező kitöltése kötelező, ha a(z) :values nincs jelen.',
    'required_without_all' => 'A(z) :attribute mező kitöltése kötelező, ha egyik :values sincs jelen.',

    'same' => 'A(z) :attribute és :other mezőknek egyezniük kell.',

    'size' => [
        'array' => 'A(z) :attribute mezőnek :size elemet kell tartalmaznia.',
        'file' => 'A(z) :attribute mérete :size kilobájt kell legyen.',
        'numeric' => 'A(z) :attribute értéke :size kell legyen.',
        'string' => 'A(z) :attribute :size karakter kell legyen.',
    ],

    'starts_with' => 'A(z) :attribute mezőnek a következőkkel kell kezdődnie: :values.',
    'string' => 'A(z) :attribute mezőnek szövegnek kell lennie.',
    'timezone' => 'A(z) :attribute mezőnek érvényes időzónának kell lennie.',
    'unique' => 'A(z) :attribute már foglalt.',
    'uploaded' => 'A(z) :attribute feltöltése nem sikerült.',
    'uppercase' => 'A(z) :attribute mezőnek nagybetűsnek kell lennie.',
    'url' => 'A(z) :attribute mezőnek érvényes URL-nek kell lennie.',
    'ulid' => 'A(z) :attribute mezőnek érvényes ULID-nek kell lennie.',
    'uuid' => 'A(z) :attribute mezőnek érvényes UUID-nek kell lennie.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'egyedi-üzenet',
        ],
    ],


    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
        'name' => 'név',
        'description' => 'leírás',
        'parent_category_id' => 'szülőkategória-azonosító',
        'created_by' => 'felhasználói azonosító',
        'product_id' => 'termékazonosító',
        'warehouse_id' => 'raktárazonosító',
        'location_id' => 'helyszínazonosító',
        'quantity' => 'mennyiség',
        'reserved_quantity' => 'lefoglalt mennyiség',
        'zone' => 'zóna',
        'code' => 'kód',
        'is_occupied' => 'foglalt',
        'contact_person' => 'kapcsolattartó',
        'type' => 'típus',
        'email' => 'E-mail cím',
        'phone' => 'Telefonszám',
        'country' => 'ország',
        'postcode' => 'irányítószám',
        'city' => 'város',
        'street' => 'utca',
        'house_number' => 'házszám',
        'tax_number' => 'adóazonosító szám',
        'is_active' => 'aktív',
        'notes' => 'jegyzetek',
        'sku' => 'cikkszám',
        'ean' => 'ean',
        'category_id' => 'kategóriaazonosító',
        'unit_price' => 'egységár',
        'unit' => 'mértékegység',
        'min_stock' => 'minimális készlet',
        'message' => 'üzenet',
        'is_resolved' => 'megoldódott',
        'partner_id' => 'partnerazonosító',
        'user_id' => 'felhasználói azonosító',
        'source_warehouse_id' => 'forrásraktár-azonosító',
        'target_warehouse_id' => 'célraktár-azonosító',
        'reference_number' => 'hivatkozási szám',
        'movement_date' => 'mozgás dátuma',
        'password' => 'jelszó',
        'role' => 'szerep kör',
        'address' => 'cím',
        'status' => 'állapot',
        'expected_date' => 'várható dátum',
        'order_id' => 'rendelésazonosító',
        'inventory_id' => 'leltári azonosító',
        'rating' => 'értékelés',
        'comment' => 'megjegyzés',
        'order_item_id' => 'rendelési tétel azonosítója',
        'subject' => 'téma',
        'admin_note' => 'adminisztrátori megjegyzés',
        'resolution' => 'felbontás',
        'stock_movement_id' => 'készletmozgás-azonosító',
    ],

];

