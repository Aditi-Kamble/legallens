<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php'); exit;
}
require_once '../config/db.php';
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db       = getDB();
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // Check if email exists
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'An account with this email already exists.';
        } else {
            $hash  = password_hash($password, PASSWORD_DEFAULT);
            $token = bin2hex(random_bytes(16));
            $stmt2 = $db->prepare(
                "INSERT INTO users (name, email, password_hash, session_token) VALUES (?,?,?,?)"
            );
            $stmt2->bind_param('ssss', $name, $email, $hash, $token);
            $stmt2->execute();
            $_SESSION['user_id']    = $db->insert_id;
            $_SESSION['user_name']  = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['token']      = $token;
            header('Location: ../index.php'); exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Create Account — LegalLens</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <style>
    body{display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--navy)}
    .auth-card{width:100%;max-width:420px;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.3)}
    .auth-head{background:var(--navy2);padding:2rem;text-align:center;border-bottom:3px solid var(--amber)}
    .auth-head h2{font-family:'Sora',sans-serif;color:#fff;font-size:1.2rem;margin:0}
    .auth-head p{color:#94a3b8;font-size:.78rem;margin:.4rem 0 0}
    .auth-body{padding:2rem}
    .form-label{font-size:.8rem;font-weight:600;color:var(--navy)}
    .form-control{font-size:.85rem;border-radius:8px}
    .form-control:focus{border-color:var(--amber);box-shadow:0 0 0 3px rgba(245,158,11,.1)}
    .btn-auth{width:100%;background:var(--navy);color:#fff;border:none;border-radius:8px;padding:.75rem;font-family:'Sora',sans-serif;font-weight:600;font-size:.9rem;cursor:pointer}
    .btn-auth:hover{background:var(--navy2)}
    .error-msg{background:#fef2f2;color:#dc2626;border-radius:8px;padding:.6rem 1rem;font-size:.8rem;margin-bottom:1rem}
    .auth-link{text-align:center;margin-top:1rem;font-size:.78rem;color:var(--muted)}
    .auth-link a{color:var(--amber);text-decoration:none;font-weight:600}
  </style>
</head>
<body>
  <div class="auth-card">
    <div class="auth-head">
      <h2>⚖️ Create Account</h2>
      <p>Save your scan history permanently</p>
    </div>
    <div class="auth-body">
      <?php if ($error): ?>
        <div class="error-msg"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" placeholder="Your name" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
        </div>
        <button type="submit" class="btn-auth">Create Account</button>
      </form>
      <div class="auth-link">
        Already have an account? <a href="login.php">Sign in</a>
      </div>
      <div class="auth-link">
        <a href="../index.php" style="color:var(--muted)">← Back to LegalLens</a>
      </div>
    </div>
  </div>
</body>
</html>