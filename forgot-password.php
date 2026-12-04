<?php
/**
 * =============================================================================
 * forgot-password.php - email a six-digit code, verify it, then reset
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Flow (three steps, each one a POST):
 *   1. send   - the address must exist in data/users.xml; a six-digit code is
 *               generated, hashed and stored in data/password-resets.xml, then
 *               mailed through includes/mailer.php (see mail-config.php).
 *   2. verify - the hash and the 15-minute expiry are checked; on success the
 *               page shows the reset form and carries email + code forward.
 *   3. reset  - the code is checked again, the two passwords must match and
 *               pass wk_valid_password(), then users.xml gets a new hash.
 *
 * Notes p90 (SimpleXML) and p60-66 (Bootstrap form classes) are used here.
 * =============================================================================
 */

declare(strict_types=1);

$pageTitle  = 'Forgot password - Wiktionary';
$activePage = 'login';

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/mailer.php';

const WK_RESET_TTL = 900; // 15 minutes

/** Load data/password-resets.xml, creating an empty document when needed. */
function wk_reset_store(): SimpleXMLElement
{
    $path = __DIR__ . '/data/password-resets.xml';
    if (is_file($path)) {
        $xml = simplexml_load_file($path, 'SimpleXMLElement', LIBXML_NONET);
        if ($xml !== false) {
            return $xml;
        }
    }

    return new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><resets/>');
}

/** Save the reset list. Returns false when data/ is not writable. */
function wk_reset_save(SimpleXMLElement $xml): bool
{
    return @$xml->asXML(__DIR__ . '/data/password-resets.xml') !== false;
}

/** Find a user node by email address, case-insensitively. */
function wk_find_user_by_email(string $email): ?SimpleXMLElement
{
    foreach (wk_users()->user as $user) {
        if (strcasecmp((string) $user->email, $email) === 0) {
            return $user;
        }
    }

    return null;
}

