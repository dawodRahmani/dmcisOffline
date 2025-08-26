#!/bin/bash

# DCMIS Restore Script
# Restores DCMIS from backup files

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Logging functions
log() {
    echo -e "${GREEN}[$(date '+%Y-%m-%d %H:%M:%S')]${NC} $1"
}

error() {
    echo -e "${RED}[ERROR $(date '+%Y-%m-%d %H:%M:%S')]${NC} $1" >&2
}

warning() {
    echo -e "${YELLOW}[WARNING $(date '+%Y-%m-%d %H:%M:%S')]${NC} $1"
}

info() {
    echo -e "${BLUE}[INFO $(date '+%Y-%m-%d %H:%M:%S')]${NC} $1"
}

# Usage function
usage() {
    echo "Usage: $0 <backup_file.tar.gz> [target_directory]"
    echo ""
    echo "Parameters:"
    echo "  backup_file.tar.gz  : Path to the DCMIS backup file"
    echo "  target_directory    : Optional target directory (default: /var/www/dcmis)"
    echo ""
    echo "Examples:"
    echo "  $0 /var/backups/dcmis/dcmis_backup_20240126_143022.tar.gz"
    echo "  $0 backup.tar.gz /var/www/dcmis"
    exit 1
}

# Check parameters
if [ $# -lt 1 ] || [ $# -gt 2 ]; then
    error "❌ Invalid number of parameters"
    usage
fi

BACKUP_FILE="$1"
TARGET_DIR="${2:-/var/www/dcmis}"

# Check if backup file exists
if [ ! -f "$BACKUP_FILE" ]; then
    error "❌ Backup file not found: $BACKUP_FILE"
    exit 1
fi

# Check if running as root or with sudo
if [[ $EUID -ne 0 ]]; then
   error "This script must be run as root or with sudo"
   exit 1
fi

log "🔄 Starting DCMIS restore process..."
log "📦 Backup file: $BACKUP_FILE"
log "🎯 Target directory: $TARGET_DIR"

# Create target directory if it doesn't exist
mkdir -p "$TARGET_DIR"

# Create temporary extraction directory
TEMP_DIR="/tmp/dcmis_restore_$(date +%s)"
mkdir -p "$TEMP_DIR"

# Extract backup file
log "📂 Extracting backup file..."
tar -xzf "$BACKUP_FILE" -C "$TEMP_DIR"

# Check if backup info exists
if [ ! -f "$TEMP_DIR/backup_info.txt" ]; then
    warning "⚠️  Backup info file not found - continuing with restore"
else
    log "📋 Backup Information:"
    cat "$TEMP_DIR/backup_info.txt" | grep -E "(Backup Date|Database|Laravel Version)" || true
fi

# Ask for confirmation
echo ""
warning "⚠️  This will overwrite the existing DCMIS installation at: $TARGET_DIR"
read -p "Are you sure you want to continue? (y/N): " -n 1 -r
echo ""
if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    log "❌ Restore cancelled by user"
    rm -rf "$TEMP_DIR"
    exit 1
fi

# Change to target directory
cd "$TARGET_DIR"

# 1. Stop services (if running)
log "🛑 Stopping services..."
systemctl stop nginx >/dev/null 2>&1 || true
supervisorctl stop dcmis:* >/dev/null 2>&1 || true

# 2. Backup current .env file (if exists)
if [ -f ".env" ]; then
    log "💾 Backing up current .env file..."
    cp .env .env.backup.$(date +%s)
fi

# 3. Extract application files
if [ -f "$TEMP_DIR/application.tar.gz" ]; then
    log "📁 Restoring application files..."
    tar -xzf "$TEMP_DIR/application.tar.gz"
else
    error "❌ Application backup not found in backup file"
    rm -rf "$TEMP_DIR"
    exit 1
fi

# 4. Extract storage files
if [ -f "$TEMP_DIR/storage.tar.gz" ]; then
    log "💾 Restoring storage files..."
    tar -xzf "$TEMP_DIR/storage.tar.gz"
else
    warning "⚠️  Storage backup not found in backup file"
fi

# 5. Restore environment file
if [ -f "$TEMP_DIR/env_backup" ]; then
    log "⚙️  Restoring environment configuration..."
    cp "$TEMP_DIR/env_backup" .env
else
    error "❌ Environment backup not found"
    rm -rf "$TEMP_DIR"
    exit 1
fi

# 6. Install composer dependencies
log "📦 Installing composer dependencies..."
if command -v composer >/dev/null 2>&1; then
    composer install --no-dev --optimize-autoloader
else
    warning "⚠️  Composer not found - skipping dependency installation"
fi

# 7. Restore database
log "🗃️  Restoring database..."
if [ -f "$TEMP_DIR/database.sql" ]; then
    # MySQL restore
    DB_HOST=$(grep "^DB_HOST=" .env | cut -d '=' -f2 | sed 's/^"//;s/"$//')
    DB_PORT=$(grep "^DB_PORT=" .env | cut -d '=' -f2 | sed 's/^"//;s/"$//')
    DB_DATABASE=$(grep "^DB_DATABASE=" .env | cut -d '=' -f2 | sed 's/^"//;s/"$//')
    DB_USERNAME=$(grep "^DB_USERNAME=" .env | cut -d '=' -f2 | sed 's/^"//;s/"$//')
    DB_PASSWORD=$(grep "^DB_PASSWORD=" .env | cut -d '=' -f2 | sed 's/^"//;s/"$//')
    
    MYSQL_PWD="$DB_PASSWORD" mysql \
        --host="$DB_HOST" \
        --port="$DB_PORT" \
        --user="$DB_USERNAME" \
        < "$TEMP_DIR/database.sql"
elif [ -f "$TEMP_DIR/database.sqlite" ]; then
    # SQLite restore
    log "📱 Restoring SQLite database..."
    mkdir -p database
    cp "$TEMP_DIR/database.sqlite" database/database.sqlite
else
    error "❌ Database backup not found"
    rm -rf "$TEMP_DIR"
    exit 1
fi

# 8. Run Laravel commands
if command -v php >/dev/null 2>&1; then
    log "⚡ Running Laravel optimization commands..."
    
    # Generate application key if not exists
    if ! grep -q "APP_KEY=base64:" .env; then
        log "🔑 Generating application key..."
        php artisan key:generate --force
    fi
    
    # Run migrations
    php artisan migrate --force
    
    # Create storage symlink
    php artisan storage:link
    
    # Clear and cache configurations
    php artisan config:clear
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan event:cache
    
    # Clear application cache
    php artisan cache:clear
    
    # Final optimization
    php artisan optimize
else
    warning "⚠️  PHP not found - skipping Laravel commands"
fi

# 9. Set proper permissions
log "🔒 Setting file permissions..."
chown -R www-data:www-data "$TARGET_DIR"
chmod -R 755 "$TARGET_DIR"
chmod -R 775 "$TARGET_DIR/storage"
chmod -R 775 "$TARGET_DIR/bootstrap/cache"

# 10. Copy additional configuration files
if [ -f "$TEMP_DIR/nginx.conf" ]; then
    log "🌐 Found Nginx configuration - copying to project directory"
    cp "$TEMP_DIR/nginx.conf" .
fi

if [ -f "$TEMP_DIR/supervisor-dcmis.conf" ]; then
    log "👥 Found Supervisor configuration - copying to project directory"
    cp "$TEMP_DIR/supervisor-dcmis.conf" .
fi

# 11. Start services
log "🚀 Starting services..."
systemctl start nginx >/dev/null 2>&1 || true
supervisorctl start dcmis:* >/dev/null 2>&1 || true

# Clean up temporary directory
rm -rf "$TEMP_DIR"

log "✅ DCMIS restore completed successfully!"
log ""
log "🎉 Your Dental Clinic Management Information System has been restored!"
log ""
log "📋 Post-restore checklist:"
log "   1. Verify .env file configuration"
log "   2. Test database connectivity"
log "   3. Check file permissions"
log "   4. Verify web server configuration"
log "   5. Test application functionality"
log "   6. Update any hardcoded URLs or paths"
log "   7. Restart all services if needed"
log ""
info "🔧 Target directory: $TARGET_DIR"
info "🌐 If you copied nginx.conf, don't forget to:"
info "   - Copy it to /etc/nginx/sites-available/"
info "   - Create symlink in /etc/nginx/sites-enabled/"
info "   - Update server_name and SSL paths"
info "   - Reload nginx: sudo systemctl reload nginx"
info ""
info "👥 If you copied supervisor-dcmis.conf, don't forget to:"
info "   - Copy it to /etc/supervisor/conf.d/"
info "   - Run: sudo supervisorctl reread"
info "   - Run: sudo supervisorctl update"
info "   - Run: sudo supervisorctl start dcmis:*"