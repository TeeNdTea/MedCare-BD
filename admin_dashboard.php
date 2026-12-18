<?php require 'db.php'; require_role('admin'); ?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container"><div class="card">
  <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>
  <p>Verify pharmacies, assign delivery agents to orders, resolve complaints, and award reward categories.</p>
</div></div>
</body>
</html>