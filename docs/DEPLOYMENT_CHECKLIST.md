# SkyQuality – deployment checklist

## Před nasazením

- Ověřit PHP 8.5 a aktivní rozšíření `gd`, `iconv` a `pdo_mysql`.
- Ověřit běh `composer install` z čistého checkoutu.
- Zkontrolovat `composer validate`, `composer audit --locked`, PHP lint a `vendor/bin/tester tests -s`.
- Zkontrolovat `app/config/config.local.neon`; přihlašovací údaje nesmí být ve verzovaném souboru.
- Vytvořit databázový dump a ověřit jeho hash.
- Zkontrolovat volné místo pro `temp/`, `log/` a exporty datagridu.

## Databázová migrace komentářů k lokalitám

Před nasazením změny vytvořit a ověřit aktuální zálohu databáze. Referenční záloha `migration_backup_before_php8.sql` zůstává beze změn a její ověřený SHA-256 je `1ee947941a40a7c37ce93a9e6b63ae781b93b603bf9556e73f272abf28eadcaf`.

1. Vytvořit nový dump nasazované databáze pomocí `mariadb-dump` a zaznamenat jeho SHA-256.
2. Aplikovat `database/migrations/20260830_allow_location_comments.sql`.
3. Ověřit v `information_schema.columns`, že `comments.observation_id` má `IS_NULLABLE = 'YES'`.
4. V izolované databázi ověřit komentář k lokalitě i komentář k pozorování pod přihlášeným účtem.

Rollback aplikace a databáze provést obnovením nového dumpu z kroku 1. Pokud je nutné vrátit pouze sloupec na `NOT NULL`, musí být před `ALTER TABLE comments MODIFY observation_id int(11) NOT NULL` nejprve bezpečně exportovány a odstraněny nebo přiřazeny všechny komentáře s `observation_id IS NULL`; jinak by se ztratily komentáře vložené přímo k lokalitám.

## Po nasazení

- Ověřit homepage, `/info`, `/project` a `/map`.
- Ověřit `/database`, `/database/locations`, detail pozorování a detail lokality.
- Ověřit přihlášení a přístup k chráněným akcím.
- Ověřit registraci, komentáře a formulář pozorování v testovacím scénáři.
- Ověřit upload, zobrazení a odstranění fotografie.
- Zkontrolovat `log/` na nové výjimky a deprecation warningy.

## Rollback

1. Zastavit aplikaci nebo přepnout na předchozí release.
2. Obnovit předchozí zdrojový kód a `vendor/` z release artefaktu.
3. Obnovit databázi pouze z předem vytvořeného a ověřeného dumpu.
4. Ověřit homepage, přihlášení a databázové stránky.
5. Zaznamenat důvod rollbacku a chyby z `log/`.

Před migrací tohoto projektu byla vytvořena záloha `migration_backup_before_php8.sql`.
