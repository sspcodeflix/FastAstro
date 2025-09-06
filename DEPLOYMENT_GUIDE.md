# FastAstro Chat - Deployment Guide

## 🚀 Quick Deployment Guide

This guide will help you deploy your FastAstro Chat application to your web server in minutes.

---

## 📋 Prerequisites

- Web server with PHP 7.4 or higher
- Apache/Nginx web server
- Domain name or subdomain
- FTP/SFTP access or cPanel file manager

---

## 📁 File Structure

Your application should have the following structure:
```
FastAstro/
├── index.php              # Main application file
├── assets/
│   ├── css/
│   │   └── style.css      # Custom styles
│   └── js/
│       └── script.js      # JavaScript functionality
├── DEPLOYMENT_GUIDE.md    # This guide
└── .htaccess             # Apache configuration (optional)
```

---

## 🌐 Deployment Methods

### Method 1: cPanel File Manager (Recommended for Beginners)

1. **Login to cPanel**
   - Access your hosting provider's cPanel
   - Navigate to "File Manager"

2. **Navigate to Public Directory**
   - Go to `public_html` (or your domain's document root)
   - Create a subdirectory if needed (e.g., `public_html/chat/`)

3. **Upload Files**
   - Upload all files maintaining the folder structure
   - Ensure `index.php` is in the root of your chosen directory

4. **Set Permissions**
   - Set folder permissions to `755`
   - Set file permissions to `644`

5. **Test Your Installation**
   - Visit: `https://yourdomain.com/` (or `/chat/` if in subdirectory)

### Method 2: FTP/SFTP Upload

1. **Connect to Your Server**
   ```bash
   # Using FileZilla or similar FTP client
   Host: ftp.yourdomain.com
   Username: your_ftp_username
   Password: your_ftp_password
   Port: 21 (FTP) or 22 (SFTP)
   ```

2. **Upload Files**
   - Navigate to `public_html` or your domain's document root
   - Upload all files and folders
   - Maintain the exact folder structure

3. **Set Correct Permissions**
   ```bash
   # Via SSH (if available)
   chmod 755 assets/ assets/css/ assets/js/
   chmod 644 index.php assets/css/style.css assets/js/script.js
   ```

### Method 3: Git Deployment (Advanced)

1. **SSH into Your Server**
   ```bash
   ssh username@yourdomain.com
   cd public_html
   ```

2. **Clone Repository**
   ```bash
   git clone https://github.com/yourusername/fastastro-chat.git .
   # OR if you have the files locally
   git init
   git add .
   git commit -m "Initial FastAstro Chat deployment"
   ```

3. **Set Permissions**
   ```bash
   find . -type d -exec chmod 755 {} \;
   find . -type f -exec chmod 644 {} \;
   ```

---

## ⚙️ Server Configuration

### Apache Configuration (.htaccess)

Create a `.htaccess` file in your root directory:

```apache
# FastAstro Chat .htaccess Configuration

# Enable rewrite engine
RewriteEngine On

# Security Headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options SAMEORIGIN
Header always set X-XSS-Protection "1; mode=block"
Header always set Referrer-Policy "strict-origin-when-cross-origin"

# Cache Control for Static Assets
<FilesMatch "\.(css|js|png|jpg|jpeg|gif|ico|svg)$">
    ExpiresActive On
    ExpiresDefault "access plus 1 month"
    Header set Cache-Control "public, immutable"
</FilesMatch>

# Gzip Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>

# Redirect to HTTPS (uncomment if needed)
# RewriteCond %{HTTPS} off
# RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Custom Error Pages (optional)
# ErrorDocument 404 /404.html
# ErrorDocument 500 /500.html
```

### Nginx Configuration

Add this to your Nginx server block:

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /path/to/your/public_html;
    index index.php index.html;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;

    # PHP handling
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    # Static files caching
    location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1M;
        add_header Cache-Control "public, immutable";
    }

    # Gzip compression
    gzip on;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml application/xml+rss text/javascript;
}
```

---

## 🔧 Customization Options

### 1. Change Chat Service

To use a different chat service, edit `index.php`:

```php
<!-- Replace this iframe -->
<iframe
    src="https://your-new-chat-service.com/embed"
    style="width: 100%; height: 100%; min-height: 700px; border: none;"
    frameborder="0"
    allow="microphone"
    title="FastAstro Chat Assistant">
