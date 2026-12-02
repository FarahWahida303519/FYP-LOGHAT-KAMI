# Loghat Kami FYP

The active application is **plain PHP with PDO**, without Laravel.

Start Apache in XAMPP and open http://localhost/FYP-PROJECT%20CODE%20CHATGPT/ .

- `loghat-kami/`: active PHP application; see [setup and database instructions](loghat-kami/README.md).
- Community accounts: `loghat-kami/account.php`.
- Approved expert accounts: `loghat-kami/expert-login.php`.
- Existing `.html` URLs forward to their `.php` equivalents.
- `laravel/`: previous implementation, retained for reference; it is not required to run the PHP site.

PHP connects to SQL through `loghat-kami/includes/bootstrap.php`. The current local connection uses SQLite; MySQL setup is also provided. Renaming HTML alone does not create a database connection.
