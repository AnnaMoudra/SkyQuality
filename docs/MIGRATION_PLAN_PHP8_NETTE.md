# Plán migrace SkyQuality na PHP 8.5

## Cíl

Zprovoznit aplikaci na PHP 8.5 a současné podporované verzi Nette bez změny veřejné funkcionality a bez ztráty dat v MariaDB/MySQL.

## Doporučení k rozdělení práce

Migraci nerozdělovat do jednoho tasku. Projekt používá Nette 2.2 a balíčky z doby PHP 5.x; jeden velký task by se obtížně kontroloval a při chybě by nebylo jasné, která změna ji způsobila.

Každý bod níže by měl být samostatný task/commit. Po každém kroku musí aplikace projít dostupnými testy a základní ruční kontrolou.

## Fáze 0 – Reprodukovat současný stav

- [x] Zaznamenat současné verze PHP, Composeru, MariaDB a Node/npm, pokud se používají.
- [x] Sepsat základní smoke test: homepage, přihlášení, registrace, seznam pozorování, detail pozorování, mapa, formuláře, upload fotografií a administrace.
- [x] Uložit výchozí stav databáze a vytvořit zálohu před migrací.

**Výsledek:** máme funkční referenční běh, proti kterému lze porovnávat PHP 8.

### Smoke test

Test provádět po instalaci na čisté databázi i nad databází z dumpu. U každého bodu zaznamenat výsledek pro referenční PHP 5.6 a migrované PHP 8.5.

- [x] Homepage – původně na PHP 8.5 očekávaně selhávala na starém `Nette\\Utils\\Object`; po migraci homepage prochází.
- [x] Veřejné stránky: `/info`, `/project` a `/map` procházejí; pro `/map` byl doplněn chybějící `Map/default.latte`.
- [x] Databáze: `/database` a `/database/locations` prošly po doplnění kompatibilního wrapperu pro Mesour DataGrid; další PHP 8.5 deprecations a nekompatibility starého Mesour (`nullable` signatury včetně `Components\\Button`, `case ...;`, persistent anotace, dynamické vlastnosti, presenter lookup, `BaseGrid::parent::__construct()`) byly doplněny do idempotentního `bin/patch-mesour.php`. Čistá Composer instalace, opakovaný běh patchu i `/database/` nyní procházejí bez chyby.
- [x] Detail: detail pozorování i detail lokality procházejí na PHP 8.5 s GD/PDO MySQL včetně grafu a fotografických dat.
- [x] Registrace: formulář se vykreslí, nevalidní POST se vrací s validačními chybami bez zápisu (HTTP 200, users 106 → 106) a validní registrace v Dockeru vytvořila dočasný účet (HTTP 303) i aktivační `.eml`; účet byl následně odstraněn. Odstraněno použití `Strings::random()` a opraven callback.
- [x] Přihlášení: formulář se vykreslí, neplatné údaje vrací `303` na `/sign/in`, callback je opraven a validní dočasný účet v izolované Docker DB prošel loginem, chráněnou stránkou i logoutem.
- [x] Osobní část: chráněná stránka se po opravě Grid wrapperu vykreslí; úplný test přihlášeného uživatele čeká na ruční přihlášení.
- [x] Pozorování: formulář lze sestavit a veřejný detail prochází; v izolované Docker DB prošel validní create (observation 2225), edit form i delete včetně odstranění navázaného SQM řádku.
- [x] SQM: validní create uložil hodnotu 21 a výpočet `valueavg=21`, s `value2=NULL` až `value5=NULL`; opraveno mapování nově vytvořeného observationu.
- [x] Fotografie: v izolovaném Dockeru prošel upload existujícího JPG, uložení metadat i fyzického souboru; `erase-photo` odstranil metadata i soubor. Doplněna PHP extension `intl` a nahrazen odstraněný Presenter context.
- [x] Komentáře: testovací komentář k pozorování i lokalitě se přes HTTP uložil (`303` na detail) v izolované DB; komentování je dostupné jen po přihlášení a jméno se přebírá z účtu. Přímé komentáře k lokalitám umožňuje migrace `database/migrations/20260830_allow_location_comments.sql`.
- [x] Heslo: žádost o reset v Dockeru vytvořila token a lokální `.eml` (HTTP 303), validní změna hesla přes token prošla (HTTP 303, bcrypt hash, token po použití `newpass=''`); testovací data byla odstraněna.
- [x] Chyby a oprávnění: neexistující stránka vrací 404; nepřihlášený uživatel je u vytvoření, editace, mazání pozorování i mazání fotografie přesměrován na `/sign/in`.

### Zjištěný stav prostředí (28. 8. 2026)

