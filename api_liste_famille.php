<?php
    session_start();
    include "connexionBdSatique.php";
    include "connexionBdDynamique.php";
    
    

    $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
    $connectionBD = connectionBDDynamique($nomBD);



    /**
     * cette fonction me retourne le nombre de membre de la famille
     */
    function nbremembreFamille(){
        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);
        $nbre = 0 ;


        if (isset($_POST['saisi'])) {
            $saisiRecherche = $_POST['saisi'];// cette variable nous renseigne si la zonne de recherche a un element
            if (str_replace(" ","",$saisiRecherche)=="") {
                $requette = "Select count(*) as nbre from membre";
            }else{
                $requette = "Select count(*) as nbre from membre where nomMembre LIKE '%$saisiRecherche%' or prenomMembre  LIKE '%$saisiRecherche%'";
            }
        }else{

            $requette = "Select count(*) as nbre from membre";
        }
        
        $donnee = $connectionBD->query($requette);
        while ($resultat = $donnee->fetch()) {
            $nbre = $resultat['nbre'];
        }

        return $nbre;
    }


    /**
     * cette fonction me retourne le nombre conjoint
     */
    function nbremembreConjoint(){

        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);
        $nbre = 0 ;
        
        if (isset($_POST['saisi'])) {
            $saisiRecherche = $_POST['saisi'];// cette variable nous renseigne si la zonne de recherche a un element
            if (str_replace(" ","",$saisiRecherche)=="") {
                $requette = "Select count(*) as nbre from conjoint";
            }else{
                $requette = "Select count(*) as nbre from conjoint where nomConjoint  LIKE '%$saisiRecherche%' or prenomConjoint   LIKE '%$saisiRecherche%'";
            }
        }else{
        
        
            $requette = "Select count(*) as nbre from conjoint";
        }
        $donnee = $connectionBD->query($requette);
        while ($resultat = $donnee->fetch()) {
            $nbre = $resultat['nbre'];
        }

        return $nbre;
    }



    /**
     * ce programme nous permet de gerer l'affichage des membre dans le tableau
     */
    if (isset($_POST['liste_famille'])) {
        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);

        $limit = 20;

        if (isset($_POST['saisi'])) {
            $saisiRecherche = $_POST['saisi'];// cette variable nous renseigne si la zonne de recherche a un element
            if (str_replace(" ","",$saisiRecherche)=="") {
                $requette = "select idConjoint as id, sexeConjoint as sexe, photoConjoint as photo ,nomConjoint as nom,prenomConjoint as prenom ,numerotelephoneConjoint as numero ,codesecret as code, etat , etatDeces from conjoint 
                            union
                            select idMembre as id, sexeMembre as sexe ,photo as photo ,nomMembre as nom, prenomMembre as prenom,numerotelephone as numero,codesecret as code, etat ,etatDeces from membre 
                            order by nom  limit 0,$limit";
            }else{
                $requette = "select idConjoint as id, sexeConjoint as sexe, photoConjoint as photo ,nomConjoint as nom,prenomConjoint as prenom ,numerotelephoneConjoint as numero ,codesecret as code,etat,etatDeces from conjoint where nomConjoint LIKE '%$saisiRecherche%' or prenomConjoint  LIKE '%$saisiRecherche%'
                            union
                            select idMembre as id, sexeMembre as sexe ,photo as photo ,nomMembre as nom, prenomMembre as prenom,numerotelephone as numero,codesecret as code, etat, etatDeces from membre where nomMembre LIKE '%$saisiRecherche%' or prenomMembre  LIKE '%$saisiRecherche%'
                            order by nom  limit 0,$limit";
            }
        }else{
        
        
            $requette = "select idConjoint as id, sexeConjoint as sexe, photoConjoint as photo ,nomConjoint as nom,prenomConjoint as prenom ,numerotelephoneConjoint as numero ,codesecret as code,etat,etatDeces from conjoint 
                                union
                                select idMembre as id, sexeMembre as sexe ,photo as photo ,nomMembre as nom, prenomMembre as prenom,numerotelephone as numero,codesecret as code,etat,etatDeces from membre 
                                order by nom  limit 0,$limit";
        }
        
        $donnee = $connectionBD->query($requette);
        echo'
            <table class="table">
                <thead>
                    <tr>
                        <th>photo</th>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Numero</th>
                        <th>code secret</th>
                        <th>Etat</th>
                        <th>Vivant</th>
                    </tr>
                </thead>
        ';
        while ($resultat = $donnee->fetch()) {
            $id = $resultat['id'];
            $photo = $resultat['photo'];
            $nom = $resultat['nom'];
            $prenom = $resultat['prenom'];
            $numero = $resultat['numero'];
            $codesecret = $resultat['code'];
            $sexe = $resultat['sexe'];
            $etat = $resultat['etat'];
            $etatDeces = $resultat['etatDeces'];
            if ($photo == "aucun") {
                if ($sexe == "Homme") {
                    $photo = "avatar-homme.png";
                }else{
                    $photo = "avatar-femme.png";
                }
            }

            if($etat==1){
                $etatMembre = "<span class=' button button-danger glyphicon glyphicon-ok-sign' style='color:green; '> </span>";
            }else{
                $etatMembre = "<span class=' glyphicon glyphicon-remove-sign' style='color:red; '> </span>";
            }

            $etatMembreDeces = "";
            if($etatDeces==0){
                $etatMembreDeces = "<span class=' button button-danger glyphicon glyphicon-ok-sign' style='color:green; '> </span>";
            }else{
                $etatMembreDeces = "<span class=' glyphicon glyphicon-remove-sign' style='color:red; '> </span>";
            }
            echo"
                <tr code='$codesecret' id='ligneMembre' class='clickable-row'>
                    <td><img src='images/$photo' style='border-radius:50%; width:50px; height: 50px;'></td>
                    <td>$nom </td>
                    <td>$prenom</td>
                    <td>$numero</td>
                    <td>$codesecret </td>
                    <td>$etatMembre</td>
                    <td>$etatMembreDeces</td>
                </tr>
            ";
            
        }

        echo'
            </table>
        ';
        
    }




    /**
     * Ce programme nous permet de gerer la pagination
     */
    if (isset($_POST['pagination'])) {
		
        $nbre = nbremembreConjoint()+nbremembreFamille();
		
		$blabla = ceil($nbre/20);
		for($i=1; $i<=$blabla; $i++){
			echo "
				<li><a href='#' page='$i' id='pageNum'>$i</a></li>
			";
		}

	}


    /**
     * Ce programme nous permet de reagir au click sur une pagination
     */
    if (isset($_POST['pageClick'])) {
        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);
        
        
		$numPage = $_POST['page_id'];
        $_SESSION['numpage']=$numPage;
		$limit = 20;
		$start = ($numPage * $limit) - $limit;


        if (isset($_POST['saisi'])) {
            $saisiRecherche = $_POST['saisi'];// cette variable nous renseigne si la zonne de recherche a un element
            if (str_replace(" ","",$saisiRecherche)=="") {
                $requette = "select etat, etatDeces, idConjoint as id, sexeConjoint as sexe, photoConjoint as photo ,nomConjoint as nom,prenomConjoint as prenom ,numerotelephoneConjoint as numero ,codesecret as code from conjoint 
                            union
                            select etat,etatDeces, idMembre as id, sexeMembre as sexe ,photo as photo ,nomMembre as nom, prenomMembre as prenom,numerotelephone as numero,codesecret as code from membre 
                            order by nom limit $start,$limit";
            }else{
                $requette = "select etat,etatDeces, idConjoint as id, sexeConjoint as sexe, photoConjoint as photo ,nomConjoint as nom,prenomConjoint as prenom ,numerotelephoneConjoint as numero ,codesecret as code from conjoint where nomConjoint LIKE '%$saisiRecherche%' or prenomConjoint  LIKE '%$saisiRecherche%'
                            union
                            select etat,etatDeces, idMembre as id, sexeMembre as sexe ,photo as photo ,nomMembre as nom, prenomMembre as prenom,numerotelephone as numero,codesecret as code from membre where nomMembre LIKE '%$saisiRecherche%' or prenomMembre  LIKE '%$saisiRecherche%'
                            order by nom limit $start,$limit";
            }
        }else{
        
        
            $requette = "select etat,etatDeces, idConjoint as id, sexeConjoint as sexe, photoConjoint as photo ,nomConjoint as nom,prenomConjoint as prenom ,numerotelephoneConjoint as numero ,codesecret as code from conjoint 
                                union
                                select etat,etatDeces, idMembre as id, sexeMembre as sexe ,photo as photo ,nomMembre as nom, prenomMembre as prenom,numerotelephone as numero,codesecret as code from membre 
                                order by nom limit $start,$limit";
        }



		
		$donnee = $connectionBD->query($requette);
       
		echo'
            <table class="table">
                <thead>
                    <tr>
                        <th>photo</th>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Numero</th>
                        <th>code secret</th>
                        <th>Etat</th>
                        <th>Vivant</th>
                    </tr>
                </thead>
        ';
        while ($resultat = $donnee->fetch()) {
            $id = $resultat['id'];
            $photo = $resultat['photo'];
            $nom = $resultat['nom'];
            $prenom = $resultat['prenom'];
            $numero = $resultat['numero'];
            $codesecret = $resultat['code'];
            $sexe = $resultat['sexe'];
            $etat = $resultat['etat'];
            $etatDeces = $resultat['etatDeces'];
            if ($photo == "aucun") {
                if ($sexe == "Homme") {
                    $photo = "avatar-homme.png";
                }else{
                    $photo = "avatar-femme.png";
                }
            }

            if($etat==1){
                $etatMembre = "<span class=' button button-danger glyphicon glyphicon-ok-sign' style='color:green; '> </span>";
            }else{
                $etatMembre = "<span class=' glyphicon glyphicon-remove-sign' style='color:red; '> </span>";
            }

            $etatMembreDeces = "";
           if($etatDeces==0){
                $etatMembreDeces = "<span class=' button button-danger glyphicon glyphicon-ok-sign' style='color:green; '> </span>";
            }else{
                $etatMembreDeces = "<span class=' glyphicon glyphicon-remove-sign' style='color:red; '> </span>";
            }
            echo"
                <tr code='$codesecret' id='ligneMembre' class='clickable-row'>
                    <td><img src='images/$photo' style='border-radius:50%; width:50px; height: 50px;'></td>
                    <td>$nom </td>
                    <td>$prenom</td>
                    <td>$numero</td>
                    <td>$codesecret </td>
                    <td>$etatMembre</td>
                    <td>$etatMembreDeces</td>
                </tr>
            ";
            
        }

        echo'
            </table>
        ';

	}


    /**
     * ce programme nous permet de gerer le click sur une ligne d'un membre de la famille
     */

     if (isset($_POST['clickLigneMembre'])) {
        $codesecret = $_POST['codesecret'];

        $indice = explode("-",strtoupper($codesecret))[0];

        if ($indice=="MF") {
            $requette = "select etatDeces,NomPere ,NomMere , dateNaissance as date,emailDuMembre as email,autreNumeroTelephone as autrenumero,idMembre as id, sexeMembre as sexe ,photo as photo ,nomMembre as nom, 
            prenomMembre as prenom,numerotelephone as numero,codesecret as code from membre where codesecret ='$codesecret'";
        
            $donnee = $connectionBD->query($requette);
            while ($resultat = $donnee->fetch()) {
                $date = $resultat['date'];
                $email = $resultat['email'];
                $autrenumero = $resultat['autrenumero'];
                $id = $resultat['id'];
                $sexe = $resultat['sexe'];
                $photo = $resultat['photo'];
                $nom = $resultat['nom'];
                $prenom = $resultat['prenom'];
                $numero = $resultat['numero'];
                $code = $resultat['code'];
                $NomMere = $resultat['NomMere'];
                $NomPere = $resultat['NomPere'];
                $etatDeces = $resultat['etatDeces'];

                // mini programme pour voir le nom de la mere
                if (explode(".", $NomMere)[0]=="MF" || explode(".", $NomMere)[0]=="CJ" ) {
                    # code...
                
                    if (explode(".", $NomMere)[0]=="MF") {
                        $idM = explode(".", $NomMere)[1];
                        $requetteParentM = "select nomMembre as nom,prenomMembre as prenom  from membre where idMembre='$idM' ";
                    }
                    if (explode(".", $NomMere)[0]=="CJ") {
                        $idM = explode(".", $NomMere)[1];
                        $requetteParentM = "select nomConjoint as nom,prenomConjoint as prenom  from conjoint where idConjoint ='$idM' ";
                    }
                    $donneeParentM = $connectionBD->query($requetteParentM);
                    while ($resultatParentM = $donneeParentM->fetch()) {
                        $nameMaman = $resultatParentM['nom'];
                        $surmeMaman = $resultatParentM['prenom'];

                        $NomMere = $nameMaman." ".$surmeMaman;

                    }
                }



                //mini requette pour avoir le m=nom du pere
                if (explode(".", $NomPere)[0]=="MF" || explode(".", $NomPere)[0]=="CJ") {
                    # code...
                

                    if (explode(".", $NomPere)[0]=="MF") {
                        $idP = explode(".", $NomPere)[1];
                        $requetteParentP = "select nomMembre as nom,prenomMembre as prenom  from membre where idMembre='$idP' ";
                    }
                    if (explode(".", $NomPere)[0]=="CJ") {
                        $idP = explode(".", $NomPere)[1];
                        $requetteParentP = "select nomConjoint as nom,prenomConjoint as prenom  from conjoint where idConjoint ='$idP' ";
                    }
                    $donneeParentP = $connectionBD->query($requetteParentP);
                    while ($resultatParentP = $donneeParentP->fetch()) {
                        $namePapa = $resultatParentP['nom'];
                        $surmePapa = $resultatParentP['prenom'];

                        $NomPere = $namePapa." ".$surmePapa;

                    }
                }







                if ($code == $codesecret ) {
                    
            
                    echo'
                        
                    <!-- le titre de la popup --> 
                    <div class="modal-header"> 
                        <h4 class="modal-title" id="titrePopUp">Options
                        <!-- lla croix de fermeture de la popup --> 
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button> </h4>
                    </div> 
                    

                
                    <!-- le contenu HTML de la popup --> 
                    <div class="modal-body"> 
                        
                        
                        <div>


                            <!-- corps de la popup -->
                            <fieldset>

                                <div>
                                    <label> Nom:</label>'. $nom.'<br>
                                    <label> Prenom:</label>'.$prenom.'<br>
                                    <label> Date de naissance:</label>'.$date.'<br>
                                    <label> Sexe:</label>'.$sexe.'<br>
                                    <label> Numero de telephone:</label>'.$numero.'<br>
                                    <label> Code secret:</label>'.$code.'<br>
                                    <label> Autre numero telephone:</label>'.$autrenumero.'<br>
                                    <label> Sexe:</label>'.$sexe.'<br>
                                    <label>email:</label>'.$email.'<br>
                                    <label>Nom de la mere:</label>'.$NomMere.'</br>
                                    <label>Nom du père:</label>'.$NomPere.'</br>

                                </div>

                            </fieldset>

                        </div>
                        <!-- fin information   -->

                    </div>
                    
                    <!-- le pied de page de la popup --> 
                    <div class="modal-footer"> 
                            <div style="float: right; padding-bottom: 10px;">';

                            if (@$_SESSION['numpage']==null) {
                                $numPage =1;
                            }else{
                                @$numPage = $_SESSION['numpage'];
                            }
                            
                    echo'
                                <button class="btn btn-danger" id="suppressionMembre" numPage='.$numPage.' code = '.$code.' class="close" data-dismiss="modal" aria-hidden="true" >Supprimer</button>

                                <button class="btn btn-success" id="ValiderEnregistrement" numPage='.$numPage.' code = '.$code.' class="close" data-dismiss="modal" aria-hidden="true" >Valider l\'enregistrement</button>

                                <button class="btn btn-warning" id="validerDeces" numPage='.$numPage.' code = '.$code.' class="close" data-dismiss="modal" aria-hidden="true" >Signaler le décès</button>

                                <button class="btn btn-primary" id="annulerDeces" numPage='.$numPage.' code = '.$code.' class="close" data-dismiss="modal" aria-hidden="true" >Annuler un décès</button>


                                

                            </div>
                    </div> 
                    
                    ';

                }
            }
        
        }

        if ($indice == "CJ") {
            $requette = "select idMembre , dateNaissanceConjoint  as date, emailDuConjoint as email, autreNumeroTelephoneConjoint as autrenumero, idConjoint as id, sexeConjoint as sexe, photoConjoint as photo ,nomConjoint as nom,
            prenomConjoint as prenom ,numerotelephoneConjoint as numero ,codesecret as code from conjoint where codesecret ='$codesecret'";
        

            $donnee = $connectionBD->query($requette);
            while ($resultat = $donnee->fetch()) {
                $date = $resultat['date'];
                $email = $resultat['email'];
                $autrenumero = $resultat['autrenumero'];
                $id = $resultat['id'];
                $sexe = $resultat['sexe'];
                $photo = $resultat['photo'];
                $nom = $resultat['nom'];
                $prenom = $resultat['prenom'];
                $numero = $resultat['numero'];
                $code = $resultat['code'];
                $idMembre = $resultat['idMembre'];

                //Mini requette pour trouver comment s'appelle le conjoint
                $requetteConjoint = "select * from membre where idMembre='$idMembre' ";
                $donneeConj = $connectionBD->query($requetteConjoint);
                while ($resultatConjoint = $donneeConj->fetch()) {
                    $nomMembre  = $resultatConjoint['nomMembre'];
                    $prenomMembre = $resultatConjoint['prenomMembre'];


                }




                if ($code == $codesecret ) {
                    
            
                    echo'
                        
                    <!-- le titre de la popup --> 
                    <div class="modal-header"> 
                        <h4 class="modal-title" id="titrePopUp">Options
                        <!-- lla croix de fermeture de la popup --> 
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button> </h4>
                    </div> 
                    

                
                    <!-- le contenu HTML de la popup --> 
                    <div class="modal-body"> 
                        
                        
                        <div>


                            <!-- corps de la popup -->
                            <fieldset>

                                <div>
                                    <label> Nom:</label>'. $nom.'<br>
                                    <label> Prenom:</label>'.$prenom.'<br>
                                    <label> Date de naissance:</label>'.$date.'<br>
                                    <label> Sexe:</label>'.$sexe.'<br>
                                    <label> Numero de telephone:</label>'.$numero.'<br>
                                    <label> Code secret:</label>'.$code.'<br>
                                    <label> Autre numero telephone:</label>'.$autrenumero.'<br>
                                    <label> Sexe:</label>'.$sexe.'<br>
                                    <label>email:</label>'.$email.'<br>
                                    <label>Non conjoint : </label>'.$nomMembre.' '.$prenomMembre.'<br>

                                </div>

                            </fieldset>

                        </div>
                        <!-- fin information relatif au compte bancaire  -->

                    </div>
                    
                    <!-- le pied de page de la popup --> 
                    <div class="modal-footer"> 
                            <div style="float: right; padding-bottom: 10px;">';

                            if (@$_SESSION['numpage']==null) {
                                $numPage =1;
                            }else{
                                @$numPage = $_SESSION['numpage'];
                            }
                            
                    echo'
                                <button class="btn btn-danger" id="suppressionMembre" numPage='.$numPage.' code = '.$code.' class="close" data-dismiss="modal" aria-hidden="true" >Supprimer</button>

                                <button class="btn btn-success" id="ValiderEnregistrement" numPage='.$numPage.' code = '.$code.' class="close" data-dismiss="modal" aria-hidden="true" >Valider l\'enregistrement</button>
                                

                                <button class="btn btn-warning" id="validerDeces" numPage='.$numPage.' code = '.$code.' class="close" data-dismiss="modal" aria-hidden="true" >Signaler le décès</button>

                                <button class="btn btn-primary" id="annulerDeces" numPage='.$numPage.' code = '.$code.' class="close" data-dismiss="modal" aria-hidden="true" >Annuler un décès</button>
                            </div>
                    </div> 
                    
                    ';

                }
            }
        }
       
    }


    /**
     * Ce programme de supprimer un membre 
     */
    if (isset($_POST['suppressionMembre'])) {
        $codesecret = $_POST['codesecret'];

        $indice = explode("-",strtoupper($codesecret))[0];
        if ($indice == "MF") {
            $requette = "DELETE FROM `membre` WHERE `codesecret` = '$codesecret' ";
            $connectionBD->exec($requette);
        }

        if ($indice == "CJ") {
            $requette = "DELETE FROM `conjoint` WHERE `codesecret` = '$codesecret' ";
            $connectionBD->exec($requette);
        }

        echo"
            <div class='alert alert-success' id=''>
                <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                <span class='glyphicon glyphicon-ok'></span> <strong>Suppression ok!</strong> 
            </div>
            ";
        
    }

    


    /**
     * Ce programme permet de signaler un  deces 
     */
    if (isset($_POST['validerDeces'])) {
        $codesecret = $_POST['codesecret'];

        $indice = explode("-",strtoupper($codesecret))[0];
        if ($indice == "MF") {
            $requette = "UPDATE `membre` SET `etatDeces` = '1' WHERE `membre`.`codesecret` = '$codesecret';  ";
            $connectionBD->exec($requette);
        }

        if ($indice == "CJ") {
            $requette = "UPDATE `conjoint` SET `etatDeces` = '1' WHERE `conjoint`.`codesecret` = '$codesecret'; ";
            $connectionBD->exec($requette);
        }

        echo"
            <div class='alert alert-success' id=''>
                <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                <span class='glyphicon glyphicon-ok'></span> <strong>Décès signalé !</strong> 
            </div>
            ";
        
    }


    /**
     * Ce programme permet d'annuler un deces
     */
    if (isset($_POST['annulerDeces'])) {
        $codesecret = $_POST['codesecret'];

        $indice = explode("-",strtoupper($codesecret))[0];
        if ($indice == "MF") {
            $requette = "UPDATE `membre` SET `etatDeces` = '0' WHERE `membre`.`codesecret` = '$codesecret';  ";
            $connectionBD->exec($requette);
        }

        if ($indice == "CJ") {
            $requette = "UPDATE `conjoint` SET `etatDeces` = '0' WHERE `conjoint`.`codesecret` = '$codesecret'; ";
            $connectionBD->exec($requette);
        }

        echo"
            <div class='alert alert-success' id=''>
                <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                <span class='glyphicon glyphicon-ok'></span> <strong>Décès Annulé !</strong> 
            </div>
            ";
        
    }

     /**
     * Ce programme permet de signaler un deces
     */
    if (isset($_POST['ValiderEnregistrement'])) {
        $codesecret = $_POST['codesecret'];

        $indice = explode("-",strtoupper($codesecret))[0];
        if ($indice == "MF") {
            $requette = "UPDATE `membre` SET `etat` = '1' WHERE `membre`.`codesecret` = '$codesecret';  ";
            $connectionBD->exec($requette);
        }

        if ($indice == "CJ") {
            $requette = "UPDATE `conjoint` SET `etat` = '1' WHERE `conjoint`.`codesecret` = '$codesecret'; ";
            $connectionBD->exec($requette);
        }

        echo"
            <div class='alert alert-success' id=''>
                <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                <span class='glyphicon glyphicon-ok'></span> <strong>Activation du membre reussie</strong> 
            </div>
            ";
        
    }



?>