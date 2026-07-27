# Campus Laundry Management Web Application - Soak&Spin

A full-stack web application designed to streamline and automate laundry tracking and scheduling for university students. This project was developed as a practical campus utility solution to optimize service management and improve student day-to-day convenience.

## 🚀 Features
- **Responsive UI:** A clean interface built with HTML5 and CSS3, optimized for student use across mobile and desktop devices.
- **Form Validation:** Client-side JavaScript to validate user inputs during registration and login.
- **User Authentication:** Back-end login routing to verify credentials against stored records.
- **Database Management:** Structured storage for user profiles and account details.

## 🛠️ Tech Stack
- **Front-end:** HTML5, CSS3, JavaScript (ES6)
- **Back-end:** PHP
- **Database:** MySQL
- **Database Management:** phpMyAdmin (via XAMPP local server environment)


## 📷 Application Preview
![Soak & Spin Home Page](Screenshots/LoginPage.png)

## 💻 Local Setup & Installation

Follow these steps to run the application locally on your machine:

### Prerequisites
1. Install [Node.js](https://nodejs.org) on your computer.
2. Install a local server bundle like [XAMPP](https://apachefriends.org) to run MySQL and phpMyAdmin.

### Steps to Run
1. Clone or download this project repository to your local machine.
2. Open **XAMPP Control Panel** and start the **Apache** and **MySQL** modules.
3. Open your browser, go to `http://localhost/phpmyadmin`, and create a database named `laundry_db`. Import your project's SQL tables if applicable.
4. Open your terminal or command prompt inside your project folder.
5. Initialize dependencies and start the local Node.js server:
   ```bash
   node server.js
   ```
   *(Note: Change `server.js` to `app.js` if your main backend file uses that name.)*
6. Open your web browser and navigate to `http://localhost:3000` (or your specific port) to use the application.
