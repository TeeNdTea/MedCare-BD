<?php
require 'db.php'; require_role('admin');
$ad_id = $_SESSION['uid'];
if (isset($_POST['verify_id'])) {
    $pid = intval($_POST['verify_id']);
    $conn->query("UPDATE pharmacy SET Ad_ID = $ad_id WHERE P_ID = $pid");
}
if (isset($_POST['delete_id'])) {
    $pid = intval($_POST['delete_id']);
    $conn->query("DELETE FROM pharmacy WHERE P_ID = $pid");
}
$rows = $conn->query("SELECT * FROM pharmacy");
?>
<!DOCTYPE html>
<html>
<head><title>Verify Pharmacies</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container"><div class="card">
  <h2>Pharmacy Authenticity</h2>
  <table><tr><th>Name</th><th>Email</th><th>Status</th><th>Actions</th></tr>
    <?php while($r = $rows->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($r['Name']) ?></td><td><?= htmlspecialchars($r['Email']) ?></td>
      <td><?= $r['Ad_ID'] ? 'Verified' : 'Pending' ?></td>
      <td>
        <?php if(!$r['Ad_ID']): ?><form method="POST" style="display:inline;"><button name="verify_id" value="<?= $r['P_ID'] ?>">Verify</button></form><?php endif; ?>
        <form method="POST" style="display:inline;"><button class="btn-danger" name="delete_id" value="<?= $r['P_ID'] ?>">Remove</button></form>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div></div>
</body>
</html>