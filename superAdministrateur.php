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
   
    <div class="col-md-12 col-sm-12 col-xs-12">


    
        <div class="container col-md-12 col-sm-12 col-xs-12" style=" box-shadow: 1px 1px 3px 3px #d5d5d5;padding-top: 10px; margin-bottom:10px; ">
            <fieldset>
                <legend><div class="btn btn-primary">Creation d'une famille</div></legend>

                <div class="form-group">
                    <label for="">Nom de la famille</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" id="nomFamille" placeholder="Entrez le nom">
                </div>

                <div class="form-group">
                    <label for="">Numero du responsable de la famille</label><span id="indiqueObligatoire">*</span>
                    <input type="number" class="form-control" id="numeroFamille" placeholder="Entrez le numero">
                </div>

                <div class="form-group">
                    <label for="">login de la famille</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" id="loginFamille" placeholder="Entrez l'identifiant">
                </div>

                <div class="form-group">
                    <label for="">Mot de passe de la famille</label><span id="indiqueObligatoire">*</span>
                    <input type="password" class="form-control" id="passwordFamille" placeholder="saisissez le mot de mot de passe">
                </div>

                <div class="form-group">
                    <label for="">nom d'utilisateur des sms</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" id="usersms"placeholder="Entrez le nom d'utilisteur sms">
                </div>

                <div class="form-group">
                    <label for="">Mot de passe des sms</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" id="passwordsms" placeholder="saisissez le mot de mot de passe ">
                </div>


                <div id="afficheAlert"></div>

                <div style="float:right; padding-bottom:15px;">
                    <button class="btn btn-danger" id="renitialiserCreationFamille">Renitialiser</button>
                    <button class="btn btn-primary" id="btn_creationFamille">Creer Famille</button>
                </div>
            </fieldset>
        </div>





        <div class="container col-md-12 col-sm-12 col-xs-12" style=" box-shadow: 1px 1px 3px 3px #d5d5d5;padding-top: 10px; margin-bottom:10px;  ">
            <fieldset>
                <legend><div class="btn  btn-primary">Creer un administrateur de famille</div> </legend>

                <div class="form-group">
                    <label for="">nom de l'administrateur</label><span id="indiqueObligatoire">*</span>
                    <input type="text" id="nomAdmin" class="form-control" placeholder="entrez le nom ">
                </div>


                <div class="form-group">
                    <label for="">Prènom de l'administrateur</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" id="prenomAdmin" placeholder="entrez le prenom ">
                </div>

                <div class="form-group">
                    <label for="">Famille a administrer</label><span id="indiqueObligatoire">*</span>
                    <select name="" id="AffichelisteFamille" class="form-control" >
                       
                        
                    </select>
                </div>
                <div class="form-group">
                    <label for="">mumero de l'administrateur</label><span id="indiqueObligatoire">*</span>
                    <input type="number" class="form-control" id="numeroAdmin"placeholder="entrez le numero">
                </div>

                <div class="form-group">
                    <label for="">login de l'administrateur</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" id="loginAdmin" placeholder="saisissez l'identifiant">
                </div>

                <div class="form-group">
                    <label for="">mot de passe</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" id="passwordAdmin" placeholder="saisissez le mot de mot de passe ">
                </div>


                <div id="afficheAlertadmin"></div>

                <div style="float:right; padding-bottom:15px;">
                    <button class="btn btn-danger" id="btnRenitialiserAdmin">Renitialiser</button>
                    <button class="btn btn-primary" id="btnCreationAdminitrateur">Creer administrateur</button>
                </div>
            </fieldset>
            
        </div>

    </div>
   
</body>
</html>