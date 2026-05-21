<?php 
session_start();
$_SESSION["title"] = $_GET["title"];


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Films - i-ken</title>
        <link rel="icon" height="50" width="50" href="i-ken.png">


    <!-- Lien CSS -->
    <link rel="stylesheet" href="matrix.css">
</head>

<body>

    <!-- HEADER -->

    <header>
        <a href="i-ken_accueil.php">
        <img src="i-ken.png" alt="Logo i-ken" width="220">
        </a>
        <nav>
            <a href="i-ken_accueil.php">Accueil</a>
            <a href="film.php">Films</a>
            <a href="serie.php">Séries</a>
            <a href="custom.php">Custom</a>
             <form action="recherche.php" method="get">
        <input type="text" name="recherche" placeholder="recherche"/>
        <input type="image" id="loupe" src="loupe.png">

</form>
            <?php
            if (isset($_SESSION["username"]) && $_SESSION["username"]!= "bakoufer") {
    echo "<a href='profil.php?username=".$_SESSION["username"]."&type=movie'>".$_SESSION["username"]."</a>";
} 
        
            elseif (isset($_SESSION["username"])&& $_SESSION["username"] == "bakoufer") {
    echo "<a href='admin.php?&type=movie'>admin</a>";
} else {
     echo "<a href='formulaire1.php'>Se connecter</a>";
            echo "<a href='formulaire.php'>Créer Compte</a>";
}
?>

        </nav>

        

    </header>

    <!-- IMAGE PRINCIPALE -->

    
    <!-- FILMS -->

    <main>

        

        <div class="container">

            <!-- FILM 1 -->

            <div class="movie-card">
                <?php
                $title = $_SESSION["title"];
                $conn = mysqli_connect("localhost", "root", "", "test");
                $req_image =  mysqli_query($conn, "SELECT image FROM serie WHERE serie = '$title'");
                while($ras_image =  mysqli_fetch_assoc($req_image)){
                    echo "<img src=".$ras_image['image'].">";

                }?>

                
                <div class="info">
                <?php
                $title = $_SESSION["title"];
                $conn = mysqli_connect("localhost", "root", "", "test");
                $req_note =  mysqli_query($conn, "SELECT ROUND(AVG(note) * 20,0.1) AS moy FROM avis JOIN serie ON avis.id_serie = serie.id_serie WHERE serie = '$title'");
                while($ras_note =  mysqli_fetch_assoc($req_note)){
                    ?>

                    <div class="rating">❤️ <?= $ras_note["moy"] ?>%</div>
                <?php }
                    ?>
                    

                </div>

            </div>

            

        </div>

        <div class="movieinfo">
        <?php
        $conn = mysqli_connect("localhost", "root", "", "test");
        $req_titre = mysqli_query($conn, "SELECT serie, synopsis from serie WHERE serie = '$title'");
        while($ras_title = mysqli_fetch_assoc($req_titre)){
            echo "<h1>".$ras_title['serie']."</h1>";
            echo "<p>".$ras_title['synopsis']."</p>";
        }?>
        <ul>
        <?php
        $conn = mysqli_connect("localhost", "root", "", "test");
        $req_acteur = mysqli_query($conn, "SELECT acteur_1, acteur_2, acteur_3, wiki1, wiki2, wiki3 from serie WHERE serie = '$title'");
        
            while($ras_acteurs = mysqli_fetch_assoc($req_acteur)){
            echo "<a href='".$ras_acteurs['wiki1']."' target='_blank'><li>".$ras_acteurs['acteur_1']."</li></a>";
            echo "<a href='".$ras_acteurs['wiki2']."' target='_blank'><li>".$ras_acteurs['acteur_2']."</li></a>";
            echo "<a href='".$ras_acteurs['wiki3']."' target='_blank'><li>".$ras_acteurs['acteur_3']."</li></a>";
            }
        ?></ul><?php

        ?></div><?php
        ?>
        
        <div class="texte">
        <form method="POST" action="traitement_avis_serie.php">



<?php if(!isset($_SESSION["username"])){ ?>

<textarea name="avis" placeholder="Veuillez vous connectez ou créer un compte pour donner un avis " disabled></textarea>
<input type="submit" id="avis" value="Avis" disabled>
<p id="alert">Veuillez vous connectez ou créer un compte pour donner un avis</p>

<?php } else{ 


if (isset($_SESSION["username"])){
    $conn = mysqli_connect("localhost", "root", "", "test");
     $username = $_SESSION["username"];
    $title = $_SESSION["title"];
    $req = mysqli_query($conn, "SELECT avis FROM `avis` JOIN users ON avis.id_users = users.id JOIN serie ON avis.id_serie = serie.id_serie WHERE username = '$username' AND serie = '$title'");
    
    if($req && mysqli_num_rows($req) > 0){
        
        ?><textarea name="edit" placeholder=" Modifier votre avis" ></textarea>
        <select name="note">
        <option value="1">1</option>
        <option value="2">2</option>
    <option value="3">3</option>
    <option value="4">4</option>
    <option value="5">5</option>
    </select>
        <input type="submit" id="avis" value="Modifier" >


  <?php } else{ ?>
  <textarea name="avis" required placeholder="Donne ton avis"></textarea>
  <select name="note">
        <option value="1">1</option>
        <option value="2">2</option>
    <option value="3">3</option>
    <option value="4">4</option>
    <option value="5">5</option>
    </select>
<input type="submit" id="avis" value="Avis">
<?php


}
}
}

?>
        </form>
        </div>
    
    </main>

    <hr>
     <h1 id="lol">AVIS</h1>

<div class="avisbox">
    <?php
$conn = mysqli_connect("localhost", "root", "", "test");
$title = $_SESSION["title"];
$req = mysqli_query($conn,"SELECT users.username , avis.avis, avis.note FROM avis JOIN users ON avis.id_users = users.id JOIN serie ON avis.id_serie = serie.id_serie WHERE serie = '$title'");
 
while ($row = mysqli_fetch_assoc($req)) {
    ?><div class="user"><?php
    echo "<a href='profil.php?username=".$row["username"]."&type=movie'id='username'>".$row["username"]."</a><br>"; 
    echo $row["avis"];
    echo "<p id='note'>".$row["note"] . "/5</p>";
    ?>
    </div>
    <?php
}?>

</div>

  

    <footer>

        <div class="reseaux">

            <p>Contact</p>
            <p>Newsletter</p>

        </div>

        <div id="copyright">

            <p>
                © 2026 Tous droits réservés.
                Le contenu de ce site est la propriété exclusive de Fernand Bakoua.
            </p>

        </div>

    </footer>

</body>

</html>