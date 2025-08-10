<?php
include 'db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '') {
        $message = "Name is required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $phone);
        if ($stmt->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Customer</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add New Customer</h2>

<?php if ($message): ?>
  <div class="message"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<form method="POST" class="add-form">
  <label>Name</label><br>
  <input type="text" name="name" required><br><br>

  <label>Email</label><br>
  <input type="email" name="email"><br><br>

  <label>Phone</label><br>
  <input type="text" name="phone"><br><br>

  <button type="submit">Add Customer</button>
</form>

<br>
<a href="index.php">Back to list</a>
</body>
</html>