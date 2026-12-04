<?php
/**
 * =============================================================================
 * register.php - create an account and store it in data/users.xml
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The new account is validated, hashed with password_hash() and written back to
 * the XML file with SimpleXML's asXML() (notes p90). The form uses Bootstrap's
 * form-control / form-label / btn classes (notes p60-66).
 * =============================================================================
 */

declare(strict_types=1);

$pageTitle  = 'Create an account - Wiktionary';
$activePage = 'register';

require_once __DIR__ . '/includes/auth.php';

if (wk_current_username() !== null) {
    header('Location: index.php');
    exit;
}

$errors   = [];
$username = '';
$email    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $again    = (string) ($_POST['password_confirm'] ?? '');

    if (!wk_csrf_ok($_POST['csrf_token'] ?? null)) {
        $errors[] = 'The form expired. Please try again.';
    }
    if ($password !== $again) {
        $errors[] = 'The two passwords do not match.';
    }

    if ($errors === []) {
        [$ok, $message] = wk_register_user($username, $email, $password);
        if ($ok) {
            wk_login_user($username);
            $_SESSION['wk_flash'] = 'Your account has been created.';
            header('Location: index.php');
            exit;
        }
        $errors[] = $message;
    }
}

require __DIR__ . '/includes/header.php';
?>
<section class="wk-auth">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
      <div class="card wk-auth__card">
        <div class="card-body p-4">
          <h1 class="h3 mb-1">Create an account</h1>
          <p class="text-secondary mb-4">Your account is saved in <code>data/users.xml</code>.</p>

          <?php if ($errors !== []): ?>
            <div class="alert alert-danger" role="alert">
              <ul class="mb-0 ps-3">
                <?php foreach ($errors as $error): ?>
                  <li><?php echo wk_escape($error); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="post" action="register.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo wk_escape(wk_csrf_token()); ?>">

            <div class="mb-3">
              <label class="form-label" for="username">Username</label>
              <input class="form-control" id="username" name="username" type="text"
                     value="<?php echo wk_escape($username); ?>" autocomplete="username" required>
              <div class="form-text">3–24 letters, digits or underscores.</div>
              <div class="invalid-feedback" data-for="username">Use 3–24 letters, digits or underscores.</div>
            </div>

            <div class="mb-3">
              <label class="form-label" for="email">Email</label>
              <input class="form-control" id="email" name="email" type="email"
                     value="<?php echo wk_escape($email); ?>" autocomplete="email" required>
              <div class="form-text">Must be a real @gmail.com address.</div>
              <div class="invalid-feedback" data-for="email">Enter a valid @gmail.com address.</div>
            </div>

            <div class="mb-3">
              <label class="form-label" for="password">Password</label>
              <input class="form-control" id="password" name="password" type="password"
                     autocomplete="new-password" required>
              <div class="form-text">At least 8 characters, with upper case, lower case and a digit.</div>
              <div class="invalid-feedback" data-for="password">Password does not meet the rules.</div>
            </div>

            <div class="mb-3">
              <label class="form-label" for="password_confirm">Repeat the password</label>
              <input class="form-control" id="password_confirm" name="password_confirm" type="password"
                     autocomplete="new-password" required>
              <div class="invalid-feedback" data-for="password_confirm">The two passwords do not match.</div>
            </div>

            <button class="btn btn-primary w-100" type="submit">Create account</button>
          </form>

          <p class="mt-4 mb-0 small text-secondary">
            Already registered? <a href="login.php">Log in</a>.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>


<script>
(function () {
    var form = document.querySelector('form[action="register.php"]');
    if (!form) { return; }
    var rules = {
        username: function (v) { return /^[A-Za-z0-9_]{3,24}$/.test(v.trim()); },
        email: function (v) { return /^[^\s@]+@gmail\.com$/i.test(v.trim()); },
        password: function (v) { return v.length >= 8 && /[A-Z]/.test(v) && /[a-z]/.test(v) && /[0-9]/.test(v); },
        password_confirm: function (v) { return v === form.password.value; }
    };

    function check(input) {
        var rule = rules[input.name];
        if (!rule) { return true; }
        var ok = rule(input.value);
        input.classList.toggle('is-invalid', !ok);
        return ok;
    }

    form.querySelectorAll('input').forEach(function (input) {
        input.addEventListener('input', function () { check(input); });
        input.addEventListener('blur', function () { check(input); });
    });

    form.addEventListener('submit', function (event) {
        var ok = true;
        form.querySelectorAll('input').forEach(function (input) {
            if (!check(input)) { ok = false; }
        });
        if (!ok) { event.preventDefault(); }
    });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
