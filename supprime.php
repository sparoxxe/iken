<?php
session_start();


?>
<?php
$avis= $_GET["id"];
if(!isset($_SESSION["username"]) || $_SESSION["username"]!= "bakoufer"){
    echo "<h1>ERREUR 404</h1>";
}else{

$conn = mysqli_connect("localhost", "root", "", "test");
$req = mysqli_query($conn, "DELETE FROM avis WHERE id_avis = '$avis'");
header("Location: " . $_SERVER["HTTP_REFERER"]);
    exit;

}

?>
