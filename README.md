# IT Student Portfolio Website

A modern, responsive web-based personal portfolio for IT students applying for internships. Built with HTML, CSS, JavaScript, Bootstrap, PHP, and MySQL.

## Features

- ✨ **Modern Design**: Pastel pink and white color scheme with minimalist aesthetic
- 🎨 **Smooth Animations**: Engaging page load animations and hover effects
- 📱 **Fully Responsive**: Works seamlessly on desktop, tablet, and mobile devices
- 🎯 **Professional Sections**: Landing, About, Skills, Projects, and Contact sections
- 📧 **Contact Form**: PHP-powered contact form with MySQL database integration
- 🚀 **Performance Optimized**: Clean code structure and optimized animations

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: Bootstrap 5.3.0
- **Icons**: Font Awesome 6.4.0
- **Fonts**: Google Fonts (Poppins)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+

## Project Structure

```
portfolio/
│
├── index.html              # Main HTML file
├── README.md              # Project documentation
│
├── assets/
│   ├── css/
│   │   └── style.css     # Main stylesheet
│   └── js/
│       └── script.js      # JavaScript functionality
│
├── php/
│   ├── config.php        # Database configuration
│   └── contact.php       # Contact form handler
│
└── database/
    └── schema.sql        # Database schema
```

## Setup Instructions

### Prerequisites

- Web server (Apache/Nginx) with PHP support
- MySQL database server
- Modern web browser

### Step 1: Database Setup

1. Open your MySQL client (phpMyAdmin, MySQL Workbench, or command line)
2. Import the database schema:
   ```sql
   mysql -u root -p < database/schema.sql
   ```
   Or manually execute the SQL file in your MySQL client.

### Step 2: Configure Database Connection

1. Open `php/config.php`
2. Update the database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'portfolio_db');
   ```

### Step 3: Web Server Setup

#### Option A: Using XAMPP/WAMP/MAMP

1. Copy the project folder to your web server directory:
   - **XAMPP**: `C:\xampp\htdocs\portfolio`
   - **WAMP**: `C:\wamp64\www\portfolio`
   - **MAMP**: `/Applications/MAMP/htdocs/portfolio`

2. Start Apache and MySQL services
3. Access the site at: `http://localhost/portfolio`

#### Option B: Using PHP Built-in Server

1. Navigate to the project directory:
   ```bash
   cd portfolio
   ```

2. Start the PHP development server:
   ```bash
   php -S localhost:8000
   ```

3. Access the site at: `http://localhost:8000`

### Step 4: Customize Content

1. **Personal Information**: Update the following in `index.html`:
   - Your name (replace "Your Name")
   - Hero section tagline
   - About section content
   - Education details
   - Career goals

2. **Skills**: Modify skill cards in the Skills section:
   - Update skill names
   - Adjust proficiency percentages
   - Change icons if needed

3. **Projects**: Update project cards:
   - Add your actual project titles and descriptions
   - Update technologies used
   - Add project screenshots (replace image placeholders)
   - Update GitHub and demo links
   - Customize capstone project details

4. **Contact**: Update social media links:
   - GitHub profile URL
   - LinkedIn profile URL
   - Email address

5. **Footer**: Update copyright information

## Customization Guide

### Changing Colors

Edit CSS variables in `assets/css/style.css`:
```css
:root {
    --primary-pink: #FFB6C1;
    --light-pink: #FFE4E1;
    --pastel-pink: #FFC0CB;
    /* ... */
}
```

### Adding Projects

1. Copy a project card structure from the Projects section
2. Update the content with your project details
3. Add screenshots to an `images` folder and update image paths

### Modifying Animations

Animation classes are defined in `assets/css/style.css`:
- `.fade-in-up` - Fade in from bottom
- `.fade-in-left` - Fade in from left
- `.fade-in-right` - Fade in from right

Animation timing can be adjusted in the CSS transition properties.

## Testing the Contact Form

1. Ensure database is set up correctly
2. Verify `php/config.php` has correct database credentials
3. Test form submission:
   - Fill out the contact form
   - Submit and check for success message
   - Verify entry in `contact_messages` table

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance Tips

- Optimize images before uploading
- Use a CDN for Bootstrap and Font Awesome (already configured)
- Enable GZIP compression on your server
- Consider minifying CSS and JavaScript for production

## Security Considerations

- **Production Deployment**:
  - Use prepared statements (already implemented)
  - Validate and sanitize all user inputs (already implemented)
  - Use HTTPS for secure connections
  - Implement rate limiting for contact form
  - Add CAPTCHA to prevent spam
  - Keep PHP and MySQL updated

## Troubleshooting

### Contact Form Not Working

1. Check PHP error logs
2. Verify database connection in `php/config.php`
3. Ensure database table exists (`contact_messages`)
4. Check file permissions on `php/contact.php`

### Styles Not Loading

1. Verify file paths in `index.html`
2. Check that `assets/css/style.css` exists
3. Clear browser cache

### Animations Not Working

1. Ensure JavaScript is enabled
2. Check browser console for errors
3. Verify `assets/js/script.js` is loaded correctly

## Future Enhancements

- Admin panel for managing projects and skills dynamically
- Blog section
- Dark mode toggle
- Multi-language support
- Analytics integration
- SEO optimization

## License

This project is open source and available for personal and educational use.

## Credits

- Bootstrap: https://getbootstrap.com/
- Font Awesome: https://fontawesome.com/
- Google Fonts: https://fonts.google.com/

## Contact

For questions or support, please reach out through the contact form on the website.

---

**Note**: Remember to update all placeholder content with your actual information before deploying to production!

