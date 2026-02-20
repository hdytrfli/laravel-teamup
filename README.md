# Laravel TeamUp

Laravel TeamUp is an MVP web application built with Laravel to manage sports-related content, clubs, and user interactions. The platform allows administrators to organize sports information, create content, manage clubs, and moderate comments.

![Screenshot](.github/assets/screnshot.webp)

## Features

- **Sports Management**: Create, edit, and delete sports categories with descriptions and images
- **Content Management**: Add and manage articles, news, and other content related to each sport
- **Club Management**: Organize sports clubs under specific sports categories  
- **Comment System**: Manage user comments related to sports
- **Admin Dashboard**: Centralized interface to manage all aspects of the platform
- **User Authentication**: Built-in Laravel authentication system



## Getting Started

### Prerequisites

- PHP >= 8.3
- Composer
- Node.js and npm (or pnpm)
- MySQL or other compatible database

### Installation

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
- MySQL
- Tailwind CSS
- Vite
- PostCSS

## Contributing

Feel free to submit pull requests for bug fixes or feature enhancements. For major changes, please open an issue first to discuss what you would like to change.

## License

This project is licensed under the MIT License - see the LICENSE file for details.
