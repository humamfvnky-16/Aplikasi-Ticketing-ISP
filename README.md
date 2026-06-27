# Ticketing System

A production-ready web-based ticketing system for ISP customer service.

## Tech Stack
- Backend: Laravel 13
- Frontend: Vue.js 3 with Vite
- Database: PostgreSQL
- Authentication: Laravel Sanctum
- Styling: Tailwind CSS

## Setup Instructions

1. Clone the repository and navigate to the project directory.

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install Node.js dependencies:
   ```bash
   npm install
   ```

4. Set up the database:
   - Create a MySQL database named 'laravel'
   - Update `.env` file with your database credentials

5. Run migrations:
   ```bash
   php artisan migrate
   ```

6. Seed the database:
   ```bash
   php artisan db:seed
   ```

7. Build assets:
   ```bash
   npm run build
   ```

8. Start the development server:
   ```bash
   php artisan serve
   ```

9. For frontend development:
   ```bash
   npm run dev
   ```

## User Roles and Permissions

- **Admin**: Full access
- **Customer Service (CS)**: Create, view, close tickets
- **NOC**: Assign technicians, update priority
- **Technician**: Update status, upload proof
- **Manager**: View dashboard and reports only

## API Endpoints

- `POST /api/login` - User login
- `GET /api/user` - Get authenticated user
- `GET /api/tickets` - List tickets
- `POST /api/tickets` - Create ticket
- `GET /api/tickets/{id}` - Get ticket details
- `PUT /api/tickets/{id}` - Update ticket
- `POST /api/tickets/{id}/assign` - Assign technician
- `POST /api/tickets/{id}/status` - Update status
- `POST /api/tickets/{id}/upload` - Upload attachment

## Sample Users

- Admin: admin@example.com / password
- CS: cs@example.com / password
- NOC: noc@example.com / password
- Technician: tech1@example.com / password
- Manager: manager@example.com / password

## Features

- Ticket management with status workflow
- Role-based access control
- Technician task assignment
- File uploads for proof
- Audit logging
- Dashboard with statistics
- Mobile-friendly interface

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
