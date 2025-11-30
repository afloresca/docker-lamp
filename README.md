ON YOUR FEET STORE SETUP INSTRUCTIONS
=====================================

## 1. INSTALLATION
   - This project is intended to be executed inside docker
      - To execute it in docker 
         - go inside docker-lamp folder
         - execute docker compose up -d
   - If you have already an XAMPP instance, you can copy the content of www folder inside www XAMPP folder


## 2. DATABASE SETUP
   - To create the database and sample data go to: http://localhost/database/setup_database.php
   - This will automatically create the database and sample data
   - Alternatively database can be setup executing the content of the create.sql file in phpMyAdmin (or any other MySQL/MariaDB client)
      - to log into phpMyAdmin; 
         - go to http://localhost:8080/ 
         - **Username:** root
         - **Password:** uoc2025

## 3. ACCESS THE STORE
   - Main store: http://localhost/
   - Admin panel: http://localhost/admin.php
      - **Username:** admin
      - **Password:** uoc2025
   - An Admin access has been implemented in the webpage's header, just to test it easily. </br> **This access should be removed in a production environment.**

## 4. FEATURES IMPLEMENTED
   - Complete database design
   - Dynamic categories and products
   - Shopping cart with session management
   - Guest and registered user checkout
   - Order processing and storage
   - Admin order viewing panel
   - Responsive CSS design

## 5. POINTS COVERED
   ✅ Point 1: Database design and implementation </br>
   ✅ Point 2: Basic HTML/PHP store structure </br>
   ✅ Point 3: Shopping cart management </br>
   ✅ Point 4: On line purchase process </br>
   ✅ Point 5: Admin panel </br>

**Note: Images have been retrieved randomly from internet. Sneaker photo is AI created for fun.**