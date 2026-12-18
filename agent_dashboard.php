<?php
require 'db.php'; require_role('agent');
$aid = $_SESSION['uid'];
if (isset($_POST['mark_done'])) {
    $did = intval($_POST['del_id']);
    $conn->query("UPDATE delivery SET Status = 'Delivered' WHERE Del_ID = $did");
}
$rows = $conn->query("SELECT d.* FROM delivery d JOIN delivers dv ON d.Del_ID = dv.Del_ID WHERE dv.Agent_ID = $aid ORDER BY d.Order_Date DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Agent Dashboard</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container"><div class="card">
  <h2>Assigned Deliveries</h2>
  <table><tr><th>ID</th><th>Address</th><th>Phone</th><th>Qty</th><th>Status</th><th>Action</th></tr>
    <?php while($r = $rows->fetch_assoc()): ?>
    <tr>
      <td>#<?= $r['Del_ID'] ?></td><td><?= htmlspecialchars($r['Address']) ?></td>
      <td><?= htmlspecialchars($r['Phone']) ?></td><td><?= $r['Qnty'] ?></td><td><?= $r['Status'] ?></td>
      <td><?php if($r['Status'] !== 'Delivered'): ?>
        <form method="POST"><input type="hidden" name="del_id" value="<?= $r['Del_ID'] ?>"><button name="mark_done">Mark Delivered</button></form>
      <?php endif; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div></div>
</body>
</html>