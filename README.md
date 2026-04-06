# KTA Travel Agency Website

![KTA Travel Agency](images/logo/logo.jpeg)

## 📋 Project Description

KTA Travel Agency is a comprehensive web platform designed to provide international travel, education, and immigration services. The website serves as a digital gateway for clients seeking assistance with travel bookings, study abroad programs, visa processing, and work permits across multiple countries.

The platform features a modern, responsive design with an intuitive user interface that showcases services, team members, university partnerships, client testimonials, and provides an easy way for potential clients to get in touch.

## ✨ Key Features

### Public-Facing Features
- **Responsive Design**: Fully responsive layout that works seamlessly on desktop, tablet, and mobile devices
- **Interactive Hero Slider**: Auto-rotating image slider showcasing different services (Travel, Study in Canada/USA, Visit Visa, Work Abroad)
- **Service Showcase**: Detailed service cards with modal popups displaying:
  - Travel Services (flights, visas, accommodation)
  - Study Abroad programs (university admissions, student visas)
  - Visit Visa processing (tourism, business, family visits)
  - Work Permits (employment visas, job placement)
- **Team Section**: Professional profiles of staff members with contact information and social media links
- **Testimonials**: Success stories from clients who have used KTA services
- **University Partnerships**: Display of partner institutions including Algoma University, Final International University, Mahsha University, and ASCENCIA Business School network
- **Contact Form**: AJAX-powered contact form with real-time validation and submission
- **WhatsApp Integration**: Floating WhatsApp button for instant communication
- **Smooth Animations**: Scroll-triggered animations for enhanced user experience
- **Preloader**: Elegant loading animation with company branding

### Admin Dashboard Features
- **Secure Authentication**: Password-protected admin login with session management
- **Dashboard Overview**: Statistics showing total and unread messages
- **Message Management**: 
  - View all contact form submissions
  - Mark messages as read/new
  - Delete messages with confirmation modal
  - Detailed message view with full contact information
- **Profile Management**: Admin profile settings
- **Responsive Admin Panel**: Mobile-friendly dashboard interface
- **Elegant UI/UX**: Modern design with smooth animations and transitions

## 🛠️ Technology Stack

### Frontend
- **HTML5**: Semantic markup structure
- **CSS3**: Custom styling with modern features (Grid, Flexbox, Animations)
- **JavaScript (Vanilla)**: Interactive functionality without dependencies
- **Font Awesome 6.4.0**: Icon library for UI elements

### Backend
- **PHP 7.4+**: Server-side scripting
- **MySQL**: Database management system
- **Session Management**: Secure admin authentication

### Server Requirements
- **Apache/Nginx**: Web server with mod_rewrite enabled
- **PHP 7.4 or higher**: With mysqli extension
- **MySQL 5.7 or higher**: Database server

## 📁 Project Structure

```
KTA/
├── admin/                      # Admin panel directory
│   ├── config.php             # Database configuration
│   ├── dashboard.php          # Admin dashboard
│   ├── database.sql           # Database schema
│   ├── index.php              # Admin login page
│   ├── logout.php             # Logout handler
│   ├── profile.php            # Admin profile page
│   ├── view.php               # Message detail view
│   └── .htaccess              # Admin directory protection
├── css/
│   └── style.css              # Main stylesheet
├── images/
│   ├── logo/                  # Company logo
│   ├── partnerships/          # Partner university logos
│   │   └── ASCENCIA/          # ASCENCIA network logos
│   ├── slider/                # Hero slider images
│   ├── team/                  # Team member photos
│   └── testimonial/           # Client testimonial photos
├── includes/
│   ├── header.php             # Common header template
│   └── footer.php             # Common footer template
├── js/
│   └── script.js              # JavaScript functionality
├── .htaccess                  # URL rewriting and security
├── index.php                  # Homepage
├── submit_contact.php         # Contact form handler
└── README.md                  # Project documentation
```

## 🚀 Installation & Setup

### Prerequisites
- XAMPP, WAMP, MAMP, or any PHP development environment
- Web browser (Chrome, Firefox, Safari, Edge)
- Text editor (VS Code, Sublime Text, etc.)

### Step 1: Clone or Download
```bash
# Clone the repository (if using Git)
git clone <repository-url> C:/xampp/htdocs/KTA

# Or download and extract to:
C:/xampp/htdocs/KTA
```

### Step 2: Database Setup
1. Start Apache and MySQL from XAMPP Control Panel
2. Open phpMyAdmin: `http://localhost/phpmyadmin`
3. Create a new database named `rwandago_kta`
4. Import the database schema:
   - Click on the database
   - Go to "Import" tab
   - Select `admin/database.sql`
   - Click "Go"

### Step 3: Configure Database Connection
Open `admin/config.php` and update the database credentials if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'rwandago_kta_users');
define('DB_PASS', '@Travel1234');
define('DB_NAME', 'rwandago_kta');
```

For local development, you might use:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kta_travel');
```

### Step 4: Access the Website
- **Public Website**: `http://localhost/KTA/`
- **Admin Panel**: `http://localhost/KTA/admin/`

### Default Admin Credentials
- **Username**: `admin`
- **Password**: `admin123`

