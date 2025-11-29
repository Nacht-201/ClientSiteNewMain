<?php
require_once __DIR__ . '/php/db.php';

$appointmentsCount = 0;
$ordersCount = 0;

$q1 = $conn->query("SELECT COUNT(*) AS c FROM appointments");
if ($q1 && $r = $q1->fetch_assoc()) $appointmentsCount = (int)$r['c'];

$q2 = $conn->query("SELECT COUNT(*) AS c FROM orders");
if ($q2 && $r2 = $q2->fetch_assoc()) $ordersCount = (int)$r2['c'];

$appointments = [];
$resA = $conn->query("SELECT id, firstName, middleName, lastName, email, phone, city, state FROM appointments ORDER BY id DESC LIMIT 10");
if ($resA) {
    while ($row = $resA->fetch_assoc()) {
        $appointments[] = $row;
    }
}

$orders = [];
$resO = $conn->query("SELECT id, customer_name, product_name, quantity, total_price, created_at FROM orders ORDER BY created_at DESC LIMIT 10");
if ($resO) {
    while ($row = $resO->fetch_assoc()) {
        $orders[] = $row;
    }
}

function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin Dashboard - PKTS Karate</title>
  <link rel="stylesheet" href="css/admin-dashboard.css" />
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
  <header class="main-header">
    <div class="logo-container">
      <a href="index.html" class="logo-text">
        <img src="logos/PKTS LOGO.png" alt="PKTS Logo" class="header-logo"> PKTS Admin
      </a>
    </div>
    <nav class="main-nav">
      <a href="index.html">Home</a>
      <a href="admin-dashboard.php" style="font-weight:700">Dashboard</a>
      <a href="orders.php">Orders</a>
      <a href="php/logout.php">Logout</a>
    </nav>
  </header>

  <div class="container">
    <h1 style="font-family:'Anton',sans-serif; letter-spacing:.06em; margin-bottom:8px;">Admin Dashboard</h1>
    <p style="color:#666; margin-top:0; margin-bottom:22px;">Overview of appointments and product orders.</p>

    <div class="stats">
      <div class="card">
        <h3>Total Appointments</h3>
        <div class="value"><?php echo h($appointmentsCount); ?></div>
      </div>
      <div class="card">
        <h3>Total Product Orders</h3>
        <div class="value"><?php echo h($ordersCount); ?></div>
      </div>
      <div class="card">
        <h3>Recent Appointments</h3>
        <div class="count-pill"><?php echo count($appointments); ?> shown</div>
      </div>
      <div class="card">
        <h3>Recent Orders</h3>
        <div class="count-pill"><?php echo count($orders); ?> shown</div>
      </div>
    </div>

    <div class="table-wrap">
      <h2 style="font-family:'Anton',sans-serif; font-size:1.25rem; margin-bottom:8px;">Latest Appointments</h2>
      <table class="table" aria-label="Latest Appointments">
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>City</th>
            <th>State</th>
            <th>Email</th>
            <th>Phone</th>
          </tr>
        </thead>
        <tbody>
        <?php if (count($appointments) === 0): ?>
          <tr><td colspan="6">No appointments yet.</td></tr>
        <?php else: ?>
          <?php foreach ($appointments as $a): ?>
            <tr>
              <td><?php echo h($a['id']); ?></td>
              <td><?php echo h($a['firstName'] . ' ' . ($a['middleName'] ? $a['middleName'] . ' ' : '') . $a['lastName']); ?></td>
              <td><?php echo h($a['city']); ?></td>
              <td><?php echo h($a['state']); ?></td>
              <td><?php echo h($a['email']); ?></td>
              <td><?php echo h($a['phone']); ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="table-wrap" style="margin-top:28px">
      <h2 style="font-family:'Anton',sans-serif; font-size:1.25rem; margin-bottom:8px;">Latest Orders</h2>
      <table class="table" aria-label="Latest Orders">
        <thead>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Product</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Ordered At</th>
          </tr>
        </thead>
        <tbody>
        <?php if (count($orders) === 0): ?>
          <tr><td colspan="6">No orders yet.</td></tr>
        <?php else: ?>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td><?php echo h($o['id']); ?></td>
              <td><?php echo h($o['customer_name']); ?></td>
              <td><?php echo h($o['product_name']); ?></td>
              <td><?php echo h($o['quantity']); ?></td>
              <td><?php echo h(number_format((float)$o['total_price'], 2)); ?></td>
              <td><?php echo h($o['created_at']); ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>

</body>
</html>
