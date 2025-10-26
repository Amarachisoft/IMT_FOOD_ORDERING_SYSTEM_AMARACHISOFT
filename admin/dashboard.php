<?php
session_start();
include '../php/db_connect.php';
$total_students = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
$total_foods = $conn->query("SELECT COUNT(*) as c FROM foods")->fetch_assoc()['c'];
$total_orders = $conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc()['c'];
$total_revenue = $conn->query("SELECT IFNULL(SUM(total_price),0) as s FROM orders WHERE order_status='confirmed'")->fetch_assoc()['s'];
?>
<!doctype html><html><head><meta charset='utf-8'><title>Admin Dashboard</title><link rel='stylesheet' href='../assets/css/style.css'><script src='https://cdn.jsdelivr.net/npm/chart.js'></script></head><body>
<header class='nav'><a href='../index.html'>Home</a> | <a href='../php/logout.php'>Logout</a></header>
<main class='container'>
<h2>Admin Dashboard</h2>
<div class='grid'>
  <div class='card'>Total Students<br><strong><?php echo $total_students; ?></strong></div>
  <div class='card'>Total Foods<br><strong><?php echo $total_foods; ?></strong></div>
  <div class='card'>Total Orders<br><strong><?php echo $total_orders; ?></strong></div>
  <div class='card'>Total Revenue<br><strong>&#8358;<?php echo number_format($total_revenue); ?></strong></div>
</div>
<h3>Sales Distribution</h3>
<canvas id='salesChart' width='400' height='200'></canvas>
<form method='post' action='../php/export_sales_report_csv.php' style='margin-top:10px'>
  <button type='submit'>Download Daily Sales (Excel/CSV)</button>
</form>
<form method='post' action='../php/export_sales_report_pdf.php' style='margin-top:10px'>
  <button type='submit'>Download Daily Sales (PDF)</button>
</form>
<p><a href='view_orders.php'>View Orders</a> | <a href='manage_food.php'>Manage Foods</a></p>
</main>
<script>
fetch('../php/fetch_sales_data.php').then(r=>r.json()).then(data=>{
  const ctx = document.getElementById('salesChart').getContext('2d');
  new Chart(ctx,{type:'pie',data:{labels:data.labels,datasets:[{data:data.values,backgroundColor:['#006400','#FFD700','#FFFFFF','#A9DFBF','#F4F4F4']}]}});
});
</script>
<footer class='site-footer'><p>Developed by Amarachisoft</p></footer>
</body></html>