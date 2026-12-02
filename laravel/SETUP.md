# Loghat Kami Laravel and SQL setup

The connected application is in `laravel/`. The original `loghat-kami/` interface is preserved as the earlier browser-only prototype. Open the Laravel app to use server accounts and SQL; opening the original HTML files will still open the demo.

## Start on this computer

From the workspace root in PowerShell:

```powershell
.\start-laravel.ps1
```

Open <http://127.0.0.1:8000>. Stop the development server with Ctrl+C. If port 8000 is occupied, use ` .\start-laravel.ps1 -Port 8001`.

The workspace has a separate, checksum-verified PHP 8.4 runtime in `.tools/php/` and installed Composer dependencies in `laravel/vendor/`. XAMPP PHP 8.0 was not replaced. Laravel 13 requires PHP 8.3 or newer; this project's installed development dependencies are tested with PHP 8.4.

The ready-to-run local configuration uses **SQLite**, a persistent SQL database at `laravel/database/database.sqlite`, so you can start without a database service. The same migrations were also tested on XAMPP's MariaDB using a separate temporary instance. For MySQL/phpMyAdmin use the instructions below.

## Use MySQL or MariaDB

1. Start MySQL in XAMPP and create a **new empty database**, for example `loghat_kami`, using `utf8mb4_unicode_ci`. Use a database account with access to that database.
2. Edit `laravel/.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=loghat_kami
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

3. Choose **one** schema setup method:

   - Recommended: from the workspace root run:

     ```powershell
     .\.tools\php\php.exe laravel\artisan migrate --seed
     ```

   - Or select the empty database in phpMyAdmin and import `laravel/database/sql/loghat_kami_mysql.sql`. The import includes the reference areas/districts and Laravel's migration ledger, so `artisan migrate` will not recreate the imported tables.

4. Run ` .\.tools\php\php.exe laravel\artisan config:clear` and restart the server.

Switching databases does not transfer accounts or contributions from SQLite. Keep backups before any later data migration. No existing XAMPP databases were changed by the implementation.

## Accounts and expert provisioning

Contributors register through the website. Passwords require at least 12 characters including letters and numbers and are hashed on the server. Public registration always creates a contributor. No shared expert password or seeded user account is included.

Create an expert account from the workspace root:

```powershell
.\.tools\php\php.exe laravel\artisan loghat:expert expert@example.com --name="Expert Full Name" --age=55 --since-childhood
```

The command prompts privately for a password. Only use `--since-childhood` after confirming the speaker's background. It enforces the supplied age 50-60 eligibility and does not overwrite an existing account. The project owner provisions these accounts; no Admin web role was added.

## Schema and decisions

All nine ERD entities, named attributes, PKs and FK relationships are implemented. SQL `STRING` is represented as `VARCHAR`; IDs are unsigned integers. `AIScreeningService` is a PHP service, not a tenth entity. Laravel adds one technical `migrations` table. Sessions and rate-limit cache use files, avoiding extra business tables.

- `LANGUAGE_EXPERT.user_id` is unique (optional one-to-one profile).
- `AI_SCREENING_RESULT.entry_id` is unique (one current result).
- Each entry can have one `WORD` recording and one `EXAMPLE_SENTENCE` recording. Audio remains optional pending Dr's resolution of the report inconsistency. `duration` is nullable because no trusted duration analyser is installed; the app does not invent measurements.
- `corpus_id` is null until expert approval. Rejection removes the corpus link. Public endpoints check both approval and corpus membership.
- Review history is append-only through the application. `correction_notes` stores JSON containing the reason plus the linguistic text before and after the review. This preserves original text without adding undocumented schema columns. A stale review is rejected with HTTP 409.
- `expert_label` remains null, awaiting Dr's definition. It is not substituted with an expert's ID.
- One assigned expert's decision currently changes entry status, matching the existing approval workflow. Multi-expert consensus remains an unresolved policy, not an implemented claim.
- The old prototype's phone, avatar, village and extra-note fields are not copied into undocumented SQL columns. The connected account form uses `full_name`, email and password; entries use the diagram's fields.

Districts are configured in `config/geography.php` using the project owner's supplied grouping:

| Area | Districts |
|---|---|
| Loghat Hulu | Baling, Sik, Padang Terap |
| Loghat Hilir | Kota Setar, Pendang, Yan, Kuala Muda |

The dropdown filters districts when an area changes, and the server validates the pair. Other districts are not silently assigned. If the mapping changes later, review existing data before reseeding; the seeder does not delete districts removed from configuration.

## Screening and audio

The current screening service performs transparent **rule checks**, not AI inference. It stores completeness information and review flags without standardising dialect words. No spelling accuracy, pronunciation scoring or AI performance is claimed. A real evaluated AI model remains a separate integration step.

Uploads are limited to 5 MB per recording and validated on the server using MIME types. MP3, WAV, OGG, M4A and browser-generated WebM are accepted. Recordings are stored outside the public web directory; unauthenticated users can access only recordings attached to published entries. No synthetic speech is presented as a dialect recording. Microphone recording stops at 60 seconds and requires localhost or HTTPS and browser permission.

Text drafts use sessionStorage scoped to the signed-in account, and do not contain audio. Accounts, submissions and review decisions do not use localStorage. Only the theme preference uses localStorage. Old demo data is not automatically imported or trusted as verified data.

## Verification

From the workspace root:

```powershell
.\.tools\php\php.exe laravel\vendor\phpunit\phpunit\phpunit -c laravel\phpunit.xml
node --check laravel\public\js\connected.js
```

The suite covers registration, hashing, role injection, login/logout, rate limiting, required profile password, ownership, private entry/audio access, uploaded file rejection, separate audio types, area matching, expert eligibility, approval/rejection, retained review snapshots, conflicting reviews, public-data filtering, rendered pages and cross-site request protection. Tests use an isolated in-memory SQLite database by default.

## Deployment boundary

For an internet deployment, serve **only `laravel/public/`**, use HTTPS and set `APP_ENV=production`, `APP_DEBUG=false`, and `SESSION_SECURE_COOKIE=true`. Keep `.env`, database files, session files, private recordings and `.tools` inaccessible from the web. Apache access rules deny the Laravel source directory and permit its `public/` directory. Do not use `php artisan serve` as a production server. Configure backups, a restricted database user and dependency updates before launch. These controls are implemented and tested development protections, not a claim of an independent security audit.
