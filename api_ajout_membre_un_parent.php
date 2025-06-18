<?php

    session_start();
    include "connexionBdSatique.php";
    include "connexionBdDynamique.php";
    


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
    
            $idgeneration = 0;
    
            @$idparent = $_POST['idparent'];
           
    
            $idFamille = $_SESSION['idFamille'];
    
            if(str_replace(" ","",$idparent)!="" && str_replace(" ","",$nomMembre)!="" && str_replace(" ","",$sexeMenbre)!="" && str_replace(" ","",$professionMembre)!="" && str_replace(" ","",$prenomMembre)!="" && str_replace(" ","",$naissance)!=""){
    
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
    
                    if ($extension != "png" && $extension != "jpg" && $extension!="jpeg") {
                   
                    }elseif ($extension == "png" || $extension == "jpg" || $extension=="jpeg"){
                        move_uploaded_file($sourcePath,$targetPath);
                    }
    
                }
    
                if(str_replace(" ","",$numeroTelephonique)=="" ){
                    $numeroTelephonique="aucun";
                }
    
                if(isset($_POST['idparent']) ){
                    $idparent = $_POST['idparent'];
                   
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
                if(!isset($_POST['idparent'])){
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
    
                        $nomGeneration = "generation-1";
                        echo"$nomGeneration";
                        $requetteInsertGeneration = "INSERT INTO `generation` (`idGeneration`, `nomGeneration`, `idFamille`) VALUES ('$idgeneration', '$nomGeneration', '$idFamille');";
                        $connectionBD->exec($requetteInsertGeneration);
                        echo"salut";
                    }
    
                }
    
    
    
                if(isset($_POST['idparent']) ){
                    //je cherche a retouver de quelle generation est l'un des parents qui eest de la famille
                    /**
                     * MF designe membre de la famille 
                     * CJ designe le conjoint
                     * on recherche le id du parent apparetenant a la famille;
                     */
                    if(explode(".",$idparent)[0]=="MF"){
                        $idMembreParent = explode(".",$idparent)[1];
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


                // je cherche le parent dans la base de donnee pour avoir son sexe
                $idMembreParent = explode(".",$idparent)[1];
                $requetteRecherche = "select * from membre where idMembre='$idMembreParent'";
                $donneeRecherche = $connectionBD->query($requetteRecherche);
                while ($resultatRecherche = $donneeRecherche->fetch()) {
                    $sexe = $resultatRecherche['sexeMembre'];
                }
                // fin

                

                if ($photoMenbre=="aucun") {
                    $nomMembre = addslashes($nomMembre);
                    $prenomMembre = addslashes($prenomMembre);
                    $emailMembre = addslashes($emailMembre);
                    $photoMenbre = addslashes($photoMenbre);
                    $professionMembre = addslashes($professionMembre);
                    if ($sexe=="Homme") {
                        $requette = "INSERT INTO `membre` (`idMembre`, `nomMembre`, `prenomMembre`, `dateNaissance`, `numerotelephone`, `autreNumeroTelephone`, `emailDuMembre`, `photo`, `professionMembre`, `sexeMembre`, `NomPere`, `NomMere`, `idGenration`, `idFamille`,`codesecret`,`etat`) 
                        VALUES (NULL, '$nomMembre', '$prenomMembre', '$naissance', '$numeroTelephonique', '$autreNumero', '$emailMembre', '$photoMenbre', '$professionMembre', '$sexeMenbre', '$idparent', 'rien', '$idgeneration', '$idFamille','$codesecret',0);";
                        $connectionBD->exec($requette);
                    }else{
                        $requette = "INSERT INTO `membre` (`idMembre`, `nomMembre`, `prenomMembre`, `dateNaissance`, `numerotelephone`, `autreNumeroTelephone`, `emailDuMembre`, `photo`, `professionMembre`, `sexeMembre`, `NomPere`, `NomMere`, `idGenration`, `idFamille`,`codesecret`,`etat`) 
                        VALUES (NULL, '$nomMembre', '$prenomMembre', '$naissance', '$numeroTelephonique', '$autreNumero', '$emailMembre', '$photoMenbre', '$professionMembre', '$sexeMenbre',  'rien','$idparent', '$idgeneration', '$idFamille','$codesecret',0);";
                        $connectionBD->exec($requette);
                    }
    
    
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


                    if ($extension != "png" && $extension != "jpg" && $extension!="jpeg") {
                        echo"
                        <div class='alert alert-danger' id=''>
                            <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                            <span class='glyphicon glyphicon-ok'></span> <strong>type de fichier incorrect ! </strong> 
                        </div>";
                    }elseif ($extension == "png" || $extension == "jpg" || $extension=="jpeg"){
                        $nomMembre = addslashes($nomMembre);
                        $prenomMembre = addslashes($prenomMembre);
                        $emailMembre = addslashes($emailMembre);
                        $photoMenbre = addslashes($photoMenbre);
                        $professionMembre = addslashes($professionMembre);
                        if ($sexe=="Homme") {
                            $requette = "INSERT INTO `membre` (`idMembre`, `nomMembre`, `prenomMembre`, `dateNaissance`, `numerotelephone`, `autreNumeroTelephone`, `emailDuMembre`, `photo`, `professionMembre`, `sexeMembre`, `NomPere`, `NomMere`, `idGenration`, `idFamille`,`codesecret`,`etat`) 
                            VALUES (NULL, '$nomMembre', '$prenomMembre', '$naissance', '$numeroTelephonique', '$autreNumero', '$emailMembre', '$photoMenbre', '$professionMembre', '$sexeMenbre', '$idparent', 'rien', '$idgeneration', '$idFamille','$codesecret',0);";
                            $connectionBD->exec($requette);
                        }else{
                            $requette = "INSERT INTO `membre` (`idMembre`, `nomMembre`, `prenomMembre`, `dateNaissance`, `numerotelephone`, `autreNumeroTelephone`, `emailDuMembre`, `photo`, `professionMembre`, `sexeMembre`, `NomPere`, `NomMere`, `idGenration`, `idFamille`,`codesecret`,`etat`) 
                            VALUES (NULL, '$nomMembre', '$prenomMembre', '$naissance', '$numeroTelephonique', '$autreNumero', '$emailMembre', '$photoMenbre', '$professionMembre', '$sexeMenbre',  'rien','$idparent', '$idgeneration', '$idFamille','$codesecret',0);";
                            $connectionBD->exec($requette);
                        }
        
        
        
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
      

?>