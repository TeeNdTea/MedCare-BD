<?php
require 'db.php'; require_role('customer');
$cid = $_SESSION['uid']; $msg = '';

if (isset($_POST['submit_complain']) && trim($_POST['issue']) !== '') {
    $issue = trim($_POST['issue']);
    $stmt = $conn->prepare("INSERT INTO complain (Cus_ID, Issue) VALUES (?, ?)");
    $stmt->bind_param("is", $cid, $issue);
    $stmt->execute();
    $msg = "Complaint submitted to Admin.";
}

if (isset($_POST['submit_review'])) {
    $rating = intval($_POST['rating']);
    $stmt = $conn->prepare("INSERT INTO reviews (Cus_ID, Rating) VALUES (?, ?)");
    $stmt->bind_param("ii", $cid, $rating);
    $stmt->execute();
    $msg = "Thank you for rating us!";
}

$rewards = $conn->query("SELECT r.Reward_Category, rp.Amount FROM reward r JOIN reward_point rp ON r.Reward_Category = rp.Category WHERE r.Cus_ID = $cid");
$complains = $conn->query("SELECT * FROM complain WHERE Cus_ID = $cid ORDER BY C_ID DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Rewards & Complaints</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container">
  <?php if($msg) echo "<div class='alert'>$msg</div>"; ?>
  <div class="grid">
    <div class="card">
      <h3>My Rewards</h3>
      <ul><?php while($rw = $rewards->fetch_assoc()) echo "<li>{$rw['Reward_Category']} - {$rw['Amount']} pts</li>"; ?></ul>
    </div>
    <div class="card">
      <h3>Rate Service (1–5)</h3>
      <form method="POST">
        <select name="rating"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select>
        <button type="submit" name="submit_review">Submit Rating</button>
      </form>
    </div>
  </div>
  <div class="card">
    <h3>File a Complaint</h3>
    <p style="font-size:0.9rem; color:#6c7278; margin-top:-6px;">Note: Submit complaints separately from ratings so your text isn't cleared.</p>
    <form method="POST">
      <textarea name="issue" rows="3" placeholder="Describe your issue..." required></textarea>
      <button type="submit" name="submit_complain">Send Complaint</button>
    </form>
    <table><tr><th>ID</th><th>Issue</th><th>Status</th></tr>
      <?php while($c = $complains->fetch_assoc()) echo "<tr><td>{$c['C_ID']}</td><td>".htmlspecialchars($c['Issue'])."</td><td>{$c['Status']}</td></tr>"; ?>
    </table>
  </div>
</div>
</body>
</html>