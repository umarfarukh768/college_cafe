<?php
session_start();
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// DB connection
$conn = new mysqli("localhost", "root", "", "campus_cafe");
if($conn->connect_error){
  die("Connection failed: " . $conn->connect_error);
}

$success = $error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $name     = $conn->real_escape_string(trim($_POST['name']));
  $roll     = $conn->real_escape_string(trim($_POST['roll']));
  $phone    = $conn->real_escape_string(trim($_POST['phone']));
  $item     = $conn->real_escape_string(trim($_POST['item']));
  $qty      = (int)$_POST['qty'];
  $notes    = $conn->real_escape_string(trim($_POST['notes']));

  $prices = [
    "Masala Chai"=>20, "Filter Coffee"=>25, "Hot Chocolate"=>40, "Green Tea"=>20,
    "Cold Coffee"=>50, "Mango Shake"=>55, "Lassi"=>40, "Lemonade"=>30,
    "Veg Sandwich"=>40, "Grilled Sandwich"=>50, "Samosa"=>20, "Bread Pakora"=>25,
    "Aloo Tikki"=>25, "Maggi Noodles"=>35, "Veg Fried Rice"=>60, "Veg Pulao"=>55,
    "Dal Rice Thali"=>70, "Paneer Burger"=>60, "Aloo Burger"=>45, "Spring Roll"=>50,
    "Gulab Jamun"=>30, "Ice Cream"=>30, "Brownie"=>45
  ];

  $unit_price = isset($prices[$item]) ? $prices[$item] : 0;
  $total = $unit_price * $qty;

  if($name && $roll && $phone && $item && $qty > 0){
    $sql = "INSERT INTO orders (student_name, roll_no, phone, item_name, quantity, total_price, special_notes, status, order_date)
            VALUES ('$name','$roll','$phone','$item',$qty,$total,'$notes','Pending', NOW())";
    if($conn->query($sql)){
      $success = "✅ Your order has been placed! Come pick it up at the counter.";
    } else {
      $error = "❌ Something went wrong. Please try again.";
    }
  } else {
    $error = "⚠️ Please fill all required fields.";
  }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Order – Campus Brew</title>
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

<div class="order-page">
  <h1>🛒 Place Your Order</h1>
  <p>Fill in your details and we'll have your order ready at the counter!</p>

  <?php if($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
  <?php endif; ?>
  <?php if($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
  <?php endif; ?>

  <div class="order-form">
    <form method="POST" action="order.php">
      <div class="form-row">
        <div class="form-group">
          <label>Your Full Name *</label>
          <input type="text" name="name" placeholder="e.g. Rahul Sharma" required/>
        </div>
        <div class="form-group">
          <label>Roll Number *</label>
          <input type="text" name="roll" placeholder="e.g. CS2021001" required/>
        </div>
      </div>

      <div class="form-group">
        <label>Phone Number *</label>
        <input type="tel" name="phone" placeholder="e.g. 9876543210" required maxlength="10"/>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Select Item *</label>
          <select name="item" required>
            <option value="">-- Choose an item --</option>
            <optgroup label="☕ Hot Beverages">
              <option>Masala Chai – ₹20</option>
              <option>Filter Coffee – ₹25</option>
              <option>Hot Chocolate – ₹40</option>
              <option>Green Tea – ₹20</option>
            </optgroup>
            <optgroup label="🧋 Cold Drinks">
              <option>Cold Coffee – ₹50</option>
              <option>Mango Shake – ₹55</option>
              <option>Lassi – ₹40</option>
              <option>Lemonade – ₹30</option>
            </optgroup>
            <optgroup label="🥪 Snacks">
              <option>Veg Sandwich – ₹40</option>
              <option>Grilled Sandwich – ₹50</option>
              <option>Samosa – ₹20</option>
              <option>Bread Pakora – ₹25</option>
              <option>Aloo Tikki – ₹25</option>
            </optgroup>
            <optgroup label="🍜 Meals">
              <option>Maggi Noodles – ₹35</option>
              <option>Veg Fried Rice – ₹60</option>
              <option>Veg Pulao – ₹55</option>
              <option>Dal Rice Thali – ₹70</option>
            </optgroup>
            <optgroup label="🍔 Burgers">
              <option>Paneer Burger – ₹60</option>
              <option>Aloo Burger – ₹45</option>
              <option>Spring Roll – ₹50</option>
            </optgroup>
            <optgroup label="🍰 Desserts">
              <option>Gulab Jamun – ₹30</option>
              <option>Ice Cream – ₹30</option>
              <option>Brownie – ₹45</option>
            </optgroup>
          </select>
        </div>
        <div class="form-group">
          <label>Quantity *</label>
          <input type="number" name="qty" min="1" max="10" value="1" required/>
        </div>
      </div>

      <div class="form-group">
        <label>Special Notes (optional)</label>
        <textarea name="notes" rows="3" placeholder="e.g. Less sugar, extra spicy, etc."></textarea>
      </div>

      <button type="submit" class="submit-btn">🛒 Place Order Now</button>
    </form>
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

<script>
function toggleMenu(){ document.querySelector('.nav-links').classList.toggle('open'); }
// Auto-extract item name from select for price lookup
document.querySelector('select[name=item]').addEventListener('change', function(){
  const raw = this.value.split(' – ')[0];
  this.dataset.clean = raw;
});
</script>
</body>
</html>
