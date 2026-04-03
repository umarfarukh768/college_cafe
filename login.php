<?php
session_start();

if(isset($_SESSION['admin'])){
  header("Location: admin.php");
  exit();
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $user = $_POST['username'];
  $pass = $_POST['password'];

  // Simple hardcoded admin (in real project, use DB with hashed passwords)
  if($user == "admin" && $pass == "cafe123"){
    $_SESSION['admin'] = true;
    header("Location: admin.php");
    exit();
  } else {
    $error = "❌ Invalid username or password.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login – Campus Brew</title>
  <link rel="stylesheet" href="style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
</head>
<body>

<div class="login-page">
  <div class="login-box">
    <div style="text-align:center;font-size:3rem;margin-bottom:16px;">☕</div>
    <h2>Admin Login</h2>
    <p class="login-sub">Campus Brew Management Panel</p>

    <?php if($error): ?>
      <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="admin" required/>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••" required/>
      </div>
      <button type="submit" class="submit-btn">🔐 Login</button>
    </form>

    <p style="text-align:center;margin-top:20px;font-size:0.82rem;color:var(--muted);">
      Default: admin / cafe123
    </p>

    <div style="text-align:center;margin-top:16px;">
      <a href="index.php" style="color:var(--gold);font-size:0.88rem;">← Back to Website</a>
    </div>
  </div>
</div>

</body>
</html>