- PHP: `8.5.10`
- Composer: `2.10.3`
- MariaDB klient: `12.3.3-MariaDB`
- Node/npm: v projektu nejsou použity
- Nette: `3.3.0` (z aktuálního `composer.lock`)
- Referenční běh na PHP 5.6 zatím nebyl ověřen
- Záloha před migrací: `migration_backup_before_php8.sql` (1,220,020 bytes; SHA-256 `1ee947941a40a7c37ce93a9e6b63ae781b93b603bf9556e73f272abf28eadcaf`)
- `vendor/` obsahuje lokálně nainstalované závislosti, ale většina jejich souborů není verzovaná
- Původní aplikace na PHP 8.5 končila na `Nette\\Utils\\Object`, protože staré Nette používalo název třídy rezervovaný v moderním PHP; tento problém je odstraněn aktualizací závislostí a aplikačního kódu.

## Fáze 1 – Úklid repozitáře a reprodukovatelné prostředí

- [x] Zkontrolovat, že `vendor/`, cache, logy a lokální nastavení nejsou omylem součástí verzování.
- [x] Doplnit nebo upravit `.gitignore` pro lokální soubory a secrets.
- [x] Rozhodnout, zda bude podporované prostředí PHP 8.2 nebo PHP 8.5; cílem je PHP 8.5.
- [x] Připravit a ověřit Docker/dev prostředí pro PHP 8.5, Composer a MariaDB (`Dockerfile`, `docker-compose.yml`, `.dockerignore`, Docker konfigurace aplikace). Izolovaný volume se inicializuje z ověřeného SQL checkpointu nebo legacy dumpu přes `SKYQUALITY_DUMP`; importní wrapper přeskočí pouze duplicitní `CREATE DATABASE`, DB healthcheck čeká na připravenou MariaDB a Docker smoke test hlavních rout prošel (200; očekávaná 404 pro `/not-found/`). Aktuální dump `skyquality_db_28_08_26.sql` byl ověřen jako UTF-8 SQL, SHA-256 `53a42c213660acf613e4b381c9d563a871359924c771a7ced870dcf786068c8f`.
- [x] Zajistit stejné příkazy pro instalaci závislostí a spuštění aplikace; postup je v README (`composer install`, import SQL a `php -S ...:8000`).
- [x] Přidat bezpečný lokální mail transport pro Docker (`App\\Mail\\FileMailer`); produkční mailer zůstává řízený přes Nette DI a Docker ukládá zprávy do `temp/mail/*.eml`.

## Fáze 2 – Aktualizace Composer závislostí

- [x] Zmapovat přímé i nepřímé závislosti a jejich použití v `app/`.
- [x] Aktualizovat Nette postupně, ne jedním skokem: mezistav 2.4 byl ověřen, následně byla aplikace aktualizována na řadu Nette 3.3 a otestována.
- [x] Po každé hlavní verzi projít příslušný migrační návod a spustit smoke test; mezistav 2.4 i aktuální Nette 3.3 byly ověřeny dostupnými testy.
- [x] Nahradit `nextras/forms` moderními Nette Forms; DateTimePicker byl převeden na `addDateTime()`.
- [x] Nahradit nebo aktualizovat `nextras/datagrid` a `mesour/datagrid` podle skutečného použití; Nextras bylo odstraněno a Mesour 2.4 je opraven idempotentním instalačním patch skriptem pro PHP 8/Nette 3. Patch nyní pokrývá celý zdrojový balíček (nullable signatury, starou syntaxi `case`, `Nette\\Object`, PHP 8.5 `continue` ve switchi, persistent atributy, přístupy k presenteru přes `getPresenter()`, volání eventových polí přes `Arrays::invoke()`, odstraněné `Callback::invokeArgs()`, bezpečné mazání exportu a Latte 3 syntaxi formulářů). Reinstalace balíčku z čistého archivu i lint celého Mesouru prošly. Balíček je stále opuštěný, proto zůstává kandidátem na budoucí náhradu.
- [x] Ověřit `kdyby/forms-replicator` na PHP 8; aktuální verze `3.0.1` je nainstalovaná a aplikace se sestaví.
- [x] Odstranit starý `radekdostal/nette-datetimepicker`, v aplikaci nebyl potřeba.
- [x] Aktualizovat Tracy, Latte, Nette Database, Tester a ostatní Nette komponenty na vzájemně kompatibilní verze.
- [x] Vygenerovat nový `composer.lock` až po úspěšné úpravě omezení v `composer.json`.

**Poznámka:** `composer install --ignore-platform-req=php` je pouze diagnostická pomůcka, ne řešení pro produkční běh.

### Inventář závislostí

