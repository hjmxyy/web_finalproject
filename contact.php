<?php
/**
 * =============================================================================
 * contact.php - "Wiktionary:Contact us"
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Sources, line by line:
 *   Bootstrap grid / card / form-control / btn .... notes p14-16, p60-66
 *   Contact page layout .......................... en.wiktionary.org Contact_us
 *   Form validation + POST handling .............. notes p60-66, p85
 *
 * 中文备注：
 *   本页是“Wiktionary:Contact us”：
 *     - 页面正文读取 data/contact-us.xml（标题、简介、信息盒、论坛链接、分类）
 *     - 下方留言表单先做服务端校验，通过后写入 data/contact-messages.xml
 *     - 左侧 Contents 用锚点跳转；右侧 Appearance 面板与其他页面共用
 * =============================================================================
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$errors  = [];
$success = false;
$name    = '';
$email   = '';
$message = '';

/* Notes p64-p65: read the fields only after a POST, never before. */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim((string) ($_POST['name'] ?? ''));
    $email   = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($name === '') {
        $errors[] = 'Please enter your name.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($message) < 10) {
        $errors[] = 'The message should be at least 10 characters.';
    }

    if ($errors === []) {
        /* Assignment requirement: the contact form writes to an XML file. */
        $path = __DIR__ . '/data/contact-messages.xml';
        $xml  = file_exists($path)
            ? simplexml_load_file($path, 'SimpleXMLElement', LIBXML_NONET)
            : new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><messages/>');

        $saved = false;
        if ($xml !== false) {
            $entry = $xml->addChild('message');
            $entry->addAttribute('id', date('YmdHis') . '-' . bin2hex(random_bytes(3)));
            $entry->addChild('name', htmlspecialchars($name, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $entry->addChild('email', htmlspecialchars($email, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $entry->addChild('body', htmlspecialchars($message, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            $entry->addChild('created', date('c'));
            $saved = @$xml->asXML($path) !== false;
        }

        if ($saved) {
            $success = true;
            $name = $email = $message = '';
        } else {
            $errors[] = 'The message could not be saved (data/ folder is not writable).';
        }
    }
}

/* Notes p90: the text of the page lives in data/contact-us.xml. */
$contact = simplexml_load_file(__DIR__ . '/data/contact-us.xml', 'SimpleXMLElement', LIBXML_NONET);
if ($contact === false) {
    http_response_code(500);
    exit('data/contact-us.xml is missing or not valid XML.');
}

$pageTitle  = (string) $contact->title;
$activePage = 'contact';
$bodyClass  = 'wk-page--contact';

/* The reference page shows the article without the site navbar. */
$wkBare = true;
$wkWideContent = true;
$wkVectorHeader = false;

require __DIR__ . '/includes/header.php';
?>

<!-- 中文备注：整页两栏布局，左边 Contents，右边联系正文。 -->
<div class="wk-contact-layout">
  <aside class="wk-contact-side" id="contents">
    <div class="wk-contents-head">
      <span>Contents</span>
      <button class="wk-contents-toggle" type="button" aria-expanded="true" aria-controls="contents-list">hide</button>
    </div>
    <ul class="wk-contact-side__list" id="contents-list">
      <li><a href="#beginning">Beginning</a></li>
      <li><a href="#public-forums">Public forums</a></li>
      <li><a href="#contact-user">Contact a user</a></li>
    </ul>
  </aside>

  <article class="wk-contact-main">
    <!-- 中文备注：标题 + 语言数徽标。 -->
    <div class="wk-contact-titlebar">
      <h1 class="wk-page-title"><?php echo wk_escape((string) $contact->title); ?></h1>
      <a class="wk-langs-chip" href="https://en.wiktionary.org/wiki/Wiktionary:Contact_us" target="_blank" rel="noopener">
        <span aria-hidden="true">文A</span> 9 languages <span aria-hidden="true">▾</span>
      </a>
    </div>

    <nav class="wk-page-tabs">
      <div class="d-flex gap-3">
        <a class="wk-page-tab is-active" href="contact.php">Project page</a>
        <a class="wk-page-tab" href="contact.php#discussion">Discussion</a>
      </div>
      <div class="d-flex gap-3 align-items-center">
        <a class="wk-page-tab is-active" href="contact.php">Read</a>
        <a class="wk-page-tab" href="https://en.wiktionary.org/w/index.php?title=Wiktionary:Contact_us&amp;action=edit" target="_blank" rel="noopener">View source</a>
        <a class="wk-page-tab" href="https://en.wiktionary.org/w/index.php?title=Wiktionary:Contact_us&amp;action=history" target="_blank" rel="noopener">View history</a>
        <span class="wk-page-tabs__more" aria-hidden="true">⋮</span>
      </div>
    </nav>

    <?php if ($success) { ?>
      <div class="alert alert-success" role="status">
        Thanks, <?php echo wk_escape($name !== '' ? $name : 'friend'); ?> - your message has been received.
      </div>
    <?php } ?>

    <?php if ($errors !== []) { ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach ($errors as $error) { ?>
            <li><?php echo wk_escape($error); ?></li>
          <?php } ?>
        </ul>
      </div>
    <?php } ?>

    <section id="beginning" class="wk-contact-body">
      <figure class="wk-contact-figure">
        <img src="img/contact-us.svg" alt="A logo of a person's face looking at a globe">
        <figcaption><b>Contact us</b></figcaption>
      </figure>

      <p><?php echo (string) $contact->lead; ?></p>

      <div class="wk-contact-box">
        <dl>
          <?php foreach ($contact->boxes->box as $box) { ?>
            <dt><?php echo wk_escape((string) $box->title); ?></dt>
            <dd><?php echo (string) $box->html; ?></dd>
          <?php } ?>
        </dl>
      </div>

      <h3 id="public-forums">Public forums</h3>
      <!-- 中文备注：论坛列表由 contact-us.xml 的 forum 节点循环输出。 -->
      <ul class="wk-forums">
        <?php foreach ($contact->forums->item as $item) { ?>
          <li>
            <?php echo (string) $item->text; ?>
            <?php if (isset($item->example)) { ?>
              <dl><dd><i><?php echo (string) $item->example; ?></i></dd></dl>
            <?php } ?>
          </li>
        <?php } ?>
      </ul>

      <h3 id="contact-user">Contact a user</h3>
      <ul class="wk-forums">
        <?php foreach ($contact->contactUser->item as $item) { ?>
          <li><?php echo (string) $item; ?></li>
        <?php } ?>
      </ul>

      <!-- 中文备注：分类栏。 -->
      <p class="wk-catbox">Category: <?php echo wk_escape((string) $contact->category); ?></p>

    <section class="wk-contact-form" id="message">
      <!-- 中文备注：留言表单。校验失败显示错误，成功写入 contact-messages.xml。 -->
      <h2 class="wk-section-title">Send us a message</h2>
      <p class="text-muted">Your message is saved to data/contact-messages.xml.</p>

      <form method="post" action="contact.php#message" novalidate>
        <div class="mb-3">
          <label class="form-label" for="name">Your name</label>
          <input class="form-control" type="text" id="name" name="name"
                 value="<?php echo wk_escape($name); ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="email">Your email</label>
          <input class="form-control" type="email" id="email" name="email"
                 value="<?php echo wk_escape($email); ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="message-text">Message</label>
          <textarea class="form-control" id="message-text" name="message" rows="5"
                    required><?php echo wk_escape($message); ?></textarea>
        </div>
        <button class="btn btn-primary" type="submit">Send</button>
      </form>
    </section>
  </article>
</div>

<script>
  (function () {
    var button = document.querySelector('.wk-contents-toggle');
    var list = document.getElementById('contents-list');
    if (button && list) {
      button.addEventListener('click', function () {
        var open = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!open));
        button.textContent = open ? 'show' : 'hide';
        list.hidden = open;
      });
    }
  })();
</script>

<?php require __DIR__ . '/includes/appearance-panel.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
