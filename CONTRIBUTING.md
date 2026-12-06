# Contributing

Thanks for wanting to improve Police Tablet! Issues and pull requests are welcome, in English or Danish.

## Reporting bugs and ideas

- Search the [existing issues](https://github.com/Stausi/Police-Tablet/issues) first.
- Use the issue templates, and include your PHP and database versions for bugs.
- Security problems go through [SECURITY.md](SECURITY.md), **not** a public issue.

## Pull requests

1. Fork the repository and create a branch from `main` (for example `fix/ticket-total`).
2. Keep each pull request focused on one change.
3. Follow the style of the surrounding code:
   - use prepared statements (`mysqli_prepare`) for every query that takes user input;
   - escape output with `htmlspecialchars`;
   - never commit real credentials in `config.php`.
4. If you change the database, update `tablet_database.sql` and describe the migration in the pull request.
5. Test your change on both the police and the EMS side if it touches shared code.
6. Open the pull request and fill in the template.

## License of contributions

By submitting a contribution, you agree that it is licensed under the project's
[PolyForm Noncommercial License 1.0.0](LICENSE), and that the copyright holder (Stausi) may also
license your contribution under other terms, including commercial ones.
