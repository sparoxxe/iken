<?php 
session_start();

?>
<?php
$conn = mysqli_connect("localhost", "root", "", "test");
$title = $_SESSION["title"];

$username = $_SESSION["username"];
if (isset($_POST["avis"])){
$avis = addslashes($_POST["avis"]);
$note = intval($_POST["note"]);

$test = mysqli_query($conn, "INSERT INTO avis (note, avis, id_users, id_film) VALUES ('$note','$avis', (SELECT id FROM users WHERE username = '$username'), (SELECT id_film FROM film WHERE film = '$title'))");
    header("Location: " . $_SERVER["HTTP_REFERER"]);
    exit;


    
}elseif(isset($_POST["edit"])){
$edit = addslashes($_POST["edit"]);
$note = intval($_POST["note"]);    
    $req1 = mysqli_query($conn, "UPDATE avis JOIN users ON avis.id_users = users.id JOIN film ON avis.id_film = film.id_film SET avis.avis ='$edit' , note='$note' WHERE username = '$username' AND film = '$title'");
    header("Location: " . $_SERVER["HTTP_REFERER"]);
    exit;
    
    
}



?>