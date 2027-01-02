<?php
require __DIR__ . '/includes/db.php';

$error = '';
$success = '';
$formError = '';
$token = $_GET['token'] ?? '';
if (!$token) {
    $error = "Invalid token.";
} else {
    $stmt = $conn->prepare('SELECT id, reset_token_expiry FROM users WHERE reset_token=?');
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if (!$user) {
        $error = "Invalid or expired token.";
    } else if (strtotime($user['reset_token_expiry']) < time()) {
        $error = "Token expired. Please request a new password reset.";
    } else if ($_SERVER['REQUEST_METHOD'] === 'POST' && strlen($_POST['new_password'] ?? '') < 12) {
        $formError = "Use at least 12 characters.";
    } else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE users SET password=?, reset_token=NULL, reset_token_expiry=NULL WHERE id=?');
        $stmt->execute([$new_password, $user['id']]);
        $success = "Your password has been reset. You can now login.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="css/fireflies.css">
  <style>
    body {
      background: #14092c;
      font-family: 'Segoe UI', Arial, sans-serif;
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .form-container {
      background: #211331;
      border-radius: 24px;
      box-shadow: 0 0 30px 0 #46003c40;
      padding: 2.5em 2em;
      max-width: 420px;
      width: 100%;
      margin: 40px auto;
      color: #fff;
      text-align: center;
    }
    .form-container h2 {
      color: #c827b0;
      font-size: 2em;
      font-weight: 700;
      margin-bottom: 1.2em;
    }
    .form-group {
      margin-bottom: 1.3em;
      text-align: left;
    }
    .form-group label {
      display: block;
      font-size: 1.15em;
      margin-bottom: 0.5em;
      color: #fff;
      font-weight: 500;
    }
    .form-container input[type="password"] {
      width: 100%;
      padding: 0.7em 1em;
      border: none;
      border-radius: 12px;
      background: #e9f0ff;
      color: #22122a;
      font-size: 1.13em;
      outline: none;
      margin-bottom: 0.2em;
      box-sizing: border-box;
      transition: box-shadow 0.2s;
      box-shadow: 0 0 0 2px #c827b030;
      display: block;
    }
    .form-container input[type="password"]:focus {
      box-shadow: 0 0 0 2px #c827b0;
    }
    .form-container button {
      width: 100%;
      padding: 0.9em 0;
      background: linear-gradient(90deg, #c827b0 0%, #8d1bd8 100%);
      color: #fff;
      font-size: 1.2em;
      border: none;
      border-radius: 12px;
      font-weight: bold;
      margin-top: 1em;
      cursor: pointer;
      transition: background 0.2s;
    }
    .form-container button:hover {
      background: linear-gradient(90deg, #8d1bd8 0%, #c827b0 100%);
    }
    .error-message {
      color: #ff3860;
      margin-bottom: 1em;
      font-size: 1em;
      font-weight: bold;
      text-align: center;
    }
    .success-message {
      color: #43e97b;
      margin-bottom: 1em;
      font-size: 1em;
      font-weight: bold;
      text-align: center;
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/includes/fireflies.php'; ?>
  <div class="form-container">
    <h2>Reset Password</h2>
    <?php if ($error): ?><div class="error-message"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="success-message"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if (!$error && !$success): ?>
      <?php if ($formError): ?><div class="error-message"><?= $formError ?></div><?php endif; ?>
      <form method="post">
        <div class="form-group">
          <label for="new_password">New Password (at least 12 characters)</label>
          <input id="new_password" name="new_password" type="password" minlength="12" autocomplete="new-password" required>
        </div>
        <button type="submit">Reset Password</button>
      </form>
    <?php elseif ($success): ?>
      <a href="login.php">Go to Login</a>
    <?php endif; ?>
  </div>
</body>
</html>