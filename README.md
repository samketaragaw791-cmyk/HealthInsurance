# Health Insurance Management System

This repository contains a legacy PHP application for managing health insurance workflows, including customer, staff, hospital, and administrator pages.

## Requirements

- A PHP runtime with the extensions required by the application
- MySQL
- A web server configured to serve this directory

## Setup

1. Create a local MySQL database for the application.
2. Configure the database connection values in the connection files for your environment. The checked-in values are local development placeholders and should not be used in production.
3. Configure your web server document root to this directory and open `index.php`.

This is a legacy codebase. Review and update its database APIs and security controls before using it with real accounts or health information.

## Project notes

- PHP pages and supporting HTML/CSS are kept at the project root.
- Several files are named as backups or copies and are retained as supplied.
- No database dump or patient dataset is included.
