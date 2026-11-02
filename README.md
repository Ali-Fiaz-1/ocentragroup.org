# Ocentra Group website

Company website for Ocentra Group: Home, About, Careers (with resume upload) and Contact.
Plain PHP with Tailwind (CDN) and PHPMailer for the forms.

## Run locally

```bash
C:\xampp\php\php.exe -S 127.0.0.1:8080
```

Then open http://127.0.0.1:8080. On Apache hosting, `.htaccess` lets pages work without `.php`
(for example `/careers`).

## Email setup

The Contact and Careers forms send mail over SMTP. Copy `mail-config.example.php` to
`mail-config.php` and fill in the SMTP account and the addresses that should receive submissions.
`mail-config.php` is git-ignored, so passwords never reach GitHub. For Gmail, use an App Password.

## Fixes made in Nov 2026

- **Homepage:** the home page was `index.html` but contained PHP (`include header.php`), and the menu
  linked to `index.php`, which did not exist. It is now `index.php`, so the header loads and "Home" works.
- **Passwords out of the code:** the Gmail app passwords that were written into `careers.php` and
  `contact-us.php` now live in the git-ignored `mail-config.php`.
- **About page:** the "Explore Our Journey" button linked to a broken URL (`Our Philosophy`). It now
  scrolls to the Mission & Vision section.

> The old Gmail app passwords were in the code before this change. Revoke them in the Google account
> (Security > App passwords) and put new ones in `mail-config.php`.

`html.html` is an older draft page and is not linked from the site.
