#!/bin/sh

set -eu

dump=/tmp/skyquality-dump.sql

# The image already creates MARIADB_DATABASE. Some legacy phpMyAdmin dumps
# create and select the same database, so skip only that duplicate statement.
sed '/^CREATE DATABASE `d62173_skyqual` DEFAULT CHARACTER SET utf8 COLLATE utf8_czech_ci;$/d' "$dump" \
	| mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" "$MARIADB_DATABASE"

for migration in /tmp/skyquality-migrations/*.sql; do
	[ -e "$migration" ] || continue
	mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" "$MARIADB_DATABASE" < "$migration"
done
