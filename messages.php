<?php
/**
 * =============================================================================
 * messages.php - back end: every message the contact form received
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258),
 *                 Huang Kin Ming (25531056)
 * Date          : 5 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * What it does / why:
 *   contact.php writes each submission to data/contact-messages.xml. Without a
 *   page that reads that file back, the back-end half of the requirement is
 *   invisible in the demo: you would have to open the XML by hand. This page
 *   is that back end - it lists every stored message, newest first, with the
 *   name, the address to reply to, the text and the time it arrived.
 *
 *   It is NOT part of the public site (the reference page has no such link), so
 *   it is protected by a shared key instead of a full login system:
 *
 *       http://localhost/wiktionary-part2/messages.php?key=group4-messages
 *
 *   Change WK_MESSAGES_KEY below before the demo if you do not want the key in
 *   the repository. The constant is the only secret and there is no session, so
 *   the page is read-only: nothing here can change or delete a message.
 *
 * Input  : $_GET['key'] - must equal WK_MESSAGES_KEY.
 * Output : an HTML table of the stored messages, or 403 when the key is wrong.
 * =============================================================================
 */

declare(strict_types=1);

require __DIR__ . '/includes/appearance.php';
require __DIR__ . '/includes/contact-store.php';

/* The one secret of this page. Keep it short in the demo and change it here. */
const WK_MESSAGES_KEY = 'group4-messages';

$givenKey = isset($_GET['key']) && is_string($_GET['key']) ? $_GET['key'] : '';

if (!hash_equals(WK_MESSAGES_KEY, $givenKey)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "403 - this page needs the back-end key.\n";
    echo "Open messages.php?key=<the key set in messages.php>.\n";
    exit;
}

$messages = wk_contact_all();

/**
 * Print a stored ISO-8601 timestamp in the group's local time.
 *
 * The XML keeps the real instant (`+08:00`), but PHP's default timezone on
 * XAMPP is Europe/Berlin, so `date()` alone would show the message seven hours
 * earlier than the wall clock in the lab. Converting the instant to
 * WK_CONTACT_TIMEZONE (defined in contact-store.php) keeps the back end and the
 * contact form showing the same clock. Falls back to the raw value when the XML
 * holds something unexpected.
 */
function wk_messages_when(string $created): string
{
    try {
        $when = new DateTimeImmutable($created);
    } catch (Exception $error) {
        return $created;
    }

    return $when->setTimezone(new DateTimeZone(WK_CONTACT_TIMEZONE))->format('Y-m-d H:i');
}
?>
<!DOCTYPE html>
<html lang="en" <?php echo wk_appearance_attributes(); ?>>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contact messages - Wiktionary back end</title>
  <link rel="stylesheet" href="css/bootstrap.min.css?v=20261202c">
  <link rel="stylesheet" href="css/style.css?v=20261205d">
  <link rel="stylesheet" href="css/page.css?v=20261205d">
  <link rel="stylesheet" href="css/appearance.css?v=20261205d">
  <link rel="stylesheet" href="css/bootstrap-bridge.css?v=20261205f">
</head>
<body class="wk-admin">

<div class="wk-admin__page">

  <nav class="wk-tabs" aria-label="Back end">
    <div class="wk-tabs__side">
      <a class="wk-tabs__tab is-active" href="messages.php?key=<?php echo urlencode(WK_MESSAGES_KEY); ?>"
         aria-current="page">Contact messages</a>
      <span class="wk-tabs__tab wk-tabs__tab--static">Read only</span>
    </div>
    <div class="wk-tabs__side wk-tabs__side--right">
      <a class="wk-tabs__tab" href="contact.php">&larr; Back to Contact us</a>
    </div>
  </nav>

  <header class="wk-admin__head">
    <h1 class="wk-admin__title">Contact messages</h1>
    <p class="wk-admin__lead">
      Everything sent through the <a class="wk-link" href="contact.php#Send_a_message">Send us a message</a>
      form, read back from <code>data/contact-messages.xml</code>.
    </p>
  </header>

  <p class="wk-admin__count">
    <strong><?php echo count($messages); ?></strong>
    <?php echo count($messages) === 1 ? 'message' : 'messages'; ?> stored
  </p>

  <?php if ($messages === []) { ?>
    <div class="alert alert-info wk-empty" role="status">
      No messages yet. Submit the form on the contact page and reload this page.
    </div>
  <?php } else { ?>
    <div class="card wk-admin__card">
      <div class="table-responsive">
        <table class="table wk-table align-middle">
          <thead>
            <tr>
              <th scope="col" class="wk-table__num">#</th>
              <th scope="col">Name</th>
              <th scope="col">Email</th>
              <th scope="col">Message</th>
              <th scope="col" class="wk-table__when">Received</th>
            </tr>
          </thead>
          <tbody>
            <?php $row = 1; foreach ($messages as $message) { ?>
              <tr>
                <td class="wk-table__num"><?php echo $row++; ?></td>
                <td><?php echo htmlspecialchars($message['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                  <?php if ($message['email'] !== '') { ?>
                    <a class="wk-link" href="mailto:<?php echo htmlspecialchars($message['email'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($message['email'], ENT_QUOTES, 'UTF-8'); ?></a>
                  <?php } ?>
                </td>
                <td class="wk-table__body"><?php echo nl2br(htmlspecialchars($message['body'], ENT_QUOTES, 'UTF-8')); ?></td>
                <td class="wk-table__when"><?php echo htmlspecialchars(wk_messages_when($message['created']), ENT_QUOTES, 'UTF-8'); ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php } ?>

  <p class="wk-admin__hint">
    Stored in <code>data/contact-messages.xml</code> by
    <code>includes/contact-store.php</code>. This page is read only.
  </p>

</div>

</body>
</html>
