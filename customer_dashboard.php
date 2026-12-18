<?php require 'db.php'; require_role('customer'); ?>
<!DOCTYPE html>
<html>
<head><title>Customer Dashboard</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="card">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>

    <?php
if (isset($_POST['reg_pharmacy'])) {
    $pid = intval($_POST['p_id']);
    $cid = $_SESSION['uid'];
    $ad = $conn->query("SELECT Ad_ID FROM pharmacy WHERE P_ID = $pid")->fetch_assoc();
    $ad_id = $ad['Ad_ID'] ?? null;

    $stmt = $conn->prepare("INSERT INTO register (Cus_ID, P_ID, Ad_ID) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $cid, $pid, $ad_id);
    $stmt->execute();
    echo "<div class='alert'>Successfully registered with the pharmacy!</div>";
}
$pharmacies = $conn->query("SELECT P_ID, Name FROM pharmacy WHERE Ad_ID IS NOT NULL");
?>
<div class="card">
  <h3>Register With a Verified Pharmacy</h3>
  <form method="POST" style="display:flex; gap:10px; align-items:center;">
    <select name="p_id" required style="margin:0;">
      <?php while($p = $pharmacies->fetch_assoc()): ?>
        <option value="<?= $p['P_ID'] ?>"><?= htmlspecialchars($p['Name']) ?></option>
      <?php endwhile; ?>
    </select>
    <button type="submit" name="reg_pharmacy">Register</button>
  </form>
</div>



    <p>Search verified medicines, place delivery orders, track your rider and view reward points.</p>
    <a href="search_medicines.php" class="btn">Search Medicines</a>
    <a href="my_orders.php" class="btn btn-soft">View My Orders</a>
  </div>
</div>
</body>
</html>