
#!/bin/bash
set -Eeuo pipefail

DATADIR="/var/lib/mysql"
SOCKET="/run/mysqld/mysqld-init.sock"
LOGFILE="/tmp/mariadb-init.log"

# Menyiapkan direktori MariaDB
mkdir -p /run/mysqld
chown -R mysql:mysql /run/mysqld
chown -R mysql:mysql "$DATADIR"

# Membuat database system MariaDB jika belum tersedia
if [ ! -d "$DATADIR/mysql" ]; then
    mariadb-install-db \
        --user=mysql \
        --datadir="$DATADIR" \
        --skip-test-db
fi

# Menjalankan MariaDB sementara untuk membuat database dan tabel
mariadbd \
    --user=mysql \
    --datadir="$DATADIR" \
    --socket="$SOCKET" \
    --pid-file=/run/mysqld/mysqld-init.pid \
    --bind-address=127.0.0.1 \
    --port=3306 \
    --log-error="$LOGFILE" &

DB_PID=$!

# Menunggu MariaDB siap digunakan
READY=0
i=1

while [ "$i" -le 60 ]; do
    if CHECK_OUTPUT=$(mariadb \
        --protocol=socket \
        --socket="$SOCKET" \
        --user=root \
        -e "SELECT 1" 2>&1); then

        READY=1
        echo "MariaDB siap pada percobaan ke-$i."
        break
    else
        if [ "$i" -eq 1 ] || [ "$i" -eq 60 ]; then
            echo "Pemeriksaan MariaDB percobaan ke-$i gagal:"
            echo "$CHECK_OUTPUT"
        fi
    fi

    sleep 1
    i=$((i + 1))
done

if [ "$READY" -ne 1 ]; then
    echo "MariaDB gagal dijalankan."
    echo "=== Detail pemeriksaan koneksi ==="

    mariadb \
        --protocol=socket \
        --socket="$SOCKET" \
        --user=root \
        -e "SELECT 1" || true

    echo "=== Log MariaDB ==="
    cat "$LOGFILE" || true

    exit 1
fi

# Membuat database dan tabel berdasarkan init.sql
mariadb \
    --protocol=socket \
    --socket="$SOCKET" \
    < /docker/init.sql

# Mematikan MariaDB sementara
mariadb-admin \
    --protocol=socket \
    --socket="$SOCKET" \
    shutdown

wait "$DB_PID" || true
rm -f "$LOGFILE"

# Menjalankan MariaDB dan Apache melalui Supervisor
exec /usr/bin/supervisord -n -c /etc/supervisor/supervisord.conf
