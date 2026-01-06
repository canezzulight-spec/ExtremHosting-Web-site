<?php
session_start();
include "../db.php";

if(isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM staff WHERE username=?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $res = $stmt->get_result();
    $staff = $res->fetch_assoc();

    if($staff && password_verify($pass, $staff['password'])) {
        $_SESSION['staff'] = $staff['username'];
        $_SESSION['role'] = $staff['role'];
        header("Location: panel.php");
        exit;
    } else {
        $err = "Date greșite!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Staff Login</title>
</head>
<body>
<h2>Staff Login</h2>
<?php if(isset($err)) echo "<p style='color:red'>$err</p>"; ?>
<form method="POST">
<input name="username" placeholder="Username" required><br>
<input type="password" name="password" placeholder="Parola" required><br>
<button name="login">Login</button>
</form>
</body>
</html>
