<?php
require 'db.php'; require_role('admin');

if (isset($_POST['assign'])) {
    $del_id = intval($_POST['del_id']);
    $agent_id = intval($_POST['agent_id']);

    // Only assign if the order is NOT already delivered
    $check = $conn->query("SELECT Status FROM delivery WHERE Del_ID = $del_id")->fetch_assoc();
    if ($check && $check['Status'] !== 'Delivered') {
        $stmt = $conn->prepare("INSERT IGNORE INTO delivers (Del_ID, Agent_ID) VALUES (?, ?)");
        $stmt->bind_param("ii", $del_id, $agent_id);
        $stmt->execute();
        $conn->query("UPDATE delivery SET Status = 'Assigned' WHERE Del_ID = $del_id");
    }
    header("Location: manage_deliveries.php");
    exit();
}

$agents = $conn->query("SELECT * FROM delivery_agent")->fetch_all(MYSQLI_ASSOC);
$dels = $conn->query("SELECT * FROM delivery ORDER BY Order_Date DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Manage Deliveries</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container"><div class="card">
  <h2>Assign Delivery Agents</h2>
  <table><tr><th>ID</th><th>Address</th><th>Phone</th><th>Status</th><th>Assign Agent</th></tr>
    <?php while($d = $dels->fetch_assoc()): ?>
    <tr>
      <td>#<?= $d['Del_ID'] ?></td>
      <td><?= htmlspecialchars($d['Address']) ?></td>
      <td><?= htmlspecialchars($d['Phone']) ?></td>
      <td><span class="badge <?= $d['Status'] === 'Delivered' ? 'badge-ok' : 'badge-warn' ?>"><?= htmlspecialchars($d['Status']) ?></span></td>
      <td>
        <?php if ($d['Status'] === 'Delivered'): ?>
          <span class="badge badge-ok">Completed</span>
        <?php else: ?>
          <form method="POST" style="display:flex; gap:6px;">
            <input type="hidden" name="del_id" value="<?= $d['Del_ID'] ?>">
            <select name="agent_id"><?php foreach($agents as $a) echo "<option value='{$a['Agent_ID']}'>{$a['Name']}</option>"; ?></select>
            <button name="assign">Assign</button>
          </form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div></div>
</body>
</html>