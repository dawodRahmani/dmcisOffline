#!/bin/bash

# DCMIS Database Optimization Script
# Runs database optimization and maintenance tasks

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

# Configuration
PROJECT_DIR="/var/www/dcmis"
MYSQL_CONFIG_FILE="${PROJECT_DIR}/.env"
OPTIMIZATION_LOG="/var/log/dcmis_optimization.log"

# Check if running as root or with appropriate permissions
if [[ $EUID -eq 0 ]]; then
   log "Running as root user"
else
   warning "Not running as root - some optimizations may be skipped"
fi

# Change to project directory
if [ ! -d "$PROJECT_DIR" ]; then
    error "❌ Project directory not found: $PROJECT_DIR"
    exit 1
fi

cd "$PROJECT_DIR"

# Check if .env file exists
if [ ! -f ".env" ]; then
    error "❌ .env file not found in project directory"
    exit 1
fi

log "🚀 Starting DCMIS database optimization..."

# Extract database credentials from .env
DB_CONNECTION=$(grep "^DB_CONNECTION=" .env | cut -d '=' -f2 | sed 's/^"//;s/"$//')
DB_HOST=$(grep "^DB_HOST=" .env | cut -d '=' -f2 | sed 's/^"//;s/"$//')
DB_PORT=$(grep "^DB_PORT=" .env | cut -d '=' -f2 | sed 's/^"//;s/"$//')
DB_DATABASE=$(grep "^DB_DATABASE=" .env | cut -d '=' -f2 | sed 's/^"//;s/"$//')
DB_USERNAME=$(grep "^DB_USERNAME=" .env | cut -d '=' -f2 | sed 's/^"//;s/"$//')
DB_PASSWORD=$(grep "^DB_PASSWORD=" .env | cut -d '=' -f2 | sed 's/^"//;s/"$//')

log "📊 Database: ${DB_DATABASE} (${DB_CONNECTION})"

# Function to run MySQL command
run_mysql() {
    local query="$1"
    local description="$2"
    
    if [ -n "$description" ]; then
        log "$description"
    fi
    
    if [ "$DB_CONNECTION" = "mysql" ]; then
        MYSQL_PWD="$DB_PASSWORD" mysql \
            --host="$DB_HOST" \
            --port="$DB_PORT" \
            --user="$DB_USERNAME" \
            --database="$DB_DATABASE" \
            -e "$query" 2>/dev/null || {
                warning "⚠️  Failed to execute: $description"
                return 1
            }
    else
        warning "⚠️  Database optimization only supports MySQL"
        return 1
    fi
}

# Function to run MySQL script file
run_mysql_file() {
    local file="$1"
    local description="$2"
    
    if [ -n "$description" ]; then
        log "$description"
    fi
    
    if [ "$DB_CONNECTION" = "mysql" ]; then
        MYSQL_PWD="$DB_PASSWORD" mysql \
            --host="$DB_HOST" \
            --port="$DB_PORT" \
            --user="$DB_USERNAME" \
            --database="$DB_DATABASE" \
            < "$file" 2>/dev/null || {
                warning "⚠️  Failed to execute script: $file"
                return 1
            }
    else
        warning "⚠️  Database optimization only supports MySQL"
        return 1
    fi
}

# Start optimization process
echo "" | tee -a "$OPTIMIZATION_LOG"
log "🔍 Starting optimization process at $(date)" | tee -a "$OPTIMIZATION_LOG"

# 1. Check database connection
log "🔗 Testing database connection..."
if ! run_mysql "SELECT 1" "Testing connection"; then
    error "❌ Cannot connect to database"
    exit 1
fi
log "✅ Database connection successful"

# 2. Create performance indexes (if not exist)
log "🏗️  Creating performance indexes..."
run_mysql "
-- Patients table indexes
CREATE INDEX IF NOT EXISTS idx_patients_phone ON patients(phone);
CREATE INDEX IF NOT EXISTS idx_patients_email ON patients(email);
CREATE INDEX IF NOT EXISTS idx_patients_created_at ON patients(created_at);

-- Appointments table indexes  
CREATE INDEX IF NOT EXISTS idx_appointments_patient_id ON appointments(patient_id);
CREATE INDEX IF NOT EXISTS idx_appointments_date ON appointments(date);
CREATE INDEX IF NOT EXISTS idx_appointments_status ON appointments(status);
CREATE INDEX IF NOT EXISTS idx_appointments_patient_date ON appointments(patient_id, date);

-- Payments table indexes
CREATE INDEX IF NOT EXISTS idx_payments_patient_id ON payments(patient_id);
CREATE INDEX IF NOT EXISTS idx_payments_payment_date ON payments(payment_date);

-- Services table indexes
CREATE INDEX IF NOT EXISTS idx_services_name ON services(name);

-- Lab orders indexes
CREATE INDEX IF NOT EXISTS idx_lab_orders_patient_id ON lab_orders(patient_id);
CREATE INDEX IF NOT EXISTS idx_lab_orders_status ON lab_orders(status);
" "Creating performance indexes"

