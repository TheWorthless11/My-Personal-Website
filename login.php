<?php
// Start a secure session before any output
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'],
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Login
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = $conn->prepare('SELECT id, username, password, role FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['username']   = $user['username'];
            $_SESSION['user_role']  = $user['role'];
            header('Location: /portfolio/project.php');
            exit();
        } else {
            $error = 'Invalid username or password.';
        }
    }
    // Forgot password
    if (isset($_POST['forgot_email'])) {
        $forgot_email = trim($_POST['forgot_email']);
        $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->bind_param('ss', $forgot_email, $forgot_email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', time() + 3600); // 1 hour
            $stmt = $conn->prepare('UPDATE users SET reset_token=?, reset_token_expiry=? WHERE id=?');
            $stmt->bind_param('ssi', $token, $expiry, $user['id']);
            $stmt->execute();
            // Send email
            $reset_link = 'http://' . $_SERVER['HTTP_HOST'] . '/portfolio/reset_password.php?token=' . $token;
            $subject = "Password Reset Request";
            $message = "Click the following link to reset your password:\n$reset_link\n\nIf you did not request this, ignore this email.";
            $headers = "From: noreply@" . $_SERVER['HTTP_HOST'];
            // Change to your actual email if needed
            mail($forgot_email, $subject, $message, $headers);
            $success = "If this email/username exists, a password reset link has been sent.";
        } else {
            $success = "If this email/username exists, a password reset link has been sent.";
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login</title>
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
      font-size: 2.5em;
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
    .form-container input[type="text"],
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
    .form-container input[type="text"]:focus,
    .form-container input[type="password"]:focus {
      box-shadow: 0 0 0 2px #c827b0;
    }
    .form-container button {
      width: 100%;
      padding: 0.9em 0;
      background: linear-gradient(90deg, #c827b0 0%, #8d1bd8 100%);
      color: #fff;
      font-size: 1.35em;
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
    .form-container .forgot-link {
      display: block;
      margin-top: 1em;
      text-align: right;
      color: #c827b0;
      text-decoration: underline;
      font-size: 1.1em;
      cursor: pointer;
    }
    .form-container .forgot-link:hover {
      color: #fff;
    }
    .error-message {
      color: #ff3860;
      margin-bottom: 1em;
      font-size: 1.05em;
      font-weight: bold;
      text-align: center;
    }
    .success-message {
      color: #43e97b;
      margin-bottom: 1em;
      font-size: 1.05em;
      font-weight: bold;
      text-align: center;
    }
    .modal-bg {
      display: none;
      position: fixed;
      z-index: 99;
      left: 0; top: 0; right: 0; bottom: 0;
      background: rgba(34,18,42,0.85);
      align-items: center;
      justify-content: center;
    }
    .modal {
      background: #211331;
      padding: 2em 1.5em 1.5em 1.5em;
      border-radius: 14px;
      box-shadow: 0 4px 24px rgba(200,39,176,0.18);
      min-width: 270px;
      max-width: 350px;
      text-align: center;
      position: relative;
    }
    .modal h3 {
      margin-top: 0;
      color: #c827b0;
      font-size: 1.25em;
      margin-bottom: 1em;
    }
    .modal input[type="email"] {
      width: 90%;
      margin: 0.6em auto 1em auto;
      display: block;
      background: #e9f0ff;
      color: #22122a;
      border: none;
      border-radius: 12px;
      font-size: 1.13em;
      box-shadow: 0 0 0 2px #c827b030;
      padding: 0.7em 1em;
    }
    .modal button {
      background: linear-gradient(90deg, #c827b0 0%, #8d1bd8 100%);
      color: #fff;
      border: none;
      border-radius: 8px;
      padding: 0.6em 2em;
      margin-top: 0.6em;
      font-size: 1em;
      cursor: pointer;
      font-weight: bold;
      width: 100%;
    }
    .modal .close-btn {
      position: absolute;
      top: 0.7em;
      right: 1em;
      font-size: 1.5em;
      color: #fff;
      background: none;
      border: none;
      cursor: pointer;
    }
    @media (max-width: 450px) {
      .form-container, .modal {
        min-width: 200px;
        max-width: 97vw;
        padding: 1.5em 0.7em 1.2em 0.7em;
      }
      .form-container h2 { font-size: 1.3em; }
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Login</h2>
    <?php if ($error): ?><div class="error-message"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="success-message"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <form method="post" autocomplete="on">
      <div class="form-group">
        <label for="username">Username or Email</label>
        <input id="username" name="username" type="text" required autocomplete="username">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password">
      </div>
      <button type="submit">Login</button>
    </form>
    <span class="forgot-link" onclick="showForgot()">Forgot password?</span>
  </div>
  <!-- Modal -->
  <div class="modal-bg" id="modal-bg">
    <div class="modal">
      <button class="close-btn" onclick="hideForgot()">&times;</button>
      <h3>Reset Password</h3>
      <form method="post" action="">
        <label>
          Enter your email or username:
          <input type="email" name="forgot_email" required autocomplete="email">
        </label>
        <button type="submit">Send Reset Link</button>
      </form>
    </div>
  </div>
  <script>
    function showForgot() {
      document.getElementById('modal-bg').style.display = 'flex';
    }
    function hideForgot() {
      document.getElementById('modal-bg').style.display = 'none';
    }
    document.getElementById('modal-bg').addEventListener('click', function(e) {
      if (e.target === this) hideForgot();
    });
  </script>
</body>
</html>