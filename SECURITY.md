# Security Policy

## Supported versions

Only the latest commit on the `main` branch receives security fixes.

## Reporting a vulnerability

Please **do not** open a public issue for security problems.

Report them privately through GitHub instead:
**Security** tab → **Report a vulnerability**
(<https://github.com/Stausi/Police-Tablet/security/advisories/new>).

Please include:

- the affected file(s) and parameter(s)
- steps to reproduce, or a proof of concept
- the impact you expect (for example data exposure or account takeover)

You can expect a first response within a few days. Once a fix is available, the report will be
credited to you unless you prefer to stay anonymous.

## Hardening your own installation

- Change the password of the default `00` admin account before going live.
- Keep real credentials out of git (see the Configuration section of the README).
- Serve the site over HTTPS only.
- Keep PHP, your database and Composer dependencies up to date.
