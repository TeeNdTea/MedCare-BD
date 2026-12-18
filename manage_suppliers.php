<?php
require 'db.php'; require_role('pharmacy');
$pid = $_SESSION['uid'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO books (P_ID, Sup_ID, Quantity) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $pid, $_POST['sup_id'], $_POST['qty']);
    $stmt->execute();
}
$sups = $conn->query("SELECT * FROM supplier");
$books = $conn->query("SELECT b.*, s.Name FROM books b JOIN supplier s ON b.Sup_ID = s.Sup_ID WHERE b.P_ID = $pid");
?>
<!DOCTYPE html>
<html>
<head><title>Suppliers</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
  <div class="card">
    <h3>Book Supplier Restock</h3>
    <form method="POST">
      <select name="sup_id"><?php while($s = $sups->fetch_assoc()) echo "<option value='{$s['Sup_ID']}'>{$s['Name']} ({$s['Phone']})</option>"; ?></select>
      <input type="number" name="qty" placeholder="Restock Quantity" required>
      <button type="submit">Record Booking</button>
    </form>
    <table><tr><th>Supplier</th><th>Qty</th><th>Date</th></tr>
      <?php while($b = $books->fetch_assoc()) echo "<tr><td>{$b['Name']}</td><td>{$b['Quantity']}</td><td>{$b['Restock_Date']}</td></tr>"; ?>
    </table>
  </div>
</div>
</body>
</html>