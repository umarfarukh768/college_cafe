<?php
session_start();

// Add item
if(isset($_POST['add'])){
  $item = $_POST['item'];
  $price = (int)$_POST['price'];
  $_SESSION['cart'][] = ['item'=>$item,'price'=>$price];
}

// Remove item
if(isset($_GET['remove'])){
  $idx = (int)$_GET['remove'];
  array_splice($_SESSION['cart'], $idx, 1);
  header("Location: cart.php");
  exit();
}

// Clear cart
if(isset($_GET['clear'])){
  unset($_SESSION['cart']);
  header("Location: cart.php");
  exit();
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$cart_count = count($cart);
$total = array_sum(array_column($cart, 'price'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cart – Campus Brew</title>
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

<div class="cart-page">
  <h1>🛒 Your Cart</h1>

  <?php if(empty($cart)): ?>
    <div class="empty-cart">
      <span class="big-emoji">🛒</span>
      <h2 style="font-family:var(--font-display);color:var(--cream);margin-bottom:10px;">Your cart is empty!</h2>
      <p style="margin-bottom:24px;">Looks like you haven't added anything yet.</p>
      <a href="menu.php" class="btn-primary">Browse Menu</a>
    </div>
  <?php else: ?>
    <table class="cart-table">
      <thead>
        <tr><th>#</th><th>Item</th><th>Price</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php foreach($cart as $i => $c): ?>
        <tr>
          <td><?php echo $i+1; ?></td>
          <td><strong><?php echo htmlspecialchars($c['item']); ?></strong></td>
          <td style="color:var(--gold);font-weight:700;">₹<?php echo $c['price']; ?></td>
          <td>
            <a href="cart.php?remove=<?php echo $i; ?>">
              <button class="remove-btn">✕ Remove</button>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="cart-total">Total: ₹<?php echo $total; ?></div>

    <div style="display:flex;gap:16px;flex-wrap:wrap;">
      <a href="order.php" class="btn-primary">✅ Proceed to Order</a>
      <a href="cart.php?clear=1" class="btn-secondary" onclick="return confirm('Clear cart?')">🗑️ Clear Cart</a>
    </div>
  <?php endif; ?>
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
