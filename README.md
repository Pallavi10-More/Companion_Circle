# Companion Circle

A community-driven web application that connects users for health awareness, real-time communication, and social engagement.

## 📋 Table of Contents

- [Features](#features)
- [Project Structure](#project-structure)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [Usage](#usage)
- [File Descriptions](#file-descriptions)
- [Technologies Used](#technologies-used)

## ✨ Features

- **User Authentication**: Secure login and registration system
- **User Profiles**: Personalized user profile management
- **Health Awareness Portal**: Educational health content and awareness materials
- **Real-Time Chat**: Integrated messaging application for community interaction
- **Password Management**: Secure password reset and update functionality
- **Security Verification**: Email-based security verification for account protection
- **Excel Import**: Bulk data import capability for health records
- **Responsive Design**: Mobile-friendly interface with CSS styling

## 📁 Project Structure

```
companion_circle/
├── Login & Authentication
│   ├── login.html          # Login page template
│   ├── login.php           # Login form handler
│   ├── register.html       # User registration page
│   ├── register.php        # Registration handler
│   ├── register.css        # Registration page styling
│   ├── logout.php          # Logout handler
│   └── logout.js           # Frontend logout script
│
├── Account Management
│   ├── profile.php         # User profile display
│   ├── forget_pass.html    # Password reset request page
│   ├── forget_password.php # Password reset logic
│   ├── reset_password.php  # Reset password handler
│   ├── update_password.php # Update password functionality
│   └── verify_security.php # Security verification
│
├── Features
│   ├── health_awareness.php # Health education content
│   ├── demo.html           # Demo page
│   ├── demo.php            # Demo functionality
│   └── import_excel.php    # Excel file import handler
│
├── Real-Time Chat App
│   ├── real_time_chat_app/ # Chat application subfolder
│   │   ├── index.php       # Chat interface
│   │   ├── login.php       # Chat login
│   │   ├── addMsg.php      # Message submission
│   │   ├── readMsg.php     # Message retrieval
│   │   ├── chatroom.sql    # Chat database schema
│   │   ├── db.php          # Chat database connection
│   │   ├── css/            # Chat styling
│   │   └── js/             # Chat functionality scripts
│   │
├── Database
│   ├── companioncircle.sql # Main database schema
│   └── db.php              # Database connection configuration
│
├── Assets
│   ├── css/                # Global stylesheets
│   │   └── style.css       # Main stylesheet
│   ├── js/                 # Global JavaScript files
│   │   └── script.js       # Main script
│   ├── cep_images/         # Image assets
│   └── test.php            # Testing file
│
└── README.md               # This file
```

## 🔧 Prerequisites

- **PHP** 8.0 or higher
- **MySQL** 5.7+ or **MariaDB** 10.4+
- **Web Server**: Apache with mod_rewrite enabled
- **Browser**: Modern browser with JavaScript enabled

## 📦 Installation

1. **Clone the Repository**
   ```bash
   git clone <repository-url>
   cd companion_circle
   ```

2. **Place in Web Root**
   ```bash
   # Windows (XAMPP)
   Copy to: C:\xampp\htdocs\companion_circle
   
   # Linux (Apache)
   Copy to: /var/www/html/companion_circle
   ```

3. **Install Dependencies**
   - Ensure PHP and MySQL are installed and running
   - Start your web server and database services

## ⚙️ Configuration

1. **Edit Database Connection** in `db.php`:
   ```php
   $host = "localhost:3306";
   $user = "root";
   $password = "";  // Set your password if needed
   $dbname = "companioncircle";
   ```

2. **Adjust Chat App Configuration**
   - Update `real_time_chat_app/db.php` with corresponding database credentials

## 🗄️ Database Setup

1. **Create Database**
   ```sql
   CREATE DATABASE companioncircle;
   ```

2. **Import Schema**
   ```bash
   # Import main database
   mysql -u root companioncircle < companioncircle.sql
   
   # Import chat app database
   mysql -u root companioncircle < real_time_chat_app/chatroom.sql
   ```

3. **Verify Tables**
   - `login` - User authentication data
   - Other tables created by schema imports

## 🚀 Usage

1. **Start Services**
   - Start Apache/Web Server
   - Start MySQL/MariaDB

2. **Access Application**
   ```
   http://localhost/companion_circle/login.html
   ```

3. **Test Credentials** (from database seed):
   - Username: Asha Bhosale | Password: Asha1234
   - Username: Balasaheb Bansode | Password: Bala1234
   - And others loaded from the SQL dump

4. **Key Functions**
   - Register new user account
   - Login to your profile
   - View health awareness content
   - Access real-time chat
   - Manage account settings
   - Reset forgotten passwords

## 📄 File Descriptions

### Authentication Files
- **login.html/php**: User login interface and validation
- **register.html/php**: New user registration process
- **logout.php/js**: Session termination and redirect

### Account Management
- **profile.php**: Display logged-in user information
- **forget_pass.html**: Request password reset
- **reset_password.php**: Password reset confirmation and update
- **verify_security.php**: Additional security verification layer

### Core Functionality
- **health_awareness.php**: Health education content and resources
- **import_excel.php**: Bulk import of records from Excel files
- **test.php**: Testing and debugging utility

### Chat Application
- **real_time_chat_app/**: Standalone real-time messaging module
  - **index.php**: Chat interface
  - **addMsg.php**: Add messages to database
  - **readMsg.php**: Retrieve messages in real-time

### Assets
- **css/style.css**: Global application styling
- **js/script.js**: Global JavaScript functionality
- **cep_images/**: Image storage for user uploads and assets

## 💻 Technologies Used

- **Backend**: PHP 8.2.12
- **Database**: MySQL 5.7+ / MariaDB 10.4.32
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache with PHP support
- **Development Tools**: phpMyAdmin 5.2.1

## 🔒 Security Notes

- Database credentials stored in `db.php` (update password for production)
- Implement proper input validation and sanitization
- Use prepared statements for all database queries
- Enable HTTPS for production deployment
- Implement password encryption (currently stored as plain text - needs improvement)

## 📝 License

This project is part of the CEP (Companion Circle Education Program).

## 👥 Support

For issues or questions, please contact the development team or refer to the project documentation.

---

**Last Updated**: March 28, 2026
