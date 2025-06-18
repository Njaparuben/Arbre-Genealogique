<?php

@session_start();
// $_SESSION['is_admin']=1;// cette variable session permet de savoir si cest un administrateur qui est connecte ou pas
// //creation des session  famille
// $_SESSION['idFamille'] = $resultat['idFamille'];
// $_SESSION['nomFamille'] = $resultat['nomFamille']
// $_SESSION['numeroResponsable'] = $resultat['numeroResponsable']
// $_SESSION['loginFamille'] = $resultat['loginFamille'];
// $_SESSION['passwordFamille']  = $resultat['passwordFamille'];
// $_SESSION['codesecret'] = $codesecret;//creation d'une session pour  sauvegarder le code secret 
// $_SESSION['numpage']=$numPage; pour memoriser les pagination
// $_SESSION['usersms'] = $resultat['usersms'];
// $_SESSION['passwordsms']= $resultat['passwordsms'];
// //fin famille

// //creation session administrateur
// $_SESSION['idAdministrateur'] = $resultat['idAdministrateur'];
// $_SESSION['nomAdmin'] = $resultat['nomAdmin'];
// $_SESSION['prenomAdmin'] = $resultat['prenomAdmin'];
// $_SESSION['idFamilleAdmin'] = $resultat['idFamilleAdmin'];
// $idFamille = $resultat['idFamilleAdmin'];
// $_SESSION['numeroAdmin'] = $resultat['numeroAdmin'];
// $_SESSION['loginadmin'] = $resultat['loginadmin'];
// $_SESSION['passwordadmin'] = $resultat['passwordadmin'];
// $_SESSION['codesecret'] = $codesecret;//creation d'une session pour  sauvegarder le code secret 
// $_SESSION['usersms'] = $resultat['usersms'];
// $_SESSION['passwordsms']= $resultat['passwordsms'];
// //fin


?>

<!DOCTYPE html>
<html>
<head>
	<title><strong>KWISHWETAKAMW BIAGNE BE SI YAMBHEU</strong></title>
	<link rel="stylesheet" type="text/css" href="bootstrap/bootstrap/dist/css/bootstrap.min.css">
	<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="css/page.css">
	<script type="text/javascript" src="bootstrap/bootstrap/dist/jquery.js"></script>
	<script type="text/javascript" src="bootstrap/bootstrap/dist/js/bootstrap.min.js"></script>
	<link rel="shortcut icon" type="image/x-icon" href="images/arbreGenealogique.jpg" />

	<!-- <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous"> -->

	
