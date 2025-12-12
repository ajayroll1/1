# MySQL Database Setup

## Important: Database Configuration

This project now uses **MySQL** instead of SQLite.

## Configuration Steps:

### 1. Update Database Credentials

Edit `database.php` and update these constants:

```php
define('DB_HOST', 'localhost');  // Your MySQL host
define('DB_NAME', 'pages');      // Your database name
define('DB_USER', 'root');       // Your MySQL username
define('DB_PASS', '');           // Your MySQL password
```

### 2. Create Database

The database will be created automatically if it doesn't exist, OR you can create it manually:

```sql
CREATE DATABASE pages CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

### 3. Tables

Tables will be created automatically when you first run the application, OR you can use the SQL file:

- `create_tables_pages_db.sql` - Contains MySQL table creation queries

### 4. Server Requirements

- PHP MySQLi extension must be enabled
- MySQL server must be running
- Database user must have CREATE DATABASE permission (for auto-creation)

## Files Converted to MySQL:

✅ `database.php` - MySQLi connection
✅ `init_database.php` - MySQL table creation
✅ `login.php` - MySQL queries
✅ `dashboard.php` - MySQL queries
✅ `verify_certificate.php` - MySQL queries
✅ `view_certificate.php` - MySQL queries
✅ `reset_admin.php` - MySQL queries
✅ `reset_admin_direct.php` - MySQL queries
✅ `test_certificate.php` - MySQL queries

## All SQLite References Removed:

- ❌ SQLite3 extension checks removed
- ❌ SQLITE3_TEXT, SQLITE3_ASSOC removed
- ❌ fetchArray() replaced with fetch_assoc()
- ❌ bindValue() replaced with bind_param()
- ❌ exec() replaced with query()
- ❌ lastErrorMsg() replaced with error property

## Testing:

1. Update database credentials in `database.php`
2. Visit `login.php` - Database and tables will be created automatically
3. Login with default credentials or use `reset_admin_direct.php`

