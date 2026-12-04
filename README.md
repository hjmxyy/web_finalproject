# Wiktionary Clone — Final Project

Course: 03CIT4053 Technology for Web Development (HKCT)
Group 4 — SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)

Reference site: https://en.wiktionary.org/wiki/Wiktionary:Main_Page

## What this is

A Bootstrap front end that reproduces the main pages of the chosen reference site
(Part I), extended into a PHP + XML driven site (Part II). Data is stored in XML
files under `data/`; MySQL is not used.

## What we use from Bootstrap

Bootstrap 5.3 is loaded from the official CDN in `includes/header.php`. The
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

Those four are the whole palette: every panel, link, heading and divider in the
pages is one of them or a shade of the ink (`#101418`, `#a2a9b1`, `#72777d`,
`#2a4b8d`, `#6b4ba1`).

The reference site also prints a few colours of its own — red links, the
syntax inks inside its code samples, the "More" word in the translation adder.
Those are not palette entries; they are measured from the reference and pinned
as tokens in the same block, so no rule writes a raw colour:

| Token | Colour | Used for |
| --- | --- | --- |
| `--wk-page-bg` | `#ffffff` | the white every page lies on |
| `--wk-code-rule` | `#dbdde2` | frames of inline code and code blocks |
| `--wk-shortcut-rule` | `#dadde3` | the shortcut box's frame |
| `--wk-code-tag` | `#008000` | syntax: tag and keyword names |
| `--wk-code-attr` | `#800080` | syntax: attribute names |
| `--wk-red-link` | `#bf3c2c` | red links: pages that do not exist yet |
| `--wk-sister-link` | `#2f445c` | sister-project links |
| `--wk-more-link` | `#3333ff` | the "More" word beside the submit button |
| `--wk-terms-bar` | `#e9e8f9` | the "[show more]" strip under a long term list |

## Folder structure

```
project/
├── img/                      all images (logos, badges, photos)
├── css/                      all CSS files
├── js/                       all JavaScript files
├── data/                     all XML data files (users.xml, items.xml, item_details.xml, ...)
├── includes/                 shared code: page parts, XML helpers, validation
│   ├── entry.php             the article both entry pages draw
│   ├── page-frame.php        the contents box, title row and tabs every article page shares
│   ├── appearance.php        the Appearance panel, pinned in the right column
│   ├── helpers.php           escaping and small shared helpers
│   ├── xml.php               reads data/*.xml into arrays
│   ├── user_store.php        reads and writes data/users.xml, hashes passwords
│   ├── header.php            opens the document
│   └── footer.php            closes the document
├── navigation-bar.php        the group's navigation bar, printed by includes/header.php
├── index.php                 home page
├── items.php                 the item page: the word "music" (reads XML)
├── item_detail.php           the item detail page: a term built on it, read by ?id= from item_details.xml
├── login.php                 login page (checks the password against data/users.xml)
├── register.php              register page (validation, hashed password)
├── forgot-password.php       password reset with e-mailed verification code (not built yet)
├── faq.php                   FAQ page
├── contact.php               contact page (not built yet)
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
- [x] Item page (`items.php`) reproduced from the `music` entry, article drawn
      by the shared `includes/entry.php`
- [x] Item detail page (`item_detail.php`) reproduced from the `absolute music`
      entry, same article template, content read from XML, and the two pages
      link to each other
- [x] Appearance panel on every article page, in the right column level with the
      contents box as the reference has it: text size, page width and colour,
      chosen in the panel, applied by `js/appearance.js` and remembered between pages
- [x] XML layer: `data/faq.xml`, `data/items.xml`, `data/item_details.xml` + `includes/xml.php`
      (loaded with `LIBXML_NONET`)
- [x] Site header: the group's navigation bar (`navigation-bar.php`, styled by
      `css/navigation-bar.css`), printed above `<main>` on every page, with the
      menu panel opened by `js/navigation.js`
- [x] Log in page (`login.php`) and Create account page (`register.php`), inside
      the same header and footer as every other page, styled by `css/auth.css`
- [x] `data/users.xml` with `includes/user_store.php`: passwords stored hashed,
      writes made under a lock and swapped in with `rename()`, `data/` closed to
      the browser by `data/.htaccess`
- [x] Registration and login logic, with server-side checks and a CSRF token;
      `js/register.js` repeats the same rules while the reader types
- [ ] Home page, forgot-password page and contact page
- [ ] Registration / login / forgot-password logic (forgot password)
