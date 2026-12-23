<?php
require __DIR__ . '/connect.php';

$snacks = $pdo->query("SELECT * FROM Snack_items_mock_pratice ORDER BY SNACK_ID")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Snacks</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">Exam Snacks</h1>

<form id="form" method="post" action="add.php">
  <input type="text" name="name" placeholder="Snack Name" required>
  <input type="number" name="price" placeholder="Price" min="0" step="0.01" required>
</form>
<br>
<table id="table">
  <tr>
    <th>snackID</th>
    <th>snackName</th>
    <th>price</th>
  </tr>
   <?php foreach ($snacks as $snack): ?>
  <tr>
    <td><?= htmlspecialchars($snack['SNACK_ID']) ?></td>
    <td><?= htmlspecialchars($snack['SNACK_NAME']) ?></td>
    <td><?= htmlspecialchars($snack['PRICE']) ?></td>
    <td>
      <a href="edit.php?id=<?= urlencode($snack['SNACK_ID']) ?>">Edit</a>
      <form method="post" action="delete.php" style="display:inline"
            onsubmit="return confirm('Delete this snack?')">
        <input type="hidden" name="id" value="<?= htmlspecialchars($snack['SNACK_ID']) ?>">
        <input type="submit" value="Delete">
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>