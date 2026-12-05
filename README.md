# Wiktionary Clone — 03CIT4053 Final Project

Higher Diploma in Computer Studies · HKCT
Group 4 · Technology for Web Development

| Member | Student ID | Part |
| --- | --- | --- |
| SHI Hau Yan (Jessie) | 25532012 | Item, item detail and FAQ pages, their XML files, slides |
| HUI Ka Tung (Troy) | 25553258 | Register, login and forgot-password pages, backend merge |
| HUANG Kin Ming (William) | 25531056 | Home and contact pages, shared Appearance panel |

Reference site: <https://en.wiktionary.org/wiki/Wiktionary:Main_Page>

## What this is

Part I reproduces the look of English Wiktionary with **Bootstrap 5.3.3**.
Part II keeps that look but moves the content out of the HTML: every entry, FAQ
topic, home-page card and user account is a node in a file under `data/`, read by
PHP. There is no MySQL — the XML files are the database.

## Pages

| Page | File | Reads | Behaviour |
| --- | --- | --- | --- |
| Home | `index.php` | `main-page.xml`, `links.xml`, `sister-projects.xml`, `languages.xml` | Banner, entry count, contents box, intro and side cards |
| Item | `items.php` | `items.xml` | One item (`music`), 1112 lines, 17 sections; missing id returns 404 |
| Item detail | `item_detail.php?id=absolute_music` | `item_details.xml` | 159 lines, 4 sections; an id that names an item is sent back to `items.php` with a 301, anything else 404 |
| FAQ | `faq.php` | `faq.xml` | 20 topics in file order, no entry sections |
| Contact | `contact.php` | `contact-us.xml`, `contact-messages.xml` | Form validated in the browser and again in PHP, then appended to XML |
| Login | `Login-Page.php` | `users.xml` | `password_verify()`, new session id on success |
| Register | `Register-Page.php` | `users.xml` | Field rules, unique username and e-mail, `password_hash()` |
| Forgot password | `Forget-password.php` | `users.xml` + Gmail | 6-digit code e-mailed, hashed in the session, 10-minute expiry, one request per minute |

## Shared includes

Nothing above is copied per page; the shell lives in `includes/`.

| File | Role |
| --- | --- |
| `header.php` | Doctype, stylesheets, `<head>` scripts, session, then the navigation bar |
| `navigation-bar.php` (project root) | Bootstrap navbar, Main Menu dropdown, search, account links |
| `page-frame.php` | Three-column shell: Contents box, article, Appearance rail, plus the tab strip |
| `entry.php` | Prints one entry from XML: sections, `level` nesting, red tabs, categories line |
| `contents.php`, `links.php` | Contents box and the nine footer links, both built from XML |
| `footer.php` | Last-edited line, CC BY-SA, links, two badges |
| `appearance.php` | Text / Width / Colour radios; the rail every article page carries |
| `xml.php` | SimpleXML readers (`wk_item()`, `wk_item_detail()`, `wk_faq_sections()`) |
| `user_store.php` | Reads and writes `users.xml` with DOMDocument, plus CSRF helpers |
| `contact-store.php` | Appends one `<message>` node, `ENT_XML1` escaping, exclusive `flock` |
| `mail_sender.php`, `smtp_transport.php` | Send the reset code through Gmail SMTP |
| `gmail-mail-config.php` | Reads credentials from the environment or a private file |

`entry.php` requires `page-frame.php`, which requires `appearance.php`, so the
item, detail and FAQ pages get the same frame without any duplicated markup.

## Layout

```
web_finalproject/
├── index.php                 home
├── items.php                 item page (one record)
├── item_detail.php           item detail (?id=slug)
├── faq.php                   help / FAQ
├── contact.php               contact page and message form
├── Login-Page.php            login
├── Register-Page.php         register
├── Forget-password.php       password reset
├── navigation-bar.php        shared navigation bar
├── *.html                    Part I static prototypes, kept for reference
├── css/                      style.css, page.css, navigation-bar.css, auth CSS, Bootstrap
├── js/                       bootstrap.bundle.min.js, appearance.js, contact-form.js
├── img/                      logos, badges, icons, sister-project marks
├── data/                     XML data (see below)
└── includes/                 shared page parts, XML readers and writers, mail
```

## Data model

- `items.xml` — `<items>` → `<item id="music">` → `<headword>`, `<language_count>`,
  `<tabs red="no">`, then one `<language>` per language, each holding `<sections>`
  → `<section id level edit>` with `<title>` and `<html><![CDATA[…]]>`. The `id` is
  the anchor the Contents box links to, and file order is page order.
- `item_details.xml` — the same shape one level down: `tabs red="yes"` (both tabs print
  red), a `level="4"` Translations section that the renderer nests under the preceding
  `h3`, and the categories line that closes the page.
- `faq.xml` — `<faq>` → `<language_count>` → a flat list of `<section id>` topics.
  No item node, so the page prints whatever the file lists.
- `users.xml` — `<users>` → `<user>` with username, e-mail and `passwordHash`.
  Ships empty; accounts are created by the register page.
- `contact-messages.xml` — `<messages>` → `<message id>`; the id is a timestamp plus six
  hex characters, and the newest row is appended at the end.
- `main-page.xml`, `links.xml`, `sister-projects.xml`, `languages.xml`, `contact-us.xml` —
  home-page and contact-page copy, so text edits never touch PHP.

## How to run

1. Install XAMPP and start **Apache**. PHP 8.0 or newer is required (built on 8.3).
2. Put the folder in `htdocs`, then open `http://localhost/web_finalproject/index.php`.
3. Make `data/` writable by the web server: registering, the contact form and the
   password reset all write XML files there.
4. For the reset e-mail, export your own credentials before starting Apache:

   ```bash
   export WIKI_MAIL_USER="you@gmail.com"
   export WIKI_MAIL_APP_PASSWORD="your 16-character app password"
   ```

   No credentials are committed; `gmail-mail-config.php` also accepts a private
   `mail-password-template.php` kept outside `htdocs`.

## Notes on behaviour

- Appearance choices (Text / Width / Colour) are stored in `localStorage` and applied as
  `data-wk-text`, `data-wk-width` and `data-wk-color` on `<html>`; `style.css` does the
  rest, so no PHP is involved and every page shares one setting.
- Every form carries a CSRF token. The contact form runs the same rules twice, in
  `js/contact-form.js` and in `contact.php`, and only the server-side pass writes XML.
- Saves to `users.xml` and `contact-messages.xml` use DOMDocument plus an exclusive
  `flock`, so two visitors cannot overwrite each other.

## Known limitations

- There is no logout link yet, and the bar does not change after logging in.
- `users.xml` ships empty, so a fresh clone has no account until one is registered.
- The `*.html` files at the root are the Part I prototypes; the `.php` pages are what
  the site actually serves.
- `faq.php` has no 404 branch — it always prints the single data file.

## Team

| Member | Work |
| --- | --- |
| SHI Hau Yan (Jessie) | Item, item detail and FAQ pages: markup, `items.xml`, `item_details.xml`, `faq.xml`, shared footer, Part II slides |
| HUI Ka Tung (Troy) | Register, login and forgot-password pages: forms, validation, `users.xml`, Gmail reset code, backend merge |
| HUANG Kin Ming (William) | Home and contact pages: `main-page.xml`, `contact-us.xml`, message form and `contact-messages.xml`, shared Appearance panel |
