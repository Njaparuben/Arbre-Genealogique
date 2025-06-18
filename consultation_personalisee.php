<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="images/arbreGenealogique.jpg" />

    
</head>
<body class="container">
    <?php
        include "navbar.php";
    ?>

    <div style="box-shadow: 1px 1px 3px 3px #d5d5d5;padding-top: 10px; margin-bottom:30px" class="container">
        <div class="form-group">
            <label for="">Rechercher à partir d'un nom:</label>
            <input type="text" autocomplete="false" class="form-control" id="nom_membre" placeholder="Entrez le nom">
            <div id="resultat_recherche_automatique_nom_membre" class="container"></div>
            
        </div>
        <div style="float:right; margin-bottom:20px;">
            <button class="btn btn-danger">Annuler</button>
            <button class="btn btn-primary" id="rechercheInformation"> Rechercher</button>
        </div>
    </div>
    

    <div style="box-shadow: 1px 1px 3px 3px #d5d5d5;padding-top: 10px; margin-bottom:30px" class="container">
        <legend>Resultat de la recherche</legend>
        <div id="resultatSearch"></div>

        <div style="float:right; margin-bottom:20px;">
            <button class="btn btn-danger">Annuler</button>
           
        </div>
    </div>
</body>
</html>