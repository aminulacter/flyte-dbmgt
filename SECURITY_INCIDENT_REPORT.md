# Security Incident and Vulnerability Report

**Project:** BDQMGT / Uber Queue Management (`bdmgt`)  
**Site:** bdqmgt.com  
**Report date:** 28 December 2026  
**Scope of cleanup:** local copy at `/home/aminul/officeProject/bdmgt`  
**Live cPanel path seen in logs:** `/home/flyte/bdqmgt.com`

This report covers the malware incident, the cleanup already done on the local copy, and additional application vulnerabilities found after that cleanup.

---

## 1. Executive summary

The project was compromised by a **PHP webshell / backdoor toolkit**. The `.bak` files were duplicate copies of existing PHP files, not the virus itself.

The local copy has been cleaned of the known malware files. **The live cPanel server was not cleaned from this laptop.** Other sites on the same cPanel account can still be affected until the live account is scanned.

After cleanup, the application still has several serious weaknesses. The most important are unrestricted file upload into a public folder, debug mode enabled, unauthenticated maintenance/report routes, and secrets stored in plaintext.

---

## 2. Virus type and threat type

| Item | Finding |
|---|---|
| Malware type | PHP webshell and backdoor toolkit |
| Family marker | `BiaoJiOk` in `epinyins.php` |
| Threat type | Remote code execution and persistent unauthorized access |
| Secondary threats | File-upload abuse, credential theft, cross-site spread on shared hosting |
| What `.bak` files were | Copies of existing PHP files, not encrypted ransomware |
| Confirmed past use | 19 Aug 2025 webshell hits against `config/config/cache.php` using `eval()` and `openssl_decrypt()` |

Attack leftovers included nested dropper folders, zip files with obfuscated PHP, empty shell stubs, and the `BiaoJiOk` marker. Some of those files were touched again in 2026.

---

## 3. Cleanup already performed on the local copy

### Removed

| Category | Count | Notes |
|---|---|---|
| `.bak` copies | 7,621 | About 38 MB; 7,410 were under `vendor/` |
| Actual malware files | 21 | Marker, dropper folders, zip payloads, empty stubs |
| Log files deleted earlier | 3 | `error_log`, `public/error_log` (12 GB), `storage/logs/laravel.log` |
| **Total malware/copy files removed** | **7,642** | Local copy only |

Deleted malware paths:

- `epinyins.php`
- `bootstrap/cache/cache/` including `mkv_689d355fb36e0.zip` and `ogv_68a21a356c1b4.zip`
- `routes/routes/`
- `tests/Unit/Unit/` including `f4v_689d356694cc3.zip`
- `app/Exceptions/Exceptions/`
- `public/setup.php`
- `.well-known/acme-challenge/logs.php`
- `resources/lang/index.php`
- `resources/views/uber/virtualAgent/radio.php`

### After cleanup

- Remaining `.bak` files: **0**
- Remaining `BiaoJiOk` matches: **0**
- Laravel files such as `public/index.php`, `bootstrap/app.php`, and `artisan` were kept
- `vendor/` matched the `.bak` copies and had no prepended malware
- Uploaded photos in `public/uberimage` did not contain PHP

### What this cleanup did **not** do

- It did not clean the live cPanel server
- It did not rotate passwords or `APP_KEY`
- It did not rebuild `vendor/` with Composer
- It did not fix application vulnerabilities listed below
- `/home/aminul/officeProject/backup-bdmgt.zip` still contains 7,621 `.bak` files and `logs.php`

---

## 4. Other vulnerabilities found

Severity is based on impact if the live site is reachable from the internet.

### Critical

#### 4.1 Unrestricted file upload into a public folder

`app/Services/DocumentStoreService.php` accepts any client extension and writes the file into `public/uberimage`.

- No MIME check
- No allow-list of image types
- The commented validation in `UberUserController` and `ProfileController` shows image checks were disabled
- A logged-in user can upload a `.php` file and then request it from the web

This is a likely path for the original compromise.

#### 4.2 Debug mode is enabled

- `.env`: `APP_ENV=local`, `APP_DEBUG=true`
- `server_db.env`: `APP_ENV=production`, `APP_DEBUG=true`

Debug mode can leak stack traces, file paths, SQL, and environment values. The 12 GB `public/error_log` was produced by this setting. `facade/ignition` 2.17.7 is present; debug error pages must stay off in production.

#### 4.3 Secrets stored in plaintext

`.env` and `server_db.env` contain database credentials, `APP_KEY`, and mail settings. These files were present in the infected copy. Treat every secret in them as exposed and rotate them.

Do not commit these files. `.gitignore` already ignores `.env`, but `server_db.env` is not ignored.

#### 4.4 Unauthenticated routes

These routes have no `auth` middleware:

| Route | Risk |
|---|---|
| `GET /all-clear` | Anyone can clear cache/views/config/routes and trigger a test email |
| `GET /clear` | Anyone can run Artisan clear/cache commands |
| `GET /daily-attach-report` | Anyone can generate and email a token report |
| `GET /testuser` | Unauthenticated test endpoint |

`/daily-attach-report` also dumps a success message with `dd()`.

### High

#### 4.5 Login has no rate limit and leaks account existence

`LoginController::login()` replaces Laravel’s default login and does not use throttle middleware. Failed logins return different messages for unknown email vs wrong password, which allows user enumeration.

The same method stores/compares `confirm_password`. The users table still has a `confirm_password` column.

#### 4.6 Broken object-level authorization on tokens

Agent, manager, retailer, and virtual-agent actions load tokens with `TokenEntry::find($id)` and do not always check that the token belongs to the current user or service point.

Examples:

