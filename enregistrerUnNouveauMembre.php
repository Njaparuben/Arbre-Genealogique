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

    <div  id="legend">AJOUTER UN MEMBRE AYANT DEUX PARENTS</div><br>

    <div class="container" style=" box-shadow: 1px 1px 3px 3px #d5d5d5;padding-top: 10px; margin-bottom:30px">

        <fieldset>

            <legend><div class="btn btn-primary">Ajouter un nouveau membre</div></legend>
        


            <form action="page.php" method = "post" enctype="multipart/form-data" id="uploadForm">

                <div class="form-group">
                    <label for="">Nom du nouveau membre</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" name="nomMembre" id="nomMembre" placeholder="Entrez le nom">
                </div>

                <div class="form-group">
                    <label for="">Prenom du nouveau membre</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" name="prenomMembre" id="prenomMembre" placeholder="Entrez le prenom">
                </div>

                <div class="form-group">
                    <label for="">date de naissance du membre</label><span id="indiqueObligatoire">*</span>
                    <input type="date" class="form-control" name ="naissance" id="naissance" placeholder="selectionnez la date">
                </div>


                <div class="form-group">
                    <label for="">Numero téléphonique du membre</label>
                    <input type="number" class="form-control" name="numeroTelephonique" id="numeroTelephonique" placeholder="Entrez le numero">
                </div>

                <div class="form-group">
                    <label for="">autre Numero telephonique</label>
                    <input type="text" class="form-control" name="autreNumero" id="autreNumero" placeholder="Entrez le numero">
                </div>

                <div class="form-group">
                    <label for="">email du membre</label>
                    <input type="email" class="form-control" name="emailMembre" id="emailMembre" placeholder="Entrez votre email">
                </div>

                <div class="form-group">

                    <label for="">Ajouter une photo</label>
                    <input type="file" class="form-control" id="photoMembre" name="photoMembre" accept="image/png, image/jpeg" placeholder="photo ici">

                </div>

                <div class="form-group">
                    <label for="">profession du membre</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" name="professionMembre" id="professionMembre" placeholder="Entrez la profession">
                </div>

                <div class="form-group">
                    <label for="">sexe du membre</label><span id="indiqueObligatoire">*</span><br>
                    <input type="radio" name="sexeMenbre"  value="Homme" checked="checked"> <label for=""> Homme</label> 
                    <input type="radio" name="sexeMenbre" value="Femme"> <label for=""> Femme</label> 
                </div>


                <div class="form-group">
                    <label for="">Nom du père</label><span id="indiqueObligatoire" placeholder="Entrez le nom">*</span>
                    <select name="nompere" id="nompere" class="form-control" >
                        <option value=""></option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">Nom de la mère</label><span id="indiqueObligatoire" placeholder="Entrez le nom">*</span>
                    <select name="nommere" id="nommere" class="form-control">
                        <option value=""></option>
                    </select>
                </div>


                <div id="alert_ajout"></div>


                <div style="float:right; padding-bottom:15px;">

                    <!-- <button class="btn btn-danger">Renitialiser</button> -->
                    <!-- <button > </button> -->

                    <input type="reset" class="btn btn-danger" id="renitialiser" value="renitialiser">
                    <input type="submit" class="btn btn-primary" id="ajouterMenbre" value="Ajouter" >

                </div>

            </form>
        
        </fieldset>

    </div>






   
</body>
</html>