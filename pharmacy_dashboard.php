<?php require 'db.php'; require_role('pharmacy');
$pid = $_SESSION['uid'];
$ph = $conn->query("SELECT * FROM pharmacy WHERE P_ID = $pid")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Pharmacy Dashboard</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="card">
    <h2><?= htmlspecialchars($ph['Name']) ?></h2>
    <p>Verification Status: <?= $ph['Ad_ID'] ? '<span class="badge badge-ok">Verified by Admin</span>' : '<span class="badge badge-warn">Pending Admin Verification</span>' ?></p>
  </div>
</div>
</body>
</html>