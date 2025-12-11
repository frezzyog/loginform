# Login System Setup Guide

## Quick Start

### 1. Database Setup

Run the database update script in phpMyAdmin or MySQL:

```sql
-- Open phpMyAdmin, select your "login_app" database, and run:
```

Then execute the contents of `database_update.sql` file.

### 2. Test the System

1. **Start XAMPP** - Make sure Apache and MySQL are running
2. **Navigate to** `http://localhost/login_system/`
3. **Create an account** - Click "Sign up" and create a test account
4. **Login** - Use your new credentials to login

### 3. Google OAuth Setup (Optional)

To enable Google login:

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project
3. Enable Google+ API
4. Create OAuth 2.0 credentials:
   - Application type: Web application
   - Authorized redirect URI: `http://localhost/login_system/google-login.php`
5. Copy your Client ID and Client Secret
6. Edit `google-config.php` and replace:
   - `YOUR_GOOGLE_CLIENT_ID_HERE` with your Client ID
   - `YOUR_GOOGLE_CLIENT_SECRET_HERE` with your Client Secret
7. Test Google login button

## Features

✅ **User Registration**
- Username validation  
- Email validation
- Password strength check (min 6 characters)
- Duplicate prevention
- Secure password hashing (bcrypt)

✅ **User Login**
- Username/password authentication
- Secure password verification
- Session management
- Error handling

✅ **Google OAuth**
- One-click Google login
- Auto user creation
- Email integration

✅ **Modern UI**
- Vibrant HSL color scheme
- Smooth animations
- Glassmorphism effects
- Responsive design
- Mobile-friendly

## File Structure

```
login_system/
├── index.php              # Login page
├── signup.php             # Sign-up page
├── login.php              # Login handler
├── signup_process.php     # Registration handler
├── home.php               # Dashboard (after login)
├── logout.php             # Logout handler
├── google-login.php       # Google OAuth handler
├── google-config.php      # Google credentials
├── db_conn.php            # Database connection
├── style.css              # Modern styles
└── database_update.sql    # Database migration
```

## Security Notes

- Passwords are hashed using PHP's `password_hash()` with bcrypt
- SQL injection protection needed (consider using prepared statements)
- Sessions are used for authentication
- Google OAuth for secure third-party auth

## Next Steps

1. Run database migration
2. Create a test account
3. Setup Google OAuth (optional)
4. Customize the design to match your brand
5. Add more features (password reset, profile editing, etc.)

## Troubleshooting

**"Connection failed" error:**
- Check if MySQL is running in XAMPP
- Verify database name is "login_app"
- Check db_conn.php credentials

**Google login not working:**
- Verify Client ID and Secret in google-config.php
- Check redirect URI matches Google Console settings
- Ensure curl is enabled in PHP

**Styling issues:**
- Clear browser cache
- Check if style.css is loading
- Verify file paths are correct
