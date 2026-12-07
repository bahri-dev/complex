# Complex Framework

A lightweight PHP MVC framework for building modern web applications with Progressive Web App (PWA) support.

**Version:** 2.2.0
**Author:** STAR SSS

## Features

- **MVC Architecture** - Clean separation of concerns with Models, Views, and Controllers
- **RESTful API Support** - Built-in REST controller and routing
- **Middleware System** - Authentication, CORS, PWA middleware
- **Database ORM** - Active record-style models with schema support
- **Session Management** - User authentication and authorization
- **Multi-language Support** - Easy localization
- **PWA Ready** - Progressive Web App capabilities with service workers
- **CLI Support** - Command-line interface for maintenance tasks
- **Logging System** - Built-in logging for debugging

## Requirements

- PHP 7.0 or higher
- MySQL/MariaDB
- Composer
- Node.js & npm (for frontend build)

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd complex
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install frontend dependencies:
```bash
npm install
```

4. Configure the application:
```bash
cp backend/configures/config.example.json backend/configures/config.json
```

Edit `config.json` with your database and environment settings.

5. Set up the database:
```bash
# Import the database schema from backend/database/dumps/
mysql -u root -p your_database < backend/database/dumps/schema.sql
```

## Quick Start

### Creating a Controller

Create a new file in `backend/controllers/`:

```php
<?php

namespace Controllers;

use Controllers\BaseController as Controller;

class HomeController extends Controller {
    public function index()
    {
        $this->_getView()
            ->setLayout('basic')
            ->setData('title', 'Home')
            ->setPage('home/index');
    }
}
```

### Creating a Model

Create a new file in `backend/models/`:

```php
<?php

namespace Models;

use Library\Model as Model;

class UserModel extends Model {
    protected static $table = "users";

    protected $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => null),
        array('name' => 'email', 'type' => 'varchar', 'default' => null),
        array('name' => 'name', 'type' => 'varchar', 'default' => null),
        array('name' => 'created_at', 'type' => 'datetime', 'default' => 'CURRENT_TIMESTAMP'),
    );
}
```

### Adding Routes

Edit `backend/router.php`:

```php
use Library\Route as Route;

Route::get('/', 'Home@index');
Route::get('/users', 'User@index');
Route::post('/users', 'User@store');
```

## Project Structure

```
complex/
├── backend/
│   ├── library/          # Core framework classes
│   ├── controllers/      # Application controllers
│   ├── models/           # Database models
│   ├── services/         # Business logic
│   ├── middlewares/      # Request middleware
│   ├── configures/       # Configuration files
│   ├── database/         # Migrations & dumps
│   ├── helps/            # Helper functions
│   ├── Complex.php       # Application bootstrap
│   └── router.php        # Route definitions
│
├── frontend/
│   ├── public/           # Compiled assets (CSS, JS, images)
│   ├── resources/        # Source files (SCSS, JS, languages)
│   └── views/            # HTML templates
│       ├── layouts/      # Page layouts
│       ├── pages/        # Page templates
│       └── components/   # Reusable components
│
├── vendor/               # Composer dependencies
├── index.php             # Application entry point
├── composer.json         # PHP dependencies
└── package.json          # Frontend dependencies
```

## Development

### Building Frontend Assets

Watch for changes:
```bash
npm run watch
```

Build for production:
```bash
npm run build
```

### CLI Commands

Run commands via CLI:
```bash
php complex command:name
```

### Logging

Enable logging in `config.json`:
```json
{
    "SAVE_LOG_FILE": true,
    "SHOW_LOG_VIEW": true
}
```

Use in code:
```php
use Library\Log as Log;
Log::addLog("Message here");
```

## Configuration

Key configuration options in `backend/configures/config.json`:

| Option | Description |
|--------|-------------|
| `ENV` | Environment (`production` or `development`) |
| `SITE_TITLE` | Application title |
| `SQL_HOST` | Database host |
| `SQL_DB` | Database name |
| `DEFAULT_PAGENUM` | Items per page |
| `ADMIN_PATH` | Admin panel path |
| `SAVE_LOG_FILE` | Save logs to file |
| `DEFAULT_LANG` | Default language |

## Version History

### v2.2 (2020/10/23 - Present)
- Current development version

### v2.1 (2020/06/30 - 2020/10/22)
- Middleware enhancements
- Service layer improvements

### v2.0 (2019/10/23 - 2020/06/29)
- Initial MVC structure
- Core framework classes
- Frontend templates and assets

## Contributing

Contributions are welcome! Please see [TODO.md](TODO.md) for planned features.

## License

MIT License

---

For detailed coding conventions, see [`.claude/CLAUDE.md`](.claude/CLAUDE.md)
