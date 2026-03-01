# MedTransparency

A web-based medical review and cost transparency platform built with Laravel.

## Features

- **Patient Features:**
  - Search and view hospitals
  - View hospital details and doctors
  - Add reviews with ratings
  - Upload medical bills and prescriptions
  - Connect reviews via thread (comma-separated IDs)
  - View personal dashboard with review history

- **Monitor Features:**
  - Add/edit hospitals
  - Add/edit doctors
  - Delete fake reviews
  - Suspend users
  - Approve/reject uploaded documents

## Tech Stack

- **Backend:** Laravel 10 (PHP 8.1+)
- **Frontend:** Blade + Tailwind CSS + Alpine.js
- **Database:** MySQL
- **Authentication:** Laravel Breeze

## Installation

### Prerequisites

- PHP 8.1 or higher
- Composer
- MySQL
- Node.js & NPM (optional, for asset compilation)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd medtransparency
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Create environment file**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Configure database**
   
   Edit `.env` file with your database credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=medtransparency
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

6. **Create database**
   ```bash
   mysql -u root -p -e "CREATE DATABASE medtransparency;"
   ```

7. **Run migrations**
   ```bash
   php artisan migrate
   ```

8. **Seed the database**
   ```bash
   php artisan db:seed
   ```

9. **Create storage link**
   ```bash
   php artisan storage:link
   ```

10. **Start the development server**
    ```bash
    php artisan serve
    ```

11. **Access the application**
    
    Open your browser and navigate to: `http://localhost:8000`

## Default Credentials

### Monitor Account
- Email: `monitor@medtransparency.com`
- Password: `password`

### Sample Patient Accounts
- Email: `john@example.com` | Password: `password`
- Email: `jane@example.com` | Password: `password`
- Email: `robert@example.com` | Password: `password`

## Project Structure

```
medtransparency/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # All controllers
│   │   ├── Middleware/       # Role middleware
│   │   └── Requests/         # Form request validations
│   └── Models/               # Eloquent models
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── resources/
│   └── views/                # Blade templates
├── routes/
│   ├── web.php               # Web routes
│   └── api.php               # API routes
└── config/                   # Configuration files
```

## User Roles

| Role | Permissions |
|------|-------------|
| **Patient** | Search hospitals, view details, add reviews, upload documents, view dashboard |
| **Monitor** | All patient permissions + manage hospitals, doctors, reviews, documents, users |

## Database Schema

### Users
- id, name, email, password, role (patient/monitor), status (active/suspended)

### Hospitals
- id, name, state, district, area, address, pincode, latitude, longitude, is_verified

### Doctors
- id, hospital_id, name, specialization, experience

### Reviews
- id, user_id, hospital_id, doctor_id, treatment_type, money_spent, medicines_text, review_text, rating, thread

### Medical Documents
- id, review_id, file_path, type (bill/prescription), verification_status

## Security Features

- CSRF protection
- Form request validation
- Role-based middleware
- Auth middleware
- File upload validation (jpg, png, pdf, max 5MB)
- SQL injection protection via Eloquent

## License

This project is open-source and available under the MIT License.
