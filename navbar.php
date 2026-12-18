<?php
$home = 'index.php';
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'customer') $home = 'customer_dashboard.php';
    elseif ($_SESSION['role'] === 'pharmacy') $home = 'pharmacy_dashboard.php';
    elseif ($_SESSION['role'] === 'agent') $home = 'agent_dashboard.php';
    elseif ($_SESSION['role'] === 'admin') $home = 'admin_dashboard.php';
}
?>
<nav>
  <a href="<?= $home ?>" class="brand">MedCare BD</a>
  <div class="nav-links">
    <?php if (isset($_SESSION['role'])): ?>
      <a href="<?= $home ?>">← Back to Dashboard</a>
      <?php if ($_SESSION['role'] === 'customer'): ?>
        <a href="search_medicines.php">Search</a>
        <a href="my_orders.php">My Orders</a>
        <a href="complaints_rewards.php">Rewards & Complaints</a>
      <?php elseif ($_SESSION['role'] === 'pharmacy'): ?>
        <a href="manage_medicines.php">Medicines</a>
        <a href="manage_suppliers.php">Suppliers</a>
        <a href="pharmacy_customers.php">Customers</a>
      <?php elseif ($_SESSION['role'] === 'admin'): ?>
        <a href="verify_pharmacies.php">Verify Pharmacies</a>
        <a href="manage_deliveries.php">Deliveries</a>
        <a href="complaints_rewards_admin.php">Complaints & Rewards</a>
      <?php endif; ?>
      <a href="logout.php" class="btn-soft">Logout</a>
    <?php else: ?>
      <a href="search_medicines.php">Search Medicines</a>
      <a href="login.php">Login</a>
      <a href="register.php" class="btn">Sign Up</a>
    <?php endif; ?>
  </div>
</nav>