
<?php 
session_start();

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="feuille.css" />
    <title>i-ken</title>
    <link rel="icon" height="50" width="50" href="i-ken.png">
</head>

<body>

    <header>
        
        <img src="i-ken.png" alt="Logo du site" width="273" height="90" />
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


        <a href="film.php">Films</a>
        <a href="serie.php">Séries</a>
        <a href="custom.php">Custom</a>
        <form action="recherche.php" method="get">
        <input type="text" name="recherche" placeholder="recherche"/>
        <input type="image" id="loupe" src="loupe.png">

</form>
    </header>
        <a href="show.php?title=Flash">
         <div id="image_fond"> 
        
         <img src="flash1.jpg" alt="Série du moment"  /> 
         
         <p>La série du moment</p> 


    </div>
        </a>
    <h2>Films du moment</h2>

        <div class="container">

<?php
$conn = mysqli_connect("localhost", "root", "", "test");
$req = mysqli_query($conn, "SELECT image, film FROM film ORDER BY id_film DESC LIMIT 5");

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
    

    

    <main>
        <h2>Les meilleurs Films</h2>

        <div class="container">

<?php
$conn = mysqli_connect("localhost", "root", "", "test");
$req = mysqli_query($conn, "SELECT image, film FROM film ORDER BY id_film  LIMIT 5");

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
    
        
        <h2>Les meilleures Séries</h2>
        <div class="container">

    <?php
$conn = mysqli_connect("localhost", "root", "", "test");
$req = mysqli_query($conn, "SELECT image, serie FROM serie");

while($ras = mysqli_fetch_assoc($req)){
?>

    <div class="serie-card">

        <img src="<?= $ras['image'] ?>" alt="">
        
        <div class="info">


                    <div class="rating">❤️ 100%</div>
                
            <a href="show.php?title=<?= $ras['serie'] ?>" class="btn-avis">
                Avis ?
            </a>

        </div>

        </div>

    <?php
    }
    ?>
</div>
        
         
    </main>


<footer class="bas">
    <div class="reseaux">
   <p>Contact</p>
   <p>Newsletter</p> 

    </div>
    <div id="copyright">
    <p> © 2026 Tous droits réservés. Le contenu de ce site (textes, images, code, design) est la propriété exclusive de Fernand Bakoua et ne peut être reproduit, distribué ou utilisé sans autorisation préalable.</p>
    </div>
    <div class="logo">
    <svg class="glyph" aria-hidden="true" role="presentation" width="25" height="25" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 0a9.5 9.5 0 0 0-1.48 18.89V12H5.6V9.25h2.42V7.41c0-2.38 1.41-3.7 3.58-3.7 1.04 0 2.13.19 2.13.19v2.33h-1.2c-1.18 0-1.54.74-1.54 1.49v1.53h2.63L13.2 12h-2.21v6.89A9.5 9.5 0 0 0 9.5 0Z"></path></svg>
