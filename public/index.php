<?php
declare(strict_types=1);
error_reporting(E_ALL);
/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */
function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function get_field(string $key): string
{
    if (isset($_POST[$key]) && is_string($_POST[$key])) {
        return $_POST[$key];
    }
    return '';
}

$name = '';
$email = '';
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = get_field('name');
    $email = get_field('email');
    $message = get_field('message');

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be 2 to 60 characters.';
    }

    if (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be 10 to 1000 characters.';
    }

    if (count($errors) === 0) {
        header('Location: success.php', true, 303);
        exit;
    }
}


require_once __DIR__ . '/../src/validate.php';

// TODO: implement the form handling here.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <!-- TODO: render the form, inline errors, and repopulated values -->
   <form method="post" action="index.php">
    <label>Name <input type="text" name="name" value="<?= e($name) ?>"></label>
    <?php if (isset($errors['name'])) { ?>
      <span class="error"><?= e($errors['name']) ?></span>
    <?php } ?>
    <br>

    
    <label>Email <input type="text" name="email" value="<?= e($email) ?>"></label>
    <?php if (isset($errors['email'])) { ?>
      <span class="error"><?= e($errors['email']) ?></span>
    <?php } ?>
    <br>


    <label>Message <textarea name="message"><?= e($message) ?></textarea></label>
    <?php if (isset($errors['message'])) { ?>
      <span class="error"><?= e($errors['message']) ?></span>
    <?php } ?>
    <br>

    <button type="submit">Send</button>
  </form>
</body>
</html>
