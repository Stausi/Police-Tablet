<div align="center">

<img src="assets/img/logo.png" alt="Police Tablet logo" width="120">

# Police Tablet

**A web-based police and EMS database for FiveM / GTA V roleplay servers.**

Case files, fines, wanted lists, vehicle registry, medical journals and staff management:
one PHP + MySQL site with a separate police side and EMS side.

[![License: PolyForm Noncommercial 1.0.0](https://img.shields.io/badge/license-PolyForm%20Noncommercial%201.0.0-blue)](LICENSE)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![MySQL / MariaDB](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-supported-4479A1?logo=mysql&logoColor=white)
![Language: Danish](https://img.shields.io/badge/UI-Danish-c8102e)

[Features](#features) · [Requirements](#requirements) · [Installation](#installation) · [Configuration](#configuration) · [License](#license)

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
| Database   | MySQL 5.7+ or MariaDB 10.2+                                 |
| Web server | Apache (uses `.htaccess`) or nginx                          |
| Composer   | For installing [TCPDF](https://github.com/tecnickcom/TCPDF) |

The site must be served from the **web root** of its (sub)domain, because `config.php` loads
`init.php` from `$_SERVER['DOCUMENT_ROOT']`.

## Installation

1. **Clone the repository** into your web root:

   ```bash
   git clone https://github.com/Stausi/Police-Tablet.git
   cd Police-Tablet
   ```

2. **Install PHP dependencies:**

   ```bash
   composer install
   ```

3. **Create the database** and import the schema:

   ```bash
   mysql -u <user> -p -e "CREATE DATABASE tablet CHARACTER SET utf8mb4 COLLATE utf8mb4_danish_ci;"
   mysql -u <user> -p tablet < tablet_database.sql
   ```

4. **Set the admin password.** The schema creates one admin account with username `00`.
   Before going live, give it a password of your own. Generate a hash:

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

The `$departments` array in the same file holds the police districts shown in the UI.

**Steam login:** set `openid.return_to` in `steam/init-openId.php` and `steam-ems/init-openId.php`
to the full URL of your site (for example `https://tablet.example.com/steam/process-openId.php`).

> [!WARNING]
> Never commit a `config.php` that contains real credentials. To keep local changes out of git:
> `git update-index --skip-worktree config.php`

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
