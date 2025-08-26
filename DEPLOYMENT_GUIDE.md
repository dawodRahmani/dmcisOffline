# DCMIS Production Deployment Guide

This guide provides step-by-step instructions for deploying the Dental Clinic Management Information System (DCMIS) to a production environment.

## 📋 Prerequisites

### Server Requirements
- **OS**: Ubuntu 20.04 LTS or newer (recommended)
- **RAM**: Minimum 2GB, recommended 4GB+
- **Storage**: Minimum 10GB free space
- **CPU**: 2+ cores recommended

### Software Requirements
- PHP 8.2 or higher
- Composer 2.x
- Node.js 18+ and npm
- MySQL 8.0+ or MariaDB 10.6+
- Redis (recommended for caching and queues)
- Nginx (recommended web server)
- Supervisor (for queue management)
- Git

## 🚀 Deployment Steps

### 1. Server Setup

```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Install PHP and required extensions
sudo apt install php8.2-fpm php8.2-mysql php8.2-redis php8.2-xml php8.2-curl php8.2-gd php8.2-mbstring php8.2-zip php8.2-intl php8.2-bcmath -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs

# Install MySQL
sudo apt install mysql-server -y
sudo mysql_secure_installation

# Install Redis
sudo apt install redis-server -y

# Install Nginx
sudo apt install nginx -y

# Install Supervisor
sudo apt install supervisor -y
```

### 2. Database Setup

```bash
# Log into MySQL as root
sudo mysql -u root -p

# Create database and user
CREATE DATABASE dcmis_production CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'dcmis_user'@'localhost' IDENTIFIED BY 'your_secure_password_here';
GRANT ALL PRIVILEGES ON dcmis_production.* TO 'dcmis_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Application Deployment

```bash
# Navigate to web directory
cd /var/www

# Clone repository (replace with your actual repository)
sudo git clone https://github.com/your-username/dcmis.git
sudo chown -R www-data:www-data dcmis
cd dcmis

# Copy production environment file
sudo cp .env.production .env
```

### 4. Configure Environment

Edit the `.env` file with your production settings:

```bash
sudo nano .env
```

Update these critical values:
- `APP_NAME="Dental Clinic Management Information System"`
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://yourdomain.com`
- `DB_DATABASE=dcmis_production`
- `DB_USERNAME=dcmis_user`
- `DB_PASSWORD=your_secure_password_here`
- Configure mail settings
- Set up Redis connection
- Update domain-specific settings

### 5. Run Deployment Script

```bash
# Make deployment script executable
sudo chmod +x deploy.sh

# Run deployment
sudo ./deploy.sh
```

The deployment script will:
- Install PHP dependencies
- Install and build frontend assets
- Generate application key
- Run database migrations
- Create storage symlinks
- Optimize application for production
- Set proper file permissions

### 6. Web Server Configuration

```bash
# Copy Nginx configuration
sudo cp nginx.conf /etc/nginx/sites-available/dcmis
sudo ln -s /etc/nginx/sites-available/dcmis /etc/nginx/sites-enabled/

# Remove default site
sudo rm /etc/nginx/sites-enabled/default

# Update server name and SSL paths in configuration
sudo nano /etc/nginx/sites-available/dcmis

# Test Nginx configuration
sudo nginx -t

# Restart Nginx
sudo systemctl restart nginx
```

### 7. SSL Certificate Setup

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx -y

# Obtain SSL certificate
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Verify SSL renewal
sudo certbot renew --dry-run
```

### 8. Queue Management Setup

```bash
# Copy Supervisor configuration
sudo cp supervisor-dcmis.conf /etc/supervisor/conf.d/

# Update Supervisor
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start dcmis:*

# Check status
sudo supervisorctl status
```

### 9. Backup System Setup

```bash
# Make backup script executable
sudo chmod +x backup.sh

# Create backup directory
sudo mkdir -p /var/backups/dcmis
sudo chown www-data:www-data /var/backups/dcmis

# Set up automated daily backups
sudo crontab -e

# Add this line for daily backups at 2 AM
0 2 * * * /var/www/dcmis/backup.sh > /var/log/dcmis_backup.log 2>&1
```

### 10. Database Optimization

```bash
# Make optimization script executable
sudo chmod +x optimize-database.sh

# Run initial optimization
sudo ./optimize-database.sh

# Set up weekly optimization (Sundays at 3 AM)
sudo crontab -e

# Add this line
0 3 * * 0 /var/www/dcmis/optimize-database.sh > /var/log/dcmis_optimization.log 2>&1
```

## 🔒 Security Hardening

### Firewall Configuration

```bash
# Enable UFW
sudo ufw enable

# Allow SSH
sudo ufw allow ssh

# Allow HTTP and HTTPS
sudo ufw allow 80
sudo ufw allow 443

# Check status
sudo ufw status
```

### File Permissions

```bash
# Set proper ownership
sudo chown -R www-data:www-data /var/www/dcmis

# Set directory permissions
sudo find /var/www/dcmis -type d -exec chmod 755 {} \;

# Set file permissions
sudo find /var/www/dcmis -type f -exec chmod 644 {} \;

# Set special permissions for storage and bootstrap
sudo chmod -R 775 /var/www/dcmis/storage
sudo chmod -R 775 /var/www/dcmis/bootstrap/cache
```

### Additional Security

```bash
# Hide server information
echo "server_tokens off;" | sudo tee -a /etc/nginx/nginx.conf

# Restart services
sudo systemctl restart nginx php8.2-fpm
```

## 📊 Monitoring and Maintenance

### Log Files to Monitor

- Application logs: `storage/logs/laravel.log`
- Nginx access: `/var/log/nginx/dcmis_access.log`
- Nginx errors: `/var/log/nginx/dcmis_error.log`
- Queue workers: `storage/logs/queue-worker.log`
- Backup logs: `/var/log/dcmis_backup.log`

### Regular Maintenance Tasks

1. **Daily**: Monitor logs and application performance
2. **Weekly**: Run database optimization
3. **Monthly**: Update system packages and review security
4. **Quarterly**: Review and rotate backup archives

### Health Check Commands

```bash
# Check application status
php artisan about

# Check queue workers
sudo supervisorctl status dcmis:*

# Check database connection
php artisan tinker
# Then run: DB::connection()->getPdo();

# Check cache status
php artisan cache:clear
redis-cli ping

# Check storage permissions
ls -la storage/
```

## 🆘 Troubleshooting

### Common Issues

1. **500 Internal Server Error**
   - Check `storage/logs/laravel.log`
   - Verify file permissions
   - Check `.env` configuration

2. **Queue Jobs Not Processing**
   - Check Supervisor status: `sudo supervisorctl status`
   - Restart workers: `sudo supervisorctl restart dcmis:*`

3. **Database Connection Issues**
   - Verify credentials in `.env`
   - Check MySQL service: `sudo systemctl status mysql`

4. **Permission Denied Errors**
   - Reset permissions: See File Permissions section above

### Emergency Procedures

1. **Application Rollback**
   ```bash
   cd /var/www/dcmis
   git checkout previous_stable_commit
   ./deploy.sh
   ```

2. **Database Restore**
   ```bash
   # Extract and restore from backup
   ./restore.sh /var/backups/dcmis/backup_file.tar.gz
   ```

## 📞 Support

For technical support or issues:
1. Check application logs first
2. Review this deployment guide
3. Consult Laravel documentation
4. Contact system administrator

---

**Last Updated**: $(date)  
**Version**: 1.0  
**Environment**: Production