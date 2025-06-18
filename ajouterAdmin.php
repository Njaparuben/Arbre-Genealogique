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

<div class="container col-md-12 col-sm-12 col-xs-12" style=" box-shadow: 1px 1px 3px 3px #d5d5d5;padding-top: 10px; margin-bottom:10px;  ">
            <fieldset>
                <legend><div class="btn  btn-primary">Creer un administrateur de famille</div> </legend>

                <div class="form-group">
                    <label for="">nom de l'administrateur</label><span id="indiqueObligatoire">*</span>
                    <input type="text" id="nomAdmin" class="form-control" placeholder="entrez le nom">
                </div>


                <div class="form-group">
                    <label for="">Prènom de l'administrateur</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" id="prenomAdmin" placeholder="Entrez le prenom">
                </div>

                
                <div class="form-group">
                    <label for="">mumero de l'administrateur</label><span id="indiqueObligatoire">*</span>
                    <input type="number" class="form-control" id="numeroAdmin" placeholder="Entrez le numero">
                </div>

                <div class="form-group">
                    <label for="">login de l'administrateur</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" id="loginAdmin" placeholder="Entrez le nom d'utilisateur">
                </div>

                <div class="form-group">
                    <label for="">mot de passe</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" id="passwordAdmin" placeholder="saisissez le mot de mot de passe">
                </div>


                <div id="afficheAlertadmin"></div>

                <div style="float:right; padding-bottom:15px;">
                    <button class="btn btn-danger" id="btnRenitialiserAdmin">Renitialiser</button>
                    <button class="btn btn-primary" id="btnCreationAdminitrateur">Creer administrateur</button>
                </div>
            </fieldset>
            
        </div>

    
</body>
</html>