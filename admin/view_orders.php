<?php include '../php/db_connect.php'; $orders=$conn->query('SELECT o.*, s.student_name, f.food_name FROM orders o JOIN students s ON o.student_id=s.id JOIN foods f ON o.food_id=f.id ORDER BY o.order_date DESC'); ?>
<!doctype html><html><head><meta charset='utf-8'><title>View Orders</title><link rel='stylesheet' href='../assets/css/style.css'></head><body>
<main class='container'><h2>All Orders</h2>
<table><tr><th>ID</th><th>Student</th><th>Food</th><th>Qty</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th></tr>
<?php while($o=$orders->fetch_assoc()): ?>
<tr><td><?php echo $o['id']; ?></td><td><?php echo htmlspecialchars($o['student_name']); ?></td><td><?php echo htmlspecialchars($o['food_name']); ?></td><td><?php echo $o['quantity']; ?></td><td>&#8358;<?php echo number_format($o['total_price']); ?></td><td><?php echo $o['order_status']; ?></td><td><?php echo $o['order_date']; ?></td><td>
<form method='post' action='../php/mark_order.php'><input type='hidden' name='order_id' value='<?php echo $o['id']; ?>'><select name='status'><option value='pending'>Pending</option><option value='confirmed'>Confirmed</option><option value='delivered'>Delivered</option></select><button type='submit'>Update</button></form>
</td></tr>
<?php endwhile; ?>
</table></main><footer class='site-footer'><p>Developed by Amarachisoft</p></footer></body></html>