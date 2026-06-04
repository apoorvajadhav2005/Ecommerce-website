<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Orders</title>
  <style>
    body{font-family:Arial,sans-serif;margin:24px;background:#f4f4f7;}
    table{width:100%;border-collapse:collapse;background:white;box-shadow:0 4px 16px rgba(0,0,0,.08);}
    th,td{padding:12px;border:1px solid #eee;}
    th{background:#a30152;color:white;}
    h2{color:#a30152;}
    a{color:#a30152; text-decoration:none;}
  </style>
</head>
<body>
  <h2>Orders Dashboard</h2>
  <p><a href="admin_panel.html">Back to Admin panel</a></p>
  <table>
    <tr><th>ID</th><th>User</th><th>Total</th><th>Payment</th><th>Status</th><th>Created</th></tr>
    <?php
    require 'db_connect.php';
    $res = $conn->query('SELECT o.*, u.name as user_name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC');
    while($row = $res->fetch_assoc()) {
      echo '<tr><td>'.$row['id'].'</td><td>'.htmlspecialchars($row['user_name']).'</td><td>₹'.number_format($row['total_amount']).'</td><td>'.htmlspecialchars($row['payment_method']).'</td><td>'.htmlspecialchars($row['status']).'</td><td>'.$row['created_at'].'</td></tr>';
    }
    $conn->close();
    ?>
  </table>
</body>
</html>