/** Replace the stored code for one address (only one active code per email). */
function wk_store_reset_code(string $email, string $code): bool
{
    $xml = wk_reset_store();
    foreach ($xml->reset as $reset) {
        if (strcasecmp((string) $reset['email'], $email) === 0) {
            unset($reset[0]);
        }
    }

    $reset = $xml->addChild('reset');
    $reset->addAttribute('email', htmlspecialchars($email, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
    $reset->addChild('code_hash', password_hash($code, PASSWORD_DEFAULT));
    $reset->addChild('expires', (string) (time() + WK_RESET_TTL));
    $reset->addChild('used', '0');

    return wk_reset_save($xml);
}

/** Check a code against the stored hash and the expiry. */
function wk_reset_code_ok(string $email, string $code): bool
{
    foreach (wk_reset_store()->reset as $reset) {
        if (strcasecmp((string) $reset['email'], $email) !== 0) {
            continue;
        }
        if ((string) $reset->used === '1') {
            return false;
        }
        if ((int) $reset->expires < time()) {
            return false;
        }

        return password_verify($code, (string) $reset->code_hash);
    }

    return false;
}

/** Mark the code as used after a successful reset. */
function wk_reset_mark_used(string $email): void
{
    $xml = wk_reset_store();
    foreach ($xml->reset as $reset) {
        if (strcasecmp((string) $reset['email'], $email) === 0) {
            $reset->used = '1';
        }
    }
    wk_reset_save($xml);
}

$step    = 'send';
$email   = '';
$code    = '';
$message = '';
$isError = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $step  = (string) ($_POST['step'] ?? 'send');
    $email = trim((string) ($_POST['email'] ?? ''));
    $code  = trim((string) ($_POST['code'] ?? ''));

    if (!wk_csrf_ok($_POST['csrf_token'] ?? null)) {
        $message = 'The form expired. Please try again.';
        $isError = true;
        $step    = 'send';
    } elseif ($step === 'send') {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Please enter a valid email address.';
            $isError = true;
        } elseif (wk_find_user_by_email($email) === null) {
            $message = 'No account uses that email address.';
            $isError = true;
        } else {
            $code = (string) random_int(100000, 999999);
            if (!wk_store_reset_code($email, $code)) {
                $message = 'The reset code could not be stored (data/ is not writable).';
                $isError = true;
            } else {
                [$sent, $reason] = wk_send_verification_email($email, $code);
                if (!$sent && str_contains($reason, 'not configured')) {
                    // Demo mode: no SMTP account yet, the code is in storage/mail-outbox.log.
                    $message = $reason;
                    $step    = 'verify';
                } elseif (!$sent) {
                    $message = $reason;
                    $isError = true;
                    $step    = 'send';
                } else {
                    $message = 'A six-digit code was sent to ' . $email . '. It expires in 15 minutes.';
                    $step    = 'verify';
                }
            }
        }
    } elseif ($step === 'verify') {
        if (!wk_reset_code_ok($email, $code)) {
            $message = 'That code is wrong or has expired. Request a new one.';
            $isError = true;
            $step    = 'verify';
        } else {
            $message = 'Code accepted. Choose a new password.';
            $step    = 'reset';
        }
    } elseif ($step === 'reset') {
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['confirm'] ?? '');

        if (!wk_reset_code_ok($email, $code)) {
            $message = 'The code expired. Please start again.';
            $isError = true;
            $step    = 'send';
        } elseif (!wk_valid_password($password)) {
            $message = 'Password must be at least 8 characters and include upper case, lower case and a digit.';
            $isError = true;
        } elseif ($password !== $confirm) {
            $message = 'The two passwords do not match.';
            $isError = true;
        } else {
            $usersXml = wk_users();
            $user     = null;
            foreach ($usersXml->user as $candidate) {
                if (strcasecmp((string) $candidate->email, $email) === 0) {
                    $user = $candidate;
                    break;
                }
            }

            if ($user === null) {
                $message = 'That account no longer exists.';
                $isError = true;
                $step    = 'send';
            } else {
                $user->password_hash = password_hash($password, PASSWORD_DEFAULT);
                $user->updated       = date('c');
                $saved = @$usersXml->asXML(__DIR__ . '/data/users.xml') !== false;
                if ($saved) {
                    wk_reset_mark_used($email);
                    $message = 'Password changed. You can log in now.';
                    $step    = 'done';
                } else {
                    $message = 'The new password could not be saved (data/ is not writable).';
                    $isError = true;
                }
            }
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="wk-auth">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
      <div class="card wk-auth__card">
        <div class="card-body p-4">
          <h1 class="h3 mb-1">Forgot your password?</h1>
          <p class="text-secondary mb-4">
            A six-digit code is sent by email; the password can be changed only
            after the code is verified.
          </p>

          <?php if ($message !== ''): ?>
            <div class="alert <?php echo $isError ? 'alert-danger' : 'alert-info'; ?>" role="alert">
              <?php echo wk_escape($message); ?>
            </div>
          <?php endif; ?>

          <?php if ($step === 'send'): ?>
            <form method="post" action="forgot-password.php" novalidate>
              <input type="hidden" name="csrf_token" value="<?php echo wk_escape(wk_csrf_token()); ?>">
              <input type="hidden" name="step" value="send">
              <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email"
                       value="<?php echo wk_escape($email); ?>" autocomplete="email" required>
              </div>
              <button class="btn btn-primary w-100" type="submit">Send verification code</button>
            </form>

          <?php elseif ($step === 'verify'): ?>
            <form method="post" action="forgot-password.php" novalidate>
              <input type="hidden" name="csrf_token" value="<?php echo wk_escape(wk_csrf_token()); ?>">
              <input type="hidden" name="step" value="verify">
              <input type="hidden" name="email" value="<?php echo wk_escape($email); ?>">
              <div class="mb-3">
                <label class="form-label" for="code">Verification code</label>
                <input class="form-control" id="code" name="code" type="text"
                       inputmode="numeric" maxlength="6" pattern="[0-9]{6}" required>
              </div>
              <button class="btn btn-primary w-100" type="submit">Verify code</button>
            </form>

          <?php elseif ($step === 'reset'): ?>
            <form method="post" action="forgot-password.php" novalidate id="reset-form">
              <input type="hidden" name="csrf_token" value="<?php echo wk_escape(wk_csrf_token()); ?>">
              <input type="hidden" name="step" value="reset">
              <input type="hidden" name="email" value="<?php echo wk_escape($email); ?>">
              <input type="hidden" name="code" value="<?php echo wk_escape($code); ?>">
              <div class="mb-3">
                <label class="form-label" for="password">New password</label>
                <input class="form-control" id="password" name="password" type="password"
                       autocomplete="new-password" required
                       minlength="8" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}">
                <div class="form-text">At least 8 characters, with upper case, lower case and a digit.</div>
              </div>
              <div class="mb-3">
                <label class="form-label" for="confirm">Confirm password</label>
                <input class="form-control" id="confirm" name="confirm" type="password"
                       autocomplete="new-password" required minlength="8">
              </div>
              <button class="btn btn-primary w-100" type="submit">Change password</button>
            </form>

          <?php else: ?>
            <p class="mb-0"><a class="btn btn-primary" href="login.php">Go to log in</a></p>
          <?php endif; ?>

          <p class="mt-4 mb-0 small text-secondary">
            <a href="login.php">Back to log in</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
