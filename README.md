# Pet Vaccination Tracking System

A web application for tracking pet vaccinations, built with PHP, HTML, CSS, and MySQL.

## Project Overview

This system allows pet owners to track their pets' vaccination records. It provides a simple interface to manage owners, pets, and vaccination records with full CRUD (Create, Read, Update, Delete) functionality.

## Features

- Dashboard with summary statistics
- Owner management (add, view, edit, delete)
- Pet management (add, view, edit, delete)
- Vaccination record management (add, view, edit, delete)
- Vaccination status tracking (up to date, due soon, overdue)
- Reports and statistics

## Technologies Used

- PHP 7.4+
- MySQL/MariaDB
- HTML5
- CSS3
- Font Awesome icons

## Installation

1. Clone or download the repository to your XAMPP's htdocs folder
2. Create a MySQL database named `pet_vaccination_db` (or use the default configuration in `db_config.php`)
3. Open your web browser and navigate to `http://localhost/PetVaccinationTrackingSystem/setup.php` to initialize the database
4. After setup is complete, navigate to `http://localhost/PetVaccinationTrackingSystem/` to start using the application

## Database Structure

The application uses three main tables:
- `owners`: Stores information about pet owners
- `pets`: Stores information about pets and their owners
- `vaccinations`: Stores vaccination records for pets

## File Structure

```
PetVaccinationTrackingSystem/
├── css/
│   └── style.css             # Main stylesheet
├── includes/
│   ├── header.php            # Common header
│   ├── footer.php            # Common footer
│   └── functions.php         # Helper functions
├── db_config.php             # Database configuration
├── setup.php                 # Database setup script
├── database.sql              # SQL schema and sample data
├── index.php                 # Dashboard/home page
├── owners.php                # Owner listing page
├── owner_add.php             # Add owner page
├── owner_edit.php            # Edit owner page
├── owner_view.php            # View owner details page
├── pets.php                  # Pet listing page
├── pet_add.php               # Add pet page
├── pet_edit.php              # Edit pet page
├── pet_view.php              # View pet details page
├── vaccinations.php          # Vaccination listing page
├── vaccination_add.php       # Add vaccination page
├── vaccination_edit.php      # Edit vaccination page
├── vaccination_view.php      # View vaccination details page
├── reports.php               # Reports and statistics page
└── README.md                 # This file
```

## Usage

1. Start by adding owners
2. Add pets for each owner
3. Record vaccinations for each pet
4. Use the dashboard to monitor upcoming and overdue vaccinations
5. View reports for statistics and insights

## Credits

Developed as a Web Programming course project by [Your Name] at Istanbul Medipol University. 