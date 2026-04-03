<?php
session_start();
if(!isset($_SESSION['admin'])){
  header("Location: login.php");
  exit();
}

$conn = new mysqli("localhost","root","","campus_cafe");

// Mark order as done
if(isset($_GET['done'])){
  $id = (int)$_GET['done'];
  $conn->query("UPDATE orders SET status='Completed' WHERE id=$id");
  header("Location: admin.php");
  exit();
}

// Delete order
if(isset($_GET['delete'])){
  $id = (int)$_GET['delete'];
  $conn->query("DELETE FROM orders WHERE id=$id");
  header("Location: admin.php");
  exit();
}

$orders = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
$feedback = $conn->query("SELECT * FROM feedback ORDER BY submitted_at DESC LIMIT 10");

// Stats
$total_orders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='Pending'")->fetch_assoc()['c'];
$revenue = $conn->query("SELECT SUM(total_price) as s FROM orders WHERE status='Completed'")->fetch_assoc()['s'];
$revenue = $revenue ? "₹".$revenue : "₹0";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Panel – Campus Brew</title>
  <link rel="stylesheet" href="style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
</head>
<body>

<nav class="navbar">
  <div class="nav-logo">☕ Campus Brew</div>
  <ul class="nav-links">
    <li><a href="index.php">View Site</a></li>
    <li><a href="logout.php" style="color:#e53935;">Logout</a></li>
  </ul>
</nav>

<div class="admin-page">
  <h1>🛠️ Admin Panel</h1>

  <!-- Stats Row -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:20px;margin-bottom:40px;">
    <div style="background:var(--card);border:1px solid var(--border);border-radius:14px;padding:28px;text-align:center;">
      <div style="font-size:2rem;">📦</div>
      <div style="font-size:2rem;font-weight:700;color:var(--gold);margin:8px 0;"><?php echo $total_orders; ?></div>
      <div style="color:var(--muted);font-size:0.85rem;">Total Orders</div>
    </div>
    <div style="background:var(--card);border:1px solid var(--border);border-radius:14px;padding:28px;text-align:center;">
      <div style="font-size:2rem;">⏳</div>
      <div style="font-size:2rem;font-weight:700;color:#ffb300;margin:8px 0;"><?php echo $pending; ?></div>
      <div style="color:var(--muted);font-size:0.85rem;">Pending</div>
    </div>
    <div style="background:var(--card);border:1px solid var(--border);border-radius:14px;padding:28px;text-align:center;">
      <div style="font-size:2rem;">💰</div>
      <div style="font-size:2rem;font-weight:700;color:#4caf50;margin:8px 0;"><?php echo $revenue; ?></div>
      <div style="color:var(--muted);font-size:0.85rem;">Revenue Collected</div>
    </div>
  </div>

  <!-- Orders Table -->
  <h2 style="font-family:var(--font-display);color:var(--cream);margin-bottom:20px;">📋 All Orders</h2>
  <table class="orders-table" style="margin-bottom:60px;">
    <thead>
      <tr>
        <th>#</th>
        <th>Student</th>
        <th>Roll No</th>
        <th>Phone</th>
        <th>Item</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Notes</th>
        <th>Status</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if($orders && $orders->num_rows > 0): ?>
        <?php while($row = $orders->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['student_name']); ?></td>
          <td><?php echo htmlspecialchars($row['roll_no']); ?></td>
          <td><?php echo htmlspecialchars($row['phone']); ?></td>
          <td><strong><?php echo htmlspecialchars($row['item_name']); ?></strong></td>
          <td><?php echo $row['quantity']; ?></td>
          <td style="color:var(--gold);font-weight:700;">₹<?php echo $row['total_price']; ?></td>
          <td style="color:var(--muted);font-size:0.82rem;"><?php echo htmlspecialchars($row['special_notes']) ?: '—'; ?></td>
          <td>
            <span class="status-badge <?php echo $row['status']=='Pending' ? 'status-pending' : 'status-done'; ?>">
              <?php echo $row['status']; ?>
            </span>
          </td>
          <td style="color:var(--muted);font-size:0.82rem;"><?php echo date('d M, H:i', strtotime($row['order_date'])); ?></td>
          <td>
            <?php if($row['status']=='Pending'): ?>
              <a href="admin.php?done=<?php echo $row['id']; ?>" style="color:#4caf50;font-size:0.82rem;margin-right:8px;" onclick="return confirm('Mark as completed?')">✓ Done</a>
            <?php endif; ?>
            <a href="admin.php?delete=<?php echo $row['id']; ?>" style="color:#e53935;font-size:0.82rem;" onclick="return confirm('Delete this order?')">✕ Del</a>
          </td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="11" style="text-align:center;color:var(--muted);padding:40px;">No orders yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- Feedback Table -->
  <h2 style="font-family:var(--font-display);color:var(--cream);margin-bottom:20px;">💬 Recent Feedback</h2>
  <table class="orders-table">
    <thead>
      <tr><th>#</th><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr>
    </thead>
    <tbody>
      <?php if($feedback && $feedback->num_rows > 0): ?>
        <?php while($row = $feedback->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['email']); ?></td>
          <td><?php echo htmlspecialchars($row['message']); ?></td>
          <td style="color:var(--muted);font-size:0.82rem;"><?php echo date('d M', strtotime($row['submitted_at'])); ?></td>
        </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:30px;">No feedback yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php $conn->close(); ?>
</body>
</html>
