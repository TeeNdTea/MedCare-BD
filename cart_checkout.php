<?php
require 'db.php'; require_role('customer');
$med_id = intval($_GET['med_id'] ?? $_POST['med_id'] ?? 0);
$med = $conn->query("SELECT m.*, p.Ad_ID FROM medicine m JOIN pharmacy p ON m.P_ID = p.P_ID WHERE m.Med_ID = $med_id")->fetch_assoc();
$msg = ''; $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $med) {
    $qty = intval($_POST['qty']);
    $addr = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $slot = trim($_POST['time_slot']);
    if ($qty < 1 || $qty > $med['Qnt']) {
        $err = "Invalid quantity. Available stock: {$med['Qnt']}.";
    } else {
        $stmt = $conn->prepare("INSERT INTO delivery (Qnty, Phone, Address, Ad_ID) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issi", $qty, $phone, $addr, $med['Ad_ID']);
        $stmt->execute();
        $del_id = $conn->insert_id;

        $new_stock = $med['Qnt'] - $qty;
        $conn->query("UPDATE medicine SET Qnt = $new_stock WHERE Med_ID = $med_id");

        $stmt2 = $conn->prepare("INSERT INTO purchase (Cus_ID, Med_ID, Del_ID, Stock_Update, Time_Slot) VALUES (?, ?, ?, ?, ?)");
        $stmt2->bind_param("iiiis", $_SESSION['uid'], $med_id, $del_id, $new_stock, $slot);
        $stmt2->execute();
        $msg = "Order placed! Total payable: ৳" . number_format($qty * $med['Unit_price'], 2);
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Checkout</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container" style="max-width:520px;">
  <div class="card">
    <h2>Checkout: <?= htmlspecialchars($med['Brand'] ?? '') ?></h2>
    <?php if($msg) echo "<div class='alert'>$msg <a href='my_orders.php'>Track Order</a></div>"; ?>
    <?php if($err) echo "<div class='alert alert-err'>$err</div>"; ?>
    <?php if($med): ?>
    <p>Unit Price: <strong>৳<?= $med['Unit_price'] ?></strong> | In Stock: <?= $med['Qnt'] ?></p>
    <form method="POST">
      <input type="hidden" name="med_id" value="<?= $med_id ?>">
      <label>Quantity</label><input type="number" name="qty" min="1" max="<?= $med['Qnt'] ?>" value="1" required>
      <label>Delivery Address</label><input type="text" name="address" required>
      <label>Phone Number</label><input type="text" name="phone" required>
      <label>Preferred Time Slot</label>
      <select name="time_slot"><option>Morning (9AM-12PM)</option><option>Afternoon (2PM-5PM)</option><option>Evening (6PM-9PM)</option></select>
      <button type="submit">Confirm Order</button>
    </form>
    <?php endif; ?>
  </div>
</div>
</body>
</html>