</head>
<body>
	<nav class="navbar navbar-inverse navbar-fixed-top">
		<div class="container">

			<div class="navbar-header">

				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#monmenu">
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>

				<!-- <a class="navbar-brand" href="enregistrerUnNouveauMembre.php"><img src="images/LogoGenealogie.png"  style="width:200px; height:29px;" alt=""></a> -->

				<?php
					$nom = $_SESSION['nomFamille'];
					$num = $_SESSION['numeroAdmin'];
					$nomAd = $_SESSION['nomAdmin'];
					$log = $_SESSION['loginadmin'];
					$pass = $_SESSION['passwordadmin'];
				?>
				<a class="navbar-brand" href="enregistrerUnNouveauMembre.php"><div style='color:white;'><?php echo"DYNASTIE KUITAMWA";?></div></a>

			</div>

			<div class="collapse navbar-collapse" id="monmenu">
				<ul class="nav navbar-nav" >
					
                    <li style="font-size: 1em;"><a  class="dropdown-toggle" data-toggle="dropdown" href="#">AJOUTER UNE PERSONNE <span class="glyphicon glyphicon-chevron-down"></span></a>

						<ul class="dropdown-menu">
							<li></li>
							<li id=""><a href="enregistrerUnNouveauMembre.php"><span class="glyphicon glyphicon-hand-right"> </span> Enregistrer un membre de la famille à deux parents</a></li>
							<li class="divider"></li>
							<li id=""><a href="enregistrerUnNouveauMembreAunParent.php"><span class="glyphicon glyphicon-hand-right"> </span> Enregistrer un membre de la famille à uniquement un parent</a></li>
							<li class="divider"></li>
							<li id=""><a href="EnregistrerUnConjoint.php"><span class="glyphicon glyphicon-hand-right"> </span> Enregistrer un conjoint(e)</a></li>
							<!-- <li class="divider"></li> -->
							
						</ul>
					</li>
					

					<li style="font-size: 1em;"><a  class="dropdown-toggle" data-toggle="dropdown" href="#">CONSULTER<span class="glyphicon glyphicon-chevron-down"></span></a>


						<ul class="dropdown-menu">
							<li></li>
							<li id="" data-toggle="modal" ><a href="consultation_personalisee.php"><span class="glyphicon glyphicon-hand-right" > </span>Effectuer une recherche</a></li>
							<li class="divider"></li>
							<li id="cable"><a href="api_Genealogierecursif.php"><span class="glyphicon glyphicon-hand-right"> </span>Afficher toute la genealogie</a></li>
							
							
						</ul>
					</li>

					


					


					<?php
					if ($_SESSION['is_admin']==1) {	
					?>
						<li style="font-size: 1em;"> <a class="dropdown-toggle" data-toggle="dropdown" href="#">ADMINISTRER<span class="glyphicon glyphicon-chevron-down"></span></a> 
							<ul class="dropdown-menu">
								<li></li>
								<li id=""><a href="administrateur.php"><span class="glyphicon glyphicon-hand-right"> </span> Enregistrer les membres de la première lignées</a></li>
								<li class="divider"></li>
								<li id=""><a href="DeleteMember.php"><span class="glyphicon glyphicon-hand-right"> </span> Lister les membres</a></li>
								<li class="divider"></li>
								<li id=""><a href="ajouterAdmin.php"><span class="glyphicon glyphicon-hand-right"> </span> Ajouter un administrateur</a></li>
								<li class="divider"></li>
								<li id=""><a href="diffusionInfo.php"><span class="glyphicon glyphicon-hand-right"> </span> Diffuser un message ou une information</a></li>
								
							</ul>
						</li>
					<?php
					}
					?>


					<?php
						if(($log=='ruben07') && ($pass=='ruben777') && ($_SESSION['is_admin']==1)){

					?>
						<li style="font-size: 0.9em;"> <a class="dropdown-toggle" data-toggle="dropdown" href="#">SUPERADMINISTREUR<span class="glyphicon glyphicon-chevron-down"></span></a> 
							<ul class="dropdown-menu">
								<li></li>
								<li id=""><a href="superAdministrateur.php"><span class="glyphicon glyphicon-hand-right"> </span> superAdministrateur</a></li>
								<li class="divider"></li>
							</u>
						</li>
					<?php
						}
					?>
					
				</ul>

				<ul class="nav navbar-nav navbar-right">

					<li style="font-size: 1em;"><a  class="dropdown-toggle" data-toggle="dropdown" href="#">Paramètre</a>
						<ul class="dropdown-menu">
							<li></li>
							<li id="" data-toggle="modal" data-target="#popupEditProfil" ><a href="#"><span class="glyphicon glyphicon-hand-right" > </span>Editer mon profil</a></li>
						</ul>
					</li>
					

					<?php
					if ($_SESSION['is_admin']==1) {	
					?>
						<li><a><?php echo "BIENVENUE cher Administrateur " .strtoupper($nomAd);  ?></a></li>
					<?php
					}else{
					?>
						<li><a><?php echo "Administrateur de la FAMILLE : Tamleu Simo-697977462";  ?></a></li>
					<?php
					}
					?>
				</ul>
			</div>
			
		</div>
		
	</nav><br><br>











	<!-- Debut du pop modal edification du compte  -->


    <div class="modal fade" id="popupEditProfil" tabindex="-1" role="dialog" aria-labelledby="titrePopUp" aria-hidden="true"> 
        
        <div class="modal-dialog"> 

        <div class="modal-content" id="zoneDynamiqueModal"> 
            
            <!-- le titre de la popup --> 
            <div class="modal-header"> 
                <h4 class="modal-title" id="titrePopUp">Authentification
                <!-- lla croix de fermeture de la popup --> 
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button> </h4>
            </div> 
            

        
            <!-- le contenu HTML de la popup --> 
            <div class="modal-body"> 
                
                
                <div>


                    <!-- Information relatif au client -->
                    <fieldset>

                        <div class="form-group">
                            <label>Entrez votre code secret<span id="indiqueObligatoire">*</span> </label>
                            <!-- <input type="text" id="banque" class="form-control"> -->
							<input type="text" class="form-control" id="codesecret" placeholder="saisissez votre code secret">
                        </div>

                    </fieldset>

                </div>
                <!-- fin information relatif au compte bancaire  -->

            </div>
            
            <!-- le pied de page de la popup --> 
            <div class="modal-footer"> 
                    <div style="float: right; padding-bottom: 10px;">
                        <button class="btn btn-danger" id="annulerAuthentification" class="close" data-dismiss="modal" aria-hidden="true" >Annuler</button>
                        <buttoon  class="btn btn-primary" id="authentifierMembre"  >Continuer</button>

                    </div>
            </div> 

        </div> 

        </div> 

    </div><br><br>

  
  <!-- Fin du pop modal  creation compte banque-->










  


	

	<script type="text/javascript" src="js/page.js"></script>
	<!-- <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script> -->
</body>
</html>