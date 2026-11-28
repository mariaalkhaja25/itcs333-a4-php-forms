<?php
declare(strict_types=1);

error_reporting(E_ALL);
require_once __DIR__ . '/../src/validate.php';

$name = '';
$email = '';
$message = '';

$nameError = '';
$emailError = '';
$messageError = '';

$submitted = (isset($_GET['submitted']) && $_GET['submitted'] === '1');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));

    if (!validate_required($name)) {
        $nameError = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $nameError = 'Name must be between 2 and 60 characters.';
    }

    if (!validate_required($email)) {
        $emailError = 'Email is required.';
    } elseif (!validate_email($email)) {
        $emailError = 'Please enter a valid email address.';
    }

    if (!validate_required($message)) {
        $messageError = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $messageError = 'Message must be between 10 and 1000 characters.';
    }

    if ($nameError === '' && $emailError === '' && $messageError === '') {
        header('Location: index.php?submitted=1');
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
 
  <?php if ($submitted): ?>
        <p class="success">Thank you! Your message has been sent.</p>
    <?php endif; ?>

    <form method="post" action="index.php">
        <label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"></label>
        <?php if ($nameError !== ''): ?><span class="error"><?php echo htmlspecialchars($nameError, ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?><br>

        <label>Email <input type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"></label>
        <?php if ($emailError !== ''): ?><span class="error"><?php echo htmlspecialchars($emailError, ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?><br>
          
       <label>Message <textarea name="message"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea></label>
        <?php if ($messageError !== ''): ?><span class="error"><?php echo htmlspecialchars($messageError, ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?><br>

    <button type="submit">Send</button>
  </form>
</body>
</html>
