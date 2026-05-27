# Security Policy

## Supported Versions

| Branch | Supported |
|--------|-----------|
| `main` (latest release) | ✅ Yes |
| `open-source` | ✅ Yes |
| Older releases | ❌ No |

---

## Reporting a Vulnerability

**Please do not report security vulnerabilities through public GitHub issues.**

If you discover a security vulnerability in Mosque Portal, please report it privately so it can be addressed before public disclosure.

### How to report

1. Email the maintainers at the contact address in the repository's profile.
2. Include a clear description of the vulnerability.
3. Include steps to reproduce, if possible.
4. Include the version/commit hash you tested against.

We will acknowledge your report within 3 business days and aim to release a fix within 14 days for critical issues.

---

## Security Best Practices for Deployments

When running Mosque Portal for a real mosque, follow these guidelines:

### Authentication

- Change the default admin password **immediately** after first login.
- Use a strong password (12+ characters, mixed case, numbers, symbols).
- Do not share admin credentials. Create separate admin accounts for each authorized person.
- There is currently no MFA support; plan a future upgrade if your threat model requires it.

### Environment

- Set `APP_ENV=production` and `APP_DEBUG=false` in production.
- Never expose `.env` to the web. Verify your web server blocks access.
- Rotate `APP_KEY` if you suspect it has been compromised (`php artisan key:generate --force`).
- Use HTTPS. Do not run a public mosque site over plain HTTP.

### Database

- Use a dedicated database user with only the necessary permissions (no `GRANT ALL`).
- Use a strong, unique database password.
- Restrict database access to localhost or the app container only.
- Back up the database regularly and test restores.

### File uploads

- The image upload feature accepts only image MIME types. Do not relax this.
- Uploaded files are stored outside `public/` by default. Verify this is not changed.
- Back up the storage directory regularly.

### Dependency updates

- Run `composer audit` regularly to check for known vulnerabilities in PHP dependencies.
- Run `npm audit` for JavaScript dependencies.
- Keep PHP, Laravel, and all packages up to date.

### Shared hosting

- Ensure the `.env` file is not accessible via the web (test by visiting `https://yourdomain.com/.env`).
- Verify that `vendor/`, `storage/`, and other sensitive directories are not web-accessible.
- The included `.htaccess` blocks these on Apache. For Nginx, verify the config.

---

## Sensitive Data Handled by This Application

Mosque Portal stores:

- Admin credentials (hashed passwords, emails)
- Site contact information (address, phone, email)
- Donation account details (IBAN or similar)
- Community-facing content (notices, events, announcements)

It does **not** store:
- Individual community member data
- Payment card or banking credentials
- Personally identifiable information about mosque visitors

---

## Known Limitations

- The admin panel has a single role (admin). There is no role-based access control.
- There is no built-in audit log for admin actions.
- Sessions are stored in the database by default. Rotate sessions if a compromise is suspected: `php artisan session:flush`.
