<?php
session_start();

$username = $_GET["username"] ?? $_SESSION["username"];
$type = $_GET["type"] ?? "movie";
?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Films - i-ken</title>
        <link rel="icon" height="50" width="50" href="i-ken.png">


    <!-- Lien CSS -->
    <link rel="stylesheet" href="profil.css">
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
        <input type="text" name="recherche" placeholder="recherche..."/>
        <input type="image" id="loupe" src="loupe.png">

</form>
            
        </nav>
        
        
        
        <div class="info">
        <a class="pfp" ><img width="250" alt="Default pfp" src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2c/Default_pfp.svg/250px-Default_pfp.svg.png?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=thumbnail"></a>
        <div class="name">
        
        <?php
        
        echo "<h1  id='name'>profil de ".$_GET['username']."</h1>";
        ?>
        
        <hr>
        </div>
        
        </div>
        <?php 
        $type = $_GET["type"] ?? "movie";

        if ($type == "movie") {
        ?>
    <form action="profil_user.php" method="get">
        <input type="hidden" name="username" value="<?= $username ?>">
        <input type="hidden" name="type" value="show">
        <button type="submit">Série</button>
    </form>

    <?php } else { ?>

    <form action="profil_user.php" method="get">
        <input type="hidden" name="username" value="<?= $username ?>">
        <input type="hidden" name="type" value="movie">
        <button type="submit">Film</button>
    </form>

    <?php } ?>
        
        <div class="avisbox">
            
               <?php 
            if(isset($_GET["type"]) && $_GET["type"] =="movie"){
                
            
            $conn = mysqli_connect("localhost", "root", "", "test");
            
            $req =  mysqli_query($conn, "SELECT avis, image, film FROM avis JOIN users ON avis.id_users= users.id JOIN film ON avis.id_film = film.id_film WHERE username = '$username' ");
             while($ras =  mysqli_fetch_assoc($req)){
            ?><div class="filsavis"><?php
           
            echo "<img src=".$ras['image']." width='70' height='90'>";
            echo "<h3 id='titre'>".$ras['film']."</h3>";
            echo "<p id='avis'>".$ras['avis']."</p>";
            ?>
            
            </div>
            <?php
             }?>
             <?php
             }elseif(isset($_GET["type"])&& $_GET["type"] == "show"){
                
            $conn = mysqli_connect("localhost", "root", "", "test");
            
            $req =  mysqli_query($conn, "SELECT avis, image, serie FROM avis JOIN users ON avis.id_users= users.id JOIN serie ON avis.id_serie = serie.id_serie WHERE username = '$username' ");
             while($ras =  mysqli_fetch_assoc($req)){
            ?><div class="filsavis"><?php
           
            echo "<img src=".$ras['image']." width='70' height='90'>";
            echo "<h3 id='titre'>".$ras['serie']."</h3>";
            echo "<p id='avis'>".$ras['avis']."</P>";
            ?>
            
            </div>
            <?php
             }?>
             <?php
             }
             ?>
             

            









            
        </div>
    
    </main>




  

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