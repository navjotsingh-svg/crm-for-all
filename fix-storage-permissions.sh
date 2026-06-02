#!/bin/bash
# Fix Laravel storage permissions for XAMPP on macOS.
# Run from project root: bash fix-storage-permissions.sh

set -e
cd "$(dirname "$0")"

echo "Clearing compiled views..."
rm -f storage/framework/views/*.php 2>/dev/null || true
php artisan view:clear 2>/dev/null || true

# XAMPP Apache usually runs as user 'daemon'
APACHE_USER="${APACHE_USER:-daemon}"

if [ "$(id -u)" -eq 0 ]; then
    chown -R "$APACHE_USER":admin storage bootstrap/cache
    chmod -R 775 storage bootstrap/cache
    echo "Done: storage owned by $APACHE_USER (775)."
else
    echo "Trying without sudo (world-writable for local dev)..."
    chmod -R 777 storage bootstrap/cache
    echo "Done: storage is 777."
    echo ""
    echo "For a cleaner setup, run with sudo so Apache owns the files:"
    echo "  sudo APACHE_USER=daemon bash fix-storage-permissions.sh"
fi

echo "Reload your browser."
