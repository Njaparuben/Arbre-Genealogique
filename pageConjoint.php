<?php

    session_start();
    include "connexionBdSatique.php";
    include "connexionBdDynamique.php";
    


     /**
     * Ce programme nous permet de d'inserer un membre dans la base de donnnee 
     */
    if(is_array($_FILES)) {
            $target_file =  basename($_FILES["photoConjoint"]["name"]);
            $extension = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        
           
            $nomConjoint = $_POST['nomConjoint'];
            $prenomConjoint = $_POST['prenomConjoint'];
            $naissance = $_POST['naissance'];
            $numeroTelephonique = $_POST['numeroTelephonique'];
            $autreNumero = $_POST['autreNumero'];
            $emailConjoint = $_POST['emailConjoint'];
            $photoConjoint = $_FILES['photoConjoint']['name'];
            $professionConjoint = $_POST['professionConjoint'];
            $sexeConjoint = $_POST['sexeConjoint'];
            $idMenbre = $_POST['listeMembre'];
    
            $idFamille = $_SESSION['idFamille'];

            //generation automatique du code secret sous le format "MF-NG181105"
            $dateDay = date("Y-m-d");
            $heureDay = date("H:i:s");
            $nameFamily =  $_SESSION['nomFamille'];
            $codesecret ="CJ-". strtoupper(substr($nameFamily,0,2)).explode("-",$dateDay)[2].explode(":",$heureDay)[0].explode(":",$heureDay)[1];

            
    
            
            if(str_replace(" ","",$nomConjoint)!="" && str_replace(" ","",$sexeConjoint)!="" && str_replace(" ","",$professionConjoint)!="" && str_replace(" ","",$prenomConjoint)!="" && str_replace(" ","",$naissance)!=""){
    
                if(str_replace(" ","",$autreNumero)==""){
                    $autreNumero = "aucun";
                }
                if(str_replace(" ","",$emailConjoint)==""){
                    $emailConjoint = "aucun";
                }
                if(str_replace(" ","",$photoConjoint)==""){
                    $photoConjoint="aucun";
                }else{
                    $sourcePath = $_FILES['photoConjoint']['tmp_name'];
                    $targetPath = "images/".$_FILES['photoConjoint']['name'];
    
                    if($extension != "png" && $extension != "jpg" && $extension!="jpeg") {
                   
                    }elseif ($extension == "png" || $extension == "jpg" || $extension=="jpeg"){
                        move_uploaded_file($sourcePath,$targetPath);
                    }
    
                }
    
                if(str_replace(" ","",$numeroTelephonique)=="" ){
                    $numeroTelephonique="aucun";
                }
    
                
    
    
                $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
                $connectionBD = connectionBDDynamique($nomBD);
    
                
         
                


                if ($photoConjoint=="aucun") {
                    $nomConjoint = addslashes($nomConjoint);
                    $prenomConjoint = addslashes($prenomConjoint);
                    $emailConjoint = addslashes($emailConjoint);
                    $photoConjoint = addslashes($photoConjoint);
                    $professionConjoint = addslashes($professionConjoint);
                    $requette = "INSERT INTO `conjoint` (`idConjoint`, `nomConjoint`, `prenomConjoint`, `dateNaissanceConjoint`, `numerotelephoneConjoint`, `autreNumeroTelephoneConjoint`, `emailDuConjoint`, `photoConjoint`, `professionConjoint`, `sexeConjoint`, `idMembre`, `idFamille`,`codesecret`,`etat`) 
                    VALUES (NULL, '$nomConjoint', '$prenomConjoint', '$naissance', '$numeroTelephonique', '$autreNumero', '$emailConjoint', '$photoConjoint', '$professionConjoint', '$sexeConjoint', '$idMenbre', '$idFamille','$codesecret',0);";
                    $connectionBD->exec($requette);
        
        
                    echo"
                    <div class='alert alert-success' id=''>
                        <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                        <span class='glyphicon glyphicon-ok'></span> <strong>Conjoint(e) bien ajouté ! </strong> 
                    </div>
                        <script>
                            $('#nomConjoint').val('');

                            $('#prenomConjoint').val('');
                            $('#naissance').val('');
                            $('#numeroTelephonique').val('');
                            $('#autreNumero').val('');
                            $('#emailConjoint').val('');
                            $('#photoConjoint').val('');
                            $('#professionConjoint').val('');
                        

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
                        $nomConjoint = addslashes($nomConjoint);
                        $prenomConjoint = addslashes($prenomConjoint);
                        $emailConjoint = addslashes($emailConjoint);
                        $photoConjoint = addslashes($photoConjoint);
                        $professionConjoint = addslashes($professionConjoint);
                        $requette = "INSERT INTO `conjoint` (`idConjoint`, `nomConjoint`, `prenomConjoint`, `dateNaissanceConjoint`, `numerotelephoneConjoint`, `autreNumeroTelephoneConjoint`, `emailDuConjoint`, `photoConjoint`, `professionConjoint`, `sexeConjoint`, `idMembre`, `idFamille`,`codesecret`,`etat`) 
                        VALUES (NULL, '$nomConjoint', '$prenomConjoint', '$naissance', '$numeroTelephonique', '$autreNumero', '$emailConjoint', '$photoConjoint', '$professionConjoint', '$sexeConjoint', '$idMenbre', '$idFamille','$codesecret',0);";
                        $connectionBD->exec($requette);
            
            
                        echo"
                        <div class='alert alert-success' id=''>
                            <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                            <span class='glyphicon glyphicon-ok'></span> <strong>Conjoint(e) bien ajouté ! </strong> 
                        </div>
                            <script>
                                $('#nomConjoint').val('');

                                $('#prenomConjoint').val('');
                                $('#naissance').val('');
                                $('#numeroTelephonique').val('');
                                $('#autreNumero').val('');
                                $('#emailConjoint').val('');
                                $('#photoConjoint').val('');
                                $('#professionConjoint').val('');
                            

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