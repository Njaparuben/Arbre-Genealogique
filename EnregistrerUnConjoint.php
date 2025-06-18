<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="images/arbreGenealogique.jpg" />

    
</head>
<body>
    <?php
        include "navbar.php";
    ?>
<div  id="legend">AJOUTER UN CONJOINT(E)</div><br>

<div class="container" style=" box-shadow: 1px 1px 3px 3px #d5d5d5;padding-top: 10px; margin-bottom:30px">

        <fieldset>

            <legend><div class="btn btn-primary">Ajouter Un conjoint(e)</div></legend>
        
            <form action="page.php" method = "post" enctype="multipart/form-data" id="uploadFormConjoint">

                <div class="form-group">
                    <label for="">Nom du conjoint(e) </label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" name="nomConjoint" id="nomConjoint" placeholder="Entrez le nom">
                </div>

                <div class="form-group">
                    <label for="">Prenom du conjoint(e)</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" name="prenomConjoint" id="prenomConjoint" placeholder="Entrez le prenom">
                </div>

                <div class="form-group">
                    <label for="">date de naissance du conjoint(e)</label><span id="indiqueObligatoire">*</span>
                    <input type="date" class="form-control" name ="naissance" id="naissance">
                </div>


                <div class="form-group">
                    <label for="">Numero téléphonique du conjoint(e)</label>
                    <input type="number" class="form-control" name="numeroTelephonique" id="numeroTelephonique" placeholder="Entrez le numero">
                </div>

                <div class="form-group">
                    <label for="">autre Numero telephonique</label>
                    <input type="text" class="form-control" name="autreNumero" id="autreNumero" placeholder="Entrez le numero">
                </div>

                <div class="form-group">
                    <label for="">email du conjoint(e)</label>
                    <input type="email" class="form-control" name="emailConjoint" id="emailConjoint" placeholder="Entrez l'email">
                </div>

                <div class="form-group">

                    <label for="">Ajouter une photo</label>
                    <input type="file" class="form-control" id="photoConjoint" name="photoConjoint">

                </div>

                <div class="form-group">
                    <label for="">profession du conjoint(e)</label><span id="indiqueObligatoire">*</span>
                    <input type="text" class="form-control" name="professionConjoint" id="professionConjoint" placeholder="Entrez la profession">
                </div>


                <div class="form-group">
                    <label for="">Vous etes conjoint(e) de :</label> <span id="indiqueObligatoire">*</span>
                    <select name="listeMembre" id="listeMembre" class="form-control">
                        
                    </select>

                </div>

                <div class="form-group">
                    <label for="">sexe du conjoint(e)</label><span id="indiqueObligatoire">*</span><br>
                    <input type="radio" name="sexeConjoint"  value="Homme" checked="checked"> <label for=""> Homme</label> 
                    <input type="radio" name="sexeConjoint" value="Femme"> <label for=""> Femme</label> 
                </div>

                

                

                <div id="alert_ajout"></div>


                <div style="float:right; padding-bottom:15px;">

                    <!-- <button class="btn btn-danger">Renitialiser</button> -->
                    <!-- <button > </button> -->

                    <input type="reset" class="btn btn-danger" id="renitialiser" value="renitialiser">
                    <input type="submit" class="btn btn-primary" id="ajouterConjoint" value="Ajouter conjoint(e)">

                </div>

            </form>
        </fieldset>

    </div>
    
</body>
</html>