# DCMIS Backup & Restore System v2.0

## Overview
The DCMIS now features a comprehensive, foolproof backup and restore system designed to safely protect and recover your dental clinic's data.

## Key Features

### 🔒 **Foolproof Backup System**
- **Comprehensive Data Capture**: Backs up database, files, and configuration
- **Automatic Validation**: Each backup is verified for integrity
- **Chunked Processing**: Handles large datasets without memory issues
- **Error Recovery**: Automatic fallback mechanisms
- **Version Tracking**: Manifests track backup versions and metadata
- **Auto-cleanup**: Automatically removes old backups (configurable)

### 🛡️ **Robust Restore System**
- **Pre-restore Backup**: Automatically creates safety backup before restore
- **Validation First**: Validates backup files before attempting restore
- **Transaction Safety**: All database operations in transactions
- **Rollback Support**: Automatic rollback on failure
- **Progress Tracking**: Detailed logging and error reporting
- **File Safety**: Backs up current files before replacement

### 📊 **Smart Error Handling**
- **Critical vs Non-critical**: Distinguishes between errors that stop vs continue
- **Detailed Logging**: Comprehensive logs for troubleshooting
- **User-friendly Messages**: Clear feedback in the UI
- **Recovery Options**: Multiple fallback mechanisms

## New Backup Features

### Enhanced Backup Creation
```php
$backupService = new BackupService();
$result = $backupService->createBackup();

// Returns:
[
    'path' => '/path/to/backup.zip',
    'filename' => 'backup-2025-08-27-12-36-56.zip',
    'size' => 513856,
    'size_formatted' => '501.81 KB',
    'created_at' => '2025-08-27 12:36:57',
    'version' => '2.0',
    'tables_count' => 38,
    'checksum' => 'sha256_hash'
]
```

### Backup Validation
```php
$validation = $backupService->validateBackup($backupPath);
// Returns detailed validation info
```

## New Restore Features

### Safe Restore Process
```php
$restoreService = new RestoreService();
$result = $restoreService->validateAndRestore($backupPath);

// Returns:
[
    'success' => true,
    'message' => 'Backup restored successfully',
    'tables_restored' => 38,
    'restored_tables' => [...],
    'backup_version' => '2.0',
    'restored_at' => '2025-08-27 12:36:57'
]
```

## UI Improvements

### New Backup Interface
- **Improved Design**: Modern, intuitive interface
- **Real-time Feedback**: Loading states and progress indicators
- **Validation Button**: Test backup integrity before restore
- **Enhanced Error Display**: Clear error messages and warnings
- **Backup Details**: Shows size, creation date, and table count

### Safety Features
- **Warning Messages**: Clear warnings about data replacement
- **Confirmation Dialogs**: Multiple confirmations for destructive actions
- **Progress Indicators**: Visual feedback during operations
- **Error Recovery**: Clear instructions when things go wrong

## Technical Improvements

### Database Handling
- **Smart SQL Parsing**: Handles complex SQL with quotes, comments, and special characters
- **Dependency Ordering**: Tables restored in correct order to handle foreign keys
- **Transaction Management**: Complete operations or full rollback
- **Memory Optimization**: Chunked processing for large datasets

### File Management
- **Safe Directory Operations**: Atomic directory replacements
- **Backup on Replace**: Original files backed up before replacement
- **Storage Linking**: Automatic storage link creation
- **Permission Handling**: Proper file permissions maintained

### Error Management
- **Classified Errors**: Critical errors stop process, warnings continue
- **Detailed Logging**: All operations logged with context
- **Recovery Procedures**: Automatic rollback and recovery
- **User Communication**: Clear, actionable error messages

## Configuration

### Backup Settings (BackupService.php)
```php
private const BACKUP_VERSION = '2.0';
private const CHUNK_SIZE = 1000;           // Rows per chunk
private const MAX_BACKUP_AGE_DAYS = 30;    // Auto-cleanup threshold
```

### Restore Settings (RestoreService.php)
```php
private const CHUNK_SIZE = 500;                    // Restore chunk size
private const MAX_STATEMENT_SIZE = 1048576;        // 1MB statement limit
private const SUPPORTED_VERSIONS = ['1.0', '2.0']; // Compatible versions
```

## Security Features

### Data Protection
- **Pre-restore Snapshots**: Automatic safety backups
- **Integrity Verification**: SHA256 checksums for all backups
- **Permission Checks**: User must have backup permissions
- **Transaction Safety**: Atomic operations with rollback

### Access Control
- **Permission-based**: Requires specific backup/restore permissions
- **Audit Logging**: All operations logged with user context
- **Session Validation**: Proper authentication required

## Backup File Structure

### Version 2.0 Format
```
backup-YYYY-MM-DD-HH-MM-SS.zip
├── manifest.json          # Backup metadata and checksums
├── database.sql          # Complete database dump
├── config.json           # Application configuration
└── storage/              # All uploaded files
    ├── logos/
    ├── patient-files/
    └── ...
```

### Manifest Example
```json
{
    "version": "2.0",
    "created_at": "2025-08-27T08:06:56.903392Z",
    "laravel_version": "11.0",
    "php_version": "8.2.0",
    "database": {
        "type": "mysql",
        "name": "dcmis",
        "charset": "utf8mb4",
        "collation": "utf8mb4_unicode_ci"
    },
    "tables": {
        "users": {"row_count": 2, "backup_completed": true},
        "patients": {"row_count": 6, "backup_completed": true},
        ...
    },
    "checksums": {
        "database.sql": "sha256_hash_here"
    }
}
```

## Usage Instructions

### Creating Backups
1. Go to Settings → Backup & Restore
2. Click "Create Backup"
3. Wait for completion (shows progress)
4. Download or manage from available backups list

### Restoring Backups
1. Upload backup ZIP file
2. Click "Validate Backup" to test integrity
3. Review warnings and confirm
4. Click "Restore Backup"
5. System automatically creates safety backup
6. Restoration proceeds with full error handling

### Managing Backups
- **View Details**: See size, date, table count
- **Download**: Get backup files
- **Delete**: Remove old backups
- **Auto-cleanup**: Old backups removed automatically

## Error Recovery

### If Backup Fails
- Check disk space
- Verify database connectivity
- Check file permissions
- Review logs for specific errors

### If Restore Fails
- System automatically attempts rollback
- Pre-restore backup available for manual recovery
- Check logs for specific failure reasons
- Validate backup file integrity

## Monitoring & Logs

### Log Files
- `storage/logs/laravel.log`: All backup/restore operations
- Detailed progress tracking
- Error context and solutions
- Performance metrics

### Monitoring Points
- Backup file sizes and growth
- Restoration success rates
- Error patterns and frequency
- Storage usage trends

## Maintenance

### Regular Tasks
- Review and clean old backups
- Test restore process periodically
- Monitor disk space usage
- Update backup retention policy

### Performance Optimization
- Adjust chunk sizes for large datasets
- Optimize storage location
- Configure automatic cleanup
- Monitor memory usage during operations

## Support

### Common Issues
1. **Large Dataset Timeouts**: Increase PHP memory limit and execution time
2. **Permission Errors**: Check file system permissions
3. **Database Connection**: Verify database credentials and connectivity
4. **Storage Space**: Ensure adequate disk space for operations

### Getting Help
- Check application logs for detailed error information
- Verify system requirements and configuration
- Test with smaller datasets first
- Contact system administrator for server-level issues

---

**Version**: 2.0  
**Last Updated**: August 27, 2025  
**Compatibility**: Laravel 11+, PHP 8.2+, MySQL 8.0+