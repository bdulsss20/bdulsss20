#!/bin/sh
set -e
php /usr/local/bin/init-db.php
exec apache2-foreground
