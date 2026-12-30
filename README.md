# GetBack Travel Agency

**Course:** Web Application Development (PHP & MySQL)  
**University:** Jamhuriya University  
**Class:** CA23s  
**Project Date:** December 2026

## Project Description

GetBack Travel Agency is a web application developed using PHP and MySQL. It provides travel destinations, packages, booking, payment records, receipts, and an admin dashboard.

All website content is managed through a MySQL database. Cookies (Remember Me) and sessions are used to manage user authentication and access control. Sessions expire after 5 minutes of inactivity.

## Group Members

1. **Ayuub Cabdaziz Mohamed** – Group Leader  
   Student ID: C1230083

2. **Zakaria Mahad Mohamud**  
   Student ID: C1230133

3. **Ahmed Awies Ahmed**  
   Student ID: C1230565

4. **Abduqadir Ali Mahamud**  
   Student ID: C1230544

## Technologies Used

- PHP 8+
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP
- phpMyAdmin

## How to Run the Project (XAMPP)

1. Copy the project folder into `xampp/htdocs`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Create a database and import `database/getback.sql`.
5. Configure the database connection in the `config/` folder.
6. Open the project in your browser using its folder name.

Example: `http://localhost/GetBack_Trvel_Agency/`

## Project Folder Structure

- `admin/` – Admin dashboard, user management, and content management.
- `assets/` – CSS, JavaScript, and images.
- `auth/` – User registration, login, logout, and authentication.
- `config/` – Database connection configuration.
- `customer/` – Customer bookings and profile.
- `database/` – MySQL database file.
- `includes/` – Shared PHP files, sessions, header, footer, and forms.
- `uploads/` – Uploaded pictures.
- Root PHP files – Home, destinations, packages, booking, payment, receipt, and contact pages.

## Important Notes

- Payments are for demonstration purposes only. No real money is transferred.
- An administrator marks payments as Paid.
- Forgot Password checks username, email, and phone because no email server is configured.
- Change default administrator credentials before deploying the project publicly.

## Project Submission

**Submission Month:** December 2026

**Developed by:** GetBack Travel Agency Group  
**Jamhuriya University – Faculty of Computer Science & IT**