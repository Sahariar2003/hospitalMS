# Production Deployment Checklist

## Pre-Deployment Checklist

### Environment Setup
- [ ] Server requirements met (PHP 8.0+, MySQL 5.7+, Composer)
- [ ] Database server configured and accessible
- [ ] SSL certificates installed and configured
- [ ] Domain name pointed to server
- [ ] Backup strategy in place
- [ ] Monitoring tools configured

### Security Configuration
- [ ] Firewall rules configured
- [ ] Database user with limited privileges created
- [ ] SSL/TLS certificates active
- [ ] Environment variables secured
- [ ] File permissions set correctly
- [ ] Error reporting disabled in production

### Application Setup
- [ ] Dependencies installed (`composer install --no-dev`)
- [ ] Frontend assets compiled (`npm run production`)
- [ ] Environment file configured (`.env`)
- [ ] Application key generated
- [ ] Database migrations run
- [ ] Production data seeded
- [ ] Storage linked
- [ ] Caches optimized
- [ ] Routes cached

## Post-Deployment Checklist

### Verification
- [ ] Application loads correctly in browser
- [ ] Login functionality works
- [ ] Database connections working
- [ ] File uploads working
- [ ] Email sending configured
- [ ] Error pages display correctly
- [ ] Performance acceptable

### Monitoring & Maintenance
- [ ] Application monitoring set up
- [ ] Error logging configured
- [ ] Database backup schedule set
- [ ] File backup schedule set
- [ ] Security scanning enabled
- [ ] Uptime monitoring configured

### Documentation & Training
- [ ] Admin documentation provided
- [ ] User training completed
- [ ] Support contact information available
- [ ] Emergency procedures documented
- [ ] Backup procedures documented

## Security Best Practices

### Database Security
```sql
-- Create dedicated database user
CREATE USER 'hms_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT SELECT, INSERT, UPDATE, DELETE ON hms.* TO 'hms_user'@'localhost';
FLUSH PRIVILEGES;
```

### File Permissions
```bash
# Secure sensitive files
chmod 600 .env
chmod 644 config/app.php

# Secure writable directories
chmod 755 storage/
chmod 755 bootstrap/cache/
```

### Web Server Configuration

#### Apache VirtualHost
```apache
<VirtualHost *:443>
    ServerName your-domain.com
    DocumentRoot /var/www/hospitalMS/public
    
    SSLEngine on
    SSLCertificateFile /path/to/certificate.crt
    SSLCertificateKeyFile /path/to/private.key
    
    <Directory /var/www/hospitalMS>
        AllowOverride All
        Require all granted
    </Directory>
    
    # Security headers
    Header always set X-Frame-Options DENY
    Header always set X-Content-Type-Options nosniff
    Header always set X-XSS-Protection "1; mode=block"
</VirtualHost>
```

#### Nginx Server Block
```nginx
server {
    listen 443 ssl http2;
    server_name your-domain.com;
    root /var/www/hospitalMS/public;
    index index.php;
    
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;
    
    # Security headers
    add_header X-Frame-Options DENY;
    add_header X-Content-Type-Options nosniff;
    add_header X-XSS-Protection "1; mode=block";
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
    }
    
    # Block access to sensitive files
    location ~ /\. {
        deny all;
    }
    
    location ~ /(\.env|composer\.(json|lock)) {
        deny all;
    }
}
```

## Monitoring Setup

### Application Monitoring
- Use tools like New Relic, DataDog, or Laravel Telescope
- Set up uptime monitoring (Pingdom, UptimeRobot)
- Configure error alerting
- Monitor database performance
- Track key metrics (response time, error rates)

### Log Management
```bash
# Configure log rotation
# /etc/logrotate.d/hospitalms
/var/www/hospitalMS/storage/logs/*.log {
    daily
    missingok
    rotate 30
    compress
    notifempty
    create 644 www-data www-data
    postrotate
        systemctl reload php8.0-fpm
    endscript
}
```

## Backup Strategy

### Database Backups
```bash
# Daily backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u hms_user -p hms | gzip > /backups/db_backup_$DATE.sql.gz
find /backups -name "db_backup_*.sql.gz" -mtime +30 -delete
```

### File Backups
```bash
# Weekly file backup
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
tar -czf /backups/files_backup_$DATE.tar.gz \
    /var/www/hospitalMS/storage/app \
    /var/www/hospitalMS/public/uploads
find /backups -name "files_backup_*.tar.gz" -mtime +90 -delete
```

## Performance Optimization

### Caching Strategy
- Enable Redis for session storage
- Configure OPcache for PHP
- Use CDN for static assets
- Enable Gzip compression
- Implement database query caching

### Database Optimization
```sql
-- Add indexes for better performance
CREATE INDEX idx_patients_email ON patients(email);
CREATE INDEX idx_appointments_date ON appointments(appointment_date);
CREATE INDEX idx_appointments_doctor ON appointments(doctor_id);
```

## Emergency Procedures

### Application Down
1. Check server status and logs
2. Verify database connectivity
3. Check disk space and memory
4. Restart services if needed
5. Implement temporary maintenance page

### Data Recovery
1. Restore from latest database backup
2. Restore file uploads from backup
3. Verify data integrity
4. Test all functionality
5. Monitor for issues

### Security Incident
1. Identify and contain the breach
2. Assess damage and scope
3. Notify stakeholders
4. Implement fixes
5. Document and learn from incident

## Contact Information

### Support Team
- **Technical Lead**: [Name] - [Email] - [Phone]
- **System Administrator**: [Name] - [Email] - [Phone]
- **Database Administrator**: [Name] - [Email] - [Phone]

### Emergency Contacts
- **Hosting Provider**: [Provider] - [Support Number]
- **Database Support**: [Provider] - [Support Number]
- **Security Team**: [Team] - [Hotline]

## Compliance Checklist

### Data Protection (GDPR/HIPAA)
- [ ] Data encryption at rest and in transit
- [ ] Access logging and auditing
- [ ] Data retention policies implemented
- [ ] Patient consent management
- [ ] Data breach notification procedures

### Accessibility
- [ ] WCAG 2.1 AA compliance
- [ ] Mobile responsive design
- [ ] Keyboard navigation support
- [ ] Screen reader compatibility
- [ ] Color contrast requirements met

---
**Last Updated**: December 23, 2025
**Version**: 1.0.0
**Next Review**: January 23, 2026
