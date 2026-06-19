# Deployment Instructions

## Quick Start

1. **Download Repository**
   - Clone or download as ZIP from GitHub

2. **Upload to Hosting**
   - Extract files to your hosting account's public_html or www directory
   - Use FTP or File Manager

3. **Set Permissions**
   ```bash
   chmod -R 755 uploads/
   chmod -R 755 logs/
   chmod -R 755 config/
   ```

4. **Run Installation**
   - Visit: `https://yourdomain.com/install.php`
   - Follow the wizard steps
   - Complete setup

5. **Post Installation**
   - Delete `install.php` file
   - Update `config.php` if needed
   - Set up email (SMTP)
   - Update crypto wallet addresses

## Directory Structure

```
oryzenx/
├── admin/              # Admin panel
├── api/                # REST API endpoints
├── user/               # User dashboard
├── assets/             # CSS, JS, Images
├── includes/           # PHP classes and functions
├── uploads/            # User uploads
├── logs/               # Application logs
├── config.php          # Configuration
├── install.php         # Installation wizard
├── index.php           # Homepage
├── login.php           # Login page
├── register.php        # Registration page
├── blog.php            # Blog listing
├── blog-post.php       # Blog post view
├── search.php          # Search page
├── contact.php         # Contact page
├── .htaccess           # Apache configuration
└── database.sql        # Database schema
```

## Key Features Implemented

✅ **Core System**
- Installation wizard with system checks
- Database schema with all tables
- User authentication and authorization
- Session management
- CSRF & XSS protection
- SQL injection prevention

✅ **Domain System**
- Browse domains
- Make offers (min $150)
- Domain management
- Featured domains
- Quality ratings

✅ **Blog System**
- Create/edit/delete posts
- Multi-language support (EN/BN)
- Rich text editor ready
- Like/Love reactions
- Search functionality

✅ **Payment System**
- Crypto wallets (USDT, TRX, TRC20)
- Payment tracking
- Admin approval workflow
- Payment status tracking

✅ **User System**
- Registration and login
- Profile management
- Password reset
- Notifications
- Activity tracking

✅ **Admin Panel**
- Dashboard with statistics
- User management
- Domain management
- Blog management
- Payment management
- Offer management
- Contact messages
- Settings
- Activity logs

✅ **Frontend**
- Responsive design
- Mobile-friendly
- Glassmorphism UI
- Smooth animations
- Search functionality
- Contact form

## Configuration

Edit `config.php`:
```php
define("DB_HOST", "localhost");
define("DB_NAME", "oryzenx_db");
define("DB_USER", "your_user");
define("DB_PASS", "your_password");
define("SITE_URL", "https://yourdomain.com");
```

## Admin Access

- URL: `https://yourdomain.com/admin/`
- Login with admin credentials created during installation

## User Access

- Homepage: `https://yourdomain.com/`
- Login: `https://yourdomain.com/login.php`
- Register: `https://yourdomain.com/register.php`
- Dashboard: `https://yourdomain.com/user/dashboard.php`

## Support

For issues or questions, refer to README.md or database.sql for schema details.
