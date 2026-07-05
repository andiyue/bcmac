# BCMAC Church Website

A comprehensive church management website built with Laravel featuring sermons, events, ministries, devotionals, and more.

## Features

### Frontend Features
- 🏠 **Home Page** - Welcome message, verse of the week, featured events and sermons
- 💒 **About Page** - Church history, vision, mission, and leaders
- 👥 **Ministries Page** - Display all church ministries
- 📅 **Events Page** - Upcoming and past events with registration
- 🎥 **Sermons Page** - Watch sermons with video embedding
- 📖 **Devotionals Page** - Daily bread devotional section
- 💰 **Give Page** - Online giving with QR codes
- 📞 **Contact Page** - Contact form and location
- 📍 **Location Page** - Map and directions

### Admin Panel Features
- 📊 **Dashboard** - Overview of all content and statistics
- 🎬 **Sermon Management** - Add, edit, delete sermons
- 📅 **Event Management** - Manage events with images and dates
- 👨‍👩‍👧‍👦 **Ministry Management** - Organize ministries
- 📖 **Devotional Management** - Daily devotionals
- 💵 **Giving Management** - QR codes and payment info
- 🧑‍💻 **Content Management** - Church settings and content
- 👥 **User Management** - Admin user management
- 📞 **Message Management** - View contact messages
- 🙏 **Prayer Request Management** - Approve prayer requests

## Installation

### Requirements
- PHP 8.2 or higher
- Composer
- Node.js and NPM
- SQLite (included) or MySQL

### Setup Instructions

1. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Configure Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Run Migrations and Seed Database**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

4. **Build Assets**
   ```bash
   npm run build
   ```

5. **Start Development Server**
   ```bash
   php artisan serve
   ```

## Default Admin Credentials

After running the seeder, you can login with:
- **Email:** admin@bcmac.com
- **Password:** password

⚠️ **Important:** Change these credentials immediately after first login!

## Project Structure

```
bcmac-church/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php
│   │   │   ├── AboutController.php
│   │   │   ├── SermonController.php
│   │   │   └── ...
│   │   └── Middleware/
│   │       └── IsAdmin.php
│   └── Models/
│       ├── Sermon.php
│       ├── Event.php
│       ├── Ministry.php
│       ├── Devotional.php
│       └── ...
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── css/
│   └── images/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── admin/
│       ├── home.blade.php
│       └── ...
└── routes/
    └── web.php
```

## Usage

### Admin Panel Access
Navigate to `/admin/login` to access the admin panel.

### Managing Content

#### Sermons
1. Go to Admin → Sermons
2. Click "Add New Sermon"
3. Fill in title, preacher, date, video link
4. Upload thumbnail (optional)
5. Save

#### Events
1. Go to Admin → Events
2. Click "Add New Event"
3. Fill in event details
4. Set featured status for homepage
5. Add registration link (optional)
6. Save

#### Devotionals
1. Go to Admin → Devotionals
2. Click "Add New Devotional"
3. Add title, scripture, message
4. Set date (each date can only have one devotional)
5. Save

#### Settings
1. Go to Admin → Settings
2. Update church information
3. Add verse of the week
4. Update contact information
5. Save

## Features in Detail

### Sermons
- Upload YouTube or Facebook video links
- Automatic video embedding
- Categorize sermons
- Feature on homepage
- Search and filter

### Events
- Add event details and location
- Upload banner images
- Mark as upcoming or past
- Feature on homepage carousel
- Add registration links

### Ministries
- Display ministry information
- Add ministry head details
- Upload photos
- Set ministry schedules
- Contact information

### Devotionals
- Daily devotional feature
- Scripture and reflection
- Author attribution
- Date-based organization
- Share functionality

### Giving
- Multiple giving methods
- QR code uploads
- Bank details
- GCash and PayMaya support

## Customization

### Styling
Edit `public/css/style.css` to customize colors and styles.

### Configuration
Update `.env` for database and app configuration.

### Adding New Features
1. Create migration for new database table
2. Create model
3. Create controller
4. Add routes
5. Create views
6. Update navigation

## Support

For issues or questions, please contact the development team.

## License

This project is proprietary software for BCMAC Church.

## Version

Current Version: 1.0.0
