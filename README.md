# SkyQuality.com

Web application for collecting and analysing sky brightness mapping data.
- **Nasazená verze:** [skyquality.cz](http://www.skyquality.cz/)  

- **Dokumentace:** [uživatelská i programátorská dokumentace](https://github.com/AnnaMoudra/SkyQuality/blob/master/SkyQualityDocumentation.pdf)
- **Repozitář:** [AnnaMoudra/SkyQuality](https://github.com/AnnaMoudra/SkyQuality) + [fork](http://github.com/gjkcz/SkyQuality) v archivu maturitních prací
- **Autor:** Anna Moudrá, anna.moudra@gmail.com
- **Maturitní práce 2014/15** na [GJK](https://github.com/gjkcz/gjkcz)

## Dokumentace pro uživatele
Aplikace je intuitivní, pro lepší pochopení jejího účelu, postupu při měření jasu a následného zadávání hodnot doporučuji přečíst [metodiku](http://skyquality.cz/info), či nahlédnout do [uživatelské dokumentace.](https://github.com/AnnaMoudra/SkyQuality/blob/master/SkyQualityDocumentation.pdf)

## Dokumentace pro programátory
Programátorskou dokumentaci naleznete v druhé části [souboru](https://github.com/AnnaMoudra/SkyQuality/blob/master/SkyQualityDocumentation.pdf), součástí je struktura kódu a stručný popis nejdůležitějších třid a metod.

## Lokální spuštění

Aplikace po migraci používá PHP 8.5, MariaDB/MySQL a Nette 3.3.

1. Nainstalujte PHP včetně rozšíření `gd`, `pdo_mysql` a `iconv`, Composer a MariaDB. Na Linuxu ověřte, že jsou v `/etc/php/php.ini` aktivní řádky `extension=gd` a `extension=pdo_mysql`.
2. Nainstalujte závislosti:

   ```bash
   composer install
   ```

3. Importujte databázi. Soubor `skyquality_db_28_08_26.sql` je podle skutečného typu obyčejný SQL text:

   ```bash
   mariadb -u skyquality -p < skyquality_db_28_08_26.sql
   mariadb -u skyquality -p d62173_skyqual < database/migrations/20260830_allow_location_comments.sql
   ```

4. Vytvořte lokální konfiguraci `app/config/config.local.neon` s přihlašovacími údaji k databázi. Tento soubor je ignorovaný Gitem.
5. Spusťte vývojový server:

   ```bash
   php -S 127.0.0.1:8000 -t www www/index.php
   ```

   Pokud rozšíření nejsou aktivní v `php.ini`, lze vývojový server spustit přímo s nimi:

   ```bash
   php -d extension=pdo_mysql -d extension=gd -d extension=intl -S 127.0.0.1:8000 -t www www/index.php
   ```

Aplikace je potom dostupná na <http://127.0.0.1:8000/>.

### Docker

Pro izolovaný běh PHP 8.5 a MariaDB použijte:

```bash
docker compose up --build
```

Compose standardně importuje `migration_backup_before_php8.sql`. Pokud máte skutečný dump v souboru `skyquality_db_28_08_26.sql`, spusťte `SKYQUALITY_DUMP=skyquality_db_28_08_26.sql docker compose up --build`. Importní wrapper automaticky přeskočí pouze duplicitní `CREATE DATABASE` příkaz z legacy phpMyAdmin dumpu.
Při inicializaci nového databázového volume se po dumpu automaticky aplikují také SQL soubory z `database/migrations/`. U existujícího volume je spusťte ručně podle postupu v deployment checklistu.

## Screenshoty
Homepage
![Alt text](https://github.com/AnnaMoudra/SkyQuality/blob/master/scrshot2.png)
Detail pozorování
![Alt text](https://github.com/AnnaMoudra/SkyQuality/blob/master/scrshot3.png)
Mapa zadaných pozorování s detailem lokality
![Alt text](https://github.com/AnnaMoudra/SkyQuality/blob/master/scrshot1.png)
