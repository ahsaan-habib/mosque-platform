# Contributing to Mosque Portal

Thank you for taking the time to contribute. This project is built to serve Muslim communities around the world, and every improvement helps real people stay connected to their mosque.

---

## Ways to Contribute

### For non-developers

- **Translations** — Translate the UI strings into your language. See [docs/LOCALIZATION.md](docs/LOCALIZATION.md).
- **Documentation** — Improve the README or docs for your deployment scenario.
- **Testing** — Deploy on a real mosque and report what could be clearer or better.
- **Reporting bugs** — Open an issue with a clear description of what happened.

### For developers

- **Bug fixes** — See open issues tagged `bug`.
- **Prayer time accuracy** — If you identify a calculation error for a specific location, open an issue with the location, date, and expected vs actual times.
- **New features** — Open an issue first to discuss before building, so effort is not duplicated.
- **Security** — See [SECURITY.md](SECURITY.md) before disclosing any vulnerability.

---

## Development Setup

```bash
git clone https://github.com/your-org/mosque-portal.git
cd mosque-portal
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run dev
php artisan serve
```

Open `http://localhost:8000`. Admin at `/admin`.

---

## Code Standards

- PHP follows **PSR-12**. Run `./vendor/bin/pint` before committing.
- JavaScript follows the project's existing style (no framework — vanilla JS).
- Blade templates should be readable and avoid business logic.
- All user-visible strings must go through `__('ui.key')` for translatability.

---

## Pull Request Guidelines

1. **Fork** the repository and create a branch from `main`.
2. **Keep PRs focused** — one concern per PR.
3. **Write clear commit messages**: `fix: prayer times wrong for high-latitude locations` or `feat: add Urdu language file`.
4. **Test your change** against a real deployment or at minimum a local setup.
5. **Update documentation** if your change affects how the project is configured or used.
6. **Do not commit** `.env`, `vendor/`, `node_modules/`, or database files.

---

## Translation Contributions

To add or improve a translation:

1. Copy `lang/en/ui.php` to `lang/{your-locale}/ui.php`
2. Translate all values (not the keys)
3. Verify every key is present (no missing keys)
4. Test by setting `MOSQUE_LOCALES=en,{your-locale}` and switching languages
5. Open a PR with the new file

---

## Reporting Bugs

Open a GitHub issue and include:

- What you were doing
- What you expected to happen
- What actually happened
- Your environment (PHP version, database, OS, Docker or bare metal)
- Any relevant error messages or log output

---

## Code of Conduct

This project follows the principle that contributors treat each other with respect and dignity, as is consistent with Islamic values and common courtesy. Harassment, discrimination, or hostile communication of any kind is not acceptable.

---

## Questions

If you are unsure whether something is a bug, a feature request, or a question — open a GitHub issue and label it `question`. We are happy to discuss.

Jazakum Allahu Khayran for your contributions.
