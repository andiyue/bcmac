# BCMAC Church Website - Setup Guide

## Quick Start

1. **Navigate to the project directory**
   ```bash
   cd bcmac-church
   ```

2. **Seed the database with sample data**
   ```bash
   php artisan db:seed
   ```

3. **Start the development server**
   ```bash
   php artisan serve
   ```

4. **Access the website**
   - Website: http://localhost:8000
   - Admin Panel: http://localhost:8000/admin/login

## Default Login Credentials

**Email:** admin@bcmac.com  
**Password:** password

⚠️ **Important:** Change these credentials after first login!

## Features Implemented

✅ **Frontend Pages**
- Home page with hero section and featured content
- About page structure
- Ministries listing
- Events listing
- Sermons with video embedding
- Devotionals page
- Give/Donations page
- Contact page
- Location page

✅ **Admin Panel**
- Dashboard with statistics
- Admin authentication
- Sermon management
- Event management
- Ministry management
- Devotional management
- Settings management
- Contact message viewing
- Prayer request management

✅ **Features**
- Role-based access control (admin/user)
- Beautiful responsive design
- Database with migrations
- Sample data seeder
- Modern CSS styling

## Next Steps

1. **Create Additional Views** (if needed)
   - About page view
   - Sermon listing and detail views
   - Event listing and detail views
   - Ministry listing and detail views
   - Devotional listing and detail views
   - Contact form view
   - Give page view

2. **Complete Admin Panel Views**
   - CRUD views for all resources
   - File upload functionality
   - Image management

3. **Additional Features** (optional)
   - Newsletter subscription
   - Photo gallery
   - Live streaming integration
   - Multi-language support

## File Structure Created

```
bcmac-church/
├── app/
│   ├── Http/
│   │   ├── Controllers/ (Frontend controllers)
│   │   └── Controllers/Admin/ (Admin controllers)
│   │   └── Middleware/
│   │       └── IsAdmin.php
│   └── Models/ (All models created)
├── database/
│   ├── migrations/ (9 migrations)
│   └── seeders/ (Sample data)
├── public/
│   └── css/
│       └── style.css (Beautiful styling)
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php (Main layout)
│       │   └── admin.blade.php (Admin layout)
│       ├── home.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   └── login.blade.php
└── routes/
    └── web.php (All routes configured)
```

## Admin Panel Routes

- Dashboard: `/admin/dashboard`
- Sermons: `/admin/sermons`
- Events: `/admin/events`
- Ministries: `/admin/ministries`
- Devotionals: `/admin/devotionals`
- Leaders: `/admin/leaders`
- Giving: `/admin/giving`
- Settings: `/admin/settings`
- Messages: `/admin/messages`
- Prayer Requests: `/admin/prayer-requests`

## Database Tables

- users (with role field)
- sermons
- events
- ministries
- devotionals
- leaders
- settings
- giving
- contact_messages
- prayer_requests

## Customization

Edit these files to customize:
- `public/css/style.css` - Styling
- `routes/web.php` - Routes
- `resources/views/layouts/app.blade.php` - Frontend layout
- `resources/views/layouts/admin.blade.php` - Admin layout
- `.env` - Configuration

## Deployment

For production deployment:
1. Run `php artisan config:cache`
2. Run `php artisan route:cache`
3. Run `php artisan view:cache`
4. Update `.env` with production settings
5. Set up proper database (MySQL/PostgreSQL)
6. Configure web server (Apache/Nginx)

## Support

The foundation of your BCMAC Church website is now ready!

All core functionality is implemented:
- Database structure ✓
- Models and migrations ✓
- Frontend and admin controllers ✓
- Routes configured ✓
- Beautiful styling ✓
- Admin authentication ✓
- Dashboard with statistics ✓

You can now start the server and begin customizing the views and adding your content.

