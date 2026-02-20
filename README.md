# Laravel TeamUp

Laravel TeamUp is an MVP web application built with Laravel to manage sports-related content, clubs, and user interactions. The platform allows administrators to organize sports information, create content, manage clubs.

![Screenshot](.github/assets/screenshot.webp)

### Features

- **Sports CRUD**: Full create, read, update, delete functionality for sports management
- **Related Content**: Manage clubs, articles, and comments associated with sports
- **Admin Interface**: Basic administrative dashboard for content management
- **Auth System**: Standard Laravel authentication and authorization

## Getting Started

### Prerequisites

- PHP >= 8.3
- Composer
- Node.js and npm (or pnpm)
- SQLite (default Laravel database)

### Installation

### Docker Method (Recommended)

1. Clone the repository:
```bash
git clone <repository-url>
cd laravel-teamup
```

2. Build and start the containers:
```bash
docker-compose up --build -d
```

3. The application will be available at [http://localhost:8000](http://localhost:8000)

### Manual Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd laravel-teamup
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install Node.js dependencies:
```bash
pnpm install
```

4. Create a copy of the `.env` file:
```bash
cp .env.example .env
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Configure your database settings in the `.env` file

7. Run database migrations:
```bash
php artisan migrate --seed
```

8. Start the development server:
```bash
php artisan serve
```

## Usage

1. Register an account or log in if you already have credentials
2. Access the admin dashboard at `/admin/dashboard`
3. Create sports categories from the sports management section
4. Add clubs, content, and comments related to each sport
5. Manage users and their permissions as needed

## Technologies Used

- Laravel 12.x
- PHP 8.3+
- SQLite (default Laravel database)
- Tailwind CSS
- Vite
- PostCSS
- Docker
- Docker Compose

## Contributing

Feel free to submit pull requests for bug fixes or feature enhancements. For major changes, please open an issue first to discuss what you would like to change.

## License

This project is licensed under the MIT License - see the LICENSE file for details.
