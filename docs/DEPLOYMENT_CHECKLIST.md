# SkyQuality – deployment checklist

## Před nasazením

- Ověřit PHP 8.5 a aktivní rozšíření `gd`, `iconv` a `pdo_mysql`.
- Ověřit běh `composer install` z čistého checkoutu.
- Zkontrolovat `composer validate`, `composer audit --locked`, PHP lint a `vendor/bin/tester tests -s`.
- Zkontrolovat `app/config/config.local.neon`; přihlašovací údaje nesmí být ve verzovaném souboru.
- Vytvořit databázový dump a ověřit jeho hash.
- Zkontrolovat volné místo pro `temp/`, `log/` a exporty datagridu.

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