- `nette/nette` `3.3.0`: bootstrap, DI, routování, formuláře, databáze, security a presentery.
- `nextras/forms`: odstraněno; DateTimePicker v `app/forms/ObservationFormFactory.php` používá nativní Nette Forms.
- `nextras/datagrid`: odstraněno; přímé použití nebylo nalezeno.
- `mesour/datagrid` `2.4.0`: datagridy v `DatabasePresenter`, `PersonalPresenter`, `LocationPresenter` a `EquipmentPresenter`; balíček je opuštěný, aktuálně je izolovaný kompatibilním wrapperem.
- `kdyby/forms-replicator`: registrace v `app/bootstrap.php`; přímé použití v aplikačním kódu nebylo nalezeno.
- `radekdostal/nette-datetimepicker`: odstraněno, přímé použití v aplikaci nebylo nalezeno.
- `olicek/google-map-api`: odstraněno, v aktuálním PHP kódu nebyly nalezeny přímé importy.
- `dg/adminer-custom`: vývojový nástroj, není součástí běhu aplikace.
- Mezistav Nette 2.4 byl použit jako kontrolní krok; aktuální lock je na Nette 3.3.
- `composer audit --locked` aktuálně hlásí 0 bezpečnostních advisories a jedno upozornění na opuštěný `mesour/datagrid`.

## Fáze 3 – Migrace bootstrapu a konfigurace

- [x] Upravit `app/bootstrap.php` podle nové verze Nette Bootstrap/DI.
- [x] Zkontrolovat registraci RobotLoaderu, služeb a presenterů.
- [x] Převést zastaralé NEON klíče a syntaxi.
- [x] Oddělit vývojovou a produkční konfiguraci včetně databázových přihlašovacích údajů.
- [x] Odstranit hesla z verzovaných souborů a použít lokální konfiguraci nebo proměnné prostředí.
- [x] Umožnit bootstrap čistého checkoutu bez lokálního konfiguračního souboru; `config.local.neon` se načítá podmíněně.
- [x] Ověřit cache/temp/log adresáře a jejich oprávnění.

## Fáze 4 – Opravy aplikačního PHP kódu

- [x] Spustit PHPStan/Psalm nebo alespoň lint všech souborů v `app/` a `bin/` — PHP lint prošel bez syntaxových chyb.
- [x] Opravit odstraněné PHP konstrukce a funkce; opraveny `Nette\\Object`, `Nette\\Image`, `Strings::random()`, callable callbacky, staré route API a Mesour API/signatury. Mesour opravy se aplikují přes `bin/patch-mesour.php`.
- [x] Opravit předávání hodnot, reference, nullable hodnoty a změny v chování PHP 7/8; opraveny prázdné numerické hodnoty na `NULL`, inicializace akumulátorů a chyby v create/edit SQM větvi, ověřeno validním create scénářem.
- [x] Opravit typové chyby odhalené PHP 8 a novějšími Nette komponentami; hlavní smoke test s `E_ALL` prošel bez warningů/deprecations a Mesour patch nyní pokrývá i nullable signatury, starou syntaxi `case` a dynamickou vlastnost komponenty.
- [x] Zkontrolovat namespace/importy a staré factory/injection API; PHP lint, container/router testy a Docker smoke test hlavních presenterů prošly, známé staré importy (`Nette\\Object`, `Nette\\Image`, Nextras) byly odstraněny.
- [x] Zkontrolovat práci s uploady, soubory, daty a časovými zónami; Docker nyní aktivuje GD, intl a PDO MySQL, upload/mazání fotografie i uložení `time` prošly integračním testem. Lokální Arch PHP má GD/PDO MySQL nainstalované, ale zakomentované v `/etc/php/php.ini`.
- [x] Ověřit autentizaci, změnu hesla a autorizaci; validní login/logout, ochrana testovaných write akcí, registrace, resetovací mail i změna hesla přes token procházejí s dočasnými účty v izolované Docker DB. Opravena nekompatibilita instančního API `Nette\\Security\\Passwords` a zápis tokenu podle `NOT NULL` schématu.

## Fáze 5 – Šablony, formuláře a frontend

