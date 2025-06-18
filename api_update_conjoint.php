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
            

            $idFamille = $_SESSION['idFamille'];


            
            $codesecret = $_SESSION['codesecret'];


            $nomConjoint = addslashes($nomConjoint);
            $prenomConjoint = addslashes($prenomConjoint);
            $emailConjoint = addslashes($emailConjoint);
            $photoConjoint = addslashes($photoConjoint);
            $professionConjoint = addslashes($professionConjoint);

            $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
            $connectionBD = connectionBDDynamique($nomBD);

    
            if(str_replace(" ","",$nomConjoint)!="" && str_replace(" ","",$sexeConjoint)!="" && str_replace(" ","",$professionConjoint)!="" && str_replace(" ","",$prenomConjoint)!="" && str_replace(" ","",$naissance)!=""){
    
                if(str_replace(" ","",$autreNumero)==""){
                    $autreNumero = "aucun";
                }
                if(str_replace(" ","",$emailConjoint)==""){
                    $emailConjoint = "aucun";
                }

                if(str_replace(" ","",$numeroTelephonique)=="" ){
                    $numeroTelephonique="aucun";
                }
    


                if(str_replace(" ","",$photoConjoint)==""){
                    $requette = "UPDATE `conjoint` SET `nomConjoint` = '$nomConjoint', `prenomConjoint` = '$prenomConjoint',
                     `dateNaissanceConjoint` = '$naissance', `numerotelephoneConjoint` = '$numeroTelephonique', `autreNumeroTelephoneConjoint` = '$autreNumero',
                      `emailDuConjoint` = '$emailConjoint',  `professionConjoint` = '$professionConjoint',
                     `sexeConjoint` = '$sexeConjoint' WHERE `conjoint`.`codesecret` = '$codesecret'";
                    $connectionBD->exec($requette);


                }else{
                    $sourcePath = $_FILES['photoConjoint']['tmp_name'];
                    $targetPath = "images/".$_FILES['photoConjoint']['name'];
    
                    if ($extension != "png" && $extension != "jpg" && $extension!="jpeg") {
                   
                    }elseif ($extension == "png" || $extension == "jpg" || $extension=="jpeg"){
                        move_uploaded_file($sourcePath,$targetPath);
                    }




                    if ($extension != "png" && $extension != "jpg" && $extension!="jpeg") {
                        echo"
                        <div class='alert alert-danger' id=''>
                            <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                            <span class='glyphicon glyphicon-ok'></span> <strong>type de fichier incorrect ! </strong> 
                        </div>";
                    }elseif ($extension == "png" || $extension == "jpg" || $extension=="jpeg"){
                        $requette = "UPDATE `conjoint` SET `nomConjoint` = '$nomConjoint', `prenomConjoint` = '$prenomConjoint',
                     `dateNaissanceConjoint` = '$naissance', `numerotelephoneConjoint` = '$numeroTelephonique', `autreNumeroTelephoneConjoint` = '$autreNumero',
                      `emailDuConjoint` = '$emailConjoint', `photoConjoint` = '$photoConjoint', `professionConjoint` = '$professionConjoint',
                     `sexeConjoint` = '$sexeConjoint' WHERE `conjoint`.`codesecret` = '$codesecret'";
                    $connectionBD->exec($requette);


                    echo"

                    <div class='alert alert-success' id=''>
                        <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                        <span class='glyphicon glyphicon-ok'></span> <strong>Modification du conjoint ok !  </strong> 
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
                                    <label>Entrez votre code secret<span id="indiqueObligatoire">*</span> </label>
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
    
    
            }else{
                echo"
                <div class='alert alert-danger' id=''>
                    <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                    <span class='glyphicon glyphicon-ok'></span> <strong>Attention ! Remplir tous les champs obligatoire ! </strong> 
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
                                    <label>Entrez votre code secret<span id="indiqueObligatoire">*</span> </label>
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