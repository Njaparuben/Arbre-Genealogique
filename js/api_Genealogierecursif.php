<?php
session_start();// inclusion de la session
include "connexionBdSatique.php";
include "connexionBdDynamique.php";
$nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
$connectionBD = connectionBDDynamique($nomBD);


    /**
     * Fonction qui retourne le nombre de conjoint retrouvé pour un membre de la famille 
     */
    function nbreconjoint($idmembre){
        $nbreconj=0;


        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);


        $requetteConjointbnre = "select count(*) as nbre from conjoint where idMembre ='$idmembre'";
        $donneeConjointnbre = $connectionBD->query($requetteConjointbnre);
        while ($resultatConjointnbre = $donneeConjointnbre->fetch()) {
            
            $nbreconj = $resultatConjointnbre['nbre'];


        }

        return $nbreconj;

    }

     /**
     * fonction qui prend un couple et retourne le nombre d'enfant.
     */
    function nbreenfantcouple($idpere,$idmere){

        $nbreEnfant = 0;

        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);

        $requetteEnf = "select count(*) as nbre from membre where NomPere ='$idpere' AND  NomMere ='$idmere'";
        $donneeEnf = $connectionBD->query($requetteEnf);
        while ($resultatEnf = $donneeEnf->fetch()) {
            $nbreEnfant=$resultatEnf['nbre'];
            
        }
        return $nbreEnfant;

    }


    /**
     * Ce programme me donne le nombre de genration existante dans la fammille 
     */
    function nbreGeneration(){
        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);


        $nbreGneration = 0;

        $requtteNbreGne = "select count(*) as nbre from generation ";
        $donneeNbreGne =  $connectionBD->query($requtteNbreGne);
        while ($resultatNbreGne = $donneeNbreGne->fetch()) {
            $nbreGneration = $resultatNbreGne['nbre'];
            
        }

        return $nbreGneration ;

    }
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type"content="text/html; charset=utf-8"/>
		<meta name="viewport"content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
		
		<link href="css/style.css"rel="stylesheet"type="text/css"/>
        <link rel="stylesheet" href="css/page.css"type="text/css"/>
	</head>
  
	<body>

    <?php
        include "navbar.php";
    ?>
    
  	<div style=" width: max-content;">
			<div class="">
				<div class="row">
					<div class="tree">
						<ul>
							<li> 

                                <?php

                                    $idpere = "";
                                    $idmere ="";
                                
                                    $requetteAncetre = "select * from membre where idGenration ='1' ";
                                    $donneeAncetre = $connectionBD->query($requetteAncetre);
                                    while ($resultatAncetre = $donneeAncetre->fetch()) {
                                        $idMembre = $resultatAncetre['idMembre'];
                                        $nomMembre  = $resultatAncetre['nomMembre'];
                                        $prenomMembre  = $resultatAncetre['prenomMembre'];
                                        $dateNaissance = $resultatAncetre['dateNaissance'];
                                        $numerotelephone   = $resultatAncetre['numerotelephone'];
                                        $autreNumeroTelephone  = $resultatAncetre['autreNumeroTelephone'];
                                        $emailDuMembre  = $resultatAncetre['emailDuMembre'];
                                        $photo  = $resultatAncetre['photo'];
                                        $professionMembre = $resultatAncetre['professionMembre'];
                                        $sexeMembre  = $resultatAncetre['sexeMembre'];
                                        $NomPere  = $resultatAncetre['NomPere'];
                                        $NomMere  = $resultatAncetre['NomMere'];
                                        $idGenration  = $resultatAncetre['idGenration'];
                                        $idFamille  = $resultatAncetre['idFamille'];

                                        
                                        if ($photo == "aucun") {
                                            if ($sexeMembre=="Homme") {
                                                $photo = "avatar-homme.png";
                                            }else{
                                                $photo = "avatar-femme.png";
                                            }
                                            
                                        }
                                        
                                        echo"
                                            <a href='#'><img src='images/$photo'><span>$nomMembre<br>$prenomMembre <br>$numerotelephone</span></a>
                                        ";

                                        if ($sexeMembre=="Homme") {
                                            $idpere = "MF.".$idMembre;
                                        }else{
                                            $idmere = "MF.".$idMembre;
                                        }
                                    }
                                ?>

                                <?php

                                    function arbre($idpere,$idmere){
                                        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
                                        $connectionBD = connectionBDDynamique($nomBD);

                                        $requtteM = "select * from membre where NomPere ='$idpere' AND NomMere='$idmere'";
                                        $donneeM = $connectionBD->query($requtteM);
                                        echo'
                                        
                                            <ul>
                                        ';
                                        while ($resultatM = $donneeM->fetch()) {
                                            $idMembre = $resultatM['idMembre'];
                                            $nomMembre  = $resultatM['nomMembre'];
                                            $prenomMembre  = $resultatM['prenomMembre'];
                                            $dateNaissance = $resultatM['dateNaissance'];
                                            $numerotelephone   = $resultatM['numerotelephone'];
                                            $autreNumeroTelephone  = $resultatM['autreNumeroTelephone'];
                                            $emailDuMembre  = $resultatM['emailDuMembre'];
                                            $photo  = $resultatM['photo'];
                                            $professionMembre = $resultatM['professionMembre'];
                                            $sexeMembre  = $resultatM['sexeMembre'];
                                            $NomPere  = $resultatM['NomPere'];
                                            $NomMere  = $resultatM['NomMere'];
                                            $idGenration  = $resultatM['idGenration'];
                                            $idFamille  = $resultatM['idFamille'];

                                            if ($photo == "aucun") {
                                                if ($sexeMembre=="Homme") {
                                                    $photo = "avatar-homme.png";
                                                }else{
                                                    $photo = "avatar-femme.png";
                                                }
                                                
                                            }

                                            echo'
                                                <li><a href="#"><img src="images/'.$photo.'"><span>'.$nomMembre.'<br>'.$prenomMembre.'<br>'.$numerotelephone.'</span></a>
                                            ';

                                            if ($sexeMembre == "Homme") {
                                                $idpere = "MF.".$idMembre;
                                            }else{
                                                $idmere = "MF.".$idMembre;
                                            }

                                            //je recherche le conjoint 

                                            if(nbreconjoint($idMembre)>=1){
                                                $requetteConjoint = "select * from conjoint where idMembre ='$idMembre' ";
                                                $donneeconj  = $connectionBD->query($requetteConjoint);
                                                while ($resultatConjoint = $donneeconj->fetch()) {
                                                    $idConjoint = $resultatConjoint['idConjoint'];
                                                    $nomConjoint  = $resultatConjoint['nomConjoint'];
                                                    $prenomConjoint  = $resultatConjoint['prenomConjoint'];
                                                    $dateNaissanceConjoint  = $resultatConjoint['dateNaissanceConjoint'];
                                                    $numerotelephoneConjoint  = $resultatConjoint['numerotelephoneConjoint'];
                                                    $autreNumeroTelephoneConjoint   = $resultatConjoint['autreNumeroTelephoneConjoint'];
                                                    $emailDuConjoint  = $resultatConjoint['emailDuConjoint'];
                                                    $photoConjoint  = $resultatConjoint['photoConjoint'];
                                                    $professionConjoint  = $resultatConjoint['professionConjoint'];
                                                    $sexeConjoint  = $resultatConjoint['sexeConjoint'];
                                                    $idMembre  = $resultatConjoint['idMembre'];
                                                    $idFamille  = $resultatConjoint['idFamille'];
                                                    if ($photoConjoint == "aucun") {
                                                        if ($sexeConjoint=="Homme") {
                                                            $photoConjoint = "avatar-homme.png";
                                                        }else{
                                                            $photoConjoint = "avatar-femme.png";
                                                        }
                                                        
                                                    }
                                                    echo'
                                                    <a href="#"><img src="images/'.$photoConjoint.'"><span>'.$nomConjoint.'<br>'.$prenomConjoint .'<br>'.$numerotelephoneConjoint.'</span></a>
                                                    ';
                                                    
                                                    if ($sexeConjoint == "Homme") {
                                                        $idpere = "CJ.".$idConjoint;
                                                    }else{
                                                        $idmere = "CJ.".$idConjoint;
                                                    }
                                                }
                                                arbre($idpere,$idmere);

                                                echo'
                                                   
                                                </li>
                                            ';
                                            }else{

                                                echo' 
                                                    </li>
                                                ';

                                            } 
                                        }

                                        echo"
                                            </ul>
                                        ";
                                    }

                                    arbre($idpere,$idmere);
                                ?>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
</body>
</html>