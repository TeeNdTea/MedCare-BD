<?php require 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>MedCare BD</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="hero">
    <h1>MedCare BD Pharmacy Management</h1>
    <p>Verified pharmacies, unexpired medicine batches and tracked doorstep delivery across Bangladesh.</p>
    <a href="search_medicines.php" class="btn">Browse Medicines</a>
    <a href="register.php" class="btn btn-soft">Create Account</a>
  </div>
  <div class="grid">
    <div class="card"><h3>Verified Stock</h3><p>Only admin-approved pharmacies with unexpired batches appear in search results.</p></div>
    <div class="card"><h3>Live Delivery</h3><p>Track assigned delivery agents, phone numbers and real time order totals.</p></div>
    <div class="card"><h3>Rewards & Support</h3><p>Earn loyalty reward points and submit complaints directly to administrators.</p></div>
  </div>
</div>
</body>
</html>