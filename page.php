<?php
    session_start();
    include "connexionBdSatique.php";
    include "connexionBdDynamique.php";
    


     /**
     * Ce programme nous permet d'authentifier un visiteur sur le site 
     */
    if(isset($_POST['authentificationVisiteur'])){
      
        $login = $_POST['login'];
        $password = $_POST['password'];
        $administrateur = $_POST['admin'];
        $reuissiteAuth = 0;
        if(str_replace(" ","",$login)!="" && str_replace(" ","",$password)!=""){

        
            if($administrateur==1){
                $requette = "select * from administrateur where loginadmin='$login' AND passwordadmin ='$password'";
                $donnee = $connectionS->query($requette);
                while($resultat = $donnee->fetch()){
                    if($resultat['loginadmin']==$login && $resultat['passwordadmin']==$password){

                        //creation session administrateur
                        $_SESSION['is_admin']=1;// cette variable session permet de savoir si cest un administrateur qui est connecte ou pas
                        $_SESSION['idAdministrateur'] = $resultat['idAdministrateur'];
                        $_SESSION['nomAdmin'] = $resultat['nomAdmin'];
                        $_SESSION['prenomAdmin'] = $resultat['prenomAdmin'];
                        $_SESSION['idFamilleAdmin'] = $resultat['idFamilleAdmin'];
                        $idFamille = $resultat['idFamilleAdmin'];
                        $_SESSION['numeroAdmin'] = $resultat['numeroAdmin'];
                        $_SESSION['loginadmin'] = $resultat['loginadmin'];
                        $_SESSION['passwordadmin'] = $resultat['passwordadmin'];
                        //fin

                        //parcours pour recuperer les informations de la famille correspondante a la famille de l'aministrateur

                        $requetteF = "select * from famille where idFamille ='$idFamille'";
                        $donneeF = $connectionS->query($requetteF);
                        while($resultatF = $donneeF->fetch()){
                            if($resultatF['idFamille']==$idFamille){

                                //creation des session 
                                $_SESSION['idFamille'] = $resultatF['idFamille'];
                                $_SESSION['nomFamille'] = $resultatF['nomFamille'];
                                $_SESSION['numeroResponsable'] = $resultatF['numeroResponsable'];
                                $_SESSION['loginFamille'] = $resultatF['loginFamille'];
                                $_SESSION['passwordFamille']  = $resultatF['passwordFamille'];
                                $_SESSION['usersms'] = $resultatF['usersms'];
                                $_SESSION['passwordsms']= $resultatF['passwordsms'];
                                //fin

                               break;
                            }
                        }

                        $reuissiteAuth=1;
                        echo"enregistrerUnNouveauMembre.php";
                        
                        break;
                    }
                }
            }


            if($administrateur==0){
                $requette = "select * from famille where loginFamille ='$login' AND passwordFamille  ='$password'";
                $donnee = $connectionS->query($requette);
                while($resultat = $donnee->fetch()){
                    if($resultat['loginFamille']==$login && $resultat['passwordFamille']==$password){

                        //creation des session 
                        $_SESSION['is_admin']=0;// cette variable session permet de savoir si cest un administrateur qui est connecte ou pas
                        $_SESSION['idFamille'] = $resultat['idFamille'];
                        $_SESSION['nomFamille'] = $resultat['nomFamille'];
                        $_SESSION['numeroResponsable'] = $resultat['numeroResponsable'];
                        $_SESSION['loginFamille'] = $resultat['loginFamille'];
                        $_SESSION['passwordFamille']  = $resultat['passwordFamille'];
                        $_SESSION['usersms'] = $resultat['usersms'];
                        $_SESSION['passwordsms']= $resultat['passwordsms'];
                        //fin

                        $reuissiteAuth=1;
                        echo"enregistrerUnNouveauMembre.php";
                        
                        break;
                    }
                }
            }


            if( $reuissiteAuth==0){
                echo"
                <div class='alert alert-danger' id=''>
                    <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                    <span class='glyphicon glyphicon-ok'></span> <strong>les access sont incorrects !</strong> 
                </div>
                ";
            }
        }else{
            echo"
                <div class='alert alert-warning' id=''>
                    <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                    <span class='glyphicon glyphicon-ok'></span> <strong>Remplir tous les champs !</strong> 
                </div>
                ";
        }
    }





    /**
     * Ce programme nous permet de creer une nouvelle famille
     */
    if(isset($_POST['creationFamille'])){
        $nomFamille = $_POST['nomFamille'];
        $numeroFamille = $_POST['numeroFamille'];
        $loginFamille = $_POST['loginFamille'];
        $passwordFamille = $_POST['passwordFamille'];
        $usersms = $_POST['usersms'];
        $passwordsms = $_POST['passwordsms'];

        // fabrication de la clé de la famille
        $datejour = date('d/m/Y');
		$hourJour = date('H:i:s');

		//identifiant sera au format : Jour-heure-minute-seconde-annee-idgestionnaire-mois
		$idenfiantFamille = explode("/",$datejour)[0].explode(":",$hourJour)[0].explode(":",$hourJour)[1].explode(":",$hourJour)[2].explode("/",$datejour)[2].explode("/",$datejour)[1];
		//fin de fabrication de la cle unique
    
        $nomDeLaBD = strtolower(str_replace(" ","",$nomFamille)."-".str_replace(" ","",$numeroFamille));// nom de la base de donnee de la famille 
        $connectionBD = connectionBDDynamique($nomDeLaBD);//test d'existance de la base de  donnee

        //mini programme interne de verification d'existance de la famille
        $existanceFamille = 0; // cette variable dit si la famille existe deja dans la base de donnee ou pas.
        $requetteVerification = "select * from famille where nomFamille='$nomFamille' AND numeroResponsable='$numeroFamille'";
        $donneeVerif = $connectionS->query($requetteVerification);
        while($resultatVerif = $donneeVerif->fetch()){
            if($resultatVerif['nomFamille']==$nomFamille && $resultatVerif['numeroResponsable']==$numeroFamille){
                    $existanceFamille=1;
            }

        }
        
        

        if(str_replace(" ","",$usersms)!="" && str_replace(" ","",$passwordsms)!="" && str_replace(" ","",$nomFamille)!="" && str_replace(" ","",$numeroFamille)!="" && str_replace(" ","",$loginFamille)!="" && str_replace(" ","",$passwordFamille)!=""){

            if($existanceFamille==0){
                $nomFamille = addslashes($nomFamille);
                $numeroFamille = addslashes($numeroFamille);
                $loginFamille = addslashes($loginFamille);
                $usersms = addslashes($usersms);
                $passwordFamille = addslashes($passwordFamille);
                $passwordsms = addslashes($passwordsms);

            
                if($connectionBD!=null){
                    $requette = "INSERT INTO `famille` (`idFamille`, `nomFamille`, `numeroResponsable`, `loginFamille`, `passwordFamille`,`usersms`,`passwordsms`) 
                    VALUES ('$idenfiantFamille', '$nomFamille', '$numeroFamille', '$loginFamille', '$passwordFamille','$usersms', '$passwordsms');";
                    $connectionS->exec($requette);

                    $requetteTableGeneration = "CREATE TABLE `generation` ( `idGeneration` INT NOT NULL AUTO_INCREMENT , `nomGeneration` VARCHAR(255) NOT NULL , `idFamille` INT NOT NULL , PRIMARY KEY (`idGeneration`)) ENGINE = MyISAM; ";
                    $connectionBD->exec($requetteTableGeneration);

                    $requetteTableMembre = "CREATE TABLE `membre` ( `idMembre` INT NOT NULL AUTO_INCREMENT , `nomMembre` VARCHAR(255) NOT NULL , `prenomMembre` VARCHAR(255) NOT NULL , `dateNaissance` DATE NOT NULL , `numerotelephone` VARCHAR(255) NOT NULL , `autreNumeroTelephone` VARCHAR(255) NOT NULL , `emailDuMembre` VARCHAR(255) NOT NULL , `photo` VARCHAR(255) NOT NULL , `professionMembre` VARCHAR(255) NOT NULL , `sexeMembre` VARCHAR(255) NOT NULL , `NomPere` VARCHAR(255) NOT NULL , `NomMere` VARCHAR(255) NOT NULL , `idGenration` INT NOT NULL , `idFamille` VARCHAR(255) NOT NULL,`codesecret` VARCHAR(255) NOT NULL , `etat` INT NOT NULL,`etatDeces` INT(11) NOT NULL DEFAULT '0', PRIMARY KEY (`idMembre`)) ENGINE = MyISAM; ";
                    $connectionBD->exec($requetteTableMembre);

                    $requetteTableConjoint ="CREATE TABLE `conjoint` ( `idConjoint` INT NOT NULL AUTO_INCREMENT , `nomConjoint` VARCHAR(255) NOT NULL , `prenomConjoint` VARCHAR(255) NOT NULL , `dateNaissanceConjoint` DATE NOT NULL , `numerotelephoneConjoint` VARCHAR(255) NOT NULL , `autreNumeroTelephoneConjoint` VARCHAR(255) NOT NULL , `emailDuConjoint` VARCHAR(255) NOT NULL , `photoConjoint` VARCHAR(255) NOT NULL , `professionConjoint` VARCHAR(255) NOT NULL , `sexeConjoint` VARCHAR(255) NOT NULL ,`idMembre` INT NOT NULL , `idFamille` VARCHAR(255) NOT NULL ,`codesecret` VARCHAR(255) NOT NULL,`etat` INT NOT NULL,`etatDeces` INT(11) NOT NULL DEFAULT '0', PRIMARY KEY (`idConjoint`)) ENGINE = MyISAM;";
                    $connectionBD->exec($requetteTableConjoint);
                    echo"

                    <script>
                        $('#nomFamille').val('');
                        $('#numeroFamille').val('');
                        $('#loginFamille').val('');
                        $('#passwordFamille').val('');
                        $('#usersms').val('');
                        $('#passwordsms').val('');
                    </script>
                    <div class='alert alert-success' id=''>
                        <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                        <span class='glyphicon glyphicon-ok'></span> <strong>Famille créée avec success !</strong> 
                    </div>
                    ";
                }else{


                    echo"
                        <div class='alert alert-warning' id=''>
                            <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                            <span class='glyphicon glyphicon-ok'></span> <strong>Risque d'erreur ! Creer dabort la base de donnee «" .$nomDeLaBD. "» avant de continuer </strong> 
                        </div>
                    ";
                }

            }else{

                echo"
                        <div class='alert alert-danger' id=''>
                            <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                            <span class='glyphicon glyphicon-ok'></span> <strong>Desolé! Cette famille existe deja .</strong> 
                        </div>
                    ";

            }
            

        }else{
            echo"
            <div class='alert alert-danger' id=''>
                <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                <span class='glyphicon glyphicon-ok'></span> <strong>Attention ! Remplir tous les champs ! </strong> 
            </div>
            ";
        }
    }


    /**
     * Ce programme nous permet de lister toute les famille 
     * de maniere a les inserer dans la liste des famille sur la rubrique creation d'une famille 
     */
    if(isset($_POST['listeFamille'])){
        $requette = "select * from famille";
        $donnee = $connectionS->query($requette);
        while($resultat = $donnee->fetch()){
            $nomFamille = $resultat['nomFamille'];
            $idFamille =  $resultat['idFamille'];

            echo"
                <option value='$idFamille'>$nomFamille</option>
            ";
        }
    }


    /**
     * Ce programme nous permet de creer un nouveau administrateur
     */
    if(isset($_POST['ajouterUnAdministrateur'])){
        $nomAdmin = $_POST['nomAdmin'];
        $prenomAdmin = $_POST['prenomAdmin'];
        $numeroAdmin = $_POST['numeroAdmin'];
        $loginAdmin = $_POST['loginAdmin'];
        $passwordAdmin = $_POST['passwordAdmin'];

        if (isset($_POST['idFamille'])) {
            $idFamille = $_POST['idFamille'];
        }else{
            $idFamille = $_SESSION['idFamille'];
        }
        

        if(str_replace(" ","",$nomAdmin)!="" && str_replace(" ","",$prenomAdmin)!="" && str_replace(" ","",$idFamille) !=""
        && str_replace(" ","", $numeroAdmin)!="" && str_replace(" ","",$loginAdmin)!="" && str_replace(" ","",$passwordAdmin)!=""){

            $nomAdmin = addslashes($nomAdmin);
            $prenomAdmin = addslashes($prenomAdmin);
            $loginAdmin = addslashes($loginAdmin);
            $passwordAdmin = addslashes($passwordAdmin);
            

            $requette="INSERT INTO `administrateur` (`idAdministrateur`, `nomAdmin`, `prenomAdmin`, `idFamilleAdmin`, `numeroAdmin`, `loginadmin`, `passwordadmin`) 
            VALUES (NULL, '$nomAdmin', '$prenomAdmin', '$idFamille', '$numeroAdmin', '$loginAdmin', '$passwordAdmin');";
            $connectionS->exec($requette);

            echo"

                <script>
                    $('#nomAdmin').val('');
                    $('#prenomAdmin').val('');
                    $('#numeroAdmin').val('');
                    $('#loginAdmin').val('');
                    $('#passwordAdmin').val('');
                </script>
            <div class='alert alert-success' id=''>
                <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                <span class='glyphicon glyphicon-ok'></span> <strong>Administrateur créé avec success !</strong> 
            </div>
            ";
        }else{
            echo"
            <div class='alert alert-danger' id=''>
                <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                <span class='glyphicon glyphicon-ok'></span> <strong>Attention ! Remplir tous les champs ! </strong> 
            </div>
            ";
        }
    }





    /**
     * Ce programme nous permet de d'inserer un membre dans la base de donnnee 
     */
    if(is_array($_FILES) && isset($_POST['nomMembre'])) {
    // if(isset($_POST['ajoutMenbre'])){
       
        $target_file =  basename($_FILES["photoMembre"]["name"]);
        $extension = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        
        $nomMembre = $_POST['nomMembre'];
        $prenomMembre = $_POST['prenomMembre'];
        $naissance = $_POST['naissance'];
        $numeroTelephonique = $_POST['numeroTelephonique'];
        $autreNumero = $_POST['autreNumero'];
        $emailMembre = $_POST['emailMembre'];
        $photoMenbre = $_FILES['photoMembre']['name'];
        $professionMembre = $_POST['professionMembre'];
        $sexeMenbre = $_POST['sexeMenbre'];
        $type_file = $_FILES['photoMembre']['type'];
        

        $idgeneration = 0;

        $nompere = "aucun";
        $nommere = "aucun";

        $idFamille = $_SESSION['idFamille'];
        $file_type = "";
        

        if(str_replace(" ","",$nomMembre)!="" && str_replace(" ","",$sexeMenbre)!="" && str_replace(" ","",$professionMembre)!="" && str_replace(" ","",$prenomMembre)!="" && str_replace(" ","",$naissance)!=""){

            if(str_replace(" ","",$autreNumero)==""){
                $autreNumero = "aucun";
            }
            if(str_replace(" ","",$emailMembre)==""){
                $emailMembre = "aucun";
            }
           
            if(str_replace(" ","",$photoMenbre)==""){
                $photoMenbre="aucun";
                
            }else{
                $sourcePath = $_FILES['photoMembre']['tmp_name'];
                $targetPath = "images/".$_FILES['photoMembre']['name'];
                $file_type = $_FILES['photoMembre']['type'];
                if ($extension != "png" && $extension != "jpg" && $extension!="jpeg") {
                   
                }elseif ($extension == "png" || $extension == "jpg" || $extension=="jpeg"){
                    move_uploaded_file($sourcePath,$targetPath);
                }
                
            

            }

            if(str_replace(" ","",$numeroTelephonique)=="" ){
                $numeroTelephonique="aucun";
            }

            if(isset($_POST['nompere']) && isset( $_POST['nommere']) ){
                $nompere = $_POST['nompere'];
                $nommere = $_POST['nommere'];
            }
            
            //generation automatique du code secret sous le format "MF-NG181105"
            $dateDay = date("Y-m-d");
            $heureDay = date("H:i:s");
            $nameFamily =  $_SESSION['nomFamille'];
            $codesecret ="MF-". strtoupper(substr($nameFamily,0,2)).explode("-",$dateDay)[2].explode(":",$heureDay)[0].explode(":",$heureDay)[1];


            $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
            $connectionBD = connectionBDDynamique($nomBD);

            /**
             *******************************Mini programme pour gerer la generation automatiquement
             */
            if(!isset($_POST['nompere']) && !isset( $_POST['nommere'])){
                $idgeneration = 1;
                $existanceGenration =0; // cette variable dit si la generation est deja cree ou pas 
                // verification si cette generation existe deja dans la base de donnnee 
                $requetteGeneration = "select * from generation where idGeneration='$idgeneration'";
                $donneeGeneration = $connectionBD->query($requetteGeneration);
                while($resultatGeneration = $donneeGeneration->fetch()){
                    if($resultatGeneration['idGeneration']==$idgeneration){
                        $existanceGenration = 1;
                    }
                }

                
                if($existanceGenration==0){
                    echo"$idFamille";

                    $nomGeneration = addslashes($nomGeneration);
                   
                

                    $nomGeneration = "generation-1";
                    echo"$nomGeneration";
                    $requetteInsertGeneration = "INSERT INTO `generation` (`idGeneration`, `nomGeneration`, `idFamille`) 
                    VALUES ('$idgeneration', '$nomGeneration', '$idFamille');";
                    $connectionBD->exec($requetteInsertGeneration);
                    echo"salut";
                }

            }



            if(isset($_POST['nompere']) && isset( $_POST['nommere'])){
                //je cherche a retouver de quelle generation est l'un des parents qui eest de la famille
                /**
                 * MF designe membre de la famille 
                 * CJ designe le conjoint
                 * on recherche le id du parent apparetenant a la famille;
                 */
                if(explode(".",$nompere)[0]=="MF"){
                    $idMembreParent = explode(".",$nompere)[1];
                    $requetteSelectGenerationParent = "select * from membre where idMembre='$idMembreParent' ";
                }
                if(explode(".",$nommere)[0]=="MF"){
                    $idMembreParent = explode(".",$nommere)[1];
                    $requetteSelectGenerationParent = "select * from membre where idMembre='$idMembreParent' ";
                }
                

                //on cherche a recuperer la generation d'un parent
                $donneeSelectGeneration = $connectionBD->query($requetteSelectGenerationParent);
                while ($resultatSelectGeneration = $donneeSelectGeneration->fetch()) {
                    if ($resultatSelectGeneration['idMembre']==$idMembreParent) {
                        $idgeneration = $resultatSelectGeneration['idGenration'];
                        break;
                    }
                }


                $idgeneration = $idgeneration+1;
                $existanceGenration =0; // cette variable dit si la generation est deja cree ou pas 
                // verification si cette generation existe deja dans la base de donnnee 
                $requetteGeneration = "select * from generation where idGeneration='$idgeneration'";
                $donneeGeneration = $connectionBD->query($requetteGeneration);
                while($resultatGeneration = $donneeGeneration->fetch()){
                    if($resultatGeneration['idGeneration']==$idgeneration){
                        $existanceGenration = 1;
                    }
                }

                // creation d ela nouvelle generation
                if($existanceGenration==0){
                    $nomGeneration = "generation-".$idgeneration;
                    $requetteInsertGeneration = "INSERT INTO `generation` (`idGeneration`, `nomGeneration`, `idFamille`) VALUES ('$idgeneration', '$nomGeneration', '$idFamille');";
                    $connectionBD->exec($requetteInsertGeneration);
                }



            }


            $nomMembre = addslashes($nomMembre);
            $prenomMembre = addslashes($prenomMembre);
            $emailMembre = addslashes($emailMembre);
            $photoMenbre = addslashes($photoMenbre);
            $professionMembre = addslashes($professionMembre);
        
            
            if ($photoMenbre=="aucun") {
                $requette = "INSERT INTO `membre` (`idMembre`, `nomMembre`, `prenomMembre`, `dateNaissance`, `numerotelephone`, `autreNumeroTelephone`, `emailDuMembre`, `photo`, `professionMembre`, `sexeMembre`, `NomPere`, `NomMere`, `idGenration`, `idFamille`,`codesecret`,`etat`) 
                VALUES (NULL, '$nomMembre', '$prenomMembre', '$naissance', '$numeroTelephonique', '$autreNumero', '$emailMembre', '$photoMenbre', '$professionMembre', '$sexeMenbre', '$nompere', '$nommere', '$idgeneration', '$idFamille','$codesecret',0);";
                $connectionBD->exec($requette);


                echo"
                <div class='alert alert-success' id=''>
                    <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                    <span class='glyphicon glyphicon-ok'></span> <strong>Membre bien ajouté ! </strong> 
                </div>
                <script>
                    $('#nomMembre').val('');
                    $('#prenomMembre').val('');
                    $('#naissance').val('');
                    $('#numeroTelephonique').val('');
                    $('#autreNumero').val('');
                    $('#emailMembre').val('');
                    $('#photoMembre').val('');
                    $('#professionMembre').val('');
                </script>
                ";
            }else{
               
                $nomMembre = addslashes($nomMembre);
                $prenomMembre = addslashes($prenomMembre);
                $emailMembre = addslashes($emailMembre);
                $photoMenbre = addslashes($photoMenbre);
                $professionMembre = addslashes($professionMembre);

                if ($extension != "png" && $extension != "jpg" && $extension!="jpeg") {
                    echo"
                    <div class='alert alert-danger' id=''>
                        <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                        <span class='glyphicon glyphicon-ok'></span> <strong>type de fichier incorrect ! </strong> 
                    </div>";
                }elseif ($extension == "png" || $extension == "jpg" || $extension=="jpeg"){
                    $requette = "INSERT INTO `membre` (`idMembre`, `nomMembre`, `prenomMembre`, `dateNaissance`, `numerotelephone`, `autreNumeroTelephone`, `emailDuMembre`, `photo`, `professionMembre`, `sexeMembre`, `NomPere`, `NomMere`, `idGenration`, `idFamille`,`codesecret`,`etat`) 
                    VALUES (NULL, '$nomMembre', '$prenomMembre', '$naissance', '$numeroTelephonique', '$autreNumero', '$emailMembre', '$photoMenbre', '$professionMembre', '$sexeMenbre', '$nompere', '$nommere', '$idgeneration', '$idFamille','$codesecret',0);";
                    $connectionBD->exec($requette);


                    echo"
                    <div class='alert alert-success' id=''>
                        <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                        <span class='glyphicon glyphicon-ok'></span> <strong>Membre bien ajouté ! </strong> 
                    </div>
                    <script>
                        $('#nomMembre').val('');
                        $('#prenomMembre').val('');
                        $('#naissance').val('');
                        $('#numeroTelephonique').val('');
                        $('#autreNumero').val('');
                        $('#emailMembre').val('');
                        $('#photoMembre').val('');
                        $('#professionMembre').val('');
                    </script>
                    ";

                }

            }
            

            
           
        }else{
            echo"
            <div class='alert alert-danger' id=''>
                <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                <span class='glyphicon glyphicon-ok'></span> <strong>Attention ! Remplir tous les champs obligatoire ! </strong> 
            </div>
            ";
        }
    }



    /**
     * Ce programme permet de lister tous les membres de la famille pour les proposer comme epoux ou epouse au conjoint
     */
    if(isset($_POST['listeMembreFamille'])){
        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);

        $dateActuelle = date("Y");
        $ageMinimm = 12;
        $dateMaximun = $dateActuelle-$ageMinimm;


        $requette = "select * from membre where NomPere <> 'aucun' AND NomMere <> 'aucun' AND etat='1' AND dateNaissance between '0001-01-01' AND '$dateMaximun-01-01' order by nomMembre ";
        $donnee = $connectionBD->query($requette);
        while($resultat = $donnee->fetch()){
            $idMembre= $resultat['idMembre'];
            $nomMembre = $resultat['nomMembre'];
            $prenomMembre = $resultat['prenomMembre'];

            echo"
                <option value='$idMembre'>$nomMembre $prenomMembre</option>
            ";
        }

    }

    /**
     * Ce programme permet de lister tous les maman de la famille
     */
    if(isset($_POST['listeMamanFamille'])){
        $dateActuelle = date("Y");
        $ageMinimm = 12;

        $dateMaximun = $dateActuelle-$ageMinimm;
        

        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);

        // declaration d'un tableau associatif pour dabort regrouper les valeur  afin de les ranger par ordre alphabetique
        $tableauMaman=[];

        //requette dans la table membre pour rechercher toutes les meres
        $requetteMembre = "select * from membre where sexeMembre ='Femme' AND dateNaissance between '0001-01-01' AND '$dateMaximun-01-01' AND etat='1'  ";
        $donneeMembre = $connectionBD->query($requetteMembre);
        while($resultatmembre = $donneeMembre->fetch()){
            $idMembre = "MF.".$resultatmembre['idMembre'];
            $nomMembre = $resultatmembre['nomMembre'];
            $prenomMembre = $resultatmembre['prenomMembre'];
            $tableauMaman[$idMembre]  = $nomMembre." ".$prenomMembre;

        }


        //requette dans la table conjoint pour lister toutes les meres
        $requetteConjoint = "select * from conjoint where sexeConjoint ='Femme'AND dateNaissanceConjoint between '0001-01-01' AND '$dateMaximun-01-01' AND etat='1'  ";
        $donneeConjoint = $connectionBD->query($requetteConjoint);
        while($resultatconjoint = $donneeConjoint->fetch()){
            $idConjoint = "CJ.".$resultatconjoint['idConjoint'];
            $nomConjoint  = $resultatconjoint['nomConjoint'];
            $prenomConjoint = $resultatconjoint['prenomConjoint'];

            $tableauMaman[$idConjoint]=$nomConjoint." ".$prenomConjoint;
        }

        natcasesort($tableauMaman);// ceci permet de trier le tableau dans l'ordre alphabetique
        
        foreach($tableauMaman as $key => $val){
            echo"
                <option value='$key'>$val</option>
            ";
        }


    }




    /**
     * Ce programme permet de lister tous les membre de la famille tous sexe confondue pouvant etre parent
     */
    if(isset($_POST['parentFamillialeUnique'])){
        $dateActuelle = date("Y");
        $ageMinimm = 12;

        $dateMaximun = $dateActuelle-$ageMinimm;
        

        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);

        

        //requette dans la table membre pour rechercher toutes les meres
        $requetteMembre = "select * from membre where  dateNaissance between '0001-01-01' AND '$dateMaximun-01-01' AND etat='1' order by nomMembre   ";
        $donneeMembre = $connectionBD->query($requetteMembre);
        while($resultatmembre = $donneeMembre->fetch()){
            $idMembre = "MF.".$resultatmembre['idMembre'];
            $nomMembre = $resultatmembre['nomMembre'];
            $prenomMembre = $resultatmembre['prenomMembre'];

            echo"
                <option value='$idMembre'>$nomMembre $prenomMembre</option>
            ";
           

        }

    }




     /**
     * Ce programme permet de lister tous les papa de la famille
     */
    if(isset($_POST['listePapaFamille'])){

        $dateActuelle = date("Y");
        $ageMinimm = 12;

        $dateMaximun = $dateActuelle-$ageMinimm;

        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);

        // declaration d'un tableau associatif pour dabort regrouper les valeur  afin de les ranger par ordre alphabetique
        $tableauPapa=[];

        //requette dans la table membre pour rechercher toutes les meres
        $requetteMembre = "select * from membre where sexeMembre ='Homme'  AND dateNaissance between '0001-01-01' AND '$dateMaximun-01-01' AND etat='1' ";
        $donneeMembre = $connectionBD->query($requetteMembre);
        while($resultatmembre = $donneeMembre->fetch()){
            $idMembre = "MF.".$resultatmembre['idMembre'];
            $nomMembre = $resultatmembre['nomMembre'];
            $prenomMembre = $resultatmembre['prenomMembre'];
            $tableauPapa[$idMembre]  = $nomMembre." ".$prenomMembre;

        }


        //requette dans la table conjoint pour lister toutes les meres
        $requetteConjoint = "select * from conjoint where sexeConjoint ='Homme' AND dateNaissanceConjoint between '0001-01-01' AND '$dateMaximun-01-01' AND etat='1' ";
        $donneeConjoint = $connectionBD->query($requetteConjoint);
        while($resultatconjoint = $donneeConjoint->fetch()){
            $idConjoint = "CJ.".$resultatconjoint['idConjoint'];
            $nomConjoint  = $resultatconjoint['nomConjoint'];
            $prenomConjoint = $resultatconjoint['prenomConjoint'];

            $tableauPapa[$idConjoint]=$nomConjoint." ".$prenomConjoint;
        }

        natcasesort($tableauPapa);//ceci nous permet de trier le tableau dans l'ordre alphabetique
        
        
        foreach($tableauPapa as $key => $val){
            echo"
                <option value='$key'>$val</option>
            ";
        }


    }



    /**
     * ce programme permet de faire l'auto completion lors de la saisie du nom du membre pendant la recherche 
     */
    if(isset($_POST['recherche_automatique_nom_membre'])){
        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);

        
        $valeursaisi = $_POST['valeursaisi'];
        if(str_replace(" ","",$valeursaisi) != ""){
            $requette = "Select etat, nomMembre as nom, prenomMembre as prenom, idMembre as id from membre where  etat='1' AND nomMembre LIKE '%$valeursaisi%' or prenomMembre  LIKE '%$valeursaisi% '
            UNION
            Select etat,nomConjoint as nom, prenomConjoint as prenom, idConjoint as id from conjoint where etat='1' AND nomConjoint LIKE '%$valeursaisi%' or prenomConjoint  LIKE '%$valeursaisi% '
            
            ORDER BY nom LIMIT 0,10
            ";
            $donnee = $connectionBD->query($requette);

            ?>
            <ul style="cursor:pointer; list-style-type: none;">
            <?php	
            while($resultat = $donnee->fetch()){
                $nomMembre  = $resultat['nom'];
                $prenomMembre  = $resultat['prenom'];

                ?>

                <li style="font-size: medium;margin-top: 10px; background-color:#f3f3f3; padding:10px;" onClick="selctionNomMembre('<?php echo $nomMembre.".".$prenomMembre ;?>');"><?php echo"<span class='glyphicon glyphicon-moins'></span> $nomMembre $prenomMembre";?></li>

                <?php
            }

            ?>
            </ul>

            <?php
        }else{
            echo"";
        }

    }
    //fin

    /**
     * ce programme nous permet simplement de rechercher une correspondance dans la base de donnne et d'afficher les information de la recherche au visiteur 
     * 
     */
    if(isset($_POST['rechercheInformation'])) {
        

        $nbreelt = 0; // designe le nombre d'element trouvé dans la base de donnnee
        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);

        $nomprenom = $_POST['nomprenom'];

        //je recupere le nom et le prenom situee dans la zonne de recherche 
        @$nom =  explode(".",$nomprenom)[0];
        @$prenom = explode(".",$nomprenom)[1];

        // je recherche si les infromatioin sont dans la table conjoint 
        $requette = "select count(*) as nbre from conjoint where nomConjoint ='$nom' AND prenomConjoint ='$prenom' AND etat='1'";
        $donnee = $connectionBD->query($requette);
        while ($resultat = $donnee->fetch()) {
            $nbreelt = $resultat['nbre'];
        }

        
        if ($nbreelt==1) {
            //on a trouvee la personnne dans la table conjoint

            //on recherche les imformation de la personne dans la table conjoint 
           

            $requetteSearch = "select * from conjoint where nomConjoint ='$nom' AND prenomConjoint ='$prenom'";
            $donneeSearch = $connectionBD->query($requetteSearch);
            while ($resultatsearch = $donneeSearch->fetch()) {

                //recuperation des information sur le conjoints
                $idConjoint = $resultatsearch['idConjoint'];

                $nomConjoint  = $resultatsearch['nomConjoint'];
                $prenomConjoint  = $resultatsearch['prenomConjoint'];

                $dateNaissanceConjoint  = $resultatsearch['dateNaissanceConjoint'];
                $numerotelephoneConjoint = $resultatsearch['numerotelephoneConjoint'];
                $autreNumeroTelephoneConjoint = $resultatsearch['autreNumeroTelephoneConjoint'];
                $emailDuConjoint  = $resultatsearch['emailDuConjoint'];

                $photoConjoint  = $resultatsearch['photoConjoint'];
                $professionConjoint  = $resultatsearch['professionConjoint'];
                $sexeConjoint  = $resultatsearch['sexeConjoint'];

                $idMembre = $resultatsearch['idMembre'];
                $idFamille  = $resultatsearch['idFamille'];
                //fin


                if($photoConjoint=="aucun"){
                    if ($sexeConjoint=="Homme") {
                        $photoConjoint = "avatar-homme.png";
                    }else{
                        $photoConjoint = "avatar-femme.png";
                    }
                }
                // recuperation des information dans la table des membres .............ici cest pour savoir qui est l'epoux ou l'epouse ...........
                $requettemembre = "select * from membre where idMembre='$idMembre'";
                $donneemembre = $connectionBD->query($requettemembre);
                while ($resultatmembre = $donneemembre->fetch()) {
                    $idMembre = $resultatmembre['idMembre'];

                    $nomMembre  = $resultatmembre['nomMembre'];
                    $prenomMembre  = $resultatmembre['prenomMembre'];
                    $dateNaissance = $resultatmembre['dateNaissance'];

                    $numerotelephone  = $resultatmembre['numerotelephone'];
                    $autreNumeroTelephone  = $resultatmembre['autreNumeroTelephone'];
                    $emailDuMembre = $resultatmembre['emailDuMembre'];

                    $photo = $resultatmembre['photo'];
                    $professionMembre  = $resultatmembre['professionMembre'];
                    $sexeMembre  = $resultatmembre['sexeMembre'];

                    $NomPere  = $resultatmembre['NomPere'];
                    $NomMere  = $resultatmembre['NomMere'];
                    $idGenration  = $resultatmembre['idGenration'];
                    
                    $idFamille  = $resultatmembre['idFamille'];
                }
                //fin

                if($sexeConjoint=="Femme"){
                    echo"
                    <div class='col-md-12 col-sm-12 col-xs-12' style='margin-bottom:30px; '>
                        <img src='images/$photoConjoint' style='border-radius:50%; width:100px; height: 100px; text-align:center;'><br>
                        <div class='col-md-6 col-sm-6 col-xs-12'><br>
                            <legend>Information de votre cible</legend>
                            <label>La dame que vous recherchez s'appelle :</label> $nomConjoint <br>
                            <label> du prenom de  : </label>$prenomConjoint <br>
                            <label> c'est une  :</label>$sexeConjoint<br>
                            <label>née le :</label>$dateNaissanceConjoint <br>
                            <label> qui repond au :</label>$numerotelephoneConjoint <br>
                            <label>a pour email :</label>$emailDuConjoint<br>
                            <label>et exerce au quotidien la profession de :</label>$professionConjoint<br>
                            
                        </div>


                        <div class='col-md-6 col-sm-6 col-xs-12'><br>
                            <legend>Information sur le partenaire</legend>
                            <label>Elle a pour époux monsieur :</label> $nomMembre<br>
                            <label> du prenom de : </label>$prenomMembre<br>
                            <label>c'est un  :</label> $sexeMembre <br>
                            <label>née le :</label>$dateNaissance<br>
                            <label> qui repond au :</label>$numerotelephone<br> 
                            <label>a pour email :</label>$emailDuMembre<br>
                            <label> et exerce au quotidien la profession de :</label>$professionMembre<br>
                        
                        </div> <br>

                    </div>
                    <legend >Information sur les enfants du couple</legend>
                
                ";

                }

                if($sexeConjoint=="Homme"){
                    echo"
                    <div class='col-md-12 col-sm-12 col-xs-12' style='margin-bottom:30px; '>
                        <img src='images/$photoConjoint' style='border-radius:50%; width:100px; height: 100px; text-align:center;'><br>
                        <div class='col-md-6 col-sm-6 col-xs-12'><br>
                            <legend>Information de votre cible</legend>
                            <label>Le monsieur que vous recherchez s'appelle :</label> $nomConjoint <br>
                            <label> du prenom de  : </label>$prenomConjoint <br>
                            <label> c'est un  :</label>$sexeConjoint<br>
                            <label>née le :</label>$dateNaissanceConjoint <br>
                            <label> qui repond au :</label>$numerotelephoneConjoint <br>
                            <label>a pour email :</label>$emailDuConjoint<br>
                            <label>et exerce au quotidien la profession de :</label>$professionConjoint<br>
                            
                        </div>


                        <div class='col-md-6 col-sm-6 col-xs-12'><br>
                            <legend>Information sur le partenaire</legend>
                            <label>il a pour épouse madame :</label> $nomMembre<br>
                            <label> du prenom de : </label>$prenomMembre<br>
                            <label>c'est une  :</label> $sexeMembre <br>
                            <label>née le :</label>$dateNaissance<br>
                            <label> qui repond au :</label>$numerotelephone<br> 
                            <label>a pour email :</label>$emailDuMembre<br>
                            <label> et exerce au quotidien la profession de :</label>$professionMembre<br>
                        
                        </div> <br>
                   </div> 
                   <legend >Information sur les enfants du couple</legend>
                ";

                }

                
                //mini programme pour compter le nombre d'enfant
                $nbreEnfant=0;
                if($sexeConjoint=="Femme"){
                    $id = "CJ.".$idConjoint;
                    $requettenbreEnfant = "select count(*) as nbre from membre where NomMere ='$id' order by dateNaissance";
                }
                if($sexeConjoint=="Homme"){
                    $id = "CJ.".$idConjoint;
                    $requettenbreEnfant = "select count(*) as nbre from membre where NomPere  ='$id' order by dateNaissance";
                }
                
                $donneeNbreEnfant = $connectionBD->query($requettenbreEnfant);
                while ($resultatNbreEnfant = $donneeNbreEnfant->fetch()) {
                    $nbreEnfant = $resultatNbreEnfant['nbre'];
                }

                if($nbreEnfant>0){

                
                    //Maintenant il faut rechercher les enfants de la conjonte dans la famille 
                    if($sexeConjoint=="Femme"){
                        $id = "CJ.".$idConjoint;
                        $requetteenfant = "select * from membre where NomMere ='$id' order by dateNaissance";
                    }
                    if($sexeConjoint=="Homme"){
                        $id = "CJ.".$idConjoint;
                        $requetteenfant = "select * from membre where NomPere  ='$id' order by dateNaissance";
                    }
                
                    $donneenfant = $connectionBD->query($requetteenfant);

                    echo"
                        
                        <table class='table'>
                            <tr>
                                <th>photo enf</th>
                                <th>Nom enf.</th>
                                <th>prenom enf.</th>
                                <th>née le </th>
                                <th>sexe</th>
                                <th>profession</th>
                            </tr>
                        
                    ";

                    while ($resultatenfant = $donneenfant->fetch()) {
                        $idMembre = $resultatenfant['idMembre'];

                        $nomMembreenfant  = $resultatenfant['nomMembre'];
                        $prenomMembreenfant  = $resultatenfant['prenomMembre'];
                        $dateNaissanceenfant = $resultatenfant['dateNaissance'];

                        $numerotelephoneenfant  = $resultatenfant['numerotelephone'];
                        $autreNumeroTelephoneenfant  = $resultatenfant['autreNumeroTelephone'];
                        $emailDuMembreenfant = $resultatenfant['emailDuMembre'];

                        $photoenfant = $resultatenfant['photo'];
                        $professionMembreenfant  = $resultatenfant['professionMembre'];
                        $sexeMembreenfant  = $resultatenfant['sexeMembre'];

                        $NomPereenfant  = $resultatenfant['NomPere'];
                        $NomMereenfant  = $resultatenfant['NomMere'];
                        $idGenrationenfant  = $resultatenfant['idGenration'];
                        
                        $idFamilleenfant  = $resultatenfant['idFamille'];

                        if ($photoenfant == "aucun") {
                            if($sexeMembreenfant=="Femme"){
                                $photoenfant="avatar-femme.png";
                            }else{
                                $photoenfant="avatar-homme.png";
                            }
                        }

                        echo"
                            <tr>
                                <td><img src='images/$photoenfant' style='border-radius:50%; width:60px; height: 60px; text-align:center;'></td>
                                <td>$nomMembreenfant</td>
                                <td>$prenomMembreenfant</td>
                                <td>$dateNaissanceenfant</td>
                                <td>$sexeMembreenfant</td>
                                <td> $professionMembreenfant </td>
                            </tr>
                        ";
                    }
                    //fin
        
                }else{
                    echo"
                        <label>Aucun enfant pour le moment !</label>
                    ";
                }
            }
            echo"
            </table>
            ";
        }elseif($nbreelt==0){//sinon on le cherche dans la table membre 
            // je compte d'abort la presence du nombre d'element dans la table membre

            $requette = "select count(*) as nbre from membre where nomMembre  ='$nom' AND prenomMembre ='$prenom' AND etat='1'";
            $donnee = $connectionBD->query($requette);
            while ($resultat = $donnee->fetch()) {
                $nbreelt = $resultat['nbre'];
            }

            if($nbreelt==1){
                //alors cest present dans la table membre 
                // je recherche donc les information sur le membre en question
                $requetteInfoMembre = "select * from membre where nomMembre  ='$nom' AND prenomMembre ='$prenom'";
                $donneeInfoMembre = $connectionBD->query($requetteInfoMembre);
                while ($resultatInfoMembre = $donneeInfoMembre->fetch()) {

                    $idPersonneRecherche = $resultatInfoMembre['idMembre'];
                    $nompersonneRecherche  = $resultatInfoMembre['nomMembre'];
                    $prenompersonneRecherche = $resultatInfoMembre['prenomMembre'];
                    $dateNaissancepersonneRecherche = $resultatInfoMembre['dateNaissance'];

                    $numerotelephonepersonneRecherche  = $resultatInfoMembre['numerotelephone'];
                    $autreNumeroTelephonepersonneRecherche  = $resultatInfoMembre['autreNumeroTelephone'];
                    $emailDuMembrepersonneRecherche = $resultatInfoMembre['emailDuMembre'];

                    $photopersonneRecherche = $resultatInfoMembre['photo'];
                    $professionMembrepersonneRecherche  = $resultatInfoMembre['professionMembre'];
                    $sexeMembrepersonneRecherche  = $resultatInfoMembre['sexeMembre'];

                    $NomPerepersonneRecherche = $resultatInfoMembre['NomPere'];
                    $NomMerepersonneRecherche = $resultatInfoMembre['NomMere'];
                    $idGenrationpersonneRecherche = $resultatInfoMembre['idGenration'];
                    
                    $idFamillepersonneRecherche  = $resultatInfoMembre['idFamille'];

                    if ($photopersonneRecherche == "aucun") {
                        if($sexeMembrepersonneRecherche=="Femme"){
                            $photopersonneRecherche="avatar-femme.png";
                        }else{
                            $photopersonneRecherche="avatar-homme.png";
                        }
                    }

                    if ($sexeMembrepersonneRecherche=="Femme") {

                        echo"
                        <div class='col-md-12 col-sm-12 col-xs-12' style='margin-bottom:30px; '>
                            <img src='images/$photopersonneRecherche' style='border-radius:50%; width:100px; height: 100px; text-align:center;'><br>
                            <div class='col-md-6 col-sm-6 col-xs-12'><br>
                                <legend>Information de votre cible</legend>
                                <label>La dame que vous recherchez s'appelle :</label> $nompersonneRecherche <br>
                                <label> du prenom de  : </label>$prenompersonneRecherche <br>
                                <label> c'est une  :</label>$sexeMembrepersonneRecherche<br>
                                <label>née le :</label>$dateNaissancepersonneRecherche <br>
                                <label> qui repond au :</label>$numerotelephonepersonneRecherche <br>
                                <label>a pour email :</label>$emailDuMembrepersonneRecherche<br>
                                <label>et exerce au quotidien la profession de :</label>$professionMembrepersonneRecherche<br>
                                
                            </div>
                        ";
                    }

                    if ($sexeMembrepersonneRecherche == "Homme") {
                        echo"
                        <div class='col-md-12 col-sm-12 col-xs-12' style='margin-bottom:30px; '>
                            <img src='images/$photopersonneRecherche' style='border-radius:50%; width:100px; height: 100px; text-align:center;'><br>
                            <div class='col-md-6 col-sm-6 col-xs-12'><br>
                                <legend>Information de votre cible</legend>
                                <label>Le monsieur en question que vous recherchez s'appelle :</label> $nompersonneRecherche <br>
                                <label> du prenom de  : </label>$prenompersonneRecherche <br>
                                <label> c'est un  :</label>$sexeMembrepersonneRecherche<br>
                                <label>née le :</label>$dateNaissancepersonneRecherche <br>
                                <label> qui repond au :</label>$numerotelephonepersonneRecherche <br>
                                <label>a pour email :</label>$emailDuMembrepersonneRecherche<br>
                                <label>et exerce au quotidien la profession de :</label>$professionMembrepersonneRecherche<br>
                                
                            </div>
                        ";
                        
                    }


                    //je recherche si la personne a ou pas un ou plusieurs conjointe 
                    $nbreconjoint = 0;
                    $requetteCountNbreConjoint = "select count(*) as nbreconjoint from conjoint where  idMembre ='$idPersonneRecherche'";
                    $donneeNbreconjoint = $connectionBD->query($requetteCountNbreConjoint);
                    while ($resultatNbreConjoint = $donneeNbreconjoint->fetch()) {
                        $nbreconjoint =$resultatNbreConjoint['nbreconjoint']; 
                    }
                    //fin

                    if($nbreconjoint == 0){
                       

                        //je cherche les conjoints de la premiere lignee
                        if ($NomPerepersonneRecherche=="aucun" &&  $NomMerepersonneRecherche =="aucun") {
                            if ($sexeMembrepersonneRecherche == "Homme") {
                                $requetteconjLigne1 = "select * from membre where sexeMembre ='Femme' AND NomPere ='aucun' AND NomMere='aucun'";
                            }
                            if ($sexeMembrepersonneRecherche == "Femme") {
                                $requetteconjLigne1 = "select * from membre where sexeMembre ='Homme' AND NomPere ='aucun' AND NomMere='aucun'";
                            }

                            //mini programme pour compter le nbre de conjoint et conjointe du parent de la premiere lignee
                            if ($sexeMembrepersonneRecherche == "Homme") {
                                $requetteconjLigne1count = "select count(*) as nbre from membre where sexeMembre ='Femme' AND NomPere ='aucun' AND NomMere='aucun'";
                            }
                            if ($sexeMembrepersonneRecherche == "Femme") {
                                $requetteconjLigne1count = "select count(*) as nbre from membre where sexeMembre ='Homme' AND NomPere ='aucun' AND NomMere='aucun'";
                            }
                            $nbreconjointLigne1 = 0;
                            $donneeCountLigne1 = $connectionBD->query($requetteconjLigne1count);
                            while ($resultatcountLigne1 = $donneeCountLigne1->fetch()) {
                                $nbreconjointLigne1 = $resultatcountLigne1['nbre'];
                            }

                            
                            $donneeconjLigne1 = $connectionBD->query($requetteconjLigne1);
                            if ($nbreconjointLigne1==1) {
                                
                                while ($resultatconjLigne1 = $donneeconjLigne1->fetch()) {
                                    $idPersonneRechercheLigne1 = $resultatconjLigne1['idMembre'];
                                    $nompersonneRechercheLigne1  = $resultatconjLigne1['nomMembre'];
                                    $prenompersonneRechercheLigne1 = $resultatconjLigne1['prenomMembre'];
                                    $dateNaissancepersonneRechercheLigne1 = $resultatconjLigne1['dateNaissance'];

                                    $numerotelephonepersonneRechercheLigne1  = $resultatconjLigne1['numerotelephone'];
                                    $autreNumeroTelephonepersonneRechercheLigne1  = $resultatconjLigne1['autreNumeroTelephone'];
                                    $emailDuMembrepersonneRechercheLigne1 = $resultatconjLigne1['emailDuMembre'];

                                    $photopersonneRechercheLigne1 = $resultatconjLigne1['photo'];
                                    $professionMembrepersonneRechercheLigne1  = $resultatconjLigne1['professionMembre'];
                                    $sexeMembrepersonneRechercheLigne1  = $resultatconjLigne1['sexeMembre'];

                                    $NomPerepersonneRechercheLigne1 = $resultatconjLigne1['NomPere'];
                                    $NomMerepersonneRechercheLigne1 = $resultatconjLigne1['NomMere'];
                                    $idGenrationpersonneRechercheLigne1 = $resultatconjLigne1['idGenration'];
                                    
                                    $idFamillepersonneRechercheLigne1  = $resultatconjLigne1['idFamille'];




                                    if ($sexeMembrepersonneRechercheLigne1=="Homme") {
                               
                            
                                        echo"
                                        <div class='col-md-6 col-sm-6 col-xs-12'><br>
                                            <legend>Information sur l'époux</legend>
                                            <label>Elle est mariée a monsieur :</label> $nompersonneRechercheLigne1 <br>
                                            <label> du prenom de  : </label>$prenompersonneRechercheLigne1 <br>
                                            <label> c'est un  :</label>$sexeMembrepersonneRechercheLigne1<br>
                                            <label>née le :</label>$dateNaissancepersonneRechercheLigne1 <br>
                                            <label> qui repond au :</label>$numerotelephonepersonneRechercheLigne1 <br>
                                            <label>a pour email :</label>$emailDuMembrepersonneRechercheLigne1<br>
                                            <label>et exerce au quotidien la profession de :</label>$professionMembrepersonneRechercheLigne1<br>
                                        
                                        </div>
                                        ";
                                    }elseif ($sexeMembrepersonneRechercheLigne1=="Femme") {
                                        echo"
                                        
                                            <div class='col-md-6 col-sm-6 col-xs-12'><br>
                                                <legend>Information sur lépouse</legend>
                                                <label>il est marié a madame :</label> $nompersonneRechercheLigne1 <br>
                                                <label> du prenom de  : </label>$prenompersonneRechercheLigne1 <br>
                                                <label> c'est une  :</label>$sexeMembrepersonneRechercheLigne1<br>
                                                <label>née le :</label>$dateNaissancepersonneRechercheLigne1 <br>
                                                <label> qui repond au :</label>$numerotelephonepersonneRechercheLigne1 <br>
                                                <label>a pour email :</label>$emailDuMembrepersonneRechercheLigne1<br>
                                                <label>et exerce au quotidien la profession de :</label>$professionMembrepersonneRechercheLigne1<br>
                                        
                                            </div>
                                        ";
                                    }
                                    


                                }
                            }

                            if ($nbreconjointLigne1>1) {

                                if ($sexeMembrepersonneRecherche=="Homme") {
                           
                        
                                    echo"
        
                                        <div class='col-md-6 col-sm-6 col-xs-12' style='overflow:scroll;'>
                                            <legend>Information sur les Epouses</legend>
                                            <table class='table'>
        
                                                <thead>
                                                    <tr>
                                                        <th>Nom Epouse </th>
                                                        <th>Prenom epouse</th>
                                                        <th>profession</th>
                                                        <th>sexe</th>
                                                        <th>née le</th>
                                                        <th>contact</th>
                                                        <th>photo</th>
                                                    </tr>
                                                </thead>
                                    ";
                                }
                                if ($sexeMembrepersonneRecherche=="Femme") {
                                   
                                
                                    echo"
        
                                        <div class='col-md-6 col-sm-6 col-xs-12' style='overflow:scroll;'>
                                            <legend>Information sur les Epoux</legend>
                                            <table>
        
                                                <thead>
                                                    <tr>
                                                        <th>Nom Epoux </th>
                                                        <th>Prenom epoux</th>
                                                        <th>profession</th>
                                                        <th>sexe</th>
                                                        <th>née le</th>
                                                        <th>contact</th>
                                                        <th>photo</th>
                                                    </tr>
                                                </thead>
                                    ";
                                }
        
                                while ($resultatconjLigne1 = $donneeconjLigne1->fetch()) {
                                    $idPersonneRechercheLigne1 = $resultatconjLigne1['idMembre'];
                                    $nompersonneRechercheLigne1  = $resultatconjLigne1['nomMembre'];
                                    $prenompersonneRechercheLigne1 = $resultatconjLigne1['prenomMembre'];
                                    $dateNaissancepersonneRechercheLigne1 = $resultatconjLigne1['dateNaissance'];

                                    $numerotelephonepersonneRechercheLigne1  = $resultatconjLigne1['numerotelephone'];
                                    $autreNumeroTelephonepersonneRechercheLigne1  = $resultatconjLigne1['autreNumeroTelephone'];
                                    $emailDuMembrepersonneRechercheLigne1 = $resultatconjLigne1['emailDuMembre'];

                                    $photopersonneRechercheLigne1 = $resultatconjLigne1['photo'];
                                    $professionMembrepersonneRechercheLigne1  = $resultatconjLigne1['professionMembre'];
                                    $sexeMembrepersonneRechercheLigne1  = $resultatconjLigne1['sexeMembre'];

                                    $NomPerepersonneRechercheLigne1 = $resultatconjLigne1['NomPere'];
                                    $NomMerepersonneRechercheLigne1 = $resultatconjLigne1['NomMere'];
                                    $idGenrationpersonneRechercheLigne1 = $resultatconjLigne1['idGenration'];
                                    
                                    $idFamillepersonneRechercheLigne1  = $resultatconjLigne1['idFamille'];

                                    if ($photopersonneRechercheLigne1=="aucun") {
                                        if ($sexeMembrepersonneRechercheLigne1=="Homme") {
                                            $photopersonneRechercheLigne1 = "avatar-homme.png";
                                        }else{
                                            $photopersonneRechercheLigne1 = "avatar-femme.png";
                                        }
                                    }

                                    echo"
                                        <tr>
                                            <td>$nompersonneRechercheLigne1</td>
                                            <td>$prenompersonneRechercheLigne1</td>
                                            <td>$professionMembrepersonneRechercheLigne1</td>
                                            <td>$sexeMembrepersonneRechercheLigne1</td>
                                            <td>$dateNaissancepersonneRechercheLigne1</td>
                                            <td>$numerotelephonepersonneRechercheLigne1</td>
                                            <td><img src='images/$photopersonneRechercheLigne1' style='border-radius:50%; width:60px; height: 60px; text-align:center;'></td>
                                        </tr>
                                    ";
                                }
                                echo"
                                        
                                    </table>
                                    </div>

                                ";
                            }
                            
                        }

                    }elseif ($nbreconjoint==1) {
                        $requetteconjointmembre = "select * from conjoint where idMembre ='$idPersonneRecherche'";
                        $donneeconjontMembre = $connectionBD->query($requetteconjointmembre);
                        while ($resultatconjointMembre = $donneeconjontMembre->fetch()) {

                            //recuperation des information sur le conjoints
                            $idConjoint1 = $resultatconjointMembre['idConjoint'];

                            $nomConjoint1  = $resultatconjointMembre['nomConjoint'];
                            $prenomConjoint1  = $resultatconjointMembre['prenomConjoint'];

                            $dateNaissanceConjoint1  = $resultatconjointMembre['dateNaissanceConjoint'];
                            $numerotelephoneConjoint1 = $resultatconjointMembre['numerotelephoneConjoint'];
                            $autreNumeroTelephoneConjoint1 = $resultatconjointMembre['autreNumeroTelephoneConjoint'];
                            $emailDuConjoint1 = $resultatconjointMembre['emailDuConjoint'];

                            $photoConjoint1  = $resultatconjointMembre['photoConjoint'];
                            $professionConjoint1  = $resultatconjointMembre['professionConjoint'];
                            $sexeConjoint1  = $resultatconjointMembre['sexeConjoint'];

                            $idMembre1 = $resultatconjointMembre['idMembre'];
                            $idFamille1  = $resultatconjointMembre['idFamille'];
                            //fin

                            if ($sexeConjoint1=="Homme") {
                               
                            
                                echo"
                                <div class='col-md-6 col-sm-6 col-xs-12'><br>
                                    <legend>Information sur l'époux</legend>
                                    <label>Elle est mariée a monsieur :</label> $nomConjoint1 <br>
                                    <label> du prenom de  : </label>$prenomConjoint1 <br>
                                    <label> c'est un  :</label>$sexeConjoint1<br>
                                    <label>née le :</label>$dateNaissanceConjoint1 <br>
                                    <label> qui repond au :</label>$numerotelephoneConjoint1 <br>
                                    <label>a pour email :</label>$emailDuConjoint1<br>
                                    <label>et exerce au quotidien la profession de :</label>$professionConjoint1<br>
                                
                                </div>
                                ";
                            }elseif ($sexeConjoint1=="Femme") {
                                echo"
                                
                                    <div class='col-md-6 col-sm-6 col-xs-12'><br>
                                        <legend>Information sur lépouse</legend>
                                        <label>il est marié a madame :</label> $nomConjoint1 <br>
                                        <label> du prenom de  : </label>$prenomConjoint1 <br>
                                        <label> c'est une  :</label>$sexeConjoint1<br>
                                        <label>née le :</label>$dateNaissanceConjoint1 <br>
                                        <label> qui repond au :</label>$numerotelephoneConjoint1 <br>
                                        <label>a pour email :</label>$emailDuConjoint1<br>
                                        <label>et exerce au quotidien la profession de :</label>$professionConjoint1<br>
                                
                                    </div>
                                ";
                            }
                            
                        }
                    }elseif ($nbreconjoint>1) {
                        $requetteconjointmembre = "select * from conjoint where idMembre ='$idPersonneRecherche'";
                        $donneeconjontMembre = $connectionBD->query($requetteconjointmembre);

                        if ($sexeMembrepersonneRecherche=="Homme") {
                           
                        
                            echo"

                                <div class='col-md-6 col-sm-6 col-xs-12' style='overflow:scroll;'>
                                    <legend>Information sur les Epouses</legend>
                                    <table class='table'>

                                        <thead>
                                            <tr>
                                                <th>Nom Epouse </th>
                                                <th>Prenom epouse</th>
                                                <th>profession</th>
                                                <th>sexe</th>
                                                <th>née le</th>
                                                <th>contact</th>
                                                <th>photo</th>
                                            </tr>
                                        </thead>
                            ";
                        }
                        if ($sexeMembrepersonneRecherche=="Femme") {
                           
                        
                            echo"

                                <div class='col-md-6 col-sm-6 col-xs-12' style='overflow:scroll;'>
                                    <legend>Information sur les Epoux</legend>
                                    <table>

                                        <thead>
                                            <tr>
                                                <th>Nom Epoux </th>
                                                <th>Prenom epoux</th>
                                                <th>profession</th>
                                                <th>sexe</th>
                                                <th>née le</th>
                                                <th>contact</th>
                                                <th>photo</th>
                                            </tr>
                                        </thead>
                            ";
                        }

                        while ($resultatconjointMembre = $donneeconjontMembre->fetch()) {

                            //recuperation des information sur le conjoints
                            $idConjoint2 = $resultatconjointMembre['idConjoint'];

                            $nomConjoint2  = $resultatconjointMembre['nomConjoint'];
                            $prenomConjoint2  = $resultatconjointMembre['prenomConjoint'];

                            $dateNaissanceConjoint2  = $resultatconjointMembre['dateNaissanceConjoint'];
                            $numerotelephoneConjoint2 = $resultatconjointMembre['numerotelephoneConjoint'];
                            $autreNumeroTelephoneConjoint2 = $resultatconjointMembre['autreNumeroTelephoneConjoint'];
                            $emailDuConjoint2 = $resultatconjointMembre['emailDuConjoint'];

                            $photoConjoint2  = $resultatconjointMembre['photoConjoint'];
                            $professionConjoint2  = $resultatconjointMembre['professionConjoint'];
                            $sexeConjoint2  = $resultatconjointMembre['sexeConjoint'];

                            $idMembre2 = $resultatconjointMembre['idMembre'];
                            $idFamille2  = $resultatconjointMembre['idFamille'];
                            //fin
                            if ($photoConjoint2 == "aucun") {
                                if($sexeConjoint2=="Femme"){
                                    $photoConjoint2="avatar-femme.png";
                                }else{
                                    $photoConjoint2="avatar-homme.png";
                                }
                            }

                            echo"
                                <tr>
                                    <td>$nomConjoint2</td>
                                    <td>$prenomConjoint2</td>
                                    <td>$professionConjoint2</td>
                                    <td>$sexeConjoint2</td>
                                    <td>$dateNaissanceConjoint2</td>
                                    <td>$numerotelephoneConjoint2</td>
                                    <td><img src='images/$photoConjoint2' style='border-radius:50%; width:60px; height: 60px; text-align:center;'></td>
                                </tr>
                            ";
                        }
                        echo"
                                
                            </table>
                            </div>
                        ";
                    }

                    //je cherche les information sur les parents du conjoint

                    //cas du pere
                    if (explode(".",$NomPerepersonneRecherche)[0]=="MF") {
                        $idm = explode(".",$NomPerepersonneRecherche)[1];
                        $requettePapa = "select * from membre where idMembre='$idm'";
                        $donneePapa = $connectionBD->query($requettePapa);
                        while ($resultatpapa = $donneePapa->fetch()) {

                            $idPersonneRecherchepapa = $resultatpapa['idMembre'];
                            $nompersonneRecherchepapa  = $resultatpapa['nomMembre'];
                            $prenompersonneRecherchepapa = $resultatpapa['prenomMembre'];
                            $dateNaissancepersonneRecherchepapa = $resultatpapa['dateNaissance'];

                            $numerotelephonepersonneRecherchepapa  = $resultatpapa['numerotelephone'];
                            $autreNumeroTelephonepersonneRecherchepapa  = $resultatpapa['autreNumeroTelephone'];
                            $emailDuMembrepersonneRecherchepapa = $resultatpapa['emailDuMembre'];

                            $photopersonneRecherchepapa = $resultatpapa['photo'];
                            $professionMembrepersonneRecherchepapa  = $resultatpapa['professionMembre'];
                            $sexeMembrepersonneRecherchepapa  = $resultatpapa['sexeMembre'];

                            $NomPerepersonneRecherchepapa = $resultatpapa['NomPere'];
                            $NomMerepersonneRecherchepapa = $resultatpapa['NomMere'];
                            $idGenrationpersonneRecherchepapa = $resultatpapa['idGenration'];
                            
                            $idFamillepersonneRecherchepapa  = $resultatpapa['idFamille'];


                            echo"
                            <div class='col-md-6 col-sm-6 col-xs-12'><br>
                            <legend>Information sur les parents(Le père)</legend>
                            <label>Son pere s'appelle:</label> $nompersonneRecherchepapa <br>
                            <label> du prenom de  : </label>$prenompersonneRecherchepapa <br>
                            <label>née le :</label>$dateNaissancepersonneRecherchepapa <br>
                            <label> qui repond au :</label>$numerotelephonepersonneRecherchepapa <br>
                            <label>a pour email :</label>$emailDuMembrepersonneRecherchepapa<br>
                            <label>et exerce au quotidien la profession de :</label>$professionMembrepersonneRecherchepapa<br>
                            
                            </div>
                            ";

                        }
                    }
                    if (explode(".",$NomPerepersonneRecherche)[0]=="CJ") {
                        $idm = explode(".",$NomPerepersonneRecherche)[1];
                        $requettePapa = "select * from conjoint where idConjoint='$idm'";
                        $donneePapa = $connectionBD->query($requettePapa);
                        while ($resultatpapa = $donneePapa->fetch()) {

                            $idConjointpapa = $resultatpapa['idConjoint'];

                            $nomConjointpapa  = $resultatpapa['nomConjoint'];
                            $prenomConjointpapa  = $resultatpapa['prenomConjoint'];

                            $dateNaissanceConjointpapa  = $resultatpapa['dateNaissanceConjoint'];
                            $numerotelephoneConjointpapa = $resultatpapa['numerotelephoneConjoint'];
                            $autreNumeroTelephoneConjointpapa = $resultatpapa['autreNumeroTelephoneConjoint'];
                            $emailDuConjointpapa = $resultatpapa['emailDuConjoint'];

                            $photoConjointpapa  = $resultatpapa['photoConjoint'];
                            $professionConjointpapa  = $resultatpapa['professionConjoint'];
                            $sexeConjointpapa  = $resultatpapa['sexeConjoint'];

                            $idMembrepapa = $resultatpapa['idMembre'];
                            $idFamillepapa  = $resultatpapa['idFamille'];

                            echo"
                                <div class='col-md-6 col-sm-6 col-xs-12'><br>
                                <legend>Information sur les parents(Le père)</legend>
                                <label>Son pere s'appelle:</label> $nomConjointpapa <br>
                                <label> du prenom de  : </label>$prenomConjointpapa <br>
                                <label>née le :</label>$dateNaissanceConjointpapa <br>
                                <label> qui repond au :</label>$numerotelephoneConjointpapa <br>
                                <label>a pour email :</label>$emailDuConjointpapa<br>
                                <label>et exerce au quotidien la profession de :</label>$professionConjointpapa<br>
                                
                                </div>
                            ";

                        }

                    }
                    //fin cas du pere


                    
                    //cas de la mere
                    if (explode(".",$NomMerepersonneRecherche)[0]=="MF") {
                        $idm = explode(".",$NomMerepersonneRecherche)[1];
                        $requetteMaman = "select * from membre where idMembre='$idm'";
                        $donneeMaman = $connectionBD->query($requetteMaman);
                        while ($resultatMaman = $donneeMaman->fetch()) {

                            $idPersonneRechercheMaman = $resultatMaman['idMembre'];
                            $nompersonneRechercheMaman  = $resultatMaman['nomMembre'];
                            $prenompersonneRechercheMaman = $resultatMaman['prenomMembre'];
                            $dateNaissancepersonneRechercheMaman = $resultatMaman['dateNaissance'];

                            $numerotelephonepersonneRechercheMaman  = $resultatMaman['numerotelephone'];
                            $autreNumeroTelephonepersonneRechercheMaman  = $resultatMaman['autreNumeroTelephone'];
                            $emailDuMembrepersonneRechercheMaman = $resultatMaman['emailDuMembre'];

                            $photopersonneRechercheMaman = $resultatMaman['photo'];
                            $professionMembrepersonneRechercheMaman  = $resultatMaman['professionMembre'];
                            $sexeMembrepersonneRechercheMaman  = $resultatMaman['sexeMembre'];

                            $NomPerepersonneRechercheMaman = $resultatMaman['NomPere'];
                            $NomMerepersonneRechercheMaman = $resultatMaman['NomMere'];
                            $idGenrationpersonneRechercheMaman = $resultatMaman['idGenration'];
                            
                            $idFamillepersonneRechercheMaman  = $resultatMaman['idFamille'];


                            echo"
                            <div class='col-md-6 col-sm-6 col-xs-12'><br>
                            <legend>Information sur les parents(La mère)</legend>
                            <label>Sa mère s'appelle:</label> $nompersonneRechercheMaman <br>
                            <label> du prenom de  : </label>$prenompersonneRechercheMaman <br>
                            <label>née le :</label>$dateNaissancepersonneRechercheMaman <br>
                            <label> qui repond au :</label>$numerotelephonepersonneRechercheMaman <br>
                            <label>a pour email :</label>$emailDuMembrepersonneRechercheMaman<br>
                            <label>et exerce au quotidien la profession de :</label>$professionMembrepersonneRechercheMaman<br>
                            
                            </div>
                            ";

                        }
                    }
                    if (explode(".",$NomMerepersonneRecherche)[0]=="CJ") {
                        $idm = explode(".",$NomMerepersonneRecherche)[1];
                        $requetteMaman = "select * from conjoint where idConjoint='$idm'";
                        $donneeMaman = $connectionBD->query($requetteMaman);
                        while ($resultatMaman = $donneeMaman->fetch()) {

                            $idConjointMaman = $resultatMaman['idConjoint'];

                            $nomConjointMaman = $resultatMaman['nomConjoint'];
                            $prenomConjointMaman  = $resultatMaman['prenomConjoint'];

                            $dateNaissanceConjointMaman  = $resultatMaman['dateNaissanceConjoint'];
                            $numerotelephoneConjointMaman = $resultatMaman['numerotelephoneConjoint'];
                            $autreNumeroTelephoneConjointMaman = $resultatMaman['autreNumeroTelephoneConjoint'];
                            $emailDuConjointMaman = $resultatMaman['emailDuConjoint'];

                            $photoConjointMaman  = $resultatMaman['photoConjoint'];
                            $professionConjointMaman  = $resultatMaman['professionConjoint'];
                            $sexeConjointMaman = $resultatMaman['sexeConjoint'];

                            $idMembreMaman = $resultatMaman['idMembre'];
                            $idFamilleMaman  = $resultatMaman['idFamille'];

                            echo"
                                <div class='col-md-6 col-sm-6 col-xs-12'><br>
                                <legend>Information sur les parents(La mère)</legend>
                                <label>Sa mère s'appelle:</label> $nomConjointMaman <br>
                                <label> du prenom de  : </label>$prenomConjointMaman <br>
                                <label>née le :</label>$dateNaissanceConjointMaman <br>
                                <label> qui repond au :</label>$numerotelephoneConjointMaman <br>
                                <label>a pour email :</label>$emailDuConjointMaman<br>
                                <label>et exerce au quotidien la profession de :</label>$professionConjointMaman<br>
                                
                                </div>
                            ";

                        }

                    }
                    //fin cas de la mere

                    echo"
                        </div>
                    ";


                    // liste des enfants
                    $nbreEnfant=0;
                    if($sexeMembrepersonneRecherche=="Femme"){
                        $id = "MF.".$idPersonneRecherche;
                        $requettenbreEnfant = "select count(*) as nbre from membre where NomMere ='$id' order by dateNaissance";
                    }
                    if($sexeMembrepersonneRecherche=="Homme"){
                        $id = "MF.".$idPersonneRecherche;
                        $requettenbreEnfant = "select count(*) as nbre from membre where NomPere  ='$id' order by dateNaissance";
                    }
                    
                    $donneeNbreEnfant = $connectionBD->query($requettenbreEnfant);
                    while ($resultatNbreEnfant = $donneeNbreEnfant->fetch()) {
                        $nbreEnfant = $resultatNbreEnfant['nbre'];
                    }

                    if($nbreEnfant>0){

                    
                        //Maintenant il faut rechercher les enfants de la conjonte dans la famille 
                        if($sexeMembrepersonneRecherche=="Femme"){
                            $id = "MF.".$idPersonneRecherche;
                            $requetteenfant = "select * from membre where NomMere ='$id' order by dateNaissance";
                        }
                        if($sexeMembrepersonneRecherche=="Homme"){
                            $id = "MF.".$idPersonneRecherche;
                            $requetteenfant = "select * from membre where NomPere  ='$id' order by dateNaissance";
                        }
                    
                        $donneenfant = $connectionBD->query($requetteenfant);

                        echo"

                            <div >
                            <legend>Information Sur ses enfants </legend>
                            
                            <table class='table'>

                                <tr>
                                    <th>photo enf</th>
                                    <th>Nom enf.</th>
                                    <th>prenom enf.</th>
                                    <th>née le </th>
                                    <th>sexe</th>
                                    <th>profession</th>
                                </tr>
                            
                        ";

                        while ($resultatenfant = $donneenfant->fetch()) {
                            $idMembre = $resultatenfant['idMembre'];

                            $nomMembreenfant  = $resultatenfant['nomMembre'];
                            $prenomMembreenfant  = $resultatenfant['prenomMembre'];
                            $dateNaissanceenfant = $resultatenfant['dateNaissance'];

                            $numerotelephoneenfant  = $resultatenfant['numerotelephone'];
                            $autreNumeroTelephoneenfant  = $resultatenfant['autreNumeroTelephone'];
                            $emailDuMembreenfant = $resultatenfant['emailDuMembre'];

                            $photoenfant = $resultatenfant['photo'];
                            $professionMembreenfant  = $resultatenfant['professionMembre'];
                            $sexeMembreenfant  = $resultatenfant['sexeMembre'];

                            $NomPereenfant  = $resultatenfant['NomPere'];
                            $NomMereenfant  = $resultatenfant['NomMere'];
                            $idGenrationenfant  = $resultatenfant['idGenration'];
                            
                            $idFamilleenfant  = $resultatenfant['idFamille'];

                            if ($photoenfant == "aucun") {
                                if($sexeMembreenfant=="Femme"){
                                    $photoenfant="avatar-femme.png";
                                }else{
                                    $photoenfant="avatar-homme.png";
                                }
                            }

                            echo"
                                <tr>
                                    <td><img src='images/$photoenfant' style='border-radius:50%; width:60px; height: 60px; text-align:center;'></td>
                                    <td>$nomMembreenfant</td>
                                    <td>$prenomMembreenfant</td>
                                    <td>$dateNaissanceenfant</td>
                                    <td>$sexeMembreenfant</td>
                                    <td> $professionMembreenfant </td>
                                </tr>
                            ";
                        }
                        //fin
                        echo"
                            </table>
                        </div>
                        ";

                   
                    }
                }
            }elseif($nbreelt==0) {
               echo"Aucun resultat correspondant";
            }

        }
    }


    /**
     * cette fonction prend un code secret et regarde si cette personne existe ou pas 
     */
    function existancepersonne($codesecret){

        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);
        // je regarde si cest un membre de famille ou un conjoint

        $nbre = 0;
        $codesecret = strtoupper($codesecret);
        $indice = explode("-",$codesecret)[0];
        if ($indice == "MF") {
            $requetteCs = "select count(*) as nbre from membre where codesecret='$codesecret'";
            $donneeCs = $connectionBD->query($requetteCs);
            while ($resultatCs = $donneeCs->fetch()) {
                $nbre = $resultatCs['nbre'];
            }
        }

        if ($indice == "CJ") {
            $requetteCs = "select count(*) as nbre from conjoint where codesecret='$codesecret'";
            $donneeCs = $connectionBD->query($requetteCs);
            while ($resultatCs = $donneeCs->fetch()) {
                $nbre = $resultatCs['nbre'];
            }
        }

        return $nbre;

        

    }



    /**
     * ce programne nous permet de modifier les information relatives a un membre 
     */

    if (isset($_POST['authentificationEdification'])) {

        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);
        
        $codesecret = $_POST['codesecret'];
        $_SESSION['codesecret'] = $codesecret;//creation d'une session pour  sauvegarder le code secret 
        $codesecret = strtoupper($codesecret);

        if (existancepersonne($codesecret)==1) {

            $indice = explode("-",$codesecret)[0];
            if ($indice == "MF") {
                $requetteInfo = "select * from membre where codesecret = '$codesecret'";
                $donneeInfo = $connectionBD->query($requetteInfo);
                while ($resultatInfo = $donneeInfo->fetch() ) {
                    $idMembre = $resultatInfo['idMembre'];
                    $nomMembre  = $resultatInfo['nomMembre'];
                    $prenomMembre  = $resultatInfo['prenomMembre'];
                    $dateNaissance = $resultatInfo['dateNaissance'];
                    $numerotelephone   = $resultatInfo['numerotelephone'];
                    $autreNumeroTelephone  = $resultatInfo['autreNumeroTelephone'];
                    $emailDuMembre  = $resultatInfo['emailDuMembre'];
                    $photo  = $resultatInfo['photo'];
                    $professionMembre = $resultatInfo['professionMembre'];
                    $sexeMembre  = $resultatInfo['sexeMembre'];
                    $NomPere  = $resultatInfo['NomPere'];
                    $NomMere  = $resultatInfo['NomMere'];
                    $idGenration  = $resultatInfo['idGenration'];
                    $idFamille  = $resultatInfo['idFamille'];
                    $codesecretBD = $resultatInfo['codesecret'];

                    if ($codesecret == $codesecretBD) {
                        echo'
                            
                                <div class="modal-header"> 
                                    <h4 class="modal-title" id="titrePopUp">Modification profil
                                    
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button> </h4>
                                </div> 
                                
                                <div class="modal-body"> 
                                    
                                    
                                    <div>
                                        
                                        <fieldset>
                                            <form action="api_update_membre.php" method = "post" enctype="multipart/form-data" id="uploadFormUpdate">
                        
                                                <div class="form-group">
                                                    <label for="">Nom du nouveau membre</label><span id="indiqueObligatoire">*</span>
                                                    <input type="text" class="form-control" name="nomMembre" id="nomMembre" value='.$nomMembre.' >
                                                </div>
                                
                                                <div class="form-group">
                                                    <label for="">Prenom du nouveau membre</label><span id="indiqueObligatoire">*</span>
                                                    <input type="text" class="form-control" name="prenomMembre" id="prenomMembre" value='.$prenomMembre.'>
                                                </div>
                                
                                                <div class="form-group">
                                                    <label for="">date de naissance du membre</label><span id="indiqueObligatoire">*</span>
                                                    <input type="date" class="form-control" name ="naissance" id="naissance" value='.$dateNaissance.' >
                                                </div>';

                                
                                                if ($numerotelephone=="aucun") {
                                                    echo'
                                                    <div class="form-group">
                                                        <label for="">Numero téléphonique du membre</label>
                                                        <input type="text" class="form-control" name="numeroTelephonique" id="numeroTelephonique" value="">
                                                    </div>
                                                    ';
                                                }else{
                                                    echo'
                                                    <div class="form-group">
                                                        <label for="">Numero téléphonique du membre</label>
                                                        <input type="text" class="form-control" name="numeroTelephonique" id="numeroTelephonique" value='.$numerotelephone.'>
                                                    </div>
                                                    ';
                                                }

                                                if ($autreNumeroTelephone=="aucun") {
                                                    echo'
                                                        <div class="form-group">
                                                            <label for="">autre Numero telephonique</label>
                                                            <input type="text" class="form-control" name="autreNumero" id="autreNumero" value="" >
                                                        </div>
                                                    ';
                                                }else{
                                                    echo'
                                                    <div class="form-group">
                                                        <label for="">autre Numero telephonique</label>
                                                        <input type="text" class="form-control" name="autreNumero" id="autreNumero" value='.$autreNumeroTelephone.' >
                                                    </div>
                                                    ';
                                                }

                                                if ($emailDuMembre=="aucun") {
                                                    echo'

                                                    <div class="form-group">
                                                        <label for="">email du membre</label>
                                                        <input type="email" class="form-control" name="emailMembre" id="emailMembre" value="" >
                                                    </div>
                                                    ';
                                                }else{
                                                    echo'
                                                    <div class="form-group">
                                                        <label for="">email du membre</label>
                                                        <input type="email" class="form-control" name="emailMembre" id="emailMembre" value='.$emailDuMembre.' >
                                                    </div>
                                                    ';
                                                }
                                                
                                
                                                
                                
                                               
                                            echo'
                                                <div class="form-group">
                                
                                                    <label for="">Ajouter une photo</label>
                                                    <input type="file" class="form-control" id="photoMembre" name="photoMembre" value='.$photo.' >
                                
                                                </div>
                                
                                                <div class="form-group">
                                                    <label for="">profession du membre</label><span id="indiqueObligatoire">*</span>
                                                    <input type="text" class="form-control" name="professionMembre" id="professionMembre" value='.$professionMembre.'>
                                                </div>';

                                                if ($sexeMembre=="Homme") {
                                                    echo'
                                                    <div class="form-group">
                                                        <label for="">sexe du membre</label><span id="indiqueObligatoire">*</span><br>
                                                        <input type="radio" name="sexeMenbre"  value="Homme" checked="checked"> <label for=""> Homme</label> 
                                                        <input type="radio" name="sexeMenbre" value="Femme"> <label for=""> Femme</label> 
                                                    </div>
                                                    ';
                                                }else{
                                                    echo'
                                                    <div class="form-group">
                                                        <label for="">sexe du membre</label><span id="indiqueObligatoire">*</span><br>
                                                        <input type="radio" name="sexeMenbre"  value="Homme" > <label for=""> Homme</label> 
                                                        <input type="radio" name="sexeMenbre" value="Femme" checked="checked"> <label for=""> Femme</label> 
                                                    </div>
                                                    ';
                                                }
                                
                                        echo'

                                            <div style="float:right; padding-bottom:15px;">
                                                
                                                <input type="reset" class="btn btn-danger" id="renitialiser" value="renitialiser">
                                                <input type="submit" class="btn btn-primary" id="ModifierMenbre" value="Modifier" >

                                            </div>

                                        </form>
                            
                            
                                            
                            
                                        </fieldset>
                    
                                    </div>
                                    
                    
                                </div>
                                
                        ';
                    }

                }
            }

            




            if ($indice == "CJ") {

                $requetteInfo = "select * from conjoint where codesecret = '$codesecret'";
                $donneeInfo = $connectionBD->query($requetteInfo);
                while ($resultatInfoCj = $donneeInfo->fetch() ) {
                    $idConjoint = $resultatInfoCj['idConjoint'];
                    $nomConjoint  = $resultatInfoCj['nomConjoint'];
                    $prenomConjoint  = $resultatInfoCj['prenomConjoint'];
                    $dateNaissanceConjoint  = $resultatInfoCj['dateNaissanceConjoint'];
                    $numerotelephoneConjoint  = $resultatInfoCj['numerotelephoneConjoint'];
                    $autreNumeroTelephoneConjoint   = $resultatInfoCj['autreNumeroTelephoneConjoint'];
                    $emailDuConjoint  = $resultatInfoCj['emailDuConjoint'];
                    $photoConjoint  = $resultatInfoCj['photoConjoint'];
                    $professionConjoint  = $resultatInfoCj['professionConjoint'];
                    $sexeConjoint  = $resultatInfoCj['sexeConjoint'];
                    $idMembre  = $resultatInfoCj['idMembre'];
                    $idFamille  = $resultatInfoCj['idFamille'];
                    $codesecretBDCJ  = $resultatInfoCj['codesecret'];

                    if ($codesecret == $codesecretBDCJ) {
                        echo'
                            
                                <div class="modal-header"> 
                                    <h4 class="modal-title" id="titrePopUp">Modification profil
                                    
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button> </h4>
                                </div> 
                                
                                <div class="modal-body"> 
                                    
                                    
                                    <div>
                                        
                                        <fieldset>
                                            <form action="api_update_conjoint.php" method = "post" enctype="multipart/form-data" id="uploadFormConjointUpdate">

                                            <div class="form-group">
                                                <label for="">Nom du conjoint(e) </label><span id="indiqueObligatoire">*</span>
                                                <input type="text" class="form-control" name="nomConjoint" id="nomConjoint" value='.$nomConjoint.'>
                                            </div>
                            
                                            <div class="form-group">
                                                <label for="">Prenom du conjoint(e)</label><span id="indiqueObligatoire">*</span>
                                                <input type="text" class="form-control" name="prenomConjoint" id="prenomConjoint" value='.$prenomConjoint.'>
                                            </div>
                            
                                            <div class="form-group">
                                                <label for="">date de naissance du conjoint(e)</label><span id="indiqueObligatoire">*</span>
                                                <input type="date" class="form-control" name ="naissance" id="naissance" value='.$dateNaissanceConjoint.'>
                                            </div>';


                            
                                            if ($numerotelephoneConjoint=="aucun") {
                                                echo'
                                                <div class="form-group">
                                                    <label for="">Numero téléphonique du conjoint(e)</label>
                                                    <input type="text" class="form-control" name="numeroTelephonique" id="numeroTelephonique" value="">
                                                </div>
                                                ';
                                            }else{
                                                echo'
                                                <div class="form-group">
                                                    <label for="">Numero téléphonique du conjoint(e)</label>
                                                    <input type="text" class="form-control" name="numeroTelephonique" id="numeroTelephonique" value='.$numerotelephoneConjoint.'>
                                                </div>
                                                ';
                                            }

                                            if ($autreNumeroTelephoneConjoint=="aucun") {
                                                echo'
                                                
                                                <div class="form-group">
                                                    <label for="">autre Numero telephonique</label>
                                                    <input type="text" class="form-control" name="autreNumero" id="autreNumero" value="">
                                                </div>      
                                                ';
                                            }else{
                                                echo'
                                                <div class="form-group">
                                                    <label for="">autre Numero telephonique</label>
                                                    <input type="text" class="form-control" name="autreNumero" id="autreNumero" value='.$autreNumeroTelephoneConjoint.'>
                                                </div>
                                                ';
                                            }
                                            
                            
                                            if ($emailDuConjoint=="aucun") {
                                                echo'
                                                <div class="form-group">
                                                    <label for="">email du conjoint(e)</label>
                                                    <input type="email" class="form-control" name="emailConjoint" id="emailConjoint" value="">
                                                </div>
                                                ';
                                            }else{
                                                echo'
                                                <div class="form-group">
                                                    <label for="">email du conjoint(e)</label>
                                                    <input type="email" class="form-control" name="emailConjoint" id="emailConjoint" value='.$emailDuConjoint.'>
                                                </div>
                                                ';
                                            }
                                            
                            
                                           echo'
                                            <div class="form-group">
                            
                                                <label for="">Ajouter une photo</label>
                                                <input type="file" class="form-control" id="photoConjoint" name="photoConjoint">
                            
                                            </div>
                                            
                            
                                            <div class="form-group">
                                                <label for="">profession du conjoint(e)</label><span id="indiqueObligatoire">*</span>
                                                <input type="text" class="form-control" name="professionConjoint" id="professionConjoint" value='.$professionConjoint.'>
                                            </div>
                                            ';

                                            if ($sexeConjoint=="Homme") {
                                                echo'
                                                <div class="form-group">
                                                    <label for="">sexe du conjoint(e)</label><span id="indiqueObligatoire">*</span><br>
                                                    <input type="radio" name="sexeConjoint"  value="Homme" checked="checked"> <label for=""> Homme</label> 
                                                    <input type="radio" name="sexeConjoint" value="Femme"> <label for=""> Femme</label> 
                                                </div>
                                                ';
                                            }else{

                                                echo'
                                                <div class="form-group">
                                                    <label for="">sexe du conjoint(e)</label><span id="indiqueObligatoire">*</span><br>
                                                    <input type="radio" name="sexeConjoint"  value="Homme" > <label for=""> Homme</label> 
                                                    <input type="radio" name="sexeConjoint" value="Femme" checked="checked"> <label for=""> Femme</label> 
                                                </div>
                                                ';
                                            }
                            
                                            
                            
                                            
                            
                                            echo'
                            
                                            <div id="alert_ajout"></div>
                            
                            
                                            <div style="float:right; padding-bottom:15px;">
                            
                                                <!-- <button class="btn btn-danger">Renitialiser</button> -->
                                                <!-- <button > </button> -->
                            
                                                <input type="reset" class="btn btn-danger" id="renitialiser" value="renitialiser">
                                                <input type="submit" class="btn btn-primary" id="modifierConjointe" value="Modifier conjoint(e)">
                            
                                            </div>
                            
                                        </form>
                                
                            
                                            
                            
                                        </fieldset>
                    
                                    </div>
                                    
                    
                                </div>
                                
                        ';
                    }
                }
                
                
            }

        }else{


            echo"
            <div class='alert alert-danger' id=''>
                <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                <span class='glyphicon glyphicon-ok'></span> <strong>Code secret erroné ! </strong> 
            </div>
            ";

            echo'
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
                                <label>Entrez votre code secret<span id="indique_obligation">*</span> </label>
                                <!-- <input type="text" id="banque" class="form-control"> -->
                                <input type="text" class="form-control" id="codesecret">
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
            ';
        }
        
        


    }

?>