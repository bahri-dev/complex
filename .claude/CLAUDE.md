# Complex PHP Framework - Project Conventions

## Project Overview

Complex is a lightweight PHP MVC framework (v2.2.0) for building web applications with Progressive Web App (PWA) support.

**Technology Stack:**
- Backend: PHP with custom MVC architecture
- Frontend: Bootstrap 4.6.2, jQuery 3.8, Webpack 5, Dart Sass (Node.js 22+)
- Database: MySQL with Model-based ORM

## Directory Structure

```
complex/
├── backend/
│   ├── library/          # Core framework classes (Controller, Model, Route, etc.)
│   ├── controllers/      # Application controllers
│   ├── models/           # Database models
│   ├── services/         # Business logic (Auth, JWT, Validation)
│   ├── middlewares/      # Request processing (Auth, CORS, PWA)
│   ├── configures/       # Configuration (config.json, Config.php)
│   ├── database/         # Migration files
│   ├── helps/            # Helper functions
│   ├── Complex.php       # Main application bootstrap
│   └── router.php        # Route definitions
├── frontend/
│   ├── public/           # Compiled assets (CSS, JS, images)
│   ├── resources/        # Source SCSS/JS, language files
│   └── views/            # HTML templates (layouts, pages, components)
├── index.php             # Application entry point
└── composer.json         # PHP dependencies
```

## PHP Coding Conventions

### Namespacing
- All classes use namespaces matching directory structure
- Format: `Namespace\ClassName` (e.g., `Controllers\UserController`, `Models\UserModel`)
- Use `use` statements for imports at top of file

```php
namespace Controllers;

use Library\Controller as Controller;
use Models\UserModel;
```

### Class Naming
- Classes use PascalCase: `UserController`, `UserModel`
- Controllers end with `Controller`: `UserController`
- Models end with `Model`: `UserModel`
- Services end with `Service`: `AuthService`
- Middlewares end with `Middleware`: `AuthMiddleware`

### Method Naming
- Public methods use camelCase: `login()`, `forgotPassword()`
- Protected/private methods use camelCase with underscore prefix: `_getRequest()`, `_getView()`
- Magic methods: `__construct()`, `__toString()`

### Variable Naming
- Variables use camelCase: `$userName`, `$hashedPassword`
- Class properties: camelCase with visibility modifiers
- Constants: UPPER_SNAKE_CASE: `CORRECT_PATH`, `TABLE_PREFIX`

### File Security
- Every file must start with security check:
```php
if ( ! defined('CORRECT_PATH')) exit();
```

### Documentation Blocks
- Use multi-line comment blocks for file headers:
```php
/**********************************************************************************************
 *
 *      Controller Class
 *
 *      Request, Response, View, Session, Language instances
 *
 **********************************************************************************************/
```

- Use single-line PHPDoc for methods:
```php
/**
 *      get request
 *      @return Request
 */
protected function _getRequest()
```

## Controller Conventions

Controllers extend `Library\Controller` or a base controller:

```php
namespace Controllers;

use Controllers\BaseController as Controller;

class UserController extends Controller {
    public function login()
    {
        $this->_setErrorCodesEnabled(['ERR1001']);
        $this->_getView()
            ->setLayout('basic')
            ->setData('title', 'Log In')
            ->setPage('user/login');
    }
}
```

### Controller Helper Methods
- `_getRequest()` - Get Request instance
- `_getResponse()` - Get Response instance
- `_getView()` - Get View instance
- `_getSession()` - Get Session instance
- `_getLanguage()` - Get Language instance
- `_setJSON($bool)` - Set JSON response mode
- `_setErrorCodesEnabled($array)` - Enable error codes for view

## Model Conventions

Models extend `Library\Model` and define schema:

```php
namespace Models;

use Library\Model as Model;

class UserModel extends Model {
    protected static $table = "users";

    protected $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => null),
        array('name' => 'email', 'type' => 'varchar', 'default' => null),
        array('name' => 'created_at', 'type' => 'datetime', 'default' => 'CURRENT_TIMESTAMP'),
    );
}
```

