<?php
require 'db.php'; require_role('admin');
$ad_id = $_SESSION['uid'];
if (isset($_POST['resolve_id'])) {
    $conn->query("UPDATE complain SET Status = 'Resolved', Ad_ID = $ad_id WHERE C_ID = " . intval($_POST['resolve_id']));
}
if (isset($_POST['award'])) {
    $stmt = $conn->prepare("INSERT INTO reward (Reward_Category, Cus_ID, Ad_ID) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $_POST['category'], $_POST['cus_id'], $ad_id);
    $stmt->execute();
}
$complains = $conn->query("SELECT c.*, cu.Name FROM complain c JOIN customer cu ON c.Cus_ID = cu.Cus_ID ORDER BY C_ID DESC");
$customers = $conn->query("SELECT Cus_ID, Name FROM customer");
$cats = $conn->query("SELECT * FROM reward_point");
?>
<!DOCTYPE html>
<html>
<head><title>Complaints & Rewards</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="card">
    <h3>Award Reward Points</h3>
    <form method="POST" style="display:flex; gap:10px;">
      <select name="cus_id"><?php while($cu = $customers->fetch_assoc()) echo "<option value='{$cu['Cus_ID']}'>{$cu['Name']}</option>"; ?></select>
      <select name="category"><?php while($ct = $cats->fetch_assoc()) echo "<option value='{$ct['Category']}'>{$ct['Category']} ({$ct['Amount']} pts)</option>"; ?></select>
      <button name="award">Award</button>
    </form>
  </div>
  <div class="card">
    <h3>Customer Complaints</h3>
    <table><tr><th>Customer</th><th>Issue</th><th>Status</th><th>Action</th></tr>
      <?php while($c = $complains->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($c['Name']) ?></td><td><?= htmlspecialchars($c['Issue']) ?></td><td><?= $c['Status'] ?></td>
        <td><?php if($c['Status'] !== 'Resolved'): ?><form method="POST"><button name="resolve_id" value="<?= $c['C_ID'] ?>">Resolve</button></form><?php endif; ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>