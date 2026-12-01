# Wiktionary Clone — Final Project

Course: 03CIT4053 Technology for Web Development (HKCT)
Group 4 — SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)

Reference site: https://en.wiktionary.org/wiki/Wiktionary:Main_Page

## What this is

A Bootstrap front end that reproduces the main pages of the chosen reference site
(Part I), extended into a PHP + XML driven site (Part II). Data is stored in XML
files under `data/`; MySQL is not used.

## What we use from Bootstrap

Bootstrap 5.3 is loaded from the official CDN in `includes/header.php`. The two
finished pages build on it rather than fighting it:

- `row` + `g-0` + `col-12 col-lg-auto` carry the contents-and-article layout
  shared by `faq.php` and `item_detail.php`, so the columns stack below 992px
  without a media query of our own.
- `d-flex flex-wrap align-items-center justify-content-between` drive the tab
  strip.
- `css/style.css` only pins the measurements the reference site uses (a 176px
  contents column, a 916px article column); everything else is the framework.

## Colour scheme

One palette from Color Hunt is used on every page, declared once as custom
properties at the top of `css/style.css`:

| Token | Colour | Used for |
| --- | --- | --- |
| `--wk-paper` | `#f8f9fa` | panels, code blocks, the shortcut plate |
| `--wk-wash` | `#eaecf0` | hover fills, quiet dividers |
| `--wk-accent` | `#3366cc` | links, focus rings, the active tab |
| `--wk-ink` | `#202122` | body text and headings |

## Folder structure

```
project/
├── img/                      all images (logos, badges, photos)
├── css/                      all CSS files
├── js/                       all JavaScript files
├── data/                     all XML data files (users.xml, items.xml, ...)
├── includes/                 shared code: page parts, XML helpers, validation
├── index.php                 home page
├── items.php                 item list page (reads XML)
├── item_detail.php           one dictionary entry, read by ?id= from items.xml
├── login.php                 login page
├── register.php              register page (validation, hashed password)
├── forgot-password.php       password reset with e-mailed verification code
├── faq.php                   FAQ page
├── contact.php               contact page
└── group_contribution_form.pdf
```

## How to run

1. Start Apache (and PHP) in XAMPP.
2. Put this folder in the web root (`htdocs`), e.g. `htdocs/wiktionary`.
3. Open `http://localhost/wiktionary/index.php`.

Shared footer is in `includes/footer.php`; every page includes it once:

```php
<?php require __DIR__ . '/includes/footer.php'; ?>
```

## Current status

- [x] Shared footer (`includes/footer.php`, `css/style.css`)
- [x] FAQ page (`faq.php`) reproduced from the reference, content read from XML
- [x] Item detail page (`item_detail.php`) reproduced from the `absolute music`
      entry, content read from XML
- [x] XML layer: `data/faq.xml`, `data/items.xml` + `includes/xml.php`
      (loaded with `LIBXML_NONET`)
- [ ] Site header and Appearance panel (placeholders in `includes/header.php`,
      waiting for the team's version)
- [ ] The other six pages (home, item list, login, register, forgot password,
      contact)
- [ ] `data/users.xml` and the shared validation helpers
- [ ] Registration / login / forgot-password logic
