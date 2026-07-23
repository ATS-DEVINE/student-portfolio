# Sunand Kumar Gupta - Portfolio Website

A premium, modern, and fully responsive portfolio website built with HTML5, CSS3, JavaScript, Bootstrap 5, PHP, and MySQL.

## 🌟 Features

- **Premium UI/UX Design** - Modern glassmorphism design with blue and purple gradient accents
- **Fully Responsive** - Optimized for desktop, tablet, and mobile devices
- **Dark/Light Mode** - Theme toggle with smooth transitions
- **Animated Hero Section** - Typing effect, floating profile image, and particle background
- **Smooth Animations** - AOS (Animate On Scroll), Typed.js, and custom animations
- **Contact Form** - PHP backend with MySQL database integration
- **SEO Optimized** - Meta tags and semantic HTML5
- **Fast Loading** - Optimized code and lazy loading
- **Custom Cursor** - Animated cursor effect (desktop only)
- **Scroll Progress** - Visual scroll progress indicator
- **Back to Top Button** - Smooth scroll to top functionality

## 📁 Folder Structure

```
portfolio/
│
├── index.html              # Main HTML file
├── contact.php             # Contact form handler
├── database.sql            # Database schema
├── README.md               # This file
│
├── css/
│   ├── style.css           # Main stylesheet
│   └── responsive.css      # Responsive styles
│
├── js/
│   └── script.js           # JavaScript functionality
│
├── images/
│   ├── profile-placeholder.jpg      # Profile image placeholder
│   ├── about-placeholder.jpg        # About section image placeholder
│   ├── project1-placeholder.jpg     # Project 1 placeholder
│   ├── project2-placeholder.jpg     # Project 2 placeholder
│   ├── project3-placeholder.jpg     # Project 3 placeholder
│   └── favicon.ico                  # Favicon (add your own)
│
├── resume/
│   └── resume.pdf          # Your resume PDF
│
└── includes/
    ├── config.php          # Database configuration
    └── db.php              # Database connection class
```

## 🚀 Setup Instructions (XAMPP)

### Prerequisites
- XAMPP (or any PHP/MySQL server)
- Modern web browser
- Text editor (VS Code, Sublime Text, etc.)

### Step 1: Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install XAMPP with default settings
3. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Setup Database
1. Open your browser and go to `http://localhost/phpmyadmin/`
2. Click on "New" to create a new database
3. Enter database name: `portfolio_db`
4. Click "Create"
5. Click on the "Import" tab
6. Select the `database.sql` file from the portfolio folder
7. Click "Go" to import the database schema

### Step 3: Place Files in htdocs
1. Navigate to `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac)
2. Create a new folder named `portfolio`
3. Copy all files from the portfolio folder to `C:\xampp\htdocs\portfolio\`

### Step 4: Configure Database Connection
1. Open `includes/config.php`
2. Verify the database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'portfolio_db');
   ```
3. If you changed your MySQL password, update `DB_PASS`

### Step 5: Access Your Website
1. Open your browser
2. Go to `http://localhost/portfolio/`
3. Your portfolio website should now be live!

## 🎨 Customization Guide

### 1. Personal Information
Edit `index.html` to update your personal details:
- **Name**: Search for "Sunand Kumar Gupta" and replace with your name
- **Email**: Update `sunandkumar2007@gmail.com` with your email
- **Phone**: Update `9157409882` with your phone number
- **Location**: Update "New Delhi, India" with your location
- **Social Links**: Add your actual LinkedIn and GitHub URLs

### 2. Profile Image
1. Replace `images/profile-placeholder.jpg` with your actual profile photo
2. Recommended size: 400x400px (square)
3. Format: JPG or PNG

### 3. Resume
1. Place your resume PDF in the `resume/` folder
2. Name it `resume.pdf`
3. The download button will automatically link to it

### 4. Skills
Edit the skills section in `index.html`:
- Update skill names
- Adjust progress percentages in `data-progress` attributes
- Add or remove skills as needed

### 5. Projects
Edit the projects section in `index.html`:
- Replace placeholder images with actual project screenshots
- Update project descriptions
- Add real GitHub links
- Add live demo links if available
- Update technology tags

### 6. Colors and Theme
Edit `css/style.css` to customize colors:
```css
:root {
    --primary-color: #6366f1;      /* Primary blue */
    --secondary-color: #8b5cf6;    /* Purple */
    --accent-color: #06b6d4;       /* Cyan accent */
    --dark-bg: #0f172a;            /* Dark background */
    --darker-bg: #020617;          /* Darker background */
}
```

### 7. Fonts
Change fonts in `index.html`:
```html
<!-- Update Google Fonts link with your preferred fonts -->
<link href="https://fonts.googleapis.com/css2?family=YourFont:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
```

Then update in `css/style.css`:
```css
body {
    font-family: 'YourFont', sans-serif;
}
```

### 8. Contact Form Email
To receive email notifications when someone submits the contact form:
1. Open `contact.php`
2. Uncomment and configure the email section:
```php
$to = 'your-email@example.com';
$subject = "New Contact Form Submission from $name";
$emailBody = "Name: $name\nEmail: $email\nSubject: $subject\n\nMessage:\n$message";
$headers = "From: $email";
mail($to, $subject, $emailBody, $headers);
```

### 9. Favicon
1. Create a favicon (16x16px or 32x32px)
2. Save it as `favicon.ico` in the `images/` folder
3. Update the favicon link in `index.html` if needed

### 10. Meta Tags
Update SEO meta tags in `index.html`:
```html
<meta name="description" content="Your description here">
<meta name="keywords" content="your, keywords, here">
<meta property="og:title" content="Your Title">
<meta property="og:description" content="Your description">
```

## 🔧 Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP Control Panel
- Check database credentials in `includes/config.php`
- Verify database name matches in phpMyAdmin

### Contact Form Not Working
- Check PHP error logs in `C:\xampp\php\logs\php_error_log`
- Ensure database table exists
- Verify file permissions

### Styles Not Loading
- Clear browser cache
- Check file paths in `index.html`
- Ensure CSS files exist in the `css/` folder

### JavaScript Not Working
- Check browser console for errors (F12)
- Ensure script.js is loaded after other scripts
- Verify jQuery and other dependencies are loaded

## 📱 Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Opera (latest)

## 🌐 Deployment

### To deploy on a live server:

1. **Export Database**:
   - Go to phpMyAdmin
   - Export `portfolio_db` database
   - Save as SQL file

2. **Upload Files**:
   - Upload all files to your web server (cPanel, FTP, etc.)
   - Ensure folder structure is maintained

3. **Import Database**:
   - Create database on your hosting server
   - Import the SQL file
   - Note the database name, username, and password

4. **Update Configuration**:
   - Edit `includes/config.php` with your hosting database credentials
   - Update all file paths if needed

5. **Test**:
   - Visit your website URL
   - Test all functionality

## 📄 License

This portfolio template is free to use and modify for personal and commercial purposes.

## 👤 Author

**Sunand Kumar Gupta**
- Email: sunandkumar2007@gmail.com
- Phone: +91 9157409882
- Location: New Delhi, India

## 🙏 Acknowledgments

- Bootstrap 5 - UI Framework
- Font Awesome - Icons
- AOS - Scroll Animations
- Typed.js - Typing Effect
- Particles.js - Particle Background
- Google Fonts - Typography

## 📞 Support

If you need help with setup or customization:
- Check the troubleshooting section above
- Review code comments in each file
- Ensure all dependencies are properly loaded

---

**Built with ❤️ for Sunand Kumar Gupta**
