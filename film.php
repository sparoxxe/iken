<?php 
session_start();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Films - i-ken</title>
        <link rel="icon" height="50" width="50" href="i-ken.png">


    <!-- Lien CSS -->
    <link rel="stylesheet" href="style1.css">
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

    <section id="hero">

        

        <h1>Les meilleurs Films</h1>

    </section>

    <!-- FILMS -->

    <main>

        <h2>Top Films</h2>

         <div class="container">

<?php
$conn = mysqli_connect("localhost", "root", "", "test");
$req = mysqli_query($conn, "SELECT image, film FROM film");

while($ras = mysqli_fetch_assoc($req)){
?>

    <div class="movie-card">

        <img src="<?= $ras['image'] ?>" alt="">

        <div class="info">

            <div class="rating">❤️ 100%</div>

            <a href="movie.php?title=<?= $ras['film'] ?>" class="btn-avis">
                Avis ?
            </a>

        </div>

        </div>

    <?php
    }
    ?>

    </div>

    </main>

    <!-- FOOTER -->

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