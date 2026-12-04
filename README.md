# TaskFlow

A simple task management application built with Laravel. It allows users to create projects, manage tasks, and reorder tasks using drag and drop.

## Requirements

- PHP 8.3 or newer
- Composer
- Node.js and npm
- MySQL
- Laravel-compatible PHP extensions

## Installation

**1. Clone the repository**

```bash
git clone https://github.com/AlSt2002/TaskFlow.git
cd TaskFlow
```

**2. Install PHP dependencies**

```bash
composer install
```

**3. Create your environment file**

```bash
cp .env.example .env
```

**4. Generate the application key**

```bash
php artisan key:generate
```

**5. Configure the database**

Open the `.env` file and update your database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskflow
DB_USERNAME=root
DB_PASSWORD=
```

Make sure the database exists before continuing.

**6. Run database migrations**

```bash
php artisan migrate
```

```bash
php artisan db:seed
```

**7. Install frontend dependencies**

```bash
npm install
```

**8. Start the application**

Open two terminal windows.

In the first one:

```bash
php artisan serve
```

In the second one:

```bash
npm run dev
```

The application should now be available at:

```text
http://127.0.0.1:8000
```

## Features

- Create, edit, view, and delete projects.
- Create, edit, view, and delete tasks.
- Assign task priorities automatically.
- Reorder tasks using drag and drop.
- Save task ordering in the database.

## Built With

- Laravel
- PHP
- MySQL
- JavaScript
- Bootstrap 5
- SortableJS
