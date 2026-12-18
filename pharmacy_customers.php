<?php
require 'db.php'; require_role('pharmacy');
$pid = $_SESSION['uid'];
$rows = $conn->query("SELECT c.Name, c.Email, c.Phone FROM register r JOIN customer c ON r.Cus_ID = c.Cus_ID WHERE r.P_ID = $pid");
?>
<!DOCTYPE html>
<html>
<head><title>Registered Customers</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container"><div class="card"><h2>Customers Registered With Your Pharmacy</h2>
  <table><tr><th>Name</th><th>Email</th><th>Phone</th></tr>
    <?php while($r = $rows->fetch_assoc()) echo "<tr><td>{$r['Name']}</td><td>{$r['Email']}</td><td>{$r['Phone']}</td></tr>"; ?>
  </table>
</div></div>
</body>
</html>