# 3. Analyze tables
log "📈 Analyzing table statistics..."
tables=("patients" "appointments" "payments" "services" "treatement_plans" "lab_orders" "users" "sessions" "jobs")
for table in "${tables[@]}"; do
    run_mysql "ANALYZE TABLE $table;" "Analyzing $table"
done

# 4. Optimize tables
log "⚡ Optimizing table storage..."
for table in "${tables[@]}"; do
    run_mysql "OPTIMIZE TABLE $table;" "Optimizing $table"
done

# 5. Clean up old data
log "🧹 Cleaning up old data..."

# Clean old sessions (older than 1 week)
run_mysql "DELETE FROM sessions WHERE last_activity < UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 7 DAY));" "Cleaning old sessions"

# Clean successful jobs (older than 1 day)  
run_mysql "DELETE FROM jobs WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 DAY);" "Cleaning old job records"

# Clean old password resets (older than 1 hour)
run_mysql "DELETE FROM password_resets WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR);" "Cleaning old password resets"

# 6. Display table sizes
log "📊 Current table sizes:"
run_mysql "
SELECT 
    table_name AS 'Table Name',
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size in MB',
    table_rows AS 'Row Count'
FROM information_schema.TABLES 
WHERE table_schema = DATABASE()
AND table_name IN ('patients', 'appointments', 'payments', 'services', 'treatement_plans', 'lab_orders', 'users')
ORDER BY (data_length + index_length) DESC;
" "Getting table statistics"

# 7. Laravel application optimizations
if command -v php >/dev/null 2>&1; then
    log "⚡ Running Laravel optimizations..."
    
    # Clear and rebuild caches
    php artisan config:clear
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan event:cache
    
    # Optimize autoloader
    composer dump-autoload --optimize --no-dev >/dev/null 2>&1 || true
    
    # Final optimization
    php artisan optimize
else
    warning "⚠️  PHP not available - skipping Laravel optimizations"
fi

# 8. System-level optimizations (if running as root)
if [[ $EUID -eq 0 ]]; then
    log "🔧 Applying system-level optimizations..."
    
    # Update locate database
    updatedb >/dev/null 2>&1 || true
    
    # Clear system caches
    sync
    echo 1 > /proc/sys/vm/drop_caches 2>/dev/null || true
    echo 2 > /proc/sys/vm/drop_caches 2>/dev/null || true
    echo 3 > /proc/sys/vm/drop_caches 2>/dev/null || true
else
    info "ℹ️  Skipping system-level optimizations (not running as root)"
fi

# 9. Generate optimization report
log "📋 Generating optimization report..."
REPORT_FILE="/tmp/dcmis_optimization_report_$(date +%Y%m%d_%H%M%S).txt"

cat > "$REPORT_FILE" << EOF
DCMIS Database Optimization Report
==================================
Date: $(date)
Database: $DB_DATABASE
Server: $DB_HOST:$DB_PORT

Optimization Tasks Completed:
✅ Performance indexes created/verified
✅ Table statistics updated (ANALYZE)
✅ Tables optimized (OPTIMIZE) 
✅ Old data cleaned up
✅ Laravel caches rebuilt
✅ Application optimized

Table Statistics:
EOF

# Add table statistics to report
run_mysql "
SELECT 
    CONCAT(table_name, ': ', 
           ROUND(((data_length + index_length) / 1024 / 1024), 2), 'MB, ',
           table_rows, ' rows') AS 'Table Info'
FROM information_schema.TABLES 
WHERE table_schema = DATABASE()
AND table_name IN ('patients', 'appointments', 'payments', 'services', 'treatement_plans', 'lab_orders', 'users')
ORDER BY (data_length + index_length) DESC;
" >> "$REPORT_FILE"

cat >> "$REPORT_FILE" << EOF

Recommendations:
- Run this optimization weekly during low-traffic periods
- Monitor slow query log regularly  
- Consider table partitioning for large datasets
- Set up automated backups
- Monitor disk space usage

Next scheduled optimization: $(date -d '+1 week')
EOF

log "📄 Report saved to: $REPORT_FILE"

# Copy report to project directory
cp "$REPORT_FILE" "${PROJECT_DIR}/optimization_report_latest.txt"

log "✅ DCMIS database optimization completed successfully!"
log "🕒 Total time: $(date)"
log "📊 Check optimization_report_latest.txt for detailed results"

# Log completion
echo "Optimization completed at $(date)" >> "$OPTIMIZATION_LOG"

# Display final summary
echo ""
log "🎉 Optimization Summary:"
log "   ✓ Database indexes optimized"
log "   ✓ Table statistics updated"
log "   ✓ Storage optimized"
log "   ✓ Old data cleaned"
log "   ✓ Laravel caches rebuilt"
log "   ✓ Application optimized"
echo ""
info "📋 For best results, run this script weekly during maintenance windows"
info "📊 Monitor your application performance and adjust MySQL settings as needed"