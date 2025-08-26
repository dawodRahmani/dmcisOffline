-- DCMIS Database Optimization Script
-- Run this script to optimize database performance for production

-- ============================================
-- Performance Indexes (if not already created by migrations)
-- ============================================

-- Patients table indexes
CREATE INDEX IF NOT EXISTS idx_patients_phone ON patients(phone);
CREATE INDEX IF NOT EXISTS idx_patients_email ON patients(email);
CREATE INDEX IF NOT EXISTS idx_patients_created_at ON patients(created_at);
CREATE INDEX IF NOT EXISTS idx_patients_updated_at ON patients(updated_at);
CREATE INDEX IF NOT EXISTS idx_patients_deleted_at ON patients(deleted_at);

-- Appointments table indexes
CREATE INDEX IF NOT EXISTS idx_appointments_patient_id ON appointments(patient_id);
CREATE INDEX IF NOT EXISTS idx_appointments_service_id ON appointments(service_id);
CREATE INDEX IF NOT EXISTS idx_appointments_user_id ON appointments(user_id);
CREATE INDEX IF NOT EXISTS idx_appointments_date ON appointments(date);
CREATE INDEX IF NOT EXISTS idx_appointments_time ON appointments(time);
CREATE INDEX IF NOT EXISTS idx_appointments_status ON appointments(status);
CREATE INDEX IF NOT EXISTS idx_appointments_created_at ON appointments(created_at);

-- Payments table indexes
CREATE INDEX IF NOT EXISTS idx_payments_patient_id ON payments(patient_id);
CREATE INDEX IF NOT EXISTS idx_payments_payment_date ON payments(payment_date);
CREATE INDEX IF NOT EXISTS idx_payments_payment_method ON payments(payment_method);
CREATE INDEX IF NOT EXISTS idx_payments_created_at ON payments(created_at);

-- Services table indexes
CREATE INDEX IF NOT EXISTS idx_services_name ON services(name);
CREATE INDEX IF NOT EXISTS idx_services_price ON services(price);
CREATE INDEX IF NOT EXISTS idx_services_created_at ON services(created_at);

-- Treatment plans indexes
CREATE INDEX IF NOT EXISTS idx_treatement_plans_patient_id ON treatement_plans(patient_id);
CREATE INDEX IF NOT EXISTS idx_treatement_plans_created_at ON treatement_plans(created_at);
CREATE INDEX IF NOT EXISTS idx_treatement_plan_items_plan_id ON treatement_plan_items(treatement_plan_id);
CREATE INDEX IF NOT EXISTS idx_treatement_plan_items_service_id ON treatement_plan_items(service_id);

-- Lab orders indexes
CREATE INDEX IF NOT EXISTS idx_lab_orders_patient_id ON lab_orders(patient_id);
CREATE INDEX IF NOT EXISTS idx_lab_orders_laboratory_id ON lab_orders(laboratory_id);
CREATE INDEX IF NOT EXISTS idx_lab_orders_due_date ON lab_orders(due_date);
CREATE INDEX IF NOT EXISTS idx_lab_orders_status ON lab_orders(status);
CREATE INDEX IF NOT EXISTS idx_lab_orders_created_at ON lab_orders(created_at);

-- Users table indexes
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
CREATE INDEX IF NOT EXISTS idx_users_created_at ON users(created_at);
CREATE INDEX IF NOT EXISTS idx_users_deleted_at ON users(deleted_at);

-- Sessions table indexes (for better session performance)
CREATE INDEX IF NOT EXISTS idx_sessions_user_id ON sessions(user_id);
CREATE INDEX IF NOT EXISTS idx_sessions_last_activity ON sessions(last_activity);

-- Jobs table indexes (for better queue performance)
CREATE INDEX IF NOT EXISTS idx_jobs_queue ON jobs(queue);
CREATE INDEX IF NOT EXISTS idx_jobs_available_at ON jobs(available_at);
CREATE INDEX IF NOT EXISTS idx_jobs_reserved_at ON jobs(reserved_at);

-- Failed jobs table indexes
CREATE INDEX IF NOT EXISTS idx_failed_jobs_uuid ON failed_jobs(uuid);
CREATE INDEX IF NOT EXISTS idx_failed_jobs_failed_at ON failed_jobs(failed_at);

-- ============================================
-- Composite Indexes for Complex Queries
-- ============================================

-- Appointments by patient and date range
CREATE INDEX IF NOT EXISTS idx_appointments_patient_date ON appointments(patient_id, date);

-- Appointments by status and date
CREATE INDEX IF NOT EXISTS idx_appointments_status_date ON appointments(status, date);

-- Payments by patient and date range
CREATE INDEX IF NOT EXISTS idx_payments_patient_date ON payments(patient_id, payment_date);

-- Lab orders by laboratory and status
CREATE INDEX IF NOT EXISTS idx_lab_orders_lab_status ON lab_orders(laboratory_id, status);

