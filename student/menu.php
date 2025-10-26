<?php
session_start();
if (empty($_SESSION['student_logged_in'])) { header('Location: ../login.html'); exit; }
include '../php/db_connect.php';
$student_name = $_SESSION['student_name'];
$foods = $conn->query("SELECT * FROM foods ORDER BY id ASC");
?>
<!doctype html><html><head><meta charset='utf-8'><title>Menu - IMT Food</title><link rel='stylesheet' href='../assets/css/style.css'></head><body>
<header class='nav'><a href='../index.html'>Home</a> | <a href='../contact.html'>Contact</a> | <a href='../php/logout.php'>Logout</a></header>
<main class='container'>
<h2>Welcome, <?php echo htmlspecialchars($student_name); ?></h2>
<div class='grid'>
<?php while($f=$foods->fetch_assoc()): ?>
  <div class='card'>
    <img class='food-img' src='../assets/images/foods/<?php echo htmlspecialchars($f['image']); ?>' alt=''>
    <h4><?php echo htmlspecialchars($f['food_name']); ?></h4>
    <p>&#8358;<?php echo number_format($f['price']); ?></p>
    <form method='post' action='../php/add_to_cart.php'>
      <input type='hidden' name='food_id' value='<?php echo $f['id']; ?>'>
      <label>Quantity</label><input type='number' name='qty' value='1' min='1'>
      <button type='submit'>Add to Cart</button>
    </form>
  </div>
<?php endwhile; ?>
</div>
<p><a href='cart.php'>View Cart / Checkout</a></p>
</main>
<footer class='site-footer'><p>Developed by Amarachisoft</p></footer>
</body></html>