#!/bin/bash
# Deploy script for shared hosting
# Run this on the server after uploading files

set -e

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
echo "Deploying from: $PROJECT_DIR"

# 1. Install composer dependencies (no dev, optimized)
echo "Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# 2. Setup .env if not exists
if [ ! -f "$PROJECT_DIR/.env" ]; then
    echo "Creating .env from .env.example..."
    cp "$PROJECT_DIR/.env.example" "$PROJECT_DIR/.env"
    echo "IMPORTANT: Edit .env with your database credentials and APP_URL!"
    echo "Then run this script again."
    exit 1
fi

# 3. Generate APP_KEY if not set
if ! grep -q '^APP_KEY=base64:' "$PROJECT_DIR/.env"; then
    echo "Generating APP_KEY..."
    php "$PROJECT_DIR/kit" key:generate
fi

# 4. Run migrations
echo "Running database migrations..."
php "$PROJECT_DIR/kit" db:migrate

# 5. Run seeders (optional - comment out if not needed)
echo "Running database seeders..."
php "$PROJECT_DIR/kit" db:seed

# 6. Set permissions
echo "Setting permissions..."
chmod -R 775 "$PROJECT_DIR/storage" 2>/dev/null || true
chmod -R 775 "$PROJECT_DIR/bootstrap/cache" 2>/dev/null || true

# 7. Clear and cache config (if framework supports)
echo "Clearing caches..."
php "$PROJECT_DIR/kit" cache:clear 2>/dev/null || true

# 8. Verify public/ structure
echo "Verifying public/ structure..."
if [ ! -f "$PROJECT_DIR/public/index.php" ]; then
    echo "ERROR: public/index.php missing!"
    exit 1
fi
if [ ! -f "$PROJECT_DIR/public/.htaccess" ]; then
    echo "ERROR: public/.htaccess missing!"
    exit 1
fi

# 9. Ensure assets are in public/assets
if [ ! -d "$PROJECT_DIR/public/assets" ]; then
    echo "Creating public/assets and copying assets..."
    mkdir -p "$PROJECT_DIR/public/assets"
    cp -r "$PROJECT_DIR/assets/css" "$PROJECT_DIR/public/assets/" 2>/dev/null || true
    cp -r "$PROJECT_DIR/assets/js" "$PROJECT_DIR/public/assets/" 2>/dev/null || true
    cp -r "$PROJECT_DIR/assets/images" "$PROJECT_DIR/public/assets/" 2>/dev/null || true
fi

echo ""
echo "==========================================="
echo "Deploy completed successfully!"
echo "==========================================="
echo ""
echo "Next steps:"
echo "1. Point your domain's document root to: $PROJECT_DIR/public"
echo "2. Ensure PHP version is 8.2+"
echo "3. Verify .env has correct DB credentials and APP_URL"
echo "4. Test your site!"
