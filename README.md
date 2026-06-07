# Brahemma Tertiary Guide

**Helping Ghanaian SHS Students Choose the Right Future**

A comprehensive platform for Ghanaian SHS students to explore tertiary institutions, view courses, check cut-off points, and get career guidance.

## Features

- 🎓 **Explore Universities** - Browse information about Ghana's tertiary institutions
- 📚 **View Courses** - Discover courses offered by different institutions
- 📊 **Check Cut-off Points** - View the latest cut-off points for admission
- ⚖️ **Compare Schools** - Compare up to 3 universities side-by-side
- 🏛️ **Facilities Explorer** - Learn about campus facilities
- 🎯 **Career Guidance** - Get expert advice on career paths
- 📋 **Admission Info** - Access detailed admission requirements
- 🔐 **Admin Panel** - Manage website content

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Hosting**: InfinityFree

## Installation

### 1. Database Setup

1. Create a MySQL database named `if0_41934054_tguide`
2. Import the `database.sql` file to create tables
3. Import the `insert_data.sql` file to populate initial data

### 2. Configuration

1. Edit `includes/db.php` and update the database credentials:
   ```php
   $host = "sql208.infinityfree.com";
   $user = "if0_41934054";
   $password = "YOUR_DATABASE_PASSWORD";
   $database = "if0_41934054_tguide";
   ```

### 3. Upload to Server

1. Upload all files to your InfinityFree hosting account
2. Ensure the domain is pointing to the correct directory
3. Test the website at `brahemmatertiaryguide.kesug.com`

## File Structure

```
brahemma_tertiary_guide/
├── index.php                 # Homepage
├── universities.php          # Universities listing
├── university-details.php    # University details
├── courses.php              # Courses listing
├── cutoff-points.php        # Cut-off points table
├── compare.php              # University comparison
├── career-guidance.php      # Career guidance articles
├── contact.php              # Contact form
├── get-comparison-data.php  # API endpoint
├── database.sql             # Database schema
├── insert_data.sql          # Initial data
├── includes/
│   ├── db.php              # Database connection
│   ├── header.php          # Header template
│   └── footer.php          # Footer template
├── assets/
│   ├── css/
│   │   └── style.css       # Main stylesheet
│   ├── js/
│   │   └── main.js         # JavaScript functionality
│   └── images/
│       └── emma.jpg        # Profile image
└── admin/
    ├── login.php           # Admin login
    ├── dashboard.php       # Admin dashboard
    ├── logout.php          # Admin logout
    ├── manage-universities.php  # Manage universities
    ├── manage-courses.php       # Manage courses
    ├── manage-cutoff.php        # Manage cut-off points
    ├── manage-facilities.php    # Manage facilities
    └── manage-blog.php          # Manage blog posts
```

## Admin Credentials

**Default Admin Login:**
- Username: `admin`
- Password: `password`

**Important**: Change the default password immediately after first login!

## Features Guide

### Homepage
- Hero section with call-to-action buttons
- Featured universities showcase
- Statistics counters
- Features overview

### Universities Page
- Search functionality
- Filter by type and region
- University cards with key information
- Compare button for side-by-side comparison

### University Details
- Complete university information
- Courses offered
- Cut-off points
- Campus facilities
- Contact information

### Courses Page
- Browse all available courses
- Search functionality
- Course details including duration and faculty
- Link to university details

### Cut-off Points
- Comprehensive cut-off points table
- Search and filter options
- Year-based filtering
- Subject requirements

### Comparison Page
- Compare up to 3 universities
- Side-by-side comparison table
- Easy to add/remove universities

### Career Guidance
- Articles on university selection
- Course recommendations
- Career paths
- University tips for success

### Admin Panel
- Manage universities
- Manage courses
- Manage cut-off points
- Manage facilities
- Manage blog posts

## Customization

### Colors
Edit `assets/css/style.css` to change the color scheme:
```css
:root {
    --primary-color: #1E3A8A;
    --secondary-color: #F59E0B;
    --white: #FFFFFF;
    --light-gray: #F3F4F6;
    --dark-gray: #6B7280;
}
```

### Contact Information
Update contact details in:
- `contact.php`
- `index.php` (footer)
- All pages (footer)

### Social Media Links
Update social media links in the footer of all pages.

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Performance

- Responsive design for all devices
- Optimized CSS and JavaScript
- Smooth animations and transitions
- Fast loading times

## Security

- Input validation and sanitization
- SQL injection prevention (prepared statements)
- Session-based authentication for admin
- Password hashing for admin accounts

## Maintenance

### Regular Tasks
1. Update cut-off points annually
2. Add new courses as they become available
3. Update university information
4. Monitor and respond to contact form submissions

### Backup
- Regular database backups
- Keep a copy of all code files
- Document any customizations

## Troubleshooting

### Database Connection Error
- Check database credentials in `includes/db.php`
- Verify database exists and is accessible
- Check InfinityFree hosting panel

### Pages Not Loading
- Ensure all files are uploaded correctly
- Check file permissions (644 for files, 755 for directories)
- Clear browser cache

### Admin Login Issues
- Verify admin account exists in database
- Check password hash
- Clear session cookies

## Support

For issues or questions:
- Email: info@brahemma.com
- Phone: +233 XXX XXX XXX

## License

© 2024 Brahemma Tertiary Guide. All rights reserved.

## Version

Version 1.0.0 (Initial Release)

---

**Last Updated**: May 2024
