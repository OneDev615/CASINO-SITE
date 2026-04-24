# Local Setup

This repository is a mixed PHP + MySQL + Node.js project:

- The PHP app serves the website from the repository root.
- The Node.js app in `server/` handles Socket.IO and game logic.
- Both parts use the same MySQL database.

## What Is Already Present In This Repo

- PHP vendor files are already committed in `core/libs/`.
- Node dependencies are already present in `server/node_modules/`.
- The main local configuration files are:
  - `core/sql.php`
  - `server/config.js`
  - `template/js/app.js`

## What Is Missing On This Machine Right Now

The current terminal has:

- `node` installed
- `npm` installed
- `php` missing from PATH
- `composer` missing from PATH
- `mysql` missing from PATH

## Recommended Windows Setup

The easiest way to run this project on Windows is:

1. Install Laragon or XAMPP with:
   - PHP 7.2
   - Apache or Nginx
   - MySQL / MariaDB
2. Put this repository inside your web root, or create a virtual host pointing to the repo root.
3. Make sure the site is reachable with a local host name like `casino.test` or `localhost`.
4. Keep Node.js installed separately for the `server/` app.

## Required Configuration

### 1. Database config for PHP

Edit `core/sql.php`:

- `DB_HOST`
- `DB_USER`
- `DB_PASS`
- `DB_NAME`

Example local values:

```php
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "casino");
```

### 2. Database and app config for Node

Edit `server/config.js`:

- `config_site.url`
- `config_site.server_port`
- `config_site.database.database`
- `config_site.database.host`
- `config_site.database.user`
- `config_site.database.password`

For local testing, use your local site URL and the same database credentials as `core/sql.php`.

### 3. Frontend Socket.IO URL

`template/js/app.js` has been adjusted to connect automatically to the current host with `PORT`, instead of the hardcoded demo server.

## Starting The Project

### PHP website

Start Apache/Nginx from Laragon or XAMPP and point it to this repository root.

### Node realtime server

From the repo:

```powershell
cd server
npm start
```

This starts `server/server.js`, which listens on the port from `server/config.js`.

## Important External Dependencies

This project is not fully standalone. It still depends on:

- A working MySQL schema with the expected tables
- A valid MortalSoft / slots API configuration stored in the database
- Optional payment provider credentials
- Optional Steam / trading credentials

## Known Blockers

Before the site can run correctly, you still need:

1. A database dump or an existing `casino` schema
2. Rows in tables such as `info` and `apis`
3. A valid slot API key / URL

No SQL dump was found in this repository, so database import data likely has to come from the original vendor or another environment.

## First Health Checks

Once PHP and MySQL are installed:

1. Open the site in the browser and confirm PHP loads without a fatal error.
2. Start `server/server.js`.
3. Confirm the browser connects to Socket.IO on the configured port.
4. Verify the database contains:
   - `info`
   - `apis`
   - `users`
   - `users_transactions`

## Security Note

The repository currently contains hardcoded credentials and keys in `server/config.js`. Before using this outside a disposable test environment, rotate and replace them.
