<?php include '../php/db_connect.php'; $foods=$conn->query('SELECT * FROM foods ORDER BY id DESC'); ?>
<!doctype html><html><head><meta charset='utf-8'><title>Manage Foods</title><link rel='stylesheet' href='../assets/css/style.css'></head><body>
<main class='container'><h2>Manage Foods</h2>
<p><a href='add_food.php'>Add New Food</a></p>
<table><tr><th>ID</th><th>Name</th><th>Price</th><th>Image</th><th>Action</th></tr>
<?php while($f=$foods->fetch_assoc()): ?>
<tr><td><?php echo $f['id']; ?></td><td><?php echo htmlspecialchars($f['food_name']); ?></td><td>&#8358;<?php echo number_format($f['price']); ?></td><td><?php echo htmlspecialchars($f['image']); ?></td><td><a href='edit_food.php?id=<?php echo $f['id']; ?>'>Edit</a> | <a href='delete_food.php?id=<?php echo $f['id']; ?>'>Delete</a></td></tr>
<?php endwhile; ?>
</table></main><footer class='site-footer'><p>Developed by Amarachisoft</p></footer></body></html>