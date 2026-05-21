<?php 
session_start();



$conn = mysqli_connect("localhost", "root", "", "test");
$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

$test = mysqli_query($conn, "SELECT * FROM users WHERE password='$password'AND username='$username'");

if ($test && mysqli_num_rows($test) > 0) {
   $_SESSION["username"] = $username;
header("Location: i-ken_accueil.php?username=$username");
    exit; 

    
}else{



header("Location: formulaire1.php?error=password");
exit;
}
?>
