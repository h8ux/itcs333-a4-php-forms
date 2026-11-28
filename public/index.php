<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../src/validate.php';

function esc(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$values = [
    'name' => '',
    'email' => '',
    'message' => '',
];

$errors = [
    'name' => '',
    'email' => '',
    'message' => '',
];

$submittedSuccess = isset($_GET['submitted']) && $_GET['submitted'] === '1';
$flashName = '';
if (isset($_SESSION['flash_name']) && is_string($_SESSION['flash_name'])) {
    $flashName = $_SESSION['flash_name'];
    unset($_SESSION['flash_name']);
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $values['name'] = isset($_POST['name']) && is_string($_POST['name']) ? $_POST['name'] : '';
    $values['email'] = isset($_POST['email']) && is_string($_POST['email']) ? $_POST['email'] : '';
    $values['message'] = isset($_POST['message']) && is_string($_POST['message']) ? $_POST['message'] : '';

    $nameTrimmed = trim($values['name']);
    $emailTrimmed = trim($values['email']);
    $messageTrimmed = trim($values['message']);

    if (!validate_required($nameTrimmed)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($nameTrimmed, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_required($emailTrimmed) || !validate_email($emailTrimmed)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($messageTrimmed)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($messageTrimmed, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }

    $hasErrors = $errors['name'] !== '' || $errors['email'] !== '' || $errors['message'] !== '';

    if (!$hasErrors) {
        $_SESSION['flash_name'] = $nameTrimmed;
        header('Location: index.php?submitted=1', true, 303);
        exit;
    }

    http_response_code(200);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>

  <?php if ($submittedSuccess): ?>
    <p role="status">
      Thank you<?php if ($flashName !== ''): ?>, <?= esc($flashName) ?><?php endif; ?>! Your message has been sent.
    </p>
  <?php endif; ?>

  <form method="post" action="index.php" novalidate>
    <label>Name <input type="text" name="name" value="<?= esc($values['name']) ?>"></label>
    <?php if ($errors['name'] !== ''): ?>
      <span class="error"><?= esc($errors['name']) ?></span>
    <?php endif; ?><br>

    <label>Email <input type="email" name="email" value="<?= esc($values['email']) ?>"></label>
    <?php if ($errors['email'] !== ''): ?>
      <span class="error"><?= esc($errors['email']) ?></span>
    <?php endif; ?><br>

    <label>Message <textarea name="message"><?= esc($values['message']) ?></textarea></label>
    <?php if ($errors['message'] !== ''): ?>
      <span class="error"><?= esc($errors['message']) ?></span>
    <?php endif; ?><br>

    <button type="submit">Send</button>
  </form>
</body>
</html>