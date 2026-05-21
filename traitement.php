<?php 
session_start();




$conn = mysqli_connect("localhost", "root", "", "test");
$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

$test = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if ($test && mysqli_num_rows($test) > 0) {
    header("Location: formulaire.php?error=username");
    exit;
}else{

mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
$_SESSION["username"] = $username;
header("Location: i-ken_accueil.php?username=$username");
exit;
}
?>

