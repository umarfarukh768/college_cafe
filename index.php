<?php
session_start();

// Simple cart count
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>The Campus Brew – College Cafe</title>
  <link rel="stylesheet" href="style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-logo">☕ Campus Brew</div>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="menu.php">Menu</a></li>
    <li><a href="order.php">Order</a></li>
    <li><a href="contact.php">Contact</a></li>
    <li><a href="cart.php" class="cart-btn">🛒 Cart <span class="cart-badge"><?php echo $cart_count; ?></span></a></li>
    <?php if(isset($_SESSION['admin'])): ?>
      <li><a href="admin.php" class="admin-link">Admin Panel</a></li>
      <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
      <li><a href="login.php">Admin Login</a></li>
    <?php endif; ?>
  </ul>
  <div class="hamburger" onclick="toggleMenu()">☰</div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
  <div class="hero-content">
    <span class="hero-tag">🎓 Your Campus, Your Cafe</span>
    <h1>Where Every <span class="highlight">Sip</span> Fuels Your <span class="highlight">Study</span></h1>
    <p>Fresh food, hot coffee & quick bites — all made for students, by students.</p>
    <div class="hero-btns">
      <a href="menu.php" class="btn-primary">Browse Menu</a>
      <a href="order.php" class="btn-secondary">Order Now</a>
    </div>
  </div>
  <div class="hero-image">
    <div class="cafe-card">
      <div class="cafe-emoji">☕</div>
      <p>Fresh Brewed Daily</p>
      <span>Open 8AM – 8PM</span>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="features">
  <div class="feature-card">
    <div class="f-icon">⚡</div>
    <h3>Quick Service</h3>
    <p>Your order ready in under 5 minutes</p>
  </div>
  <div class="feature-card">
    <div class="f-icon">💸</div>
    <h3>Student Prices</h3>
    <p>Affordable meals starting at ₹30</p>
  </div>
  <div class="feature-card">
    <div class="f-icon">🥗</div>
    <h3>Fresh & Hygienic</h3>
    <p>Made fresh every day, no compromise</p>
  </div>
  <div class="feature-card">
    <div class="f-icon">📱</div>
    <h3>Easy Ordering</h3>
    <p>Order online, pick up at the counter</p>
  </div>
</section>

<!-- POPULAR ITEMS -->
<section class="popular">
  <h2>⭐ Popular Items</h2>
  <div class="items-grid">
    <?php
    $popular = [
      ["name"=>"Masala Chai", "price"=>"₹20", "emoji"=>"🍵", "desc"=>"Classic Indian spiced tea"],
      ["name"=>"Veg Sandwich", "price"=>"₹40", "emoji"=>"🥪", "desc"=>"Fresh veggies, toasted bread"],
      ["name"=>"Cold Coffee", "price"=>"₹50", "emoji"=>"🧋", "desc"=>"Blended coffee with ice cream"],
      ["name"=>"Samosa Plate", "price"=>"₹30", "emoji"=>"🥟", "desc"=>"Crispy samosa with chutney"],
      ["name"=>"Maggi Noodles", "price"=>"₹35", "emoji"=>"🍜", "desc"=>"Student's all-time favorite"],
      ["name"=>"Paneer Burger", "price"=>"₹60", "emoji"=>"🍔", "desc"=>"Spicy paneer tikka burger"],
    ];
    foreach($popular as $item):
    ?>
    <div class="item-card">
      <div class="item-emoji"><?php echo $item['emoji']; ?></div>
      <h3><?php echo $item['name']; ?></h3>
      <p><?php echo $item['desc']; ?></p>
      <div class="item-footer">
        <span class="price"><?php echo $item['price']; ?></span>
        <a href="order.php" class="add-btn">+ Add</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-content">
    <div class="footer-brand">
      <h3>☕ Campus Brew</h3>
      <p>The heart of campus life, one cup at a time.</p>
    </div>
    <div class="footer-links">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="menu.php">Full Menu</a></li>
        <li><a href="order.php">Place Order</a></li>
        <li><a href="contact.php">Contact Us</a></li>
      </ul>
    </div>
    <div class="footer-info">
      <h4>Cafe Hours</h4>
      <p>Mon – Fri: 8AM – 8PM</p>
      <p>Saturday: 9AM – 5PM</p>
      <p>Sunday: Closed</p>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© <?php echo date('Y'); ?> Campus Brew College Cafe. All rights reserved.</p>
  </div>
</footer>

<script>
function toggleMenu() {
  document.querySelector('.nav-links').classList.toggle('open');
}
</script>
</body>
</html>
