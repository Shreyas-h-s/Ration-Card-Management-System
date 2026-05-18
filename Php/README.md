# Ration Card Management System

Ration Card Management System is a web-based project built to manage the online ration card application process. A user can apply for a new ration card, receive a generated ration card ID, and later check the application status. The admin can review newly submitted applications and update each application as Active or Cancel.

## Project Flow

1. User opens the customer section.
2. User applies for a ration card by entering personal, address, ward, area, and image details.
3. The application is stored in the MySQL database with status New.
4. Admin logs in to the admin dashboard.
5. Admin reviews newly applied applications.
6. Admin updates the status to Active or Cancel.
7. User searches using the generated ration card ID and views the updated status.

## Main Features

- Customer dashboard
- New ration card application form
- Automatic ration card ID generation
- Image upload for applicant details
- Admin login
- Admin dashboard with application count summary
- New application listing
- Active and cancelled application listing
- In-progress review status for applications under verification
- Admin status update
- Eligibility checker before applying
- User-side application status tracker with timeline
- User status search by ration card ID
- Search by ward number and area
- Issued card view with dependent details
- MySQL database integration

## Technologies Used

- HTML5 for page structure
- CSS3 for styling
- JavaScript for form validation and dashboard data loading
- PHP for backend logic
- MySQL for database storage
- Apache/XAMPP for local server execution

## Folder Structure

```text
e-ration/
  html/                 HTML pages
  css/                  CSS files
  images/               Project images
  uploads/              Uploaded applicant images, created automatically
  *.php                 Backend PHP files
  database.sql          Database setup file
  README.md             Project documentation
```

## Important Pages

- `html/main.html` - Home page
- `html/customer.html` - Customer dashboard
- `html/request.html` - User request options
- `html/eligibility.html` - Eligibility checker and document checklist
- `html/apply.html` - Ration card application form
- `html/search.html` - User status search
- `html/admin-login.html` - Admin login page
- `html/admin.html` - Admin dashboard
- `adminsearch.php` - Admin application search
- `update.php` and `update_process.php` - Status update flow

## Admin Login

```text
Username: admin
Password: 123
```

## Database Setup

1. Start Apache and MySQL from XAMPP.
2. Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

3. Import `database.sql`.
4. The main database used by the project is:

```text
ss
```

## How to Run Locally

1. Copy the project folder into XAMPP htdocs:

```text
D:\xamp\htdocs\e-ration
```

2. Start Apache and MySQL in XAMPP.
3. Open the project:

```text
http://localhost/e-ration/html/main.html
```

## Sample User Journey

1. Open the customer page.
2. Click Request.
3. Click Apply Now.
4. Fill the application form and submit.
5. Note the generated ration card ID.
6. Admin logs in and updates the application status.
7. User searches the ration card ID to check the updated status.

## Project Purpose

The project demonstrates a simple full-stack government-service workflow using HTML, CSS, JavaScript, PHP, and MySQL. It focuses on reducing manual application tracking by storing user applications in a database and allowing the admin to update application status digitally.