<svg class="glyph" xmlns="http://www.w3.org/2000/svg"  width="40" height="40" viewBox="0 0 400.000000 400.000000"  preserveAspectRatio="xMidYMid meet"> <g transform="translate(0.000000,400.000000) scale(0.050000,-0.050000)" fill="#000000" stroke="none"> <path d="M3614 6325 l-595 -6 5 -1254 6 -1255 47 -132 c211 -595 995 -592 1172 4 52 177 51 2648 -2 2649 -20 0 -305 -2 -633 -6z m486 -145 c0 -11 -38 -19 -85 -19 -66 1 -76 6 -45 19 56 24 130 24 130 0z m8 -72 c7 -17 12 -551 12 -1186 0 -1256 -3 -1294 -112 -1380 -26 -21 -48 -51 -48 -68 0 -38 -96 -57 -326 -64 -147 -5 -175 -1 -165 23 6 17 2 24 -11 16 -11 -7 -39 6 -62 30 -24 27 -53 39 -72 31 -18 -7 -27 -6 -20 1 7 7 -9 53 -35 103 -26 49 -54 121 -61 160 -10 52 -18 63 -32 43 -14 -18 -14 -14 -3 13 9 22 17 542 17 1156 0 970 4 1118 30 1134 56 36 874 25 888 -12z"/> <path d="M2130 6283 c-117 -54 -206 -136 -259 -241 l-47 -93 -6 -1929 c-6 -1907 -5 -1931 35 -2020 58 -128 133 -210 242 -263 l95 -47 1050 -6 1050 -6 0 501 c0 276 -2 501 -5 501 -3 0 -71 -19 -150 -42 -531 -152 -1174 -27 -1468 287 -371 397 -397 578 -397 2730 0 740 10 696 -140 628z m-2 -2673 c48 -209 146 -475 181 -495 17 -9 31 -28 31 -42 0 -14 16 -43 35 -64 78 -87 179 -221 191 -254 7 -19 25 -35 40 -35 15 0 44 -18 64 -40 19 -21 42 -35 51 -29 9 5 22 -9 29 -31 7 -22 21 -35 31 -29 11 6 19 2 19 -10 0 -11 7 -19 15 -17 8 2 51 -15 95 -38 90 -47 282 -108 296 -94 5 5 75 -5 156 -24 143 -32 204 -33 658 -1 l50 3 6 -244 c7 -303 127 -271 -992 -263 -975 8 -1028 14 -1008 125 3 18 -8 38 -25 44 -34 13 -49 3803 -16 3836 8 9 25 -474 38 -1071 18 -873 29 -1115 55 -1227z"/> <path d="M5030 5490 c0 -456 3 -830 6 -830 4 0 49 35 100 78 276 229 593 276 881 130 73 -37 138 -67 143 -68 30 -1 -1 1187 -33 1253 -102 215 -243 267 -727 267 l-370 0 0 -830z m741 649 c7 -12 26 -17 41 -11 15 6 28 1 28 -10 0 -11 27 -43 60 -71 l60 -51 0 -446 0 -446 -273 6 -274 6 -58 -58 c-135 -135 -146 -92 -139 556 6 610 -35 539 318 543 140 2 229 -5 237 -18z"/> <path d="M5516 4172 c-182 -49 -322 -182 -426 -402 l-48 -100 -6 -985 -6 -985 290 -4 c160 -2 322 -5 360 -7 174 -7 382 120 459 280 38 78 39 120 30 1081 l-10 1000 -56 35 c-144 89 -425 131 -587 87z m131 -139 c64 9 104 1 164 -31 43 -23 93 -42 111 -42 65 0 68 -59 58 -994 -10 -906 -12 -947 -50 -990 -21 -25 -37 -52 -35 -59 18 -59 -641 -71 -678 -13 -9 14 -17 408 -17 874 l0 848 54 107 c36 70 67 107 91 107 28 0 33 10 23 50 -13 53 9 65 48 26 19 -19 24 -17 24 8 0 18 29 43 65 57 64 25 64 26 15 35 -46 8 -47 10 -10 24 22 8 43 7 46 -2 4 -9 45 -12 91 -5z"/> </g> </svg>
<svg class="glyph" xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 640 640"><!--!Font Awesome Free v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M544.5 273.9C500.5 274 457.5 260.3 421.7 234.7L421.7 413.4C421.7 446.5 411.6 478.8 392.7 506C373.8 533.2 347.1 554 316.1 565.6C285.1 577.2 251.3 579.1 219.2 570.9C187.1 562.7 158.3 545 136.5 520.1C114.7 495.2 101.2 464.1 97.5 431.2C93.8 398.3 100.4 365.1 116.1 336C131.8 306.9 156.1 283.3 185.7 268.3C215.3 253.3 248.6 247.8 281.4 252.3L281.4 342.2C266.4 337.5 250.3 337.6 235.4 342.6C220.5 347.6 207.5 357.2 198.4 369.9C189.3 382.6 184.4 398 184.5 413.8C184.6 429.6 189.7 444.8 199 457.5C208.3 470.2 221.4 479.6 236.4 484.4C251.4 489.2 267.5 489.2 282.4 484.3C297.3 479.4 310.4 469.9 319.6 457.2C328.8 444.5 333.8 429.1 333.8 413.4L333.8 64L421.8 64C421.7 71.4 422.4 78.9 423.7 86.2C426.8 102.5 433.1 118.1 442.4 131.9C451.7 145.7 463.7 157.5 477.6 166.5C497.5 179.6 520.8 186.6 544.6 186.6L544.6 274z"/></svg>
<svg class="glyph" xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 640 640"><!--!Font Awesome Free v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M320.3 205C256.8 204.8 205.2 256.2 205 319.7C204.8 383.2 256.2 434.8 319.7 435C383.2 435.2 434.8 383.8 435 320.3C435.2 256.8 383.8 205.2 320.3 205zM319.7 245.4C360.9 245.2 394.4 278.5 394.6 319.7C394.8 360.9 361.5 394.4 320.3 394.6C279.1 394.8 245.6 361.5 245.4 320.3C245.2 279.1 278.5 245.6 319.7 245.4zM413.1 200.3C413.1 185.5 425.1 173.5 439.9 173.5C454.7 173.5 466.7 185.5 466.7 200.3C466.7 215.1 454.7 227.1 439.9 227.1C425.1 227.1 413.1 215.1 413.1 200.3zM542.8 227.5C541.1 191.6 532.9 159.8 506.6 133.6C480.4 107.4 448.6 99.2 412.7 97.4C375.7 95.3 264.8 95.3 227.8 97.4C192 99.1 160.2 107.3 133.9 133.5C107.6 159.7 99.5 191.5 97.7 227.4C95.6 264.4 95.6 375.3 97.7 412.3C99.4 448.2 107.6 480 133.9 506.2C160.2 532.4 191.9 540.6 227.8 542.4C264.8 544.5 375.7 544.5 412.7 542.4C448.6 540.7 480.4 532.5 506.6 506.2C532.8 480 541 448.2 542.8 412.3C544.9 375.3 544.9 264.5 542.8 227.5zM495 452C487.2 471.6 472.1 486.7 452.4 494.6C422.9 506.3 352.9 503.6 320.3 503.6C287.7 503.6 217.6 506.2 188.2 494.6C168.6 486.8 153.5 471.7 145.6 452C133.9 422.5 136.6 352.5 136.6 319.9C136.6 287.3 134 217.2 145.6 187.8C153.4 168.2 168.5 153.1 188.2 145.2C217.7 133.5 287.7 136.2 320.3 136.2C352.9 136.2 423 133.6 452.4 145.2C472 153 487.1 168.1 495 187.8C506.7 217.3 504 287.3 504 319.9C504 352.5 506.7 422.6 495 452z"/></svg>
<svg class="glyph" xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 640 640"><!--!Font Awesome Free v7.2.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M581.7 188.1C575.5 164.4 556.9 145.8 533.4 139.5C490.9 128 320.1 128 320.1 128C320.1 128 149.3 128 106.7 139.5C83.2 145.8 64.7 164.4 58.4 188.1C47 231 47 320.4 47 320.4C47 320.4 47 409.8 58.4 452.7C64.7 476.3 83.2 494.2 106.7 500.5C149.3 512 320.1 512 320.1 512C320.1 512 490.9 512 533.5 500.5C557 494.2 575.5 476.3 581.8 452.7C593.2 409.8 593.2 320.4 593.2 320.4C593.2 320.4 593.2 231 581.8 188.1zM264.2 401.6L264.2 239.2L406.9 320.4L264.2 401.6z"/></svg>
</div>
</footer>


</body>

</html>