# PHP & MySQL Task Manager

A simple task management CRUD (Create, Read, Update, Delete) application built with PHP (PDO) and MySQL for CIT 234.

## Features

- **Create** new tasks with a title, optional description, and status (`Pending`, `In Progress`, `Completed`)
- **Read** and display tasks from the `tasks` table in MySQL
- **Update** existing task details and status
- **Delete** tasks from the database

## Project Structure

- `index.php` — Lists tasks and links to create, edit, or delete entries
- `create.php` — Form and handler for inserting a new task
- `edit.php` — Form and handler for updating an existing task
- `delete.php` — Handler for removing a task
- `db.php` — Database connection configuration using PDO
- `database.sql` — SQL script to create `crud_app_db`, the `tasks` table, and sample records
- `.env.example` — Example environment/database configuration template

## Local Setup (XAMPP)

1. Copy the project files into your XAMPP web root (for example, `C:\xampp\htdocs\CRUD APPLICTAION`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), go to the **Import** tab, select `database.sql`, and click **Import** to create `crud_app_db` and the `tasks` table.
4. Check `db.php` so your local MySQL host, database name (`crud_app_db`), username, and password match your XAMPP setup.
5. Open `http://localhost/CRUD%20APPLICTAION/index.php` in your browser.
