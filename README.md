
# 🚀 User Management System (Laravel 11)

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![Laravel](https://img.shields.io/badge/laravel-11.x-red.svg)
![Bootstrap](https://img.shields.io/badge/bootstrap-5.x-purple.svg)

A modern, production-ready User Management System built with **Laravel 11**. This project features a robust authentication system, full CRUD capabilities, and a stunning **Futuristic Dark Gradient UI** with glassmorphism effects.

## ✨ Features

- **🔐 Authentication**: Secure Login, Registration, and Logout powered by standard Laravel Auth.
- **👥 User Management**:
  - View all users in a responsive table.
  - Create new users with extended details (Address, City, Country, etc.).
  - Edit existing user information.
  - Delete users securely.
- **🎨 Premium UI**:
  - **Dark Gradient Theme**: Deep aesthetic background (non-bright, comfortable for eyes).
  - **Glassmorphism**: Translucent cards and modals giving a modern feel.
  - **Responsive**: Fully optimized for Desktop, Tablet, and Mobile.
  - **Interactions**: Smooth hover effects and transitions.

## 🛠️ Tech Stack

- **Backend**: Laravel 11, PHP 8.2+
- **Database**: SQLite (Zero-config) / MySQL (Compatible)
- **Frontend**: Blade Templates, SCSS, Bootstrap 5
- **Build Tool**: Vite

## ⚙️ Installation

1.  **Clone the repository** (if not already local):
    ```bash
    git clone <repository-url>
    cd oops-crud/laravel-app
    ```

2.  **Install Dependencies**:
    ```bash
    composer install
    npm install
    ```

3.  **Environment Setup**:
    Copy the example env file and configure it:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Note: The project is pre-configured to use SQLite for instant setup.*

4.  **Database Migration**:
    ```bash
    php artisan migrate
    ```

5.  **Build Assets**:
    ```bash
    npm run build
    ```

## 🚀 Running the App

To start the development server:

```bash
php artisan serve
```

Access the application at: [http://127.0.0.1:8000](http://127.0.0.1:8000)

## 📸 Screenshots

| Registration Page | Dashboard |
|:---:|:---:|
| *(See Walkthrough)* | *(See Walkthrough)* |

## 🤝 Contributing

1.  Fork the repository.
2.  Create a feature branch (`git checkout -b feature/AmazingFeature`).
3.  Commit your changes (`git commit -m 'Add some AmazingFeature'`).
4.  Push to the branch (`git push origin feature/AmazingFeature`).
5.  Open a Pull Request.

---
**Developed with ❤️ using Laravel & SCSS.**
