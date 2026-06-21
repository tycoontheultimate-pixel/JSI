Installation Guide

Before you begin, install XAMPP on your computer (Windows or macOS).

Step 1: Install XAMPP

Download and install XAMPP from the official website.

Step 2: Copy the Project Folder

After installing XAMPP, extract the js1 project folder and copy it into the htdocs directory inside your XAMPP installation folder.

Typical locations:

Windows: C:\xampp\htdocs
macOS: /Applications/XAMPP/htdocs
Step 3: Start XAMPP Services

Open the XAMPP Control Panel and start the following services:

Apache
MySQL

(You do not need to start any "PHP Browser" service.)

Step 4: Open phpMyAdmin

Open your web browser and navigate to:

http://localhost/phpmyadmin
Step 5: Locate the Database Files

Inside the project folder, open the database folder. It contains the SQL database files required for the application.

Step 6: Find the Database Name

Open the project's configuration file (using Visual Studio Code or Notepad) and locate the database name. It may look something like:

js_lss

Copy the database name exactly as shown.

Step 7: Create the Database
In phpMyAdmin, click New from the left sidebar.
Paste the copied database name into the Database name field.
Click Create.
Step 8: Import the First Database
Select the newly created database.
Click the Import tab.
Click Choose File.
Select the first SQL file from the database folder.
Click Import.
Step 9: Import the Second Database

The project includes a second SQL file (used for the Mathematics module).

While still in the same database, click the Import tab again.
Choose the second SQL file.
Click Import.

Note: You do not need to create another database. Simply import the second SQL file into the existing database.

Step 10: Run the Project

Once both SQL files have been imported successfully, open your web browser and navigate to:

http://localhost/js1

(Replace js1 with the actual name of your project folder if it is different.)

The application should now be ready to use.

Summary

Install XAMPP.
Copy the js1 folder into htdocs.
Start Apache and MySQL.
Open http://localhost/phpmyadmin.
Create the database (e.g., js_lss).
Import the first SQL file.
Import the second SQL file into the same database.
Open http://localhost/js1 in your browser.
