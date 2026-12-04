<?php
/**
 * =============================================================================
 * login.php - sign in with an account stored in data/users.xml
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Session handling follows the notes (p85): check the request method, keep the
 * login state in $_SESSION, and redirect after a successful POST (p89).
 * The form markup uses Bootstrap's form-control / form-label / btn (notes p60-66).
 * =============================================================================
 */

declare(strict_types=1);

$pageTitle  = 'Log in - Wiktionary';
$activePage = 'login';

require_once __DIR__ . '/includes/auth.php';

if (wk_current_username() !== null) {
    header('Location: index.php');
    exit;
}

$errors   = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!wk_csrf_ok($_POST['csrf_token'] ?? null)) {
        $errors[] = 'The form expired. Please try again.';
    }
    if ($username === '') {
        $errors[] = 'Please enter your username.';
    }
    if ($password === '') {
        $errors[] = 'Please enter your password.';
    }

    if ($errors === []) {
        $user = wk_find_user($username);
        if ($user === null || !wk_check_password($username, $password)) {
            $errors[] = 'That username and password do not match.';
        } else {
            wk_login_user($username);
            $_SESSION['wk_flash'] = 'Welcome back, ' . $username . '.';
            header('Location: index.php');
            exit;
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
          <h1 class="h3 mb-1">Log in</h1>
          <p class="text-secondary mb-4">Use the account stored in your class project.</p>

          <?php if ($errors !== []): ?>
            <div class="alert alert-danger" role="alert">
              <ul class="mb-0 ps-3">
                <?php foreach ($errors as $error): ?>
                  <li><?php echo wk_escape($error); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="post" action="login.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo wk_escape(wk_csrf_token()); ?>">

            <div class="mb-3">
              <label class="form-label" for="username">Username</label>
              <input class="form-control" id="username" name="username" type="text"
                     value="<?php echo wk_escape($username); ?>" autocomplete="username" required>
            </div>

            <div class="mb-3">
              <label class="form-label" for="password">Password</label>
              <input class="form-control" id="password" name="password" type="password"
                     autocomplete="current-password" required>
            </div>

            <button class="btn btn-primary w-100" type="submit">Log in</button>
          </form>

          <p class="mt-4 mb-0 small text-secondary">
            No account yet? <a href="register.php">Create one</a>.
            Forgot your password? <a href="forgot-password.php">Reset it</a>.
          </p>

          <div class="alert alert-light border mt-4 mb-0 small">
            Demo accounts: <strong>demo / demo1234</strong> and <strong>alice / group4pass</strong>.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
