<?php include "protect.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
</head>
<body>
<h1>Admin Panel</h1>
<p>Logat ca: <b><?php echo $_SESSION['staff']; ?></b></p>
<p>Rol: <?php echo $_SESSION['role']; ?></p>

<?php if($_SESSION['role'] === 'admin'): ?>
    <p>✔ Acces admin</p>
<?php endif; ?>

<a href="logout.php">Logout</a>
</body>
</html>
