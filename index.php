<?php
include 'db.php';

// get search and sort safely
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';

// whitelist allowed sort columns (prevents SQL injection via ORDER BY)
$allowed_sort = ['id', 'name', 'email'];
if (!in_array($sort, $allowed_sort)) $sort = 'id';

// prepare SQL
if ($search === '') {
    $sql = "SELECT id, name, email, phone FROM customers ORDER BY $sort";
    $stmt = $conn->prepare($sql);
} else {
    $sql = "SELECT id, name, email, phone FROM customers WHERE name LIKE ? ORDER BY $sort";
    $stmt = $conn->prepare($sql);
    $like = "%$search%";
    $stmt->bind_param("s", $like);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Customer Information Manager - 2025</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Customer Information Manager - 2025</h2>

<form method="GET" class="search-form">
  <input type="text" name="search" placeholder="Search by name" value="<?php echo htmlspecialchars($search); ?>">
  <button type="submit">Search</button>
</form>

<div class="sort-links">
  <?php
  // preserve search when sorting
  $qs = $search !== '' ? "&search=" . urlencode($search) : "";
  ?>
  <a href="index.php?sort=name<?php echo $qs; ?>">Sort by Name</a> |
  <a href="index.php?sort=email<?php echo $qs; ?>">Sort by Email</a>
</div>

<table>
  <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th></tr>
  <?php if ($result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td>
              <a href="delete.php?id=<?php echo urlencode($row['id']); ?>" onclick="return confirm('Delete this record?')">Delete</a>
            </td>
          </tr>
      <?php endwhile; ?>
  <?php else: ?>
      <tr><td colspan="5">No customers found</td></tr>
  <?php endif; ?>
</table>

<br>
<a href="add.php" class="btn">Add New Customer</a>

</body>
</html>