# Student Project Management System (SPMS)

## 1. Project Overview

The Student Project Management System (SPMS) is a web-based application designed to help students manage academic projects, supervisors monitor student progress, and administrators manage project assignments.

The system provides a central platform for managing academic projects efficiently.

## 2. Project Objectives

- To simplify academic project management.
- To allow students to submit and manage projects.
- To enable supervisors to monitor assigned projects.
- To allow students to submit progress reports.
- To help administrators assign projects to supervisors.

## 3. Technologies Used

- HTML5 – Web page structure.
- CSS3 – Website styling and responsive design.
- JavaScript – Client-side interactivity.
- PHP – Server-side programming.
- MySQL – Database management.
- XAMPP – Local development environment.

## 4. Main System Features

### Student
- Register and log in.
- View the student dashboard.
- Submit academic projects.
- View submitted projects.
- Edit and delete projects.
- Submit project progress reports.

### Supervisor
- Log in to the system.
- View assigned projects.
- Monitor student progress reports.
- Update project status.

### Administrator
- Log in to the administrator dashboard.
- View the number of students and supervisors.
- View total projects.
- View unassigned projects.
- Assign projects to supervisors.

## 5. Database

Database name: `spms_database`

Main database tables include:

- users
- students
- supervisors
- categories
- projects
- progress_reports

## 6. Installation and Setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the SPMS project folder into `C:\xampp\htdocs\`.
4. Open phpMyAdmin.
5. Create or import the database named `spms_database`.
6. Configure the database connection through the `SPMS_DB_USER` and
   `SPMS_DB_PASS` environment variables. Set `SPMS_DB_HOST` and
   `SPMS_DB_NAME` too if the local defaults (`127.0.0.1` and
   `spms_database`) do not apply. For local XAMPP requests only, the
   application can use XAMPP's default `root` account with an empty password
   when no username is configured. Do not expose this setup to a network or
   use it in production; configure a dedicated MySQL account and password
   for any non-local deployment.
7. Open the browser.
8. Visit:

   `http://localhost/spms/spms/public/`

## 7. Conclusion

The Student Project Management System provides an organized way to manage academic projects. It supports students, supervisors, and administrators through different system functionalities.