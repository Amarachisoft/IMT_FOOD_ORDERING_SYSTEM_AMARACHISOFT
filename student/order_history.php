<?php
session_start();
if (empty($_SESSION['student_logged_in'])) { header('Location: ../login.html'); exit; }
include '../php/db_connect.php';
$student_id = $_SESSION['student_id'];
$orders = $conn->query("SELECT o.*, f.food_name FROM orders o JOIN foods f ON o.food_id=f.id WHERE o.student_id={$student_id} ORDER BY o.order_date DESC");
?>
<!doctype html><html><head><meta charset='utf-8'><title>My Orders</title><link rel='stylesheet' href='../assets/css/style.css'></head><body>
<main class='container'>
<h2>My Orders</h2>
<table><tr><th>Order ID</th><th>Item</th><th>Qty</th><th>Total</th><th>Status</th><th>Date</th></tr>
<?php while($o=$orders->fetch_assoc()): ?>
<tr><td><?php echo $o['id']; ?></td><td><?php echo htmlspecialchars($o['food_name']); ?></td><td><?php echo $o['quantity']; ?></td><td>&#8358;<?php echo number_format($o['total_price']); ?></td><td><?php echo $o['order_status']; ?></td><td><?php echo $o['order_date']; ?></td></tr>
<?php endwhile; ?>
</table>
</main>
<footer class='site-footer'><p>Developed by Amarachisoft</p></footer>
</body></html>