<?php session_start(); $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Menu – Campus Brew</title>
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

<div class="page-header">
  <h1>📋 Our Full Menu</h1>
  <p>Fresh, tasty & made for students — see what's cooking today!</p>
</div>

<?php
$menu_categories = [
  "☕ Hot Beverages" => [
    ["Masala Chai", "₹20", "Classic Indian spiced tea"],
    ["Filter Coffee", "₹25", "Strong South Indian filter coffee"],
    ["Hot Chocolate", "₹40", "Rich creamy hot chocolate"],
    ["Green Tea", "₹20", "Light & refreshing green tea"],
  ],
  "🧋 Cold Drinks" => [
    ["Cold Coffee", "₹50", "Blended coffee with ice cream"],
    ["Mango Shake", "₹55", "Fresh mango milkshake"],
    ["Lassi (Sweet)", "₹40", "Chilled yogurt drink"],
    ["Lemonade", "₹30", "Fresh nimbu pani with salt/sweet"],
  ],
  "🥪 Snacks & Bites" => [
    ["Veg Sandwich", "₹40", "Toasted sandwich with fresh veggies"],
    ["Grilled Sandwich", "₹50", "Cheese grilled sandwich"],
    ["Samosa (2 pcs)", "₹20", "Crispy samosa with green chutney"],
    ["Bread Pakora", "₹25", "Spicy stuffed bread pakora"],
    ["Aloo Tikki", "₹25", "Fried potato patties with chutney"],
  ],
  "🍜 Meals" => [
    ["Maggi Noodles", "₹35", "Classic instant noodles"],
    ["Veg Fried Rice", "₹60", "Chinese style fried rice"],
    ["Veg Pulao", "₹55", "Basmati pulao with raita"],
    ["Dal Rice Thali", "₹70", "Dal, rice, sabzi & salad"],
  ],
  "🍔 Burgers & More" => [
    ["Paneer Burger", "₹60", "Spicy paneer tikka burger"],
    ["Aloo Burger", "₹45", "Spiced potato burger"],
    ["Spring Roll (3 pcs)", "₹50", "Crispy veg spring rolls"],
  ],
  "🍰 Sweets & Desserts" => [
    ["Gulab Jamun (2 pcs)", "₹30", "Soft sugar syrup sweets"],
    ["Ice Cream (Single)", "₹30", "Vanilla / Chocolate / Strawberry"],
    ["Brownie", "₹45", "Warm chocolate brownie"],
  ],
];
?>

<?php foreach($menu_categories as $category => $items): ?>
<div class="menu-section">
  <h2><?php echo $category; ?></h2>
  <table class="menu-table">
    <thead>
      <tr>
        <th>Item</th>
        <th>Description</th>
        <th>Price</th>
        <th>Type</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($items as $item): ?>
      <tr>
        <td><strong><?php echo $item[0]; ?></strong></td>
        <td><?php echo $item[2]; ?></td>
        <td><strong style="color:var(--gold)"><?php echo $item[1]; ?></strong></td>
        <td><span class="tag-veg">✓ Veg</span></td>
        <td><a href="order.php" class="add-btn">+ Order</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php endforeach; ?>

<footer class="footer">
  <div class="footer-content">
    <div class="footer-brand"><h3>☕ Campus Brew</h3><p>Your college cafe, always fresh.</p></div>
    <div class="footer-links"><h4>Quick Links</h4><ul><li><a href="index.php">Home</a></li><li><a href="order.php">Order</a></li></ul></div>
    <div class="footer-info"><h4>Hours</h4><p>Mon–Fri: 8AM–8PM</p><p>Sat: 9AM–5PM</p></div>
  </div>
  <div class="footer-bottom"><p>© <?php echo date('Y'); ?> Campus Brew. All rights reserved.</p></div>
</footer>

<script>function toggleMenu(){ document.querySelector('.nav-links').classList.toggle('open'); }</script>
</body>
</html>
