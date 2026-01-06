<?php
$conn = new mysqli("localhost", "user_db", "parola_db", "nume_db");
if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}
?>
