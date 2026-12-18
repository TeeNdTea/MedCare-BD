<?php
require 'db.php'; require_role('customer');
$cid = $_SESSION['uid'];
$rows = $conn->query("SELECT v.*, da.Name AS Agent_Name, da.Phone AS Agent_Phone
    FROM v_order_totals v
    LEFT JOIN delivers dv ON v.Del_ID = dv.Del_ID
    LEFT JOIN delivery_agent da ON dv.Agent_ID = da.Agent_ID
    WHERE v.Cus_ID = $cid ORDER BY v.Order_Date DESC");
?>
<!DOCTYPE html>
<html>
<head><title>My Orders</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="card">
    <h2>My Orders & Delivery Tracking</h2>
    <table>
      <tr><th>Medicine</th><th>Qty</th><th>Total</th><th>Slot</th><th>Status</th><th>Delivery Agent</th></tr>
      <?php while($r = $rows->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($r['Brand']) ?></td>
        <td><?= $r['Qnty'] ?></td>
        <td>৳<?= number_format($r['Total_Payment'], 2) ?></td>
        <td><?= htmlspecialchars($r['Time_Slot']) ?></td>
        <td><span class="badge badge-ok"><?= htmlspecialchars($r['Status']) ?></span></td>
        <td><?= $r['Agent_Name'] ? htmlspecialchars($r['Agent_Name'] . " (" . $r['Agent_Phone'] . ")") : 'Waiting for agent' ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>