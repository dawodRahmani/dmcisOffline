#!/bin/bash

# DCMIS Deployment Script
# This script prepares and deploys the Dental Clinic Management Information System

echo "🚀 Starting DCMIS Deployment..."

# Check if we're in the right directory
if [ ! -f "composer.json" ]; then
    echo "❌ Error: composer.json not found. Please run this script from the project root directory."
    exit 1
fi

# Function to check command existence
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Check required commands
echo "🔍 Checking prerequisites..."
required_commands=("php" "composer" "npm" "git")
for cmd in "${required_commands[@]}"; do
    if ! command_exists "$cmd"; then
        echo "❌ Error: $cmd is not installed or not in PATH"
        exit 1
    fi
done

# Check PHP version
php_version=$(php -r "echo PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION;")
required_version="8.2"
if [ "$(printf '%s\n' "$required_version" "$php_version" | sort -V | head -n1)" != "$required_version" ]; then
    echo "❌ Error: PHP $required_version or higher is required. Current version: $php_version"
    exit 1
fi

echo "✅ Prerequisites check passed"

# Install/Update dependencies
echo "📦 Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader

echo "📦 Installing NPM dependencies..."
npm ci --only=production

# Generate application key if not exists
echo "🔑 Checking application key..."
if ! grep -q "APP_KEY=base64:" .env 2>/dev/null; then
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

# Build frontend assets
echo "🎨 Building frontend assets for production..."
npm run build

# Clear and cache configurations
echo "⚡ Optimizing application..."
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Run database migrations
echo "🗃️  Running database migrations..."
php artisan migrate --force

# Create storage symlink
echo "🔗 Creating storage symlink..."
php artisan storage:link

# Set proper permissions
echo "🔒 Setting file permissions..."
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Clear application cache
echo "🧹 Clearing application cache..."
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Optimize for production
echo "⚡ Final optimizations..."
php artisan optimize

echo "✅ DCMIS deployment completed successfully!"
echo ""
echo "🎉 Your Dental Clinic Management Information System is now ready for production!"
echo ""
echo "📋 Post-deployment checklist:"
echo "   1. Verify .env file configuration"
echo "   2. Test database connectivity"
echo "   3. Check file permissions"
echo "   4. Configure web server (Apache/Nginx)"
echo "   5. Set up SSL certificate"
echo "   6. Configure backup scripts"
echo "   7. Set up monitoring"
echo ""
echo "🌐 Default admin credentials (change immediately):"
echo "   Email: admin@dcmis.local"
echo "   Password: Check your seeder or create manually"
echo ""