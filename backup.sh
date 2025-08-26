#!/bin/bash

# DCMIS Backup Script
# Creates full system backups including database and files

set -e

# Configuration
PROJECT_DIR="/var/www/dcmis"
BACKUP_DIR="/var/backups/dcmis"
DATE=$(date +"%Y%m%d_%H%M%S")
BACKUP_NAME="dcmis_backup_${DATE}"
RETENTION_DAYS=30

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Logging function
log() {
    echo -e "${GREEN}[$(date '+%Y-%m-%d %H:%M:%S')]${NC} $1"
}

error() {
    echo -e "${RED}[ERROR $(date '+%Y-%m-%d %H:%M:%S')]${NC} $1" >&2
}

warning() {
    echo -e "${YELLOW}[WARNING $(date '+%Y-%m-%d %H:%M:%S')]${NC} $1"
}

# Check if running as root or with sudo
if [[ $EUID -ne 0 ]]; then
   error "This script must be run as root or with sudo"
   exit 1
fi

# Create backup directory if it doesn't exist
mkdir -p "$BACKUP_DIR"

# Navigate to project directory
cd "$PROJECT_DIR"

log "🚀 Starting DCMIS backup process..."
log "📦 Backup will be stored as: ${BACKUP_NAME}"

# Load environment variables
if [ ! -f ".env" ]; then
    error "❌ .env file not found in project directory"
    exit 1
fi

# Extract database credentials from .env
DB_CONNECTION=$(grep "^DB_CONNECTION=" .env | cut -d '=' -f2)
DB_HOST=$(grep "^DB_HOST=" .env | cut -d '=' -f2)
DB_PORT=$(grep "^DB_PORT=" .env | cut -d '=' -f2)
DB_DATABASE=$(grep "^DB_DATABASE=" .env | cut -d '=' -f2)
DB_USERNAME=$(grep "^DB_USERNAME=" .env | cut -d '=' -f2)
DB_PASSWORD=$(grep "^DB_PASSWORD=" .env | cut -d '=' -f2)

# Remove quotes if present
DB_CONNECTION=$(echo "$DB_CONNECTION" | sed 's/^"//;s/"$//')
DB_HOST=$(echo "$DB_HOST" | sed 's/^"//;s/"$//')
DB_PORT=$(echo "$DB_PORT" | sed 's/^"//;s/"$//')
DB_DATABASE=$(echo "$DB_DATABASE" | sed 's/^"//;s/"$//')
DB_USERNAME=$(echo "$DB_USERNAME" | sed 's/^"//;s/"$//')
DB_PASSWORD=$(echo "$DB_PASSWORD" | sed 's/^"//;s/"$//')

log "📊 Database: ${DB_DATABASE} (${DB_CONNECTION})"

# Create temporary backup directory
TEMP_BACKUP_DIR="$BACKUP_DIR/temp_${BACKUP_NAME}"
mkdir -p "$TEMP_BACKUP_DIR"

# 1. Database backup
log "🗃️  Creating database backup..."
if [ "$DB_CONNECTION" = "mysql" ]; then
    MYSQL_PWD="$DB_PASSWORD" mysqldump \
        --host="$DB_HOST" \
        --port="$DB_PORT" \
        --user="$DB_USERNAME" \
        --single-transaction \
        --routines \
        --triggers \
        --add-drop-database \
        --databases "$DB_DATABASE" \
        > "$TEMP_BACKUP_DIR/database.sql"
elif [ "$DB_CONNECTION" = "sqlite" ]; then
    if [ -f "database/database.sqlite" ]; then
        cp "database/database.sqlite" "$TEMP_BACKUP_DIR/database.sqlite"
    else
        warning "⚠️  SQLite database file not found"
    fi
else
    error "❌ Unsupported database connection: $DB_CONNECTION"
    rm -rf "$TEMP_BACKUP_DIR"
    exit 1
fi

# 2. Application files backup (excluding certain directories)
log "📁 Creating application files backup..."
tar -czf "$TEMP_BACKUP_DIR/application.tar.gz" \
    --exclude='node_modules' \
    --exclude='vendor' \
    --exclude='storage/logs/*' \
    --exclude='storage/framework/cache/*' \
    --exclude='storage/framework/sessions/*' \
    --exclude='storage/framework/views/*' \
    --exclude='.git' \
    --exclude='*.log' \
    .

# 3. Storage directory backup (user uploads, etc.)
log "💾 Creating storage backup..."
if [ -d "storage/app" ]; then
    tar -czf "$TEMP_BACKUP_DIR/storage.tar.gz" storage/app/
else
    warning "⚠️  Storage app directory not found"
fi

# 4. Environment configuration backup
log "⚙️  Backing up configuration files..."
cp .env "$TEMP_BACKUP_DIR/env_backup"
if [ -f "nginx.conf" ]; then
    cp nginx.conf "$TEMP_BACKUP_DIR/"
fi
if [ -f "supervisor-dcmis.conf" ]; then
    cp supervisor-dcmis.conf "$TEMP_BACKUP_DIR/"
fi

# 5. Create backup info file
log "📋 Creating backup information file..."
cat > "$TEMP_BACKUP_DIR/backup_info.txt" << EOF
DCMIS Backup Information
========================
Backup Date: $(date)
Backup Name: ${BACKUP_NAME}
Project Directory: ${PROJECT_DIR}
Database: ${DB_DATABASE} (${DB_CONNECTION})
Laravel Version: $(php artisan --version 2>/dev/null || echo "Unknown")
PHP Version: $(php -v | head -n 1)
System: $(uname -a)

Backup Contents:
- database.sql (or database.sqlite)
- application.tar.gz
- storage.tar.gz
- env_backup
- nginx.conf (if exists)
- supervisor-dcmis.conf (if exists)

Restore Instructions:
1. Extract all files to project directory
2. Restore database from database.sql
3. Extract application.tar.gz
4. Extract storage.tar.gz
5. Copy env_backup to .env
6. Run: composer install --no-dev --optimize-autoloader
7. Run: php artisan migrate --force
8. Run: php artisan config:cache
9. Run: php artisan route:cache
10. Run: php artisan view:cache
11. Set proper file permissions
EOF

# 6. Create final compressed backup
log "🗜️  Compressing final backup..."
cd "$BACKUP_DIR"
tar -czf "${BACKUP_NAME}.tar.gz" -C temp_${BACKUP_NAME} .

# Calculate backup size
BACKUP_SIZE=$(du -h "${BACKUP_NAME}.tar.gz" | cut -f1)

# Clean up temporary directory
rm -rf "temp_${BACKUP_NAME}"

# 7. Cleanup old backups
log "🧹 Cleaning up old backups (keeping last ${RETENTION_DAYS} days)..."
find "$BACKUP_DIR" -name "dcmis_backup_*.tar.gz" -type f -mtime +${RETENTION_DAYS} -delete

# Final verification
if [ -f "${BACKUP_DIR}/${BACKUP_NAME}.tar.gz" ]; then
    log "✅ Backup completed successfully!"
    log "📦 Backup file: ${BACKUP_DIR}/${BACKUP_NAME}.tar.gz"
    log "📏 Backup size: ${BACKUP_SIZE}"
    log "🕒 Backup retention: ${RETENTION_DAYS} days"
    
    # Set proper permissions
    chown www-data:www-data "${BACKUP_DIR}/${BACKUP_NAME}.tar.gz"
    chmod 640 "${BACKUP_DIR}/${BACKUP_NAME}.tar.gz"
    
    log "🎉 DCMIS backup process completed successfully!"
    exit 0
else
    error "❌ Backup failed - backup file not found"
    exit 1
fi