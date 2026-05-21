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
    <link rel="stylesheet" href="style2.css">
</head>

<body>

  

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

   

    <main>

        <h2>Ajouter un Avis personnalisé</h2>
        
       
        <div class="container">
        <div class="upload">
        <form action="upload.php" method="post"
        enctype="multipart/form-data">
        <p> ajouter l'url de l'image</p>
        <svg class="glyph"  height="50px" width="50px" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="-46.89 -46.89 406.38 406.38" xml:space="preserve" fill="#ffffff" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path style="fill:#ffffff;" d="M251.52,137.244c-3.966,0-7.889,0.38-11.738,1.134c-1.756-47.268-40.758-85.181-88.448-85.181 c-43.856,0-80.964,32.449-87.474,75.106C28.501,129.167,0,158.201,0,193.764c0,36.106,29.374,65.48,65.48,65.48h54.782 c4.143,0,7.5-3.357,7.5-7.5c0-4.143-3.357-7.5-7.5-7.5H65.48c-27.835,0-50.48-22.645-50.48-50.48c0-27.835,22.646-50.48,50.48-50.48 c1.367,0,2.813,0.067,4.419,0.206l7.6,0.658l0.529-7.61c2.661-38.322,34.861-68.341,73.306-68.341 c40.533,0,73.51,32.977,73.51,73.51c0,1.863-0.089,3.855-0.272,6.088l-0.983,11.968l11.186-4.367 c5.356-2.091,10.99-3.151,16.747-3.151c25.409,0,46.081,20.672,46.081,46.081c0,25.408-20.672,46.08-46.081,46.08 c-0.668,0-20.608-0.04-40.467-0.08c-19.714-0.04-39.347-0.08-39.999-0.08c-4.668,0-7.108-2.248-7.254-6.681v-80.959l8.139,9.667 c2.667,3.17,7.399,3.576,10.567,0.907c3.169-2.667,3.575-7.398,0.907-10.567l-18.037-21.427c-2.272-2.699-5.537-4.247-8.958-4.247 c-3.421,0-6.686,1.548-8.957,4.247l-18.037,21.427c-2.668,3.169-2.262,7.9,0.907,10.567c1.407,1.185,3.121,1.763,4.826,1.763 c2.137,0,4.258-0.908,5.741-2.67l7.901-9.386v80.751c0,8.686,5.927,21.607,22.254,21.607c0.652,0,20.27,0.04,39.968,0.079 c19.874,0.041,39.829,0.081,40.498,0.081c33.681,0,61.081-27.4,61.081-61.08C312.602,164.644,285.201,137.244,251.52,137.244z"></path> </g></svg>
        <input type="file" name="file" accept="image/*">
        
    </div>
    <div class="info">
        <input type="text" name="titre" id="title" placeholder="Titre">

         <textarea name="synopsis" required placeholder="Synopsis." cols="40" rows="22"></textarea>
         <textarea name="avis" required placeholder="Donnez votre avis." cols="40" rows="22"></textarea>
    </div>
    <div class="choix">
        <select name="type">
        <option value="film">Film</option>
        <option value="serie">Série</option>
        </select>
    </div>
        <div class ="Acteurs">
        <input type="text" name="acteur1" required id="acteur1" placeholder="Acteur 1">
        <input type="url" name="wiki1" required id="wiki1" placeholder="wiki acteur 1">
        <input type="text" name="acteur2" required id="acteur2" placeholder="Acteur 2">
        <input type="url" name="wiki2" required id="wiki2" placeholder="wiki acteur 2">
        <input type="text" name="acteur3" required id="acteur3" placeholder="acteur 3">
        <input type="url" name="wiki3" required id="wiki3" placeholder="wiki acteur 3">
        </div>
        <?php   
        if (isset($_GET["error"]) && $_GET["error"] == "user"){
            ?>
            
            <p id="alert">Veuillez Vous connectez pour déposer une oeuvre</p>
             <?php
             
        }
        ?>

        <input type="submit" id="submit" value="Soumettre">
</form>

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