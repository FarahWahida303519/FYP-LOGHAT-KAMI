# Loghat Kami in plain PHP

## Open the site

Start **Apache** in the XAMPP Control Panel and open [the community account page](http://localhost/FYP-PROJECT%20CODE%20CHATGPT/loghat-kami/account.php#register). Select **Register** to join or **Log in** for an existing account. The **EN / BM** switch also works on the other pages.

## Follow one registration

1. Open `account.php` to see the name, email, password and confirmation fields.
2. In `js/connected.js`, the registration form sends those values to `api.php?route=/register`.
3. `api.php` checks the session token and calls `User::registerAccount()` in `includes/User.php`.
4. PHP validates the input, hashes the password, assigns a speaker ID and inserts a contributor in `USER_ACCOUNT`. The database enforces unique email addresses.
5. PHP starts a new authenticated session. The browser opens the contributor's submissions page.

Login uses `User::login()` and `password_verify()`. The account page also supports profile changes with the current password and logout. UI text comes from the page templates and `includes/ms.json`. Words, examples and expert comments are displayed as submitted.

## Database

This computer currently uses **SQLite through PDO**. Its active database path is in `includes/database.local.php`; the data is stored outside the website, under the local application-data folder. To back up the database, stop Apache and copy the SQLite file. Keep the local configuration private.

`database/schema.sql` defines all nine ERD tables and the reference data for MySQL/MariaDB. `database/schema.sqlite.sql` defines the same relationships for SQLite. On this computer the separate MySQL database **loghat_kami_php** contains the schema, but MariaDB reported a damaged privilege index while creating a dedicated account. The two databases do not synchronize.

For a new installation:

- **SQLite:** From this folder run `C:\xampp\php\php.exe database\setup-sqlite.php`. Start Apache using the same Windows account, or grant its service account access to the data directory. Set `LK_DATA_DIR` to choose a private writable directory.
- **MySQL:** On a healthy XAMPP installation, start MySQL and run `C:\xampp\php\php.exe database\setup.php`. The CLI installer creates a new database, imports the schema and saves a dedicated application login in the local configuration. The optional environment variables `LK_SETUP_USER` and `LK_SETUP_PASSWORD` supply the installer login. For an existing schema, configure a dedicated account with SELECT, INSERT and UPDATE access and set the local PDO connection explicitly. Switching the connection does not copy existing data.

## Contributions and review

`includes/DialectEntry.php` handles dependent district choices, submissions, optional word and sentence recordings, preliminary text checks, expert decisions, review history and the approved public corpus. Preliminary checks currently use simple rules. Experts assess linguistic accuracy and pronunciation.

Expert accounts are provisioned locally after eligibility has been verified. The CLI script `database/expert.php` takes the full name, email and age as arguments and reads the password from standard input. Public registration always assigns the contributor role.

The old HTML filenames forward to their PHP equivalents. The active interface loads `js/connected.js`; the older `js/app.js` and `js/data.js` belong to the browser prototype.
