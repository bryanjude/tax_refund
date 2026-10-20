# Tax Tracer — Tax Filing & Refund Management System

Tax Tracer is a PHP-based web application concept for organizing tax-filing workflows, client accounts, document access and refund-status management through a client dashboard and administrative interface.

> **Project status:** Development project / prototype. Verify all workflows and security controls before using real personal or financial information.

## Features

### Public Website
- Tax services landing page
- About, contact and services pages
- Account registration and login entry points
- Tax-related calculator interface
  
  <img width="1400" height="1050" alt="Public Website" src="https://github.com/user-attachments/assets/b974f115-9b8c-492e-8856-0a698c541399" />


### Client Portal
- User registration and authentication
- Client dashboard
- Tax-filing workflow routes
- Tax-calculation route
- Refund-status page
- Profile and document-access functionality
  
  <img width="2665" height="1940" alt="Client account and filing workflow" src="https://github.com/user-attachments/assets/b4068cd6-c1e6-4201-a290-9192b613c009" />


### Administration
- Administrative dashboard
- User management
- User-status updates
- Refund record viewing and updates
- Uploaded-file viewing

  <img width="792" height="624" alt="Administrative tools" src="https://github.com/user-attachments/assets/f6d2eb07-0e4e-4137-91e5-40d9386fc049" />


Feature availability and completeness depend on the implementation of each workflow. A listed route or interface does not, by itself, prove that the feature is fully functional.

## Technology Stack

- **Backend:** PHP
- **Database access:** PDO
- **Database:** MySQL-compatible relational database, subject to the repository's configuration
- **Frontend:** HTML, CSS and JavaScript
- **UI framework:** Bootstrap-based interface and bundled frontend assets
- **Authentication:** PHP sessions and PHP password-hashing functions

## Repository Structure

```text
tax_refund/
├── admin/          # Administrative pages and operations
├── assets/         # Public website assets
├── dashboard/      # Client portal and related configuration
├── database/       # Database-related files
├── includes/       # Shared page components
├── index.php       # Public homepage
├── login.php       # User login
├── register.php    # User registration
├── forget_password.php
├── reset_password.php
├── router.php      # Custom route handling
├── about.php
├── contact.php
├── services.php
└── 404.php
```

This is a high-level map. Individual filenames and responsibilities may change as the application evolves.

## Requirements

- A PHP runtime compatible with the codebase
- MySQL or a compatible database server
- Apache or another web server configured for PHP
- A browser
- Git, if cloning the repository

Confirm the required PHP extensions and database version from the actual configuration before deployment.

## Local Setup

### 1. Clone the repository

```bash
git clone https://github.com/bryanjude/tax_refund.git
cd tax_refund
```

### 2. Configure the database

1. Inspect the `database/` directory for the schema or SQL import file.
2. Create a local database.
3. Import the repository's database schema and any required seed data.
4. Open `dashboard/config/config.php` and configure the database connection for your local environment.
5. Do not commit database passwords or other secrets to version control.

The exact schema-import command depends on the files present in the repository.

### 3. Configure the web server

Place the project in your local PHP web-server directory and configure the virtual host or document root.

The application contains a custom `router.php`. Configure URL rewriting and the application base path as required by the chosen local server. Verify that direct routes, login redirects and static assets work correctly.

### 4. Run and test

Open the local site through the configured web server. Test registration, login, client routes, administrative access and document access using non-sensitive test data.

Do not assume that all routes or workflows are functional simply because the homepage loads.

## Security Considerations

Before using this application with real tax records:

- Ensure each administrative action verifies the user's role server-side.
- Enforce document ownership checks before serving uploaded files.
- Validate all submitted data on the server.
- Use CSRF protection for state-changing requests.
- Regenerate session IDs after successful authentication and configure secure session cookies.
- Validate uploaded file types and sizes, and store sensitive documents outside the public web root where possible.
- Review password-reset flows and token expiration.
- Use HTTPS and keep database credentials outside publicly accessible files.
- Test tax calculations against authoritative rules applicable to the intended jurisdiction.

## Limitations

This repository should not be represented as a certified tax-preparation service or a live tax-authority integration unless those capabilities have been independently implemented and verified.

The presence of tax-filing, calculator and refund-status interfaces does not establish that tax returns are submitted to a government agency, refund estimates are legally accurate, or refunds are actually issued.

## Future Improvements

- Strengthen and centralize authentication and authorization
- Complete and test tax-calculation logic
- Improve document storage and access controls
- Add automated tests for registration, filing, refund updates and permissions
- Add audit logging for sensitive administrative changes
- Improve deployment documentation and environment configuration
- Add screenshots and a verified demonstration of completed workflows

## License

Check the repository for an existing license before redistributing or reusing the code. Do not claim a license that has not been explicitly provided.

## Repository

[https://github.com/bryanjude/tax_refund](https://github.com/bryanjude/tax_refund)
