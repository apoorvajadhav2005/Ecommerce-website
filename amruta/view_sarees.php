<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Sarees | Owner Panel</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: Georgia, serif; }
    body { background: #fdf6f9; padding: 30px; }
    h2 { color: #a30152; margin-bottom: 20px; font-size: 22px; }
    .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    a.btn {
      background: #a30152; color: white; padding: 10px 18px;
      border-radius: 8px; text-decoration: none; font-size: 14px;
    }
    table { width: 100%; border-collapse: collapse; background: white;
            border-radius: 10px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.07); }
    th { background: #a30152; color: white; padding: 12px 14px;
         text-align: left; font-size: 13px; }
    td { padding: 11px 14px; border-bottom: 1px solid #f0e0e8; font-size: 13px; }
    tr:last-child td { border-bottom: none; }
    td img { width: 60px; height: 70px; object-fit: cover; border-radius: 4px; }
    .profit { color: #2e7d32; font-weight: bold; }
    .low-stock { color: #b71c1c; font-weight: bold; }
    .summary {
      display: flex; gap: 16px; margin-bottom: 24px; flex-wrap: wrap;
    }
    .stat {
      background: white; border-radius: 10px; padding: 16px 24px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.06); flex: 1; min-width: 140px;
    }
    .stat p { font-size: 12px; color: #999; margin-bottom: 4px; }
    .stat h3 { font-size: 22px; color: #a30152; }
  </style>
</head>
<body>

<?php
require 'db_connect.php';

// Fetch all sarees
$result = $conn->query(
  "SELECT *, (price - cost_price) AS profit_each,
   ((price - cost_price) * total_sold) AS total_profit
   FROM sarees ORDER BY created_at DESC"
);

$sarees    = $result->fetch_all(MYSQLI_ASSOC);
$total     = count($sarees);
$tot_stock = array_sum(array_column($sarees, 'stock'));
$tot_sold  = array_sum(array_column($sarees, 'total_sold'));
$tot_profit= array_sum(array_column($sarees, 'total_profit'));

// Fetch email count
$email_count = $conn->query("SELECT COUNT(*) AS cnt FROM email_subscribers")->fetch_assoc()['cnt'];
?>

<div class="top">
  <h2>Owner Dashboard</h2>
  <a href="admin_panel.html" class="btn">+ Add New Saree</a>
</div>

<!-- Summary cards -->
<div class="summary">
  <div class="stat"><p>Total Sarees</p><h3><?= $total ?></h3></div>
  <div class="stat"><p>Total Stock</p><h3><?= $tot_stock ?></h3></div>
  <div class="stat"><p>Total Sold</p><h3><?= $tot_sold ?></h3></div>
  <div class="stat"><p>Total Profit</p><h3>&#x20B9;<?= number_format($tot_profit) ?></h3></div>
  <div class="stat"><p>Email Subscribers</p><h3><?= $email_count ?></h3></div>
</div>

<!-- Sarees table -->
<table>
  <tr>
    <th>Photo</th>
    <th>Name</th>
    <th>Category</th>
    <th>Price</th>
    <th>Cost</th>
    <th>Profit/pc</th>
    <th>Stock</th>
    <th>Sold</th>
    <th>Total Profit</th>
  </tr>
  <?php foreach ($sarees as $s): ?>
  <tr>
    <td>
      <?php if ($s['photo']): ?>
        <img src="uploads/<?= htmlspecialchars($s['photo']) ?>" alt="">
      <?php else: ?>
        —
      <?php endif; ?>
    </td>
    <td><?= htmlspecialchars($s['name']) ?></td>
    <td><?= htmlspecialchars($s['category']) ?></td>
    <td>&#x20B9;<?= number_format($s['price']) ?></td>
    <td>&#x20B9;<?= number_format($s['cost_price']) ?></td>
    <td class="profit">&#x20B9;<?= number_format($s['profit_each']) ?></td>
    <td class="<?= $s['stock'] < 5 ? 'low-stock' : '' ?>">
      <?= $s['stock'] ?><?= $s['stock'] < 5 ? ' ⚠' : '' ?>
    </td>
    <td><?= $s['total_sold'] ?></td>
    <td class="profit">&#x20B9;<?= number_format($s['total_profit']) ?></td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>