# Elementary Grading System (Grade 1-6)

A comprehensive web-based Elementary Grading System for managing students, teachers, grades, and report cards for Grade 1 to Grade 6.

## Features

### Core Modules

1. **User Management**
   - Admin & Teacher login with role-based access
   - Profile management with image upload
   - Password change functionality
   - Activity logging

2. **School Year Management**
   - Create and manage school years
   - Set active school year
   - Archive previous years

3. **Grade Level Management**
   - Pre-configured Grade 1-6 levels
   - Student distribution by grade

4. **Section Management**
   - Create sections for each grade level
   - Assign advisers to sections
   - Monitor section capacity

5. **Subject Management**
   - Manage subjects (English, Math, Science, etc.)
   - Assign subjects to grade levels

6. **Student Management**
   - Add/edit/delete students
   - Upload student photos
   - LRN tracking
   - Parent/Guardian information
   - Filter by grade, section, or search

7. **Grade Management**
   - Enter grades by quarter (1st-4th)
   - Automatic final grade calculation
   - General average computation
   - Promotion status tracking

8. **Report Cards**
   - Generate printable report cards
   - View grades by subject
   - Promotion status display
   - Export/Print functionality

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP (recommended for local development)

## Installation

### Step 1: Download and Extract
1. Download the project files
2. Extract to your web server directory (e.g., `htdocs` for XAMPP)
3. Rename folder to `elementary-grading-system` (optional)

### Step 2: Create Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `elementary_grading_system`
3. Import the SQL file from `database/grading_system.sql`

### Step 3: Configure Database Connection
1. Open `includes/config.php`
2. Update database credentials if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'elementary_grading_system');
```

### Step 4: Set Permissions
Ensure the following directories are writable:
- `uploads/profiles/` - For profile images
- `uploads/covers/` - For cover images

### Step 5: Access the System
1. Open your browser
2. Navigate to: `http://localhost/elementary-grading-system/`
3. Login with default credentials:
   - **Username:** admin
   - **Password:** admin123

## Default Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |

## Directory Structure

```
elementary-grading-system/
├── assets/
│   ├── css/           # Stylesheets
│   ├── js/            # JavaScript files
│   └── images/        # System images
├── database/
│   └── grading_system.sql  # Database schema
├── includes/
│   ├── config.php     # Configuration
│   ├── db_connect.php # Database connection
│   ├── header.php     # Header template
│   └── footer.php     # Footer template
├── modules/
│   ├── auth/          # Login/logout
│   ├── dashboard/     # Dashboard & logs
│   ├── users/         # User management
│   ├── school-year/   # School year management
│   ├── grade-level/   # Grade levels
│   ├── sections/      # Section management
│   ├── subjects/      # Subject management
│   ├── students/      # Student management
│   ├── grades/        # Grade entry & management
│   └── report-card/   # Report cards
├── uploads/
│   ├── profiles/      # Profile images
│   └── covers/        # Cover images
├── index.php          # Main entry point
└── README.md          # This file
```

## Grading System

### Grade Scale
- **90-100**: Outstanding
- **85-89**: Very Satisfactory
- **80-84**: Satisfactory
- **75-79**: Fairly Satisfactory
- **Below 75**: Did Not Meet Expectations

### Formula
- **Final Grade** = (Q1 + Q2 + Q3 + Q4) / 4
- **General Average** = Sum of all Final Grades / Number of Subjects

### Promotion Status
- **With Honors**: General Average ≥ 90
- **Passed**: General Average ≥ 75
- **Failed**: General Average < 75

## Security Features

- Password hashing (bcrypt)
- Session management
- Role-based access control
- SQL injection prevention (prepared statements)
- XSS protection (output escaping)
- Activity logging

## Browser Compatibility

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## Troubleshooting

### Cannot connect to database
- Check if MySQL service is running
- Verify database credentials in `includes/config.php`
- Ensure database exists

### Permission errors
- Set write permissions on `uploads/` directory
- Check Apache/Nginx user permissions

### Session errors
- Ensure PHP session is enabled
- Check session save path permissions

## Support

For issues or questions, please contact the system administrator.

## License

This project is for educational purposes.

## Changelog

### Version 1.0.0
- Initial release
- Complete grading system for Grade 1-6
- Admin and Teacher roles
- Report card generation
- Activity logging
# gradingsystem
# gradingsyste-
