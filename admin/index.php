<?php
session_start();
if (isset($_SESSION['admin'])) {
    header('Location: dashboard.php'); exit;
}
// Destroy old session if coming fresh
if (!isset($_POST['username'])) {
    session_destroy();
    session_start();
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    if ($user === 'admin' && $pass === 'legallens123') {
        $_SESSION['admin'] = true;
        header('Location: dashboard.php'); exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LegalLens Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <style>
    body{display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--navy)}
    .login-card{width:100%;max-width:380px;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.3)}
    .login-head{background:var(--navy2);padding:2rem;text-align:center;border-bottom:3px solid var(--amber)}
    .login-head h2{font-family:'Sora',sans-serif;color:#fff;font-size:1.2rem;margin:0}
    .login-head p{color:#94a3b8;font-size:.78rem;margin:.4rem 0 0}
    .login-body{padding:2rem}
    .form-label{font-size:.8rem;font-weight:600;color:var(--navy)}
    .form-control{font-size:.85rem;border-radius:8px}
    .form-control:focus{border-color:var(--amber);box-shadow:0 0 0 3px rgba(245,158,11,.1)}
    .btn-login{width:100%;background:var(--navy);color:#fff;border:none;border-radius:8px;padding:.75rem;font-family:'Sora',sans-serif;font-weight:600;font-size:.9rem;cursor:pointer}
    .btn-login:hover{background:var(--navy2)}
    .error-msg{background:#fef2f2;color:#dc2626;border-radius:8px;padding:.6rem 1rem;font-size:.8rem;margin-bottom:1rem}
  </style>
</head>
<body>
  <div class="login-card">
    <div class="login-head">
      <h2>⚖️ LegalLens Admin</h2>
      <p>Manage clause rules and risk patterns</p>
    </div>
    <div class="login-body">
      <?php if ($error): ?>
        <div class="error-msg"><?= $error ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" placeholder="admin" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-login">Sign In</button>
      </form>
      <div class="text-center mt-3">
        <a href="../index.php" style="font-size:.75rem;color:var(--muted);text-decoration:none">← Back to LegalLens</a>
      </div>
    </div>
  </div>
</body>
</html>