### Model Methods
- `Model::find($id)` - Find by primary key
- `Model::where($query)` - Start query with where clause
- `Model::create($array)` - Create new instance
- `->get()` - Get single record
- `->getAll()` - Get multiple records
- `->save()` - Insert or update
- `->delete()` - Delete record
- `->update($key, $val)` or `->update($array)` - Update attributes
- `->getAttribute($key)` - Get attribute value
- `->isExist()` - Check if record exists

### Query Builder
```php
UserModel::where('`status` = 1')
    ->andWhere('`role` = "admin"')
    ->orderBy('created_at', false)
    ->limit(10)
    ->getAll();
```

## Routing Conventions

Routes defined in `backend/router.php`:

```php
use Library\Route as Route;

// Basic routes
Route::get('/login', 'User@login');
Route::post('/login', 'User@signin');

// REST routes
Route::rest('/post', 'Post')->middleware('Auth');

// With parameters
Route::get('/post/{slug}', 'Post@detail')->middleware('Auth');

// Admin routes
Route::get('/admin', 'Admin\Dashboard@index');
```

### Route Format
- `Route::get($path, 'Controller@method')`
- `Route::post($path, 'Controller@method')`
- `Route::rest($path, 'Controller')` - Creates RESTful routes

### Middleware
- Applied via `->middleware('Name')` or `->middleware(['Auth', 'API'])`
- Middleware classes in `backend/middlewares/`

## Frontend Conventions

### View Structure
- Layouts: `frontend/views/layouts/`
- Pages: `frontend/views/pages/`
- Components: `frontend/views/components/`

### View Rendering
```php
$this->_getView()
    ->setLayout('basic')      // Use layout from views/layouts/basic.html
    ->setData('title', 'Page')
    ->setPage('user/login');  // Render views/pages/user/login.html
```

### CSS/SCSS
- Source files in `frontend/resources/scss/`
- Compiled to `frontend/public/css/`
- Use SCSS with Bootstrap 4.6 conventions

### JavaScript
- Source files in `frontend/resources/js/`
- Compiled with Webpack to `frontend/public/js/`
- jQuery 3.8 for DOM manipulation

## Configuration

### Main Config
- Location: `backend/configures/config.json` (copy from config.example.json)
- JSON format with settings for ENV, database, paths, etc.

### Key Config Options
```json
{
    "ENV": "production",
    "SITE_TITLE": "Complex",
    "SQL_HOST": "localhost",
    "SQL_DB": "",
    "DEFAULT_PAGENUM": 10,
    "ADMIN_PATH": "admin",
    "SAVE_LOG_FILE": false,
    "DEFAULT_LANG": "en"
}
```

## Service Layer

Business logic in `backend/services/`:
- `AuthService` - Authentication logic
- `JWTService` - JWT token handling
- `ValidateService` - Input validation

## Middleware Pattern

Middlewares in `backend/middlewares/`:
- Implement `handle()` method - returns bool
- Implement `errorHandler()` - called when handle() returns false
- Implement `afterHandler()` - called after response

## Common Patterns

### Singleton Pattern
Core classes use `getInstance()`:
```php
$request = Request::getInstance();
$db = Database::getInstance();
```

### Error Handling
- Use error codes: `'ERR1001'`, `'ERR1002'`, etc.
- Error messages in language files: `frontend/resources/languages/en.json`
- Display errors via URL parameter: `/login?error=ERR1001`

### Logging
```php
use Library\Log as Log;
Log::addLog("Message here");
```

### Password Handling
```php
// Hash
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Verify
if (password_verify($input, $hashed)) { ... }
```

## Development Notes

- Entry point: `index.php` loads `Complex.php` and `router.php`
- Autoloading: Custom PSR-0-like autoloader via `Complex::autoload()`
- Table names: Uses `TABLE_PREFIX` + `$table` + `TABLE_SUFFIX`
- Always check `CORRECT_PATH` is defined in files
- JSON config loaded via `Config::getConfig('KEY')`
