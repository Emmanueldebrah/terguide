# Deployment Guide - Brahemma Tertiary Guide

## InfinityFree Hosting Setup

### Step 1: Create InfinityFree Account

1. Visit [InfinityFree.net](https://infinityfree.net)
2. Click "Sign Up"
3. Fill in your details and create an account
4. Verify your email

### Step 2: Create a Hosting Account

1. Log in to InfinityFree
2. Click "Create New Account"
3. Choose your domain (or use a free domain)
4. Accept terms and create account
5. Wait for account activation (usually instant)

### Step 3: Access File Manager

1. Log in to InfinityFree control panel
2. Click "File Manager"
3. Navigate to the `htdocs` folder
4. This is your public root directory

### Step 4: Upload Files

#### Option A: Using File Manager
1. Click "Upload" in File Manager
2. Select all files from your local `brahemma_tertiary_guide` folder
3. Upload to `htdocs`

#### Option B: Using FTP
1. Get FTP credentials from InfinityFree control panel
2. Use an FTP client (FileZilla, WinSCP, etc.)
3. Connect to your FTP server
4. Upload files to `htdocs` folder

### Step 5: Create Database

1. In InfinityFree control panel, click "MySQL Manager"
2. Create a new database:
   - Database name: `if0_41934054_tguide`
   - Username: `if0_41934054`
   - Password: (set a strong password)
3. Click "Create"

### Step 6: Import Database Schema

1. In MySQL Manager, click "phpMyAdmin"
2. Select your database
3. Click "Import"
4. Choose `database.sql` file
5. Click "Go"
6. Then import `insert_data.sql` the same way

### Step 7: Configure Database Connection

1. Edit `includes/db.php`
2. Update credentials:
   ```php
   $host = "sql208.infinityfree.com";
   $user = "if0_41934054";
   $password = "YOUR_DATABASE_PASSWORD";
   $database = "if0_41934054_tguide";
   ```
3. Save and upload

### Step 8: Set Up Domain

1. In InfinityFree control panel, click "Domains"
2. Add your domain: `brahemmatertiaryguide.kesug.com`
3. Point domain to your hosting account
4. Wait for DNS propagation (up to 24 hours)

### Step 9: Test Installation

1. Visit your domain in a browser
2. Test all pages:
   - Homepage
   - Universities
   - Courses
   - Cut-off Points
   - Comparison
   - Career Guidance
   - Contact
3. Test admin login: `/admin/login.php`

## File Permissions

Set proper permissions for security:

```
Files: 644 (rw-r--r--)
Directories: 755 (rwxr-xr-x)
```

Most hosting providers handle this automatically.

## SSL Certificate

InfinityFree provides free SSL certificates:

1. In control panel, click "SSL"
2. Enable SSL for your domain
3. Wait for certificate installation
4. Update all URLs to use HTTPS

## Performance Optimization

### Enable Caching
Add to `.htaccess`:
```apache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
</IfModule>
```

### Compress Content
Add to `.htaccess`:
```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/javascript
</IfModule>
```

## Backup Strategy

### Regular Backups

1. **Database Backups**
   - Use phpMyAdmin to export database weekly
   - Save to secure location

2. **File Backups**
   - Download all files monthly
   - Keep version history

### Backup Schedule
- Daily: Database (automatic if available)
- Weekly: Manual database export
- Monthly: Full file backup

## Maintenance

### Update Content
- Update cut-off points annually
- Add new courses regularly
- Update university information
- Review and update blog posts

### Monitor Performance
- Check page load times
- Monitor database size
- Review error logs
- Check server uptime

### Security Updates
- Keep PHP updated
- Use strong passwords
- Regular security audits
- Monitor for suspicious activity

## Troubleshooting

### 500 Internal Server Error
1. Check error logs in File Manager
2. Verify database connection
3. Check file permissions
4. Contact InfinityFree support

### Database Connection Failed
1. Verify credentials in `db.php`
2. Check database exists
3. Verify username and password
4. Check database host

### Pages Not Loading
1. Check file uploads completed
2. Verify file permissions
3. Clear browser cache
4. Check domain DNS settings

### Admin Login Not Working
1. Verify admin account in database
2. Check password hash
3. Clear cookies
4. Try incognito/private browsing

## Contact InfinityFree Support

- **Email**: support@infinityfree.net
- **Forum**: forum.infinityfree.net
- **Ticket System**: Available in control panel

## Additional Resources

- [InfinityFree Documentation](https://infinityfree.net/support)
- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [HTML/CSS/JavaScript MDN](https://developer.mozilla.org/)

## Post-Deployment Checklist

- [ ] Database created and populated
- [ ] Files uploaded to hosting
- [ ] Database credentials configured
- [ ] Domain pointing to hosting
- [ ] SSL certificate installed
- [ ] Homepage loads correctly
- [ ] All pages accessible
- [ ] Admin login works
- [ ] Contact form functional
- [ ] Mobile responsive
- [ ] Performance optimized
- [ ] Backups scheduled

---

**Deployment Date**: [Date]
**Deployed By**: [Your Name]
**Version**: 1.0.0