</iframe>
```

### 2. Update Branding

Edit these sections in `index.php`:
- `$page_title` variable (line 4)
- Navbar brand text (line 18)
- Hero section title and description (lines 45-47)
- Footer text (line 149)

### 3. Modify Colors and Styling

Edit `assets/css/style.css`:
- Update CSS variables in `:root` section (lines 3-15)
- Modify gradient colors
- Change font families

### 4. Add Custom Features

Edit `assets/js/script.js` to add:
- Custom animations
- Additional interactive features
- Analytics tracking
- Contact forms

---

## 🔍 Testing Your Deployment

### 1. Basic Functionality Test
- [ ] Website loads correctly
- [ ] Navigation works smoothly
- [ ] Chat iframe loads
- [ ] Responsive design works on mobile
- [ ] All buttons and links function

### 2. Performance Testing Tools
- **Google PageSpeed Insights**: https://pagespeed.web.dev/
- **GTmetrix**: https://gtmetrix.com/
- **WebPageTest**: https://www.webpagetest.org/

### 3. Browser Compatibility
Test in:
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)
- [ ] Mobile browsers

---

## 🚨 Troubleshooting

### Common Issues and Solutions

#### 1. **Website Shows 500 Internal Server Error**
```bash
# Check PHP error logs
tail -f /path/to/php/error.log

# Common causes:
- PHP version too old (requires 7.4+)
- Incorrect file permissions
- Corrupted .htaccess file
```

#### 2. **CSS/JS Files Not Loading**
```bash
# Check file permissions
ls -la assets/css/style.css
ls -la assets/js/script.js

# Should show: -rw-r--r--
```

#### 3. **Chat Iframe Not Loading**
- Check if your server allows iframe embedding
- Verify the chat service URL is accessible
- Check browser console for security errors

#### 4. **Mobile Layout Issues**
- Clear browser cache
- Test with different devices
- Validate CSS media queries

#### 5. **HTTPS Certificate Issues**
```bash
# Test SSL certificate
openssl s_client -connect yourdomain.com:443

# Check certificate validity
curl -I https://yourdomain.com
```

---

## 🔐 Security Considerations

### 1. Regular Updates
- Keep PHP updated
- Monitor security advisories
- Update Bootstrap and dependencies

### 2. Backup Strategy
```bash
# Create backup script
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
tar -czf "fastastro_backup_$DATE.tar.gz" /path/to/fastastro/
```

### 3. Security Headers
Ensure your `.htaccess` or Nginx config includes:
- X-Content-Type-Options
- X-Frame-Options
- X-XSS-Protection
- Content Security Policy (CSP)

---

## 📈 Performance Optimization

### 1. Enable Caching
```apache
# Add to .htaccess
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 1 year"
    ExpiresByType application/javascript "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
</IfModule>
```

### 2. Optimize Images
- Use WebP format when possible
- Compress images before upload
- Implement lazy loading

### 3. Minify Resources
```bash
# Minify CSS and JS (optional)
npm install -g clean-css-cli uglify-js
cleancss -o assets/css/style.min.css assets/css/style.css
uglifyjs assets/js/script.js -o assets/js/script.min.js
```

---

## 📞 Support and Maintenance

### Getting Help
- Check server error logs first
- Test in different browsers
- Validate HTML/CSS syntax
- Check network connectivity

### Regular Maintenance
- [ ] Monitor server resources
- [ ] Check for broken links
- [ ] Update dependencies
- [ ] Review security logs
- [ ] Backup data regularly

---

## 🎉 Congratulations!

Your FastAstro Chat application is now successfully deployed! 

### Next Steps:
1. Share your chat application URL
2. Monitor user engagement
3. Customize further based on feedback
4. Consider adding analytics
5. Plan for scaling if needed

### Quick Links:
- **Your Live Site**: https://yourdomain.com
- **Admin Panel**: Check your hosting provider
- **Analytics**: Set up Google Analytics if desired

---

*Built with ❤️ using PHP, Bootstrap, and modern web technologies.*

**Need help?** Create an issue in your repository or contact your hosting provider's support team.