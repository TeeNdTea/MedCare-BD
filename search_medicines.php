<?php
require 'db.php';
$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM v_available_medicines WHERE Brand LIKE ? OR Gen_name LIKE ?";
$stmt = $conn->prepare($sql);
$like = "%$q%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$rows = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head><title>Search Medicines</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="card">
    <h2>Search Unexpired Medicines</h2>
    <form method="GET" style="display:flex; gap:10px;">
      <input type="text" name="q" placeholder="Search brand or generic name (e.g., Napa, Paracetamol)" value="<?= htmlspecialchars($q) ?>">
      <button type="submit" style="margin:6px 0 14px;">Search</button>
    </form>
    <table>
      <tr><th>Brand</th><th>Generic</th><th>Form</th><th>Pharmacy</th><th>Stock</th><th>Price</th><th>Earliest Expiry</th><th>Action</th></tr>
      <?php while($r = $rows->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($r['Brand']) ?></td>
        <td><?= htmlspecialchars($r['Gen_name']) ?></td>
        <td><?= htmlspecialchars($r['Form']) ?></td>
        <td><?= htmlspecialchars($r['Pharmacy_Name']) ?></td>
        <td><?= $r['Qnt'] ?></td>
        <td>৳<?= number_format($r['Unit_price'], 2) ?></td>
        <td><?= $r['Earliest_Expiry'] ?></td>
        <td><a class="btn" href="cart_checkout.php?med_id=<?= $r['Med_ID'] ?>">Order</a></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>