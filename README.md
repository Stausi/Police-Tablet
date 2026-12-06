<div align="center">

<img src="assets/img/logo.png" alt="Police Tablet logo" width="120">

# Police Tablet

**A web-based police and EMS database for FiveM / GTA V roleplay servers.**

Case files, fines, wanted lists, vehicle registry, medical journals and staff management:
one PHP + MariaDB site with a separate police side and EMS side.

[![License: PolyForm Noncommercial 1.0.0](https://img.shields.io/badge/license-PolyForm%20Noncommercial%201.0.0-blue)](LICENSE)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-10.2%2B-003545?logo=mariadb&logoColor=white)
![Language: Danish](https://img.shields.io/badge/UI-Danish-c8102e)

[Features](#features) · [Requirements](#requirements) · [Installation](#installation) · [Configuration](#configuration) · [Troubleshooting](#troubleshooting) · [License](#license)

</div>

---

> [!NOTE]
> The user interface is in **Danish**. A step-by-step setup guide (Danish) is also available:
> <https://guides.simonfas.dk/random/danske-guides/stausi-tablet>

## Features

### Police (`/police`)

- **Citizen registry**: people, phone numbers, gang affiliation and notes
- **Case files (kriminalregister)**: charges, fines, driving-licence points (klip) and prison time per case
- **Fines catalogue**: ticket categories and amounts, managed by admins
- **Wanted lists**: wanted persons and wanted vehicles
- **Vehicle registry** and fleet overview
- **Gangs** overview (access-controlled)
- **Daily reports** and **statistics**
- **Staff management**: departments, roles, licences/certifications, on-duty status, patrol assignments
- **Activity log** for admins
- **PDF export** of case documents (via TCPDF)
- Optional **Steam login** (OpenID)

### EMS (`/ems`)

- Patient registry
- Medical journals and psychiatric journals, with PDF generation
- Staff, departments and fleet management
- Optional Steam login

## Requirements

| Component  | Version                                                     |
| ---------- | ----------------------------------------------------------- |
| PHP        | 7.4 or newer, with `mysqli` and `curl`                      |
| Database   | **MariaDB** 10.2 or newer (MySQL cannot import the schema)  |
| Web server | Apache (uses `.htaccess`) or nginx                          |
| Composer   | For installing [TCPDF](https://github.com/tecnickcom/TCPDF) |

> [!IMPORTANT]
> The site must be the **web root** of its (sub)domain, for example `https://tablet.example.com/`,
> not `https://example.com/Police-Tablet/`. Every page loads `config.php` from `$_SERVER['DOCUMENT_ROOT']`,
> so a subfolder install fails with a "Failed opening required" error.

## Installation

1. **Clone the repository** straight into your (empty) web root, so that `index.html` and
   `config.php` sit directly in it:

   ```bash
   cd /path/to/webroot
   git clone https://github.com/Stausi/Police-Tablet.git .
   ```

   Alternatively, clone it anywhere and point your (sub)domain's document root at the folder.

2. **Install PHP dependencies.** This creates the `vendor/` folder; without it every page stops with
   a `vendor/autoload.php` error.

   ```bash
   composer install
   ```

3. **Create the database** and import the schema:

   ```bash
   mysql -u <user> -p -e "CREATE DATABASE tablet CHARACTER SET utf8mb4 COLLATE utf8mb4_danish_ci;"
   mysql -u <user> -p tablet < tablet_database.sql
   ```

4. **Set the admin password.** The schema creates one admin account with username `00`.
   Its password is not published, so give it one of your own. Use only letters and digits:
   the site escapes special characters such as `&`, `<` and `"` in submitted forms before it checks a
   password, so a password containing them will not match. Generate a hash:

   ```bash
   php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT), PHP_EOL;"
   ```

   and store it:

   ```sql
   UPDATE users SET password = '<the hash>' WHERE username = '00';
   ```

5. **Configure** the site (next section), then open it in a browser and log in.

## Configuration

All settings live in [`config.php`](config.php):

| Constant         | Purpose                                                      |
| ---------------- | ------------------------------------------------------------ |
| `DB_SERVER`      | Database host                                                |
| `DB_USERNAME`    | Database user                                                |
| `DB_PASSWORD`    | Database password                                            |
| `DB_NAME`        | Database name                                                |
| `STEAM_API_KEY`  | [Steam Web API key](https://steamcommunity.com/dev/apikey), only needed for Steam login |
| `DISCORD_WEBHOOK_URL` | Optional Discord webhook that logs logins and record lookups. Leave empty to turn off |

The `$departments` array in the same file holds the police districts shown in the UI.

**HTTPS:** use HTTPS in production. Over HTTPS the session cookie is set with `SameSite=None; Secure`,
so the tablet also works when it is embedded in the game. On plain HTTP it falls back to a normal cookie.

**Steam login** works out of the box once `STEAM_API_KEY` is set: the return address is built from
the address the site is opened on.

> [!WARNING]
> Never commit a `config.php` that contains real credentials. To keep local changes out of git:
> `git update-index --skip-worktree config.php`

## Troubleshooting

| Symptom | Cause and fix |
| ------- | ------------- |
| `Failed opening required '.../config.php'` | The site is in a subfolder. Make it the web root (see [Requirements](#requirements)). |
| `Failed opening required 'vendor/autoload.php'` | Run `composer install` in the project folder. |
| `ERROR: Could not connect.` | Wrong `DB_*` values in `config.php`, or the database server is not running. |
| `#1067 Invalid default value for 'dato'` or `#1101 BLOB/TEXT column can't have a default value` while importing | You are importing into MySQL. Use MariaDB 10.2 or newer. |
| Login does nothing and returns to the login page | On versions before December 2026 the session cookie was always `Secure`, which browsers ignore on plain HTTP. Update, or serve the site over HTTPS. |
| "Det indtastede kodeord er ikke korrekt" for user `00` | Set the admin password as in [Installation](#installation) step 4, using only letters and digits. |
| Steam login returns to `localhost` | Update to the latest version, which builds the return address from your site's address. |

## Project structure

```
.
├── index.html            Landing page: choose Police or EMS
├── config.php            Database, and Steam settings
├── init.php              Shared input sanitising
├── tablet_database.sql   Database schema and the initial admin user
├── police/               Police side: pages, admin pages, fetch/upload endpoints
├── ems/                  EMS side: pages, admin pages, fetch/upload endpoints
├── steam/, steam-ems/    Steam OpenID login for each side
└── assets/               CSS, JS, fonts, images and uploaded profile pictures
```

## Security

Please do **not** report security vulnerabilities in public issues. See [SECURITY.md](SECURITY.md).

## Contributing

Bug reports, ideas and pull requests are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

Copyright (c) 2025 Stausi.

This project is licensed under the **[PolyForm Noncommercial License 1.0.0](LICENSE)**.

In short (the [LICENSE](LICENSE) file is what legally applies):

- ✅ You may use, modify and share it for **noncommercial** purposes, such as a hobby server, personal use or learning.
- ✅ You must keep the copyright notice and pass the license on with any copy you share.
- ❌ You may **not sell** it, or use it for any commercial purpose, including as part of a paid product, service or resale bundle.

For commercial use, contact [Stausi](https://github.com/Stausi) for a separate license.

Third-party components bundled here (Font Awesome, the date picker and others) keep their own
licenses. See [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md).

## Credits

Made by **[Stausi](https://github.com/Stausi)**, in collaboration with Riste.
