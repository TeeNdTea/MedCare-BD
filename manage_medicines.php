<?php
require 'db.php'; require_role('pharmacy');
$pid = $_SESSION['uid']; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO medicine (Brand, Gen_name, Form, Manufac_name, Manufac_country, Qnt, Unit_price, P_ID) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssidi", $_POST['brand'], $_POST['gen'], $_POST['form'], $_POST['mname'], $_POST['mcountry'], $_POST['qnt'], $_POST['price'], $pid);
    $stmt->execute();
    $mid = $conn->insert_id;

    $stmt2 = $conn->prepare("INSERT INTO batch (Med_ID, Batch_NO, MGF, EXP) VALUES (?,?,?,?)");
    $stmt2->bind_param("isss", $mid, $_POST['batch_no'], $_POST['mgf'], $_POST['exp']);
    $stmt2->execute();
    $msg = "Medicine & Batch added!";
}
$rows = $conn->query("SELECT m.*, b.Batch_NO, b.EXP FROM medicine m LEFT JOIN batch b ON m.Med_ID = b.Med_ID WHERE m.P_ID = $pid");
?>
<!DOCTYPE html>
<html>
<head><title>Manage Medicines</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
  <?php if($msg) echo "<div class='alert'>$msg</div>"; ?>
  <div class="card">
    <h3>Add Medicine & Batch</h3>
    <form method="POST" class="grid">
      <input name="brand" placeholder="Brand Name" required>
      <input name="gen" placeholder="Generic Name" required>
      <input name="form" placeholder="Form (Tablet/Syrup)" required>
      <input name="mname" placeholder="Manufacturer Name" required>
      <input name="mcountry" placeholder="Manufacturer Country" required>
      <input type="number" name="qnt" placeholder="Quantity" required>
      <input type="number" step="0.01" name="price" placeholder="Unit Price" required>
      <input name="batch_no" placeholder="Batch No" required>
      <input type="date" name="mgf" required>
      <input type="date" name="exp" required>
      <button type="submit">Add Stock</button>
    </form>
  </div>
  <div class="card">
    <h3>Inventory</h3>
    <table>
      <tr><th>Brand</th><th>Generic</th><th>Qty</th><th>Price</th><th>Batch</th><th>Expiry</th><th>Alert</th></tr>
      <?php while($r = $rows->fetch_assoc()):
        $days = (strtotime($r['EXP']) - time()) / 86400;
        $flag = $days < 0 ? 'Expired' : ($days <= 60 ? 'Expiring Soon' : 'OK');
      ?>
      <tr>
        <td><?= htmlspecialchars($r['Brand']) ?></td><td><?= htmlspecialchars($r['Gen_name']) ?></td>
        <td><?= $r['Qnt'] ?></td><td>৳<?= $r['Unit_price'] ?></td>
        <td><?= htmlspecialchars($r['Batch_NO']) ?></td><td><?= $r['EXP'] ?></td>
        <td><span class="badge <?= $flag === 'OK' ? 'badge-ok' : 'badge-warn' ?>"><?= $flag ?></span></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>