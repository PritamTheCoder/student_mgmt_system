# 🎓 Student Management System

A full-featured CRUD application built with PHP and MySQL, implementing the MVC (Model-View-Controller) architectural pattern. This project was developed as coursework task for **Internet Technology II**.
![log-in](assets/login.png)
![Register](assets/register.png)
![Dashboard](assets/dash.png)

---
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)

## 📋 Table of Contents
- [Features](#features)
- [Technical Stack](#technical-stack)
- [Architecture](#architecture)
- [Installation](#installation)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [Screenshots](#screenshots)
- [Security Features](#security-features)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

### User Authentication
- 🔐 Secure user registration and login system
- 🔒 Password hashing using PHP's `password_hash()`
- 👤 Session-based authentication
- 🚪 Logout functionality

### Student Management (CRUD Operations)
- ➕ **Create**: Add new student records with profile pictures
- 📖 **Read**: View all students in a responsive table
- ✏️ **Update**: Edit student information and update profile pictures
- 🗑️ **Delete**: Remove student records with confirmation dialog

### Additional Features
- 📸 Profile picture upload with validation
- 🎨 Modern, responsive UI with Bootstrap 5
- 📱 Mobile-friendly design
- ✅ Form validation (client-side and server-side)
- 💾 Automatic image cleanup on delete/update
- 🎯 User-friendly notifications and alerts

## 🛠️ Technical Stack

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL 5.7+** - Relational database management
- **PDO** - Database abstraction layer for secure queries

### Frontend
- **HTML5** - Markup language
- **CSS3** - Styling
- **Bootstrap 5.3** - Responsive CSS framework
- **Font Awesome 6** - Icon library
- **JavaScript** - Client-side interactivity

### Architecture
- **MVC Pattern** - Separation of concerns
  - **Models**: Database operations and business logic
  - **Views**: Presentation layer (HTML templates)
  - **Controllers**: Request handling and flow control

## 🏗️ Architecture

This application follows the **MVC (Model-View-Controller)** design pattern:

```
┌─────────────┐
│   Browser   │
└──────┬──────┘
       │
       ▼
┌─────────────────────┐
│  index.php (Router) │ ◄── Entry point
└──────────┬──────────┘
           │
           ▼
    ┌──────────────┐
    │ Controllers  │ ◄── Handle requests
    └──────┬───────┘
           │
           ├──────────┐
           ▼          ▼
    ┌──────────┐  ┌────────┐
    │  Models  │  │  Views │ ◄── Display data
    └────┬─────┘  └────────┘
         │
         ▼
    ┌──────────┐
    │ Database │
    └──────────┘
```

### Component Breakdown

**Models** (`/app/Models/`)
- `Student.php` - Handles all database operations for students
- Implements CRUD methods with prepared statements

**Views** (`/app/Views/`)
- `auth/` - Login and registration forms
- `student/` - Student list, create, and edit forms
- `layout/` - Reusable header and footer templates

**Controllers** (`/app/Controllers/`)
- `AuthController.php` - Manages authentication logic
- `StudentController.php` - Handles student CRUD operations

## 📥 Installation

### Prerequisites
- XAMPP/WAMP/LAMP (PHP 7.4+ and MySQL 5.7+)
- Web browser
- Text editor (optional)

### Step 1: Clone the Repository
```bash
git clone https://github.com/PritamTheCoder/student_mgmt_system.git
cd student-management-system
```

### Step 2: Move to Web Server Directory
```bash
# For XAMPP
mv student-management-system /xampp/htdocs/

# For WAMP
mv student-management-system /wamp64/www/
```

### Step 3: Create Database
Open phpMyAdmin or MySQL command line and run:

```sql
CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(50) NOT NULL,
    lname VARCHAR(50) NOT NULL,
    section VARCHAR(50),
    dob DATE,
    phone VARCHAR(20),
    gender ENUM('Male', 'Female', 'Other'),
    hobby VARCHAR(100),
    address TEXT,
    profile_pic VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Step 4: Configure Database Connection
Edit `config/database.php`:
```php
private static $host = "localhost";
private static $db_name = "student_db";
private static $username = "root";
private static $password = ""; // Your MySQL password
```

### Step 5: Set File Permissions
```bash
chmod 777 public/uploads/
```

### Step 6: Access the Application
Open your browser and navigate to:
```
http://localhost/student-management-system/public/index.php
```

## 🚀 Usage

1. **Register a new account**
   - Navigate to the registration page
   - Enter username and password
   - Submit the form

2. **Login**
   - Use your credentials to log in
   - You'll be redirected to the student dashboard

3. **Add a Student**
   - Click "Add Student" button
   - Fill in student details
   - Upload a profile picture (optional)
   - Submit the form

4. **View Students**
   - All students are displayed in a table
   - View student information at a glance

5. **Edit a Student**
   - Click the edit icon next to any student
   - Modify student information
   - Update profile picture if needed
   - Save changes

6. **Delete a Student**
   - Click the delete icon
   - Confirm deletion
   - Student record and profile picture are removed

## 📁 Project Structure

```
student-management-system/
│
├── config/
│   └── database.php              # Database connection class
│
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php    # Authentication logic
│   │   └── StudentController.php # Student CRUD logic
│   │
│   ├── Models/
│   │   └── Student.php           # Student database model
│   │
│   └── Views/
│       ├── layout/
│       │   ├── header.php        # Reusable header with navbar
│       │   └── footer.php        # Reusable footer
│       │
│       ├── auth/
│       │   ├── login.php         # Login form
│       │   └── register.php      # Registration form
│       │
│       └── student/
│           ├── index.php         # Student list view
│           ├── create.php        # Add student form
│           └── edit.php          # Edit student form
│
├── public/                       # Publicly accessible directory
│   ├── uploads/                  # Uploaded profile pictures
│   │   └── .gitkeep             # Keep empty directory in git
│   └── index.php                 # Entry point and router
│
├── database.sql                  # Database schema
├── README.md                     # This file
└── LICENSE                       # License file
```

## 🔒 Security Features

- **Password Security**: Passwords are hashed using `password_hash()` with bcrypt
- **SQL Injection Prevention**: All queries use PDO prepared statements
- **XSS Protection**: All user inputs are sanitized with `htmlspecialchars()`
- **Session Management**: Secure session-based authentication
- **File Upload Validation**: 
  - File type checking (JPG, PNG, GIF only)
  - File size limit (5MB maximum)
  - Unique filename generation to prevent overwrites
- **Authentication Guards**: Protected routes require active session

## 🔧 Configuration

### Database Settings
Update in `config/database.php`:
```php
private static $host = "localhost";
private static $db_name = "student_db";
private static $username = "root";
private static $password = "";
```

### Upload Settings
Modify in `app/Controllers/StudentController.php`:
```php
// Maximum file size (default: 5MB)
if ($file['size'] > 5242880) {
    return "";
}

// Allowed file types
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
```

## 🐛 Troubleshooting

### 404 Error
- Enable mod_rewrite in Apache
- Or access directly: `http://localhost/student-management-system/public/index.php`

### Images Not Uploading
- Check `public/uploads/` exists and has write permissions (777)
- Verify PHP upload settings in `php.ini`:
  ```ini
  upload_max_filesize = 5M
  post_max_size = 5M
  ```

### Database Connection Failed
- Verify MySQL is running
- Check credentials in `config/database.php`
- Ensure database exists

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

Created as coursework for **Internet Technology II**

## 🙏 Acknowledgments

- Bootstrap team for the amazing CSS framework
- Font Awesome for the icon library
- PHP community for excellent documentation
- Course instructors for guidance and support

## 📧 Contact

For any queries or suggestions, please open an issue in the repository.

---

⭐ **If you find this project helpful, please consider giving it a star!** ⭐