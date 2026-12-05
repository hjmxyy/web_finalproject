# Wiktionary clone (group project, Part II)

Two pages of our reference site, rebuilt with PHP + XML: the Wiktionary main
page and `Wiktionary:Contact us`. The contact page also has a working message
form whose submissions are stored in an XML file - no database is used.

This folder is the Part II version of the static Part I site: the same look, but
the pages are now driven by PHP and every changing value is read from `data/`.

## Pages

| URL | File | What it is |
| --- | --- | --- |
| `/index.php` | `index.php` | Wiktionary main page: banner, Word of the day, foreign word of the day, "Wiktionaries in other languages", sister projects, category bar |
| `/contact.php` | `contact.php` | `Wiktionary:Contact us`: important information, public forums, contact a user, plus the **Send us a message** form. The contents menu is built from `data/contact-us.xml` by `includes/contents.php` |
| `/messages.php?key=...` | `messages.php` | Back end: every message the form received, read straight out of `data/contact-messages.xml` (name, email, text, time). Read only; needs the key set at the top of the file |

## The contact form (the dynamic part)

1. The visitor fills in **Name**, **Email address** and **Message**.
2. The browser checks them first (`required`, `type="email"`, `minlength`,
   `js/contact-form.js` showing Bootstrap's `was-validated` state).
3. The server checks them again in `contact.php` (required, valid email,
   10-2000 characters, plus a CSRF token). Server-side validation is the one
   that counts; the browser check only saves a round trip.
4. A valid message is appended to `data/contact-messages.xml` by
   `includes/contact-store.php` (exclusive file lock, XML-escaped values).
5. The visitor is redirected back to `contact.php#Send_a_message`
   (Post/Redirect/Get). The success flag is a one-shot value in the session,
   so refreshing the page does not store the message twice and the green
   success message is shown only once.

## The back end (`messages.php`)

`contact.php` writes into the XML file, so a page that reads it back is what
makes the other half of the form visible: open

```
http://localhost/wiktionary-part2/messages.php?key=group4-messages
```

and you get the stored messages newest first, with the address to reply to and
the time each one arrived. Without the key the page answers `403`, so it is not
part of the public site (the reference wiki has no such link either). The key
is the `WK_MESSAGES_KEY` constant at the top of `messages.php` - change it there
before the demo. The page is read only on purpose: nothing on it can edit or
delete a message, and it also works with an empty file (it says "No messages
yet" instead of breaking).

The reading code is `wk_contact_all()` in `includes/contact-store.php`; it takes
the same file lock as the writer, so it never shows a half-written file.

## Data (the "database")

Every page value is read with `simplexml_load_file()`:

- `data/main-page.xml` - entry count, language count, word of the day, foreign word of the day
- `data/languages.xml` - the five "Wiktionaries in other languages" bands (`code` builds each language's address)
- `data/sister-projects.xml` - the sister project grid (name, description, icon, address)
- `data/links.xml` - the blue "wiki links" of both pages: one `<link id="...">` per link, with the address and the visible label
- `data/contact-us.xml` - the section list behind the Contact us contents menu
- `data/contact-messages.xml` - **written at run time**: every submission of the contact form (the back end reads it back)

## Blue links

Every blue word in the article text is a real anchor whose address comes from
`data/links.xml`:

```xml
<link id="thesaurus" url="https://en.wiktionary.org/wiki/Wiktionary:Thesaurus">Thesaurus</link>
```

`includes/links.php` turns a row into HTML, so the page only says
`<?php echo wk_link('thesaurus'); ?>` - the address is never typed into the
markup. The language names in the "Wiktionaries in other languages" card are
built the same way from the `code` attribute in `data/languages.xml`
(`fr` -> `https://fr.wiktionary.org/`), and each sister project uses the
`url` already stored in `data/sister-projects.xml`.

The anchors open in a new tab (`target="_blank" rel="noopener"`), and a link
the browser has already opened is shown in purple (`--wk-link-visited`), the
same "blue, then purple" behaviour as the reference page. If the demo machine
has no internet connection the pages still render; the targets simply cannot
be opened.

The page tabs are links as well: `Main Page` / `Project page` / `Read` reload
the current page, while `Discussion`, `View source` and `View history` open the
matching page on en.wiktionary.org in a new tab. The tab of the current view
keeps the article colour and the heavy underline; the others are blue.

Everything else a visitor can click is written in the same link blue, so the
page has one visual rule: blue text means "this reacts to a click". That
covers the contents menu, the Appearance options, the `hide` buttons, the
page tabs and the `Look up` button. The only exception is the filled
`Send message` button, whose text stays white because white-on-blue is the
readable pairing; its hover state is shown with a darker fill instead.

## Shared code

- `includes/appearance.php` - Appearance panel: render, save (session + cookie), CSRF, `data-text` / `data-width` / `data-theme` attributes
- `includes/links.php` - loads `data/links.xml` and prints one anchor per id (`wk_link()`), escaping label and address
- `includes/contents.php` - builds the contents menu from the page's XML file
- `includes/contact-store.php` - validates-free storage layer for the contact form
- `css/bootstrap.min.css` - Bootstrap 5.3.3, stored locally (no CDN, no network at demo time)
- `css/bootstrap-bridge.css` - the few rules that adapt Bootstrap to the reference look (loaded last)
- `css/style.css` - design tokens shared by both pages
- `css/main.css` - main page blocks (`.wk-banner`, `.wk-wotd`, `.wk-langs`, ...)
- `css/page.css` - contents sidebar, title / tabs, article text (contact page)
- `css/appearance.css` - panel plus the three appearance switches
- `js/contact-form.js` - browser-side validation feedback for the contact form

## Layout and Bootstrap

Both pages are built with the Bootstrap grid, as Part II requires:

- `index.php`: `container` > `card` banner, then a `row` with
  `col-lg-5` (introduction) + `col-lg-7` (the three card boxes), then the
  languages card and the sister-project grid.
- `contact.php`: `container-fluid` > `row` with `col-lg-2` (contents) +
  `col-lg-10` (page body), and the contact box / form are `card`s.
- Both pages split the viewport into main content : Appearance = **9 : 3**
  (`<body class="wk-appearance-in-grid">`, a `row` with `col-lg-9` for the page
  and `col-lg-3` for the Appearance panel). Below 992px the two columns stack,
  so the panel falls under the content instead of eating the width. The panel
  becomes `position: sticky` beside the text and returns to `position: static`
  inside its column.

`css/bootstrap-bridge.css` is loaded after all other stylesheets. It only
switches off the Bootstrap defaults that would move the layout away from the
reference page (container width, column gutters, card radius, card text
colour); all colours still come from the theme tokens, so the dark theme keeps
working.

## Run

With XAMPP (the environment used in the lab):

```
C:\xampp\apache\bin\httpd.exe
```

then open <http://localhost/wiktionary-part2/index.php> and
<http://localhost/wiktionary-part2/contact.php>. The folder must sit somewhere
Apache can read and an `Alias` (or a copy under `htdocs/`) must point at it.

Without Apache, PHP's built-in server is enough for a quick look:

```
php -S 127.0.0.1:8080 -t .
```

## Notes

- Passwords are not stored on these two pages; the only personal data written
  is what a visitor types into the contact form, and it is stored in
  `data/contact-messages.xml`.
- The files that were removed from this version (an unused stylesheet, an
  unused FAQ data file, the old `problems/` lab folder, the standalone CDN
  demo `appearance.php`, unreferenced logos) are kept in
  `_archive/wiktionary-part2/` **outside** this folder, so nothing is lost.
