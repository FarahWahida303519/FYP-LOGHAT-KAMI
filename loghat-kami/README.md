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

## Expert workspace

Log in at `expert-login.php`. The expert area uses the supplied Loghat Kami logo and a shared green-and-cream layout.

- Dashboard: live submission counts, a 30-day trend, recent review activity and the pending queue.
- Submissions: search, status/category/district filters and pagination.
- Review: original recordings, preliminary checks, exact-word matches, corrections, approve/reject/request clarification, database drafts and review history. Reviews guard against another expert's newer decision.
- Verified Corpus: approved entries with search and CSV export.
- Categories: add/edit categories, choose icons, mark inactive and delete unused categories. Renaming updates assigned entries; used categories cannot be deleted.
- Reports: date-filtered status/category/district statistics, CSV downloads and browser Print / Save PDF.
- Contributors: read-only contribution directory. Expert users cannot grant roles or delete community accounts.
- My Settings: update your name/email after confirming your current password.

The screening page displays the existing rule checks. Speech recognition, semantic AI and confidence scoring are not connected. The interface does not fabricate those results.

Existing SQLite installations: run `C:\xampp\php\php.exe database\upgrade-expert.php` once to add category and private draft tables. This computer has already been upgraded. New SQLite setups create these automatically. New MySQL setups include the expert tables in `schema.sql`; existing MySQL upgrades require a database login with CREATE permission for the migration and DELETE permission for category/draft actions. Credentials remain in the private local configuration.

### Workflow verification

Run `powershell -ExecutionPolicy Bypass -File tests\expert-workflow.ps1` from this directory. The script creates an isolated temporary site/database and uses Playwright with installed Chrome. Set `LK_PLAYWRIGHT` to your Playwright module directory when needed. It does not alter the active database.

## Shared design

All active public, contributor and expert pages use `includes/site-header.php`, `includes/site-footer.php`, and `includes/site-head.php`. The shared identity, responsive navigation and light/dark colours are defined in `css/site-design.css` and `js/site-shell.js`. Change the shared components rather than adding another page-specific header. Account and expert login pages share the Kedah landscape panel in `includes/auth-story.php`.

To verify the shared design and contributor flows, run `powershell -ExecutionPolicy Bypass -File tests\expert-workflow.ps1 -BrowserTest site-identity.cjs`. The tests use an isolated database and cover registration, login, password visibility, EN/BM, keyboard tabs, submissions, shared headers and mobile navigation.

## Contributor workspace and saved words

After community login, open `contributor.php` for the dashboard. The shared sidebar links to `submissions.php` (private history), `screening.php?entry=ID` (private result and expert review history), `saved-words.php`, `favorites.php`, the corpus and the user guide.

- Results show actual submission timestamps, screening records, current status, original recordings and recorded expert corrections. Screening remains rule-based; no AI confidence values are invented.
- In corpus cards or an entry dialog, **Save word** adds an approved word to the signed-in user's `SAVED_WORD` rows. The same button removes it. Saved words survive logout and browser restarts.
- Saved Words supports search, category/availability filters, sorting, pagination, original audio and a selected-word detail panel. Star a saved word to add it to Favorites.
- Removing a saved word also removes its favorite flag. Duplicate saves do not create duplicate rows. If an expert withdraws an entry, saved lists show an unavailable reference and hide its unpublished text.
- Every saved-word operation is scoped to the authenticated user and protected by CSRF. Submission-result pages require ownership even when the entry has been published.

This installation has already been upgraded. For another existing installation run `C:\xampp\php\php.exe database\upgrade-contributor.php` with the configured database login (CREATE permission is required for that one-time upgrade). Fresh SQLite setup and the MySQL schema include saved-word storage.

Verify these flows without changing active data: `powershell -ExecutionPolicy Bypass -File tests\expert-workflow.ps1 -BrowserTest contributor-workflow.cjs`.

## Public homepage

`css/home-page.css` preserves the approved full-landscape banner, large cream text panel and overlapping heritage statistics band. Public statistics use approved corpus entries and their recordings, represented districts and configured loghat areas. Moderation queue counts are not returned by the public `/statistics` API. Verify the homepage with `powershell -ExecutionPolicy Bypass -File tests\expert-workflow.ps1 -BrowserTest homepage-public.cjs`.

## Persistent contributor navigation and Manage account

The contributor menu is shared by `includes/contributor-sidebar.php` and appears on every page for a signed-in contributor, including entry submission, corpus, homepage and account management. `css/contributor-navigation.css` reflows the available content width; `js/contributor-navigation.js` handles desktop collapse preferences, the mobile drawer, Escape and focus control. The homepage uses its available container width so the hero and statistics never collide when the menu is open.

Signed-in visitors to `account.php` or `expert-login.php` are directed to `manage-account.php`. Expert Settings also opens that page. It provides:

- Full name, unique username and email updates, confirmed with the current password. Sign-in continues to use email.
- Password changes with confirmation and the existing 12-character letter/number policy. A password version invalidates older sessions on their next request.
- The profile picture and personal details share one multipart form. Choose a photo, confirm your current password, then use Save profile at the bottom to commit them together. JPG, PNG and WebP images with 16–4096 pixels per side are stored as binary data in `USER_PROFILE_PHOTO`, keyed by the authenticated user ID. The private `avatar.php` endpoint serves only the signed-in user's database image. Removing a photo deletes that user's photo record.

This installation has been upgraded. For another existing database, run `C:\xampp\php\php.exe database\upgrade-account.php` before deploying the updated application. The additive migration retains existing accounts and assigns initial `member_ID` usernames. Fresh database schemas include the new fields. Test the complete feature set using `powershell -ExecutionPolicy Bypass -File tests\expert-workflow.ps1 -BrowserTest account-navigation.cjs`.


## Shared internal banners and persistent profile photos

Internal page introductions use the `internal-banner` class and `css/internal-banners.css` for the same landscape, light fade, navy heading and gold accent. Public, contributor, expert and account screens share this design; the main homepage retains its existing hero.

For existing deployments, `database/upgrade-profile-photos.php` creates per-user binary image storage and imports any valid existing file-based photos. `upgrade-account.php` also runs this step. The active local database is already upgraded. New database schemas include `USER_PROFILE_PHOTO`. The database backup now contains the actual profile images, rather than only filenames.

`manage-account.php` saves the selected picture and profile details in one database transaction after CSRF and current-password confirmation. Invalid images or profile details roll back the whole change. Picture removal is an option in the same form. The UI previews a selection and clearly asks the user to press Save profile; it does not upload immediately. `profile-photo.php` remains available for authenticated photo-only API clients. Account tests verify exact image bytes after reload and a new login, separate images for two accounts, invalid-file/CSRF rejection and photo removal.

Profile-picture uploads no longer have an application MB limit. The XAMPP Apache configuration in `.htaccess` disables PHP upload/post byte caps and Apache request-body caps for the two photo-upload handlers. Other hosting environments must configure their own request limits. MySQL photo storage uses LONGBLOB.

Manage account now has one Profile details card: picture first, personal fields next, and one Save profile button at the bottom. Password changes remain in their own clearly labelled security card.