- `AgentController::tokenServicing($id)` claims any token ID
- `AgentController::tokenServed()` and `virtualTokenServed()` update any token ID
- `AgentController::receiveMessage($id)` returns any token as JSON
- Similar patterns exist in `ManagerController`, `RetailerController`, and `VirtualAgentController`

A logged-in user of one role/branch may read or change another branch’s tokens by changing the ID.

#### 4.7 State-changing actions use GET

Delete, status, and cache-clear actions are GET routes, for example:

- `/admin/user/delete/{id}`
- `/admin/issue/delete/{id}`
- `/manager/counter/delete/{id}`
- `/clear`

GET requests are easier to trigger accidentally and are weaker against CSRF than POST/PUT/DELETE with a token.

#### 4.8 Public archives and reports

These files sit under `public/` and can be downloaded if the live site still has them:

- `public/uber.zip` (19 MB)
- `public/uberimage.zip` (18 MB)
- `public/exports/TokenReport(2026-01-18).xlsx`

The Excel report can contain driver names, phone numbers, and vehicle numbers.

#### 4.9 Document root may expose project files

Root `.htaccess` rewrites requests into `public/`, but it does not deny `.env`, `server_db.env`, `storage/`, or `vendor/`. If cPanel document root is the Laravel project root rather than `public/`, those files may be reachable unless the host blocks them.

#### 4.10 Laravel 8 is end-of-life

`composer.lock` has Laravel **v8.83.27**. Laravel 8 no longer receives security fixes. PHP constraint is `^7.3|^8.0`.

### Medium

#### 4.11 Weak password and account controls

- User create/update requires a password but sets no minimum length or complexity
- `User::$fillable` includes `user_role`
- Password reset routes are disabled, so recovery is operationally weak
- Registration routes are disabled, which is good

#### 4.12 Session and cookie settings

- `SESSION_SECURE_COOKIE` is not set in `.env`
- Session encryption is off
- 20 session files were present in `storage/framework/sessions` in this copy

#### 4.13 CORS and host trust

- `config/cors.php` allows all origins for `api/*`
- `TrustHosts` is commented out in `app/Http/Kernel.php`

#### 4.14 Upload and stored XSS follow-on risk

If image validation is re-enabled with `svg` allowed, SVG upload can become stored XSS. Current code does not validate type at all, which is worse.

#### 4.15 Information disclosure and leftover test data

- `robots.txt` allows all crawlers
- `VirtualAgentController::sendMessage()` returns token ID 135
- Hardcoded email addresses exist in report/mail code
- `AttachReportController` still contains test dates and `dd()`

#### 4.16 Cron mail job

`sendemail:cron` is scheduled every minute. If the live cron is active, confirm it cannot be abused to send reports or leak data.

---

## 5. Other cPanel projects

**Yes, other projects on the same cPanel account can be affected.**

A PHP webshell runs as the cPanel user. That user can usually write into every addon domain, subdomain, and document root on the account.

| Check | Result |
|---|---|
| Live `/home/flyte` | Not present on this laptop; live sites were not scanned |
| Local sibling folders in `officeProject` | No `BiaoJiOk`, no `epinyins.php`, no nested dropper folders |
| `echohealth` `.bak` files | 4 ordinary backup files, not this malware pattern |
| `backup-bdmgt.zip` | Still infected: 7,621 `.bak` files and `logs.php` |

Local sibling folders looking clean does **not** prove the live cPanel sites are clean.

---

## 6. How much threat was removed

| Scope | Status |
|---|---|
| Local `bdmgt` known malware files | Removed |
| Local application vulnerabilities | Still present |
| Live cPanel site | Not cleaned from this laptop |
| Other live cPanel sites | Not scanned |
| Secrets | Not rotated |

Known file-based malware on the local copy is gone. The live server remains at risk until the same cleanup, secret rotation, and vulnerability fixes are done there.

---

## 7. Recommended fix order

### Immediate, on the live cPanel server

1. Put the site in maintenance or take it offline.
2. Scan every domain under the same cPanel user for `BiaoJiOk`, `epinyins.php`, nested `cache/cache` folders, unexpected `.php` in upload folders, and mass `.bak` copies.
3. Delete the same malware paths found in this project.
4. Rotate database, mail, cPanel, FTP, SSH passwords, and `APP_KEY`.
5. Set `APP_ENV=production` and `APP_DEBUG=false`.
6. Point the document root at `public/` and deny `.env`, `storage/`, and `vendor/`.
7. Remove `public/*.zip` and `public/exports/*.xlsx` from the web root.
8. Do not restore from `backup-bdmgt.zip` until it is cleaned.

### Application fixes

1. Allow only real image uploads, store them outside the public PHP path or block PHP execution in `public/uberimage`.
2. Put `/all-clear`, `/clear`, `/daily-attach-report`, and `/testuser` behind admin auth, or remove them.
3. Restore login throttling and use one generic login error message.
4. Check token ownership / service point on every token read and update.
5. Change delete/status actions from GET to POST/DELETE with CSRF protection.
6. Stop storing `confirm_password`.
7. Add password length rules.
8. Upgrade off Laravel 8 to a supported Laravel version.
9. Rebuild `vendor/` with Composer on a clean host.
10. Review database users for unknown admin accounts.

---

## 8. Files referenced

- `app/Services/DocumentStoreService.php`
- `app/Http/Controllers/Auth/LoginController.php`
- `app/Http/Controllers/UberUserController.php`
- `app/Http/Controllers/ProfileController.php`
- `app/Http/Controllers/AgentController.php`
- `app/Http/Controllers/AttachReportController.php`
- `app/Http/Controllers/AdminController.php`
- `routes/web.php`
- `.env`, `server_db.env`
- `config/cors.php`
- `composer.lock` (Laravel v8.83.27)

---

*This report is based on static review of the local project copy after malware cleanup. It is not a live penetration test of bdqmgt.com.*
