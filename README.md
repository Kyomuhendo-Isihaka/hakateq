# Hakateq Solutions Website

The public-facing website and administration interface for **Hakateq Solutions Limited**, built to present software services, company information, and manage website content.

## Overview

This repository contains the PHP-based Hakateq website, including the public pages, administrative interface, database layer, shared system settings, frontend assets, and cPanel deployment configuration.

## Features

- Company and service presentation pages
- Administrative dashboard and content management
- PHP/MySQL backend
- Shared database connection and system settings layer
- Responsive frontend assets and components
- cPanel deployment configuration
- Custom 404 handling and Apache configuration

## Tech Stack

- **PHP**
- **MySQL / MySQLi**
- **HTML5**
- **CSS3**
- **JavaScript**
- **Bootstrap / Admin UI assets**
- **Apache / .htaccess**
- **cPanel deployment**

## Project Structure

```text
hakateq/
├── admin/              # Administrative interface
├── classes/            # Database and system classes
├── dist/               # Frontend/admin assets
├── inc/                # Shared includes
├── libs/               # Supporting libraries
├── plugins/            # Frontend/admin plugins
├── index.php           # Main website entry point
├── initialize.php      # Runtime configuration
├── config.php          # App bootstrap and shared helpers
├── about.html          # Company information page
└── .cpanel.yml         # cPanel deployment configuration
```

## Local Setup

Clone the repository and place it in a PHP-capable local server environment such as Apache/XAMPP.

```bash
git clone https://github.com/Kyomuhendo-Isihaka/hakateq.git
```

Create/import the required MySQL database, then configure the application using server environment variables where appropriate:

```text
HAKATEQ_BASE_URL
HAKATEQ_DB_HOST
HAKATEQ_DB_USERNAME
HAKATEQ_DB_PASSWORD
HAKATEQ_DB_NAME
HAKATEQ_DEV_USERNAME
HAKATEQ_DEV_PASSWORD_HASH
```

The application keeps development-friendly defaults for local database connectivity, but credentials intended for deployed environments should be provided outside source control.

## Security

Sensitive credentials should never be committed directly to the repository. Runtime database credentials and the developer-account password hash are read from environment variables so production secrets can remain outside Git history.

If any previously committed credential was ever used in a live environment, rotate it before deployment because removing it from the current version does not remove it from Git history.

## Deployment

The repository includes `.cpanel.yml` and Apache configuration files for cPanel-based deployment. Production configuration should be supplied through the hosting environment rather than hard-coded into tracked files.

## Developer

**Isihaka Kyomuhendo**  
Software Developer • Backend Engineer • Mobile App Developer

GitHub: [@Kyomuhendo-Isihaka](https://github.com/Kyomuhendo-Isihaka)

---

> Building practical digital systems for real organizations.

## Pre-release smoke checks

After a staging deployment, open the public service pages, verify the custom 404 response, and confirm that administrative routes require authentication. Check that public pages cannot expose database configuration or shared system settings. Record the deployed revision before promoting changes.
