<?php
require 'db.php';
$msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone'] ?? '');
    $pass = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = "Please enter a valid email address (e.g., @gmail.com or @g.bracu.ac.bd).";
    } elseif (strlen($pass) < 6) {
        $err = "Password must be at least 6 characters.";
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        if ($role === 'customer') {
            $stmt = $conn->prepare("INSERT INTO customer (Name, Email, Phone, Password_Hash) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $phone, $hash);
        } elseif ($role === 'pharmacy') {
            $stmt = $conn->prepare("INSERT INTO pharmacy (Name, Email, Password_Hash) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hash);
        } elseif ($role === 'agent') {
            $stmt = $conn->prepare("INSERT INTO delivery_agent (Name, Email, Phone, Password_Hash) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $phone, $hash);
        } else {
            $stmt = $conn->prepare("INSERT INTO admin (Name, Email, Password_Hash) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $hash);
        }
        if ($stmt->execute()) {
            $msg = "Account created! You can now log in.";
        } else {
            $err = "That email is already registered.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register - MedCare BD</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php include 'navbar.php'; ?>
<div class="container" style="max-width:480px;">
  <div class="card">
    <h2>Create Account</h2>
    <?php if($msg) echo "<div class='alert'>$msg</div>"; ?>
    <?php if($err) echo "<div class='alert alert-err'>$err</div>"; ?>
    <form method="POST">
      <label>Account Type</label>
      <select name="role" required>
        <option value="customer">Customer</option>
        <option value="pharmacy">Pharmacy</option>
        <option value="agent">Delivery Agent</option>
      </select>
      <label>Full Name / Pharmacy Name</label>
      <input type="text" name="name" required>
      <label>Email Address (any valid domain)</label>
      <input type="email" name="email" placeholder="you@gmail.com" required>
      <label>Phone Number (for customers & delivery agents)</label>
      <input type="text" name="phone" placeholder="01XXXXXXXXX">
      <label>Password (min 6 characters)</label>
      <input type="password" name="password" minlength="6" required>
      <button type="submit" style="width:100%;">Register</button>
    </form>
  </div>
</div>
</body>
</html>