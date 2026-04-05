# PHP Connection Factory

A lightweight, extensible Factory pattern for managing multiple connection types in PHP projects — database (MySQL/PDO), FTP, REST APIs, and SMTP mailer. Supports Production/Test environments via INI config sections, Singleton lifecycle, and auto-disconnect on shutdown.

Two variants are provided:

| Directory | PHP requirement | Notable features |
|-----------|----------------|-----------------|
| `php85/`  | PHP 8.5+       | Enums, `#[\NoDiscard]`, `public private(set)`, pipe operator, `clone()` with property override |
| `php56/`  | PHP 5.6+       | Class constants, no language-level Enums or attributes |

---

## Architecture

```
IConnectionConfig
  ├── IniConnectionConfig     — reads from .ini file sections
  └── ArrayConnectionConfig   — accepts plain PHP array

IConnection
  └── AbstractConnection
        ├── AbstractDbConnection  → MySqlConnection
        ├── AbstractFtpConnection → FtpConnection
        └── AbstractApiConnection → EbayApiConnection

MailerConnection              — standalone (no IConnection); returns PHPMailer instances

SingletonConfigTrait          — shared Singleton + auto-connect logic
ConnectionFactory             — central static entry point
ConnectionType (enum/const)   — Db | Ftp | Ebay | Mailer
Environment   (enum/const)    — Production | Test
```

---

## Supported connection types

| Type       | Class                | Underlying                |
|------------|----------------------|---------------------------|
| `Db`       | `MySqlConnection`    | PDO (MySQL / MariaDB)     |
| `Ftp`      | `FtpConnection`      | PHP FTP extension         |
| `Ebay`     | `EbayApiConnection`  | cURL + eBay REST API      |
| `Mailer`   | `MailerConnection`   | PHPMailer (SMTP)          |

---

## Configuration

Copy `_config.ini` to your project root (or any path) and fill in real credentials. **Never commit the file with real credentials.**

```ini
[db]
host = localhost
user = db_user
pass = db_password
name = db_name

[db_test]
host = 127.0.0.1
user = db_user_test
pass = db_password_test
name = db_name_test

[mailer]
host       = smtp.example.com
username   = mail@example.com
password   = secret
port       = 587
encryption = STARTTLS
from_email = mail@example.com
from_name  = My App
```

Sections ending in `_test` are used automatically when `Environment::Test` is active.

---

## Usage (PHP 8.5 variant)

### Bootstrap

```php
require_once 'ConnectionFactory.php';

// Optional: custom ini path (default: _config.ini next to ConnectionFactory.php)
ConnectionFactory::setIniPath('/path/to/config.ini');

// Switch to test environment globally
ConnectionFactory::setTestEnvironment();
```

### Database

```php
$db = ConnectionFactory::getDb();

$row  = $db->fetch('SELECT * FROM users WHERE id = ?', [$id]);
$rows = $db->fetchAll('SELECT * FROM orders WHERE status = ?', ['open']);

$db->query('UPDATE users SET name = ? WHERE id = ?', ['Alice', $id]);
echo $db->affectedRows(); // 1
```

### FTP

```php
$ftp = ConnectionFactory::getFtp();
$ftp->upload('/local/file.xml', '/remote/file.xml');
$files = $ftp->listFiles('/remote/');
```

### eBay REST API

```php
$ebay = ConnectionFactory::getEbay();
$result = $ebay->request('/sell/inventory/v1/inventory_item', ['SKU' => '12345']);
```

### Mailer (PHPMailer)

```php
// Pre-configured PHPMailer instance, ready to send
$mail = ConnectionFactory::newMailer('sender@example.com', 'Sender Name');
$mail->addAddress('recipient@example.com');
$mail->Subject = 'Hello';
$mail->Body    = 'World';
$mail->send();
```

### Test environment for a single call

```php
$dbTest = ConnectionFactory::getDb(Environment::Test);
```

### Inject config at runtime (e.g. for unit tests)

```php
ConnectionFactory::setConfig(
    ConnectionType::Db,
    new ArrayConnectionConfig([
        'host' => '127.0.0.1',
        'user' => 'root',
        'pass' => '',
        'name' => 'test_db',
    ])
);
```

---

## Extending with a new connection type

1. Add a case to `ConnectionType` (php85: enum; php56: class constant).
2. Add a section mapping in `ConnectionFactory::SECTION_MAP`.
3. Add a class mapping in `ConnectionFactory::CLASS_MAP`.
4. Implement the concrete class extending the appropriate abstract (or `AbstractConnection` directly).
5. Add a typed shortcut method to `ConnectionFactory` (optional but recommended).

---

## Requirements

- **php85/**: PHP 8.5+, PDO + pdo_mysql, FTP extension, cURL, PHPMailer
- **php56/**: PHP 5.6+, same extensions, PHPMailer

No Composer autoloader required — each file uses `require_once` internally.
To use Composer autoloading, add a `psr-4` mapping in `composer.json` and remove the `require_once` chain from `ConnectionFactory.php`.

---

## License

MIT — see [LICENSE](LICENSE).
