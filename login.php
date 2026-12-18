<?php
require 'db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $map = [
        'customer' => ['table' => 'customer', 'id' => 'Cus_ID', 'dash' => 'customer_dashboard.php'],
        'pharmacy' => ['table' => 'pharmacy', 'id' => 'P_ID', 'dash' => 'pharmacy_dashboard.php'],
        'admin'    => ['table' => 'admin', 'id' => 'Ad_ID', 'dash' => 'admin_dashboard.php'],
        'agent'    => ['table' => 'delivery_agent', 'id' => 'Agent_ID', 'dash' => 'agent_dashboard.php']
    ];
    $cfg = $map[$role];
    $stmt = $conn->prepare("SELECT {$cfg['id']} AS uid, Name, Password_Hash FROM {$cfg['table']} WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if ($res && password_verify($pass, $res['Password_Hash'])) {
        $_SESSION['role'] = $role;
        $_SESSION['uid'] = $res['uid'];
        $_SESSION['name'] = $res['Name'];
        header("Location: " . $cfg['dash']);
        exit();
    } else {
        $err = "Invalid email, password or role.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login - MedCare BD</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container" style="max-width:460px;">
  <div class="card">
    <h2>Login to MedCare BD</h2>
    <?php if($err) echo "<div class='alert alert-err'>$err</div>"; ?>
    <form method="POST">
      <label>Role</label>
      <select name="role">
        <option value="customer">Customer</option>
        <option value="pharmacy">Pharmacy</option>
        <option value="agent">Delivery Agent</option>
        <option value="admin">Admin</option>
      </select>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <button type="submit" style="width:100%;">Login</button>
    </form>
  </div>
</div>
</body>
</html>