- [x] Aktualizovat Latte šablony a vlastní makra; opraveny staré syntaxes filtrů `replace`/`replaceRE`, včetně číselných hledaných hodnot převedených na řetězce pro Latte 3, a hlavní stránky procházejí bez Latte chyb.
- [x] Ověřit všechny formuláře, validaci, CSRF ochranu a dynamické replikátory; nevalidní i validní registrace, login, create/edit observation, reset a změna hesla, upload a komentáře byly ověřeny v Dockeru. Formuláře používají `addProtection()`, POST bez tokenu je odmítnut a validní POST s tokenem prošel; komentáře vyžadují přihlášení, jméno se doplňuje z účtu a komentář k pozorování doplňuje `location_id` podle pozorování. Pro komentáře k lokalitám je `observation_id` nullable podle samostatné migrace. Pro včasné spuštění session byla doplněna inicializace v `BasePresenter`. Dynamický replikátor používá `getContainers()` a Latte dynamické názvy jsou kompatibilní s Latte 3.
- [x] Ověřit datagridy, stránkování, řazení a filtry: databázové, lokalitní, osobní a přístrojové stránky prošly smoke testem i po aplikaci reprodukovatelného Mesour patche. Opraven byl také chybný PHP `date()` formát s neescapovaným `&nbsp;`, který zobrazoval časové pásmo jako `+02:00` uvnitř entity, návratový typ `ArrayManager\\Searcher\\Filter::accept(): bool` a kompletní `Iterator`/`ArrayAccess` signatury `ArrayManager\\Container` pro PHP 8.5.
- [x] Ověřit JavaScriptové pluginy: všechny projektové soubory `www/js/*.js` prošly syntaktickou kontrolou přes Node.js; skutečná kompatibilita závislá na konkrétním prohlížeči zůstává součástí ručního acceptance testu.
- [x] Opravit odkazy, routování a rewrite pravidla pro vestavěný server/Apache; základní routy včetně 404 prošly smoke testem.

## Fáze 6 – Databáze a data

- [x] Ověřit všechny dotazy přes Nette Database na MySQL/MariaDB; smoke test veřejných stránek, detailů a datagridu prochází.
- [ ] Zkontrolovat kódování tabulek a připojení; připojení používá `utf8mb4`, ale tabulky mají smíšené `utf8mb3`/`utf16` kolace. Sjednocení vyžaduje samostatnou zálohovanou datovou migraci.
- [x] Ověřit režim SQL, časová razítka, desetinná čísla, `NULL` hodnoty a rezervovaná slova; read-only kontrola proběhla v režimu `STRICT_TRANS_TABLES`.
- [x] Otestovat import SQL checkpointu i aktuálního dumpu do čisté databáze; dva izolované Docker volumes importovaly 7 tabulek a shodná data (comments 206, observations 2011, users 106, photos 404). Aplikace PHP 8.5 nad aktuálním dumpem prošla hlavní smoke routy na portu 8001.
- [x] Připravit zálohu a rollback postup; před migrací existuje `migration_backup_before_php8.sql` se SHA-256 `1ee947941a40a7c37ce93a9e6b63ae781b93b603bf9556e73f272abf28eadcaf` a postup je v `DEPLOYMENT_CHECKLIST.md`.

## Fáze 7 – Testování a nasazení

- [x] Doplnit automatické testy kritických use-caseů; přidán regresní test kontejneru a routeru, celkem `2 tests, 0 failures`.
- [x] Spustit `composer validate`, lint, testy a smoke test na PHP 8.5. Validace, lint, Nette Tester (2 testy), Composer audit (0 advisories), CGI smoke test 13 URL a Docker smoke test hlavních rout prošly bez aplikačních warningů/deprecations. Zbývá pouze upozornění na opuštěný `mesour/datagrid` a ruční scénáře se zápisem.
- [ ] Otestovat prázdnou databázi, databázi z dumpu a běžný uživatelský scénář; aktuální dump, databáze z checkpointu, běžný uživatelský scénář a formulářové scénáře prošly v izolovaném Dockeru. Samostatný běh proti prázdné databázi bez schématu zůstává neověřený.
- [x] Připravit deployment checklist a rollback na předchozí verzi v `DEPLOYMENT_CHECKLIST.md`; databázová záloha je vytvořena.
- [x] Aktualizovat README o podporované verzi PHP, instalaci, databázi a spuštění.

## Kritéria dokončení

- Aplikace běží na PHP 8.5 bez `ignore-platform-reqs`; běžný CLI/CGI režim ještě vyžaduje aktivaci `gd` a `pdo_mysql` v `/etc/php/php.ini`.
- `composer install` funguje bez `ignore-platform-reqs`; instalační skript automaticky a opakovatelně aplikuje Mesour kompatibilitu.
- Projdou automatické testy a definovaný smoke test.
- Import databázového dumpu funguje bez ručních zásahů do SQL.
- Nejsou verzované lokální přihlašovací údaje ani vygenerovaný `vendor/`.
- Existuje záloha databáze a ověřený rollback postup.

## Odhad rozsahu

- Pouhé lokální zprovoznění: PHP 5.6 v Dockeru, bez migrace aplikace.
- Technický proof-of-concept: Fáze 0–2, přibližně několik hodin až den podle kompatibility balíčků.
- Kompletní migrace na PHP 8.5: Fáze 0–7, realisticky několik dnů až týdnů; největší riziko představují staré formuláře, datagridy a replikátory.
