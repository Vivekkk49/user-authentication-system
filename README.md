# 🔐 User Authentication System

A simple and responsive **User Authentication and Profile Management System** built using PHP, MySQL, HTML, CSS, and JavaScript.

The project provides a complete authentication flow where users can register, log in, access a protected dashboard, update their profile information, and log out securely.

## ✨ Features

* 👤 User registration
* 🔑 User login and logout
* 🛡️ Session-based authentication
* 📊 Protected user dashboard
* ✏️ Profile information update
* 🖼️ Profile picture upload
* 🔒 Authentication-based page access
* 🗄️ MySQL database integration
* 📱 Responsive user interface
* 🎨 Custom CSS styling

## 🛠️ Technologies Used

| Technology     | Purpose                          |
| -------------- | -------------------------------- |
| **HTML5**      | Page structure                   |
| **CSS3**       | Styling and responsive design    |
| **JavaScript** | Client-side interactions         |
| **PHP**        | Backend logic and authentication |
| **MySQL**      | Database management              |
| **XAMPP**      | Local development environment    |

## 📁 Project Structure

```text
user-authentication-system/
│
├── 📄 index.html              # Login page
├── 📄 login.php               # User authentication
├── 📄 register.php            # User registration
├── 📄 dashboard.php           # Protected user dashboard
├── 📄 update_profile.php      # Profile update handler
├── 📄 logout.php              # Session logout
├── 📄 db.php                  # Database connection
├── 📄 script.js               # Client-side JavaScript
├── 📄 style.css               # Main stylesheet
├── 🖼️ background.png          # Background image
├── 🖼️ default.png             # Default profile image
│
├── 📁 uploads/
│   └── .gitkeep               # Keeps upload directory in Git
│
└── 📄 README.md
```

## 🚀 Getting Started

Follow these steps to run the project locally.

### 1. Install XAMPP

Download and install XAMPP, then start:

* **Apache**
* **MySQL**

### 2. Clone the Repository

```bash
git clone https://github.com/Vivekkk49/user-authentication-system.git
```

### 3. Move the Project

Move the project folder into your XAMPP `htdocs` directory:

```text
C:\xampp\htdocs\user-authentication-system
```

### 4. Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a database named:

```text
user_db
```

Create the required users table according to the fields used by the project.

### 5. Configure the Database

Open:

```text
db.php
```

Make sure the database configuration matches your local MySQL setup.

Example local XAMPP configuration:

```php
mysqli_connect("localhost", "root", "", "user_db");
```

### 6. Run the Project

Open your browser and visit:

```text
http://localhost/user-authentication-system/
```

You can now register a new account and test the authentication system.

## 🔄 Application Flow

```text
Registration
     ↓
User Account Created
     ↓
Login
     ↓
Session Authentication
     ↓
Dashboard
     ↓
Profile Update
     ↓
Logout
```

## 📸 Screenshots

Screenshots of the application will be added here.

### Login

![Login](screenshots/login.png)

### Registration

![Registration](screenshots/register.png)

### Dashboard

![Dashboard](screenshots/dashboard.png)

### Profile

![Profile](screenshots/profile.png)

## 🔒 Security Notes

* User sessions are used to protect authenticated pages.
* Uploaded files are excluded from version control using `.gitignore`.
* Database configuration is intended for local XAMPP development.
* For production deployment, additional security measures such as password hashing, prepared statements, input validation, CSRF protection, and secure file-upload validation should be implemented.

## 🎯 Future Improvements

* Password reset functionality
* Email verification
* Stronger server-side validation
* Password hashing and secure authentication improvements
* Prepared SQL statements
* CSRF protection
* Improved file-upload validation
* User account deletion
* Deployment to a production server

## 👨‍💻 Author

**Vivek Sharma**

GitHub: [@Vivekkk49](https://github.com/Vivekkk49)

---

⭐ If you find this project useful, consider giving the repository a star.
