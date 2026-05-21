<?php
session_start();


?>
<?php
$avis= $_GET["id"];
if(isset($_SESSION["username"])){
   
}

$conn = mysqli_connect("localhost", "root", "", "test");
$req = mysqli_query($conn, "DELETE FROM avis WHERE id_avis = '$avis'");
header("Location: " . $_SERVER["HTTP_REFERER"]);
    exit;



?>
