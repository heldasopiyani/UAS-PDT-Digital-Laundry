#!/bin/bash

set -e

until pg_isready -h master -p 5432
do
  sleep 2
done

rm -rf /var/lib/postgresql/data/*

PGPASSWORD=admin123 pg_basebackup \
-h master \
-D /var/lib/postgresql/data \
-U postgres \
-v \
-P \
-R

exec docker-entrypoint.sh postgres