⚠️ **Important**: Change the default password immediately after first login!

## 💻 How It Works

### Public Website Flow
1. **Homepage Load**: Preloader displays while assets load
2. **Navigation**: Sticky header with smooth scroll navigation
3. **Service Exploration**: Users can click service cards to view detailed information in modals
4. **Contact Submission**: 
   - User fills contact form
   - JavaScript validates input
   - AJAX sends data to `submit_contact.php`
   - PHP processes and stores in database
   - Success/error modal displays result

### Admin Panel Flow
1. **Login**: Admin enters credentials at `/admin/`
2. **Authentication**: PHP verifies against database using password hashing
3. **Dashboard**: Displays message statistics and list of contacts
4. **Message Management**:
   - View messages in card layout
   - Click "View" to see full details
   - Mark as read/new
   - Delete with confirmation
5. **Logout**: Secure session destruction

### Database Schema

#### `admins` Table
```sql
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- username (VARCHAR(50), UNIQUE)
- password (VARCHAR(255), hashed)
- email (VARCHAR(100))
- created_at (TIMESTAMP)
```

#### `contacts` Table
```sql
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- name (VARCHAR(100))
- email (VARCHAR(100))
- phone (VARCHAR(20))
- subject (VARCHAR(200))
- message (TEXT)
- status (ENUM: 'new', 'read', 'replied')
- created_at (TIMESTAMP)
```

## 🔒 Security Features

- **Password Hashing**: Uses PHP's `password_hash()` with bcrypt
- **SQL Injection Prevention**: Prepared statements and input sanitization
- **Session Management**: Secure session handling for admin authentication
- **Directory Protection**: `.htaccess` files prevent unauthorized access
- **XSS Prevention**: `htmlspecialchars()` for output sanitization
- **CSRF Protection**: Session-based authentication

## 📱 Responsive Breakpoints

- **Desktop**: 1200px and above
- **Tablet**: 768px - 1199px
- **Mobile**: Below 768px

## 🎨 Customization

### Changing Colors
Edit `css/style.css` and modify the primary color variables:
```css
/* Primary brand color: #dc143c (Crimson Red) */
/* Secondary color: #1a1a1a (Dark Gray) */
```

### Adding New Services
1. Edit `index.php`
2. Add new service card in the services section
3. Update the `serviceDetails` object in the JavaScript section

### Modifying Contact Information
Update contact details in:
- `includes/header.php` (top bar)
- `includes/footer.php` (footer section)
- `index.php` (contact section)

## 🌐 Browser Compatibility

- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ✅ Opera 76+

## 📧 Contact Form Integration

The contact form uses AJAX for seamless submission:
1. Form data is collected via JavaScript
2. Sent to `submit_contact.php` via POST
3. PHP validates and stores in database
4. JSON response sent back
5. Modal displays success/error message

## 🔧 Troubleshooting

### Issue: Database Connection Failed
**Solution**: Check database credentials in `admin/config.php` and ensure MySQL is running

### Issue: Admin Login Not Working
**Solution**: Verify the admin user exists in database and password is correct (default: admin/admin123)

### Issue: Contact Form Not Submitting
**Solution**: Check browser console for JavaScript errors and verify `submit_contact.php` has proper permissions

### Issue: Images Not Loading
**Solution**: Ensure all image paths are correct and files exist in the `images/` directory

### Issue: .htaccess Not Working
**Solution**: Enable mod_rewrite in Apache configuration and ensure AllowOverride is set to All

## 📈 Future Enhancements

- [ ] Multi-language support (English, French, Kinyarwanda)
- [ ] Online booking system integration
- [ ] Payment gateway integration
- [ ] Email notification system
- [ ] Blog/News section
- [ ] Client portal for application tracking
- [ ] Advanced search and filtering
- [ ] Analytics dashboard
- [ ] API integration for flight/hotel bookings

## 👥 Team

- **General Manager**: KIRENGA Lamar - 0780 528 140
- **Admission Officer**: Fidel SHIMUGAYE - 0783 742 973
- **Receptionist**: Redempta INEZA - 0792 831 294
- **Social Media & Marketing**: Umutoni Diane - 0790 338 107

## 📞 Global Offices

- **Rwanda**: Kimironko near SIMBA, NARTAZALUS HOUSE 4th Floor, Kigali - +250 792 831 294
- **Mauritius**: Port Louis - +230 5825 1776
- **Qatar**: Doha - +974 7201 9192
- **USA**: Arizona - +1 (520) 302-7080

## 📧 Email

ktatravelagency1@gmail.com

## 🌐 Social Media

- Facebook: [KTA Travel Agency](https://www.facebook.com/profile.php?id=61571109853710)
- Instagram: [@kta_travel_agency1](https://www.instagram.com/kta_travel_agency1/)
- TikTok: [@ktatravelagency1](https://www.tiktok.com/@ktatravelagency1)
- WhatsApp: +250 780 528 140

## 📄 License

© 2024 KTA Travel Agency. All Rights Reserved.

## 🙏 Acknowledgments

- Font Awesome for icons
- Partner universities for collaboration
- All clients who trusted KTA Travel Agency

---

**Built with ❤️ for travelers worldwide**
