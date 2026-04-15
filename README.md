Dentech - Dental Clinic Management System
A Laravel-based dental clinic management system designed for managing appointments, treatments, and patient records.

Project Group

-Dave Ramos

-James Allawan

-Karl Eñola

-Relpando Saquilon

//To run dentech

create a database in phpMyAdmin name dentech_db
then import dentech_db.zip
copy the dentech file and paste it into htdocs in xampp folder


in Vscode
open terminal
run: composer install, npm install, npm run build

php artisan key:generate

php artisan config:clear
php artisan cache:clear
php artisan storage:link

php artisan serve//

## Features

- User authentication (Admin, Patient, Guest)
- Appointment booking and management
- Treatment catalog
- Admin dashboard for managing appointments, treatments, and patients
- Patient dashboard for viewing appointments
- Responsive UI with Tailwind CSS

## Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js and npm
- MySQL or another database supported by Laravel
- Web server (Apache/Nginx) or use Laravel's built-in server

## Installation

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd studentportal
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies:**
   ```bash
   npm install
   ```

4. **Environment Setup:**
   - Copy the environment file:
     ```bash
     cp .env.example .env
     ```
   - Update `.env` with your database credentials and other settings:
     ```env
     APP_NAME="Dental Student Portal"
     APP_ENV=local
     APP_KEY=
     APP_DEBUG=true
     APP_URL=http://localhost

     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=studentportal
     DB_USERNAME=your_username
     DB_PASSWORD=your_password
     ```

5. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

6. **Database Setup:**
   - Create a database in MySQL (e.g., `studentportal`)
   - Run migrations:
     ```bash
     php artisan migrate
     ```
   - (Optional) Seed the database:
     ```bash
     php artisan db:seed
     ```

7. **Build Assets:**
   ```bash
   npm run build
   ```

8. **Serve the Application:**
   - For development:
     ```bash
     php artisan serve
     ```
     Access at: http://localhost:8000

   - Or configure your web server to point to the `public` directory.

## Usage

- **Admin Login:** Visit `/admin/login` (default credentials may be set in seeders)
- **Patient Registration:** Visit `/auth/register`
- **Guest Booking:** Available on the treatments page

## Email Setup (Real Inbox Delivery)

To send actual booking emails (on submit and on admin approval/cancellation/reschedule), configure SMTP in your .env file.

1. Use Gmail SMTP values:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_ENCRYPTION=tls
MAIL_USERNAME=your_gmail_address@gmail.com
MAIL_PASSWORD=your_16_char_gmail_app_password
MAIL_FROM_ADDRESS=your_gmail_address@gmail.com
MAIL_FROM_NAME="Dental Student Portal"
```

2. Generate a Gmail App Password:

- Enable 2-Step Verification on your Google account.
- Open Google Account > Security > App passwords.
- Create an app password and copy the 16-character value into MAIL_PASSWORD.

3. Apply new settings:

```bash
php artisan config:clear
php artisan cache:clear
```

4. Verify behavior:

- Book an appointment as guest or logged-in user with an email in the booking form.
- You should receive an immediate "booking received" email.
- When admin confirms/cancels/reschedules, you should receive a status update email again.

## Testing

Run the test suite:
```bash
php artisan test
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Run tests
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
