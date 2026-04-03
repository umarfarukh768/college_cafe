<?php
session_start();
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

$conn = new mysqli("localhost","root","","campus_cafe");

$success = $error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $name    = $conn->real_escape_string(trim($_POST['name']));
  $email   = $conn->real_escape_string(trim($_POST['email']));
  $message = $conn->real_escape_string(trim($_POST['message']));

  if($name && $email && $message){
    $sql = "INSERT INTO feedback (name, email, message, submitted_at) VALUES ('$name','$email','$message', NOW())";
    if($conn->query($sql)){
      $success = "✅ Thank you! Your message has been sent.";
    } else {
      $error = "❌ Could not send message. Please try again.";
    }
  } else {
    $error = "⚠️ Please fill all fields.";
  }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact – Campus Brew</title>
  <link rel="stylesheet" href="style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
</head>
<body>

<nav class="navbar">
  <div class="nav-logo">☕ Campus Brew</div>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="menu.php">Menu</a></li>
    <li><a href="order.php">Order</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="cart.php" class="cart-btn">🛒 Cart <span class="cart-badge"><?php echo $cart_count; ?></span></a></li>
  </ul>
  <div class="hamburger" onclick="toggleMenu()">☰</div>
</nav>

<div class="contact-page">
  <div class="contact-info">
    <h1>📬 Get In Touch</h1>
    <p>Have a suggestion, feedback, or want to report a problem? We'd love to hear from you!</p>

    <div class="info-item">
      <div class="info-icon">📍</div>
      <div class="info-text">
        <h4>Location</h4>
        <p>Ground Floor, Main Building<br/>Campus Central, Near Library</p>
      </div>
    </div>

    <div class="info-item">
      <div class="info-icon">📞</div>
      <div class="info-text">
        <h4>Phone</h4>
        <p>+91 98765 43210</p>
      </div>
    </div>

    <div class="info-item">
      <div class="info-icon">📧</div>
      <div class="info-text">
        <h4>Email</h4>
        <p>cafe@college.edu.in</p>
      </div>
    </div>

    <div class="info-item">
      <div class="info-icon">🕐</div>
      <div class="info-text">
        <h4>Working Hours</h4>
        <p>Monday – Friday: 8AM – 8PM<br/>Saturday: 9AM – 5PM</p>
      </div>
    </div>
  </div>

  <div>
    <div style="background:var(--card);border:1px solid var(--border);border-radius:20px;padding:40px;">
      <h2 style="font-family:var(--font-display);font-size:1.8rem;color:var(--cream);margin-bottom:8px;">Send a Message</h2>
      <p style="color:var(--muted);margin-bottom:30px;font-size:0.9rem;">We'll get back to you as soon as possible.</p>

      <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php endif; ?>
      <?php if($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
      <?php endif; ?>

      <form method="POST" action="contact.php">
        <div class="form-group">
          <label>Your Name *</label>
          <input type="text" name="name" placeholder="e.g. Priya Patel" required/>
        </div>
        <div class="form-group">
          <label>Email Address *</label>
          <input type="email" name="email" placeholder="you@college.edu.in" required/>
        </div>
        <div class="form-group">
          <label>Message *</label>
          <textarea name="message" rows="5" placeholder="Write your feedback or message here..." required></textarea>
        </div>
        <button type="submit" class="submit-btn">📤 Send Message</button>
      </form>
    </div>
  </div>
</div>

<footer class="footer">
  <div class="footer-content">
    <div class="footer-brand"><h3>☕ Campus Brew</h3><p>Your college cafe, always fresh.</p></div>
    <div class="footer-links"><h4>Quick Links</h4><ul><li><a href="index.php">Home</a></li><li><a href="menu.php">Menu</a></li></ul></div>
    <div class="footer-info"><h4>Hours</h4><p>Mon–Fri: 8AM–8PM</p><p>Sat: 9AM–5PM</p></div>
  </div>
  <div class="footer-bottom"><p>© <?php echo date('Y'); ?> Campus Brew. All rights reserved.</p></div>
</footer>
<script>function toggleMenu(){ document.querySelector('.nav-links').classList.toggle('open'); }</script>
</body>
</html>
