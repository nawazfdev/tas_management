# Task Manager Laravel Application

A simple Laravel web application for task management with drag-and-drop functionality and project organization.

## Features

-  Create, edit, and delete tasks
-  Drag and drop task reordering with automatic priority updates
-  Project management with task filtering
-  Clean, responsive Bootstrap UI
-  MySQL database storage
-  AJAX-powered task reordering

## Requirements

- PHP 8.1 or higher
- Composer
- MySQL 5.7+ or MySQL 8.0+
- Node.js and NPM (for frontend dependencies)
- Web server (Apache/Nginx)

## Installation & Setup

### 1. Clone or Download the Project

```bash
# If using Git
git clone https://github.com/nawazfdev/tas_management.git task-manager
cd task-manager

# Or download and extract the project files
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install JavaScript Dependencies

```bash
npm install
npm run build
```

### 4. Environment Configuration

```bash
# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Database Setup

Edit the `.env` file and configure your MySQL database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Create the database:
```mysql
CREATE DATABASE task_manager;
```

### 6. Run Migrations

```bash
php artisan migrate
```

### 7. Seed Sample Data (Optional)

To create some sample projects and tasks for testing:

```bash
php artisan tinker
```

Then run the following commands in Tinker:

```php
// Create sample projects
$project1 = App\Models\Project::create(['name' => 'Website Redesign', 'description' => 'Complete redesign of company website']);
$project2 = App\Models\Project::create(['name' => 'Mobile App', 'description' => 'Develop mobile application']);

// Create sample tasks
App\Models\Task::create(['name' => 'Design homepage mockup', 'priority' => 1, 'project_id' => $project1->id]);
App\Models\Task::create(['name' => 'Implement responsive design', 'priority' => 2, 'project_id' => $project1->id]);
App\Models\Task::create(['name' => 'Set up authentication', 'priority' => 1, 'project_id' => $project2->id]);
App\Models\Task::create(['name' => 'Create user dashboard', 'priority' => 2, 'project_id' => $project2->id]);

exit
```

### 8. Start the Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Production Deployment

### 1. Web Server Configuration

#### Apache (.htaccess)
Ensure the `.htaccess` file in the `public` directory is properly configured. Laravel includes this by default.

#### Nginx
Add this to your Nginx configuration:

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/task-manager/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 2. Production Environment Setup

```bash
# Optimize for production
composer install --optimize-autoloader --no-dev

# Cache configuration and routes
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 3. Environment Variables

Update your production `.env` file:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=

# Use strong database credentials
DB_HOST=your-production-db-host
DB_DATABASE=task_manager_prod
DB_USERNAME=secure_username
DB_PASSWORD=secure_password
```

## Usage

### Managing Projects

1. Click "Projects" in the navigation
2. Create new projects with names and descriptions
3. Edit or delete existing projects
4. View tasks associated with each project

### Managing Tasks

1. Go to the main "Tasks" page
2. Add new tasks with optional project assignment
3. Use the dropdown to filter tasks by project
4. Drag and drop tasks to reorder them (priority updates automatically)
5. Edit task names and project assignments
6. Delete tasks when completed

### Drag and Drop Functionality

- Tasks can be reordered by dragging and dropping
- Priority numbers update automatically based on position
- Changes are saved via AJAX without page refresh
- Visual feedback shows when items are being dragged

## Technical Details

### Database Schema

**projects table:**
- id (primary key)
- name (string)
- description (text, nullable)
- created_at, updated_at (timestamps)

**tasks table:**
- id (primary key)
- name (string)
- priority (integer)
- project_id (foreign key, nullable)
- created_at, updated_at (timestamps)

### Key Components

- **Models:** Project, Task with Eloquent relationships
- **Controllers:** TaskController, ProjectController with resource methods
- **Views:** Blade templates with Bootstrap 5 styling
- **JavaScript:** jQuery UI Sortable for drag-and-drop functionality
- **AJAX:** Real-time task reordering without page refresh

## Troubleshooting

### Common Issues

**Database Connection Error:**
- Verify MySQL is running
- Check database credentials in `.env`
- Ensure database exists

**Permission Errors:**
```bash
sudo chmod -R 755 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

**Missing Dependencies:**
```bash
composer install
npm install && npm run build
```

**Drag and Drop Not Working:**
- Ensure jQuery and jQuery UI are loaded
- Check browser console for JavaScript errors
- Verify CSRF token is properly set

## Support

For issues or questions about this application, please check:
1. Laravel documentation: https://laravel.com/docs
2. Verify all requirements are met
3. Check error logs in `storage/logs/laravel.log`