-- ============================================
-- Database Configuration Optimization
-- ============================================

-- Optimize MySQL settings for better performance
SET GLOBAL innodb_buffer_pool_size = 1073741824; -- 1GB, adjust based on available RAM
SET GLOBAL innodb_log_file_size = 268435456; -- 256MB
SET GLOBAL innodb_log_buffer_size = 67108864; -- 64MB
SET GLOBAL innodb_flush_log_at_trx_commit = 2; -- Better performance, slightly less durability
SET GLOBAL innodb_flush_method = O_DIRECT; -- Avoid double buffering
SET GLOBAL innodb_file_per_table = ON; -- Better space management
SET GLOBAL innodb_adaptive_hash_index = ON; -- Enable adaptive hash index
SET GLOBAL innodb_thread_concurrency = 0; -- Let InnoDB decide
SET GLOBAL innodb_read_io_threads = 4;
SET GLOBAL innodb_write_io_threads = 4;

-- Query cache optimization (if supported)
SET GLOBAL query_cache_type = ON;
SET GLOBAL query_cache_size = 67108864; -- 64MB

-- Connection and timeout settings
SET GLOBAL max_connections = 200;
SET GLOBAL connect_timeout = 30;
SET GLOBAL wait_timeout = 600;
SET GLOBAL interactive_timeout = 600;

-- MyISAM settings (if any MyISAM tables exist)
SET GLOBAL key_buffer_size = 134217728; -- 128MB

-- ============================================
-- Maintenance Commands
-- ============================================

-- Analyze tables to update statistics
ANALYZE TABLE patients;
ANALYZE TABLE appointments;
ANALYZE TABLE payments;
ANALYZE TABLE services;
ANALYZE TABLE treatement_plans;
ANALYZE TABLE treatement_plan_items;
ANALYZE TABLE lab_orders;
ANALYZE TABLE laboratories;
ANALYZE TABLE users;
ANALYZE TABLE sessions;
ANALYZE TABLE jobs;

-- Optimize tables to defragment and reclaim space
OPTIMIZE TABLE patients;
OPTIMIZE TABLE appointments;
OPTIMIZE TABLE payments;
OPTIMIZE TABLE services;
OPTIMIZE TABLE treatement_plans;
OPTIMIZE TABLE treatement_plan_items;
OPTIMIZE TABLE lab_orders;
OPTIMIZE TABLE laboratories;
OPTIMIZE TABLE users;
OPTIMIZE TABLE sessions;
OPTIMIZE TABLE jobs;

-- ============================================
-- Data Cleanup (run periodically)
-- ============================================

-- Clean up old sessions (older than 1 week)
DELETE FROM sessions WHERE last_activity < UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 7 DAY));

-- Clean up successful jobs (older than 1 day)
DELETE FROM jobs WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 DAY);

-- Clean up old password resets (older than 1 hour)
DELETE FROM password_resets WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR);

-- Clean up old notifications (older than 30 days)
DELETE FROM notifications WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);

-- ============================================
-- Performance Monitoring Queries
-- ============================================

-- Check table sizes
SELECT 
    table_name AS 'Table Name',
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size in MB'
FROM information_schema.TABLES 
WHERE table_schema = DATABASE()
ORDER BY (data_length + index_length) DESC;

-- Check index usage
SELECT 
    t.table_name,
    t.table_rows,
    s.index_name,
    s.cardinality,
    s.seq_in_index,
    s.column_name
FROM information_schema.TABLES t
LEFT JOIN information_schema.STATISTICS s ON t.table_name = s.table_name
WHERE t.table_schema = DATABASE()
AND t.table_name IN ('patients', 'appointments', 'payments', 'services', 'treatement_plans', 'lab_orders', 'users')
ORDER BY t.table_name, s.seq_in_index;

-- Check for tables without primary keys
SELECT table_schema, table_name
FROM information_schema.tables
WHERE table_schema = DATABASE()
AND table_name NOT IN (
    SELECT table_name
    FROM information_schema.table_constraints
    WHERE constraint_type = 'PRIMARY KEY'
    AND table_schema = DATABASE()
);

-- Show current MySQL configuration
SHOW VARIABLES LIKE 'innodb%';
SHOW VARIABLES LIKE 'query_cache%';
SHOW VARIABLES LIKE 'max_connections';

-- ============================================
-- Notes for Production DBA
-- ============================================

/*
1. Run ANALYZE and OPTIMIZE commands during maintenance windows
2. Monitor slow query log regularly
3. Adjust innodb_buffer_pool_size based on available RAM (recommended: 70-80% of total RAM)
4. Set up automated backup schedule
5. Monitor disk space usage
6. Consider partitioning for large tables (patients, appointments) if needed
7. Set up monitoring for:
   - Connection count
   - Query performance
   - Buffer pool hit ratio
   - Disk I/O usage
8. Regularly update table statistics during low-traffic periods
*/