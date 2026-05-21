<?php 
session_start();

?>

<?php
$username = $_SESSION["username"];
$titre = addslashes($_POST["titre"]);
$acteur1 = addslashes($_POST["acteur1"]);
$wiki1 = addslashes($_POST["wiki1"]);
$acteur2 = addslashes($_POST["acteur2"]);
$wiki2 = addslashes($_POST["wiki2"]);
$acteur3 = addslashes($_POST["acteur3"]);
$wiki3 = addslashes($_POST["wiki3"]);
$synopsis = addslashes($_POST["synopsis"]);
$avis = addslashes($_POST["avis"]);
$type = $_POST["type"];
$targetDir = "uploads/";
$fileName = basename($_FILES["file"]["name"]);
$targetFile = $targetDir . $fileName;

move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile);

if (isset($_SESSION["username"])){
switch($type){
    case "film":
        $conn = mysqli_connect("localhost", "root", "", "test");
        $req = mysqli_query($conn, "INSERT INTO film (film, image, synopsis, acteur_1, acteur_2, acteur_3, wiki1, wiki2, wiki3) VALUES ('$titre', '$targetFile', '$synopsis', '$acteur1', '$acteur2', '$acteur3', '$wiki1', '$wiki2', '$wiki3')");
        if (!$req) {
    die("Erreur INSERT film: " . mysqli_error($conn));
}
        $req_1 = mysqli_query($conn, "SELECT id_film FROM film ORDER BY id_film DESC LIMIT 1");
        $row = mysqli_fetch_assoc($req_1);
        $id_film = $row["id_film"];
        $req_2 = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
        $row1 = mysqli_fetch_assoc($req_2);
        $id = $row1["id"];
        $req_3 = mysqli_query($conn, "INSERT INTO avis (avis, id_film, id_users) VALUES ('$avis', '$id_film', '$id')");
        if (!$req_3) {
    die("Erreur INSERT avis: " . mysqli_error($conn));
}
        header("Location:movie.php?title=".$titre."");
        break;

    case "serie":
        $conn = mysqli_connect("localhost", "root", "", "test");
        $req = mysqli_query($conn, "INSERT INTO serie (serie, image, synopsis, acteur_1, acteur_2, acteur_3, wiki1, wiki2, wiki3) VALUES ('$titre', '$targetFile', '$synopsis', '$acteur1', '$acteur2', '$acteur3', '$wiki1', '$wiki2', '$wiki3')");
        $req_1 = mysqli_query($conn, "SELECT id_serie FROM serie ORDER BY id_serie DESC LIMIT 1");
        $row = mysqli_fetch_assoc($req_1);
        $id_serie = $row["id_serie"];
        $req_2 = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
        $row1 = mysqli_fetch_assoc($req_2);
        $id = $row1["id"];
        $req_3 = mysqli_query($conn, "INSERT INTO avis (avis, id_serie, id_users) VALUES ('$avis', '$id_serie', '$id')");
        header("Location:show.php?title=".$titre."");
        break;


        }
        }else{
            header("Location: custom.php?error=user");
            exit;
        }

?>