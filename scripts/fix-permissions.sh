#!/bin/bash
# Fix Laravel storage permissions for XAMPP (Apache runs as user "daemon" on macOS).
set -e
cd "$(dirname "$0")/.."

echo "Clearing compiled views..."
php artisan view:clear 2>/dev/null || true

echo "Setting storage permissions..."
chmod -R 777 storage bootstrap/cache

echo "Done. Reload your browser."
echo ""
echo "For a permanent fix (requires password), run:"
echo "  sudo chown -R daemon:admin storage bootstrap/cache"
echo "  sudo chmod -R 775 storage bootstrap/cache"
