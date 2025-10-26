<?php
session_start();
if (empty($_SESSION['student_logged_in'])) { header('Location: ../login.html'); exit; }
include '../php/db_connect.php';
$student_id = $_SESSION['student_id'];
$cart = $conn->query("SELECT c.id, c.quantity, f.food_name, f.price FROM cart c JOIN foods f ON c.food_id=f.id WHERE c.student_id={$student_id}");
$total = 0;
while($r=$cart->fetch_assoc()){ $total += $r['quantity']*$r['price']; }
?>
<!doctype html><html><head><meta charset='utf-8'><title>Cart - IMT Food</title><link rel='stylesheet' href='../assets/css/style.css'></head><body>
<header class='nav'><a href='../index.html'>Home</a> | <a href='../php/logout.php'>Logout</a></header>
<main class='container'>
<h2>Your Cart</h2>
<table><tr><th>Item</th><th>Qty</th><th>Price</th></tr>
<?php
$cart = $conn->query("SELECT c.id, c.quantity, f.food_name, f.price FROM cart c JOIN foods f ON c.food_id=f.id WHERE c.student_id={$student_id}");
while($r=$cart->fetch_assoc()): ?>
<tr><td><?php echo htmlspecialchars($r['food_name']); ?></td><td><?php echo $r['quantity']; ?></td><td>&#8358;<?php echo number_format($r['price']*$r['quantity']); ?></td></tr>
<?php endwhile; ?>
</table>
<h3>Total: &#8358;<?php echo number_format($total); ?></h3>
<form method='post' action='../php/confirm_order.php'>
  <button type='submit'>Confirm Order (Pay on Delivery)</button>
</form>
</main>
<footer class='site-footer'><p>Developed by Amarachisoft</p></footer>
</body></html>