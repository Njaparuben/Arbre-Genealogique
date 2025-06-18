<?php




                                
    session_start();// inclusion de la session
    include "connexionBdSatique.php";
    include "connexionBdDynamique.php";
    

    

    /**
     * Fonction qui prend le nom d'un membre et retourne son conjoint 
     */
    function conjoint($idmembre ){
        $idConjoint = "";
        $nomConjoint  = "";
        $prenomConjoint  = "";
        $dateNaissanceConjoint  = "";
        $numerotelephoneConjoint  = "";
        $autreNumeroTelephoneConjoint   = "";
        $emailDuConjoint  = "";
        $photoConjoint  = "";
        $professionConjoint  = "";
        $sexeConjoint  = "";
        $idMembre  = "";
        $idFamille  = "";

        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);


        $requetteConjoint = "select * from conjoint where idMembre ='$idmembre'";
        $donneeConjoint = $connectionBD->query($requetteConjoint);
        while ($resultatConjoint = $donneeConjoint->fetch()) {
            if ($resultatConjoint['idMembre']== $idmembre) {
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

                return array($idConjoint,$nomConjoint,$prenomConjoint,$dateNaissanceConjoint,$numerotelephoneConjoint,$autreNumeroTelephoneConjoint,$emailDuConjoint,$photoConjoint,$professionConjoint,$sexeConjoint,$idMembre ,$idFamille);
            }
        }

         
    }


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
     * Cette fonction renvoi le nombre de personnne qu'on aura a representer sur la la ligne d'une generation
     */
    function nombrepersonnegeneration($generation){
        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);


        $cmpt = 0;
        $requette = "select * from membre where idGenration = '$generation'";
        $donnee = $connectionBD->query($requette);
        while ($resultat = $donnee->fetch()) {
            $idmembre = $resultat['idMembre'];
            $cmpt = $cmpt + 1;
            

            // je recherche les conjoints pour les prendres en compte pendants l'affichage 

            $rekconj = "select * from conjoint where idMembre ='$idmembre'";
            $donneeconj = $connectionBD->query($rekconj);
            while ($resultatconj = $donneeconj->fetch()) {
                $cmpt = $cmpt + 1;
            }
            //fin
        }
        return $cmpt;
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


   




    /**
     * Ce programme nous permet de lister la genealogie
     */
    if (isset($_POST['genealogieFamille'])) {
        $permission=0;

        $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
        $connectionBD = connectionBDDynamique($nomBD);

        echo"
            <div id='geneo'>

            
        ";
        
        $rekRacine = "select * from membre where idGenration ='1'";
        $donneeRacine = $connectionBD->query($rekRacine);
        while ($resultatRacine = $donneeRacine->fetch()) {
            echo'

            <div style="width:110px; text-align:center; margin-right:10px" id="">
                <div id="tof" style="text-align:center;  background:rgb(207, 207, 226);">
                    <img src="images/IMG-20210803-WA0005.jpg" alt=""  style="text-align:center;border-radius:50%; width:70px; height:70px;">
                </div>

                <div id="informationPersonne" style="background:rgb(231, 231, 240); width:110px; font-size: x-small; ">
                    <div>Tepndue wanko</div>
                    <div>Oswald Dubien</div>
                    <div>670857806  32ans</div>
                </div>

                <div style="height:10px;width:2px; background:black; margin-left:59px;" ></div>

            </div>
            
            ';

            
           
           

            
        }

        echo"
            </div>

            
                <div style='width:121px; height:1px; background:black; margin-right:auto; margin-left:auto;'></div>
                <div style='width:2px; height:10px; background:black; margin-right:auto; margin-left:auto;'></div>

            
        ";
//fin de la generation 1 .................................................................................**********************************


      

        // je recupere le nombre de personne pour un couple 

        //je vais comparer la taille entre la generation futur et la generation actuelle 



        $nbrepersonneGeneration = nombrepersonnegeneration(2);
        $nbrepersonneGenerationFutur = nombrepersonnegeneration(3);
        if ($nbrepersonneGeneration>$nbrepersonneGenerationFutur) {
            $nbrepersonneGeneration = $nbrepersonneGeneration;
        }else{
            $nbrepersonneGeneration = $nbrepersonneGenerationFutur;

        }
        
        $tailleTrait = 300*$nbrepersonneGeneration;



        echo"
            
                <div style='width:".$tailleTrait."px; height:1px; background:black; margin-right:auto; margin-left:auto;'></div>
        ";

        

        echo"
            <div id='gn2'>
            
                <div  style='width:".$tailleTrait."px; display:flex; justify-content: space-between;  '>
        ";


// debut du travail pour la generation 2 .........................................................................................********************
        
        $requetteGn = "select * from membre where idGenration='2'";
        $donneeGn = $connectionBD->query($requetteGn);

        $tableauMembreGeneration= []; // ce tableau me permet de stocker les identifiants des parents
        $cmtInc = 0; // cessi est un compteur incrementation pour remplir le tableau
        $infomembre = "";// ceci designe l'information du membre a sauvegarder  dans le tableau tableauMembreGeneration

        while ($resultatGn = $donneeGn->fetch()) {
            $idMembre = $resultatGn['idMembre'];
            $nomMembre  = $resultatGn['nomMembre'];
            $prenomMembre  = $resultatGn['prenomMembre'];
            $dateNaissance = $resultatGn['dateNaissance'];
            $numerotelephone   = $resultatGn['numerotelephone'];
            $autreNumeroTelephone  = $resultatGn['autreNumeroTelephone'];
            $emailDuMembre  = $resultatGn['emailDuMembre'];
            $photo  = $resultatGn['photo'];
            $professionMembre = $resultatGn['professionMembre'];
            $sexeMembre  = $resultatGn['sexeMembre'];
            $NomPere  = $resultatGn['NomPere'];
            $NomMere  = $resultatGn['NomMere'];
            $idGenration  = $resultatGn['idGenration'];
            $idFamille  = $resultatGn['idFamille'];

            //affectation de l'identifiant du membre a  la variable infomembre

            $infomembre = $infomembre."MF.".$idMembre.":".$sexeMembre;

            


            
            if (nbreconjoint($idMembre)==0) {
                $infomembre = $infomembre."|"."aucun";

                echo'
                    <div style="width:110px; text-align:center; margin-right:10px;  id="">
                        <div id="tof" style="text-align:center;  background:rgb(207, 207, 226);">
                            <img src="images/IMG-20210803-WA0005.jpg" alt=""  style="text-align:center;border-radius:50%; width:70px; height:70px;">
                        </div>

                        <div id="informationPersonne" style="background:rgb(231, 231, 240); width:110px; font-size: x-small; ">
                            <div>Tepndue wanko</div>
                            <div>Oswald Dubien</div>
                            <div>670857806  32ans</div>
                        </div>

                        <div style="height:10px;width:2px; background:black; margin-left:64px;" ></div>

                    </div>
                ';
                

            }


            if (nbreconjoint($idMembre)>=1) {
               

                echo'

                    <div id="couple" >

                        <div style="width:110px; text-align:center; margin-right:10px;  id="">
                            <div id="tof" style="text-align:center;  background:rgb(207, 207, 226);">
                                <img src="images/IMG-20210803-WA0005.jpg" alt=""  style="text-align:center;border-radius:50%; width:70px; height:70px;">
                            </div>

                            <div id="informationPersonne" style="background:rgb(231, 231, 240); width:110px; font-size: x-small; ">
                                <div>Tepndue wanko</div>
                                <div>Oswald Dubien</div>
                                <div>670857806  32ans</div>
                            </div>

                            <div style="height:10px;width:2px; background:black; margin-left:64px;" ></div>

                            <div style="width:121px; height:1px; background:black; margin-left:64px; "></div>
                            <div style="width:2px; height:10px; background:black; margin-left: 120px;"></div>

                        </div>
                    ';


                    
                    $requetteConjoint = "select * from conjoint where idMembre ='$idMembre'";
                    $donneeConjoint = $connectionBD->query($requetteConjoint);
                    while ($resultatConjoint = $donneeConjoint->fetch()) {
                        if ($resultatConjoint['idMembre']== $idMembre) {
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

                            $infomembre = $infomembre."|CJ.".$idConjoint.":".$sexeConjoint;
                        
                   
                    
                            echo'

                            <div style="width:110px; text-align:center;margin-right:0px;"  id="" >
                                <div id="tof" style="text-align:center;  background:rgb(207, 207, 226);">
                                    <img src="images/IMG-20210803-WA0005.jpg" alt=""  style="text-align:center;border-radius:50%; width:70px; height:70px;">
                                </div>

                                <div id="informationPersonne" style="background:rgb(231, 231, 240); width:110px; font-size: x-small; ">
                                    <div>Tepndue wanko</div>
                                    <div>Oswald Dubien</div>
                                    <div>670857806  32ans</div>
                                </div>

                                <div style="height:10px;width:2px; background:black; margin-left:64px;" ></div>

                            </div>
                            
                    
                            ';

                    
                        }
                    }

                    echo'
                        </div>
                    ';
                          
            }

       

            $tableauMembreGeneration[$cmtInc]=$infomembre;
            $cmtInc = $cmtInc+1;
            $infomembre = "";

            
        }


        echo"

                </div>
            </div>
           
        ";


       
                    

        //fin de la generation 2


        // debut de l'automatisme pour la generation 3.....................................


        for ($i=3; $i <= nbreGeneration() ; $i++) { 


            $ancienTailleTrait = $tailleTrait;

            $nbrepersonneGenerationAnterieur = nombrepersonnegeneration($i-1);
            $nbrepersonneGeneration = nombrepersonnegeneration($i);
            $nbrepersonneGenerationFutur = nombrepersonnegeneration($i+1);
            if ($nbrepersonneGeneration>$nbrepersonneGenerationFutur) {
                $nbrepersonneGeneration = $nbrepersonneGeneration;
            }else{
                $nbrepersonneGeneration = $nbrepersonneGenerationFutur;

            }

            if ($nbrepersonneGeneration>$nbrepersonneGenerationAnterieur) {
                $nbrepersonneGeneration = $nbrepersonneGeneration;
            }else{
                $nbrepersonneGeneration = $nbrepersonneGenerationAnterieur;
            }


            $tailleTrait = 200*$nbrepersonneGeneration;

            if ($ancienTailleTrait>$tailleTrait) {
                $tailleTrait = $ancienTailleTrait;
            }else{
                $tailleTrait = $tailleTrait;
            }

            
        
       
            $tableauMembreGenerationIntermediaire= [];
            $infomembre = "";
            $cmpt = 0;

            echo"
                <div id='gn2'>
                
                    <div  style='width:".$tailleTrait."px; display:flex; justify-content: space-between;  '>
            ";
            foreach($tableauMembreGeneration as $key => $val){
            
                
                echo"
                    <div style='width:".$tailleTrait/sizeof($tableauMembreGeneration)."px; display:flex; justify-content: center; background:red; margin-right:1px;'>
                        
                ";

                //requette pour voir si chaque personnne a  un ou des enfant 
                if (explode("|",$val)[1]!="aucun") {

                    if (explode(":",explode("|",$val)[0])[1]=="Homme") {
                        $idpere= explode(":",explode("|",$val)[0])[0];
                    }else{
                        $idMere= explode(":",explode("|",$val)[0])[0];
                    }
        
                    if (explode(":",explode("|",$val)[1])[1]=="Homme") {
                        $idpere= explode(":",explode("|",$val)[1])[0];
                    }else{
                        $idMere= explode(":",explode("|",$val)[1])[0];
                    }

                    $nbrepersonneFamille = nbreenfantcouple($idpere,$idMere);//indique le nombre d'enfant dans la famille

                    if(nbreenfantcouple($idpere,$idMere)==0){// si la fammille n'a pas d'enfant
                        $infomembre="aucun|aucun";

                        $tableauMembreGenerationIntermediaire[$cmpt]  = $infomembre;
                        $infomembre = "";
                        $cmpt = $cmpt + 1;
                        
                    }else{

                        $requetteA = "select * from membre where NomPere = '$idpere' AND NomMere ='$idMere' ";
                        $donneA = $connectionBD->query($requetteA);
                    
                        while ($resultatA=$donneA->fetch()) {
                        
                            $idMembre = $resultatA['idMembre'];
                            $nomMembre  = $resultatA['nomMembre'];
                            $prenomMembre  = $resultatA['prenomMembre'];
                            $dateNaissance = $resultatA['dateNaissance'];
                            $numerotelephone   = $resultatA['numerotelephone'];
                            $autreNumeroTelephone  = $resultatA['autreNumeroTelephone'];
                            $emailDuMembre  = $resultatA['emailDuMembre'];
                            $photo  = $resultatA['photo'];
                            $professionMembre = $resultatA['professionMembre'];
                            $sexeMembre  = $resultatA['sexeMembre'];
                            $NomPere  = $resultatA['NomPere'];
                            $NomMere  = $resultatA['NomMere'];
                            $idGenration  = $resultatA['idGenration'];
                            $idFamille  = $resultatA['idFamille'];
                
                            //affectation de l'identifiant du membre a  la variable infomembre
                
                            $infomembre = $infomembre."MF.".$idMembre.":".$sexeMembre;
                
                            if (nbreconjoint($idMembre)==0) {
                                $infomembre = $infomembre."|"."aucun";
                                
                
                                echo'
                                    <div style="width:110px; text-align:center; margin-right:10px;  id="">

                                        <div style="width:120px; height:1px; background:black;"></div>

                                        <div id="tof" style="text-align:center;  background:rgb(207, 207, 226);">
                                            <img src="images/IMG-20210803-WA0005.jpg" alt=""  style="text-align:center;border-radius:50%; width:70px; height:70px;">
                                        </div>
                
                                        <div id="informationPersonne" style="background:rgb(231, 231, 240); width:110px; font-size: x-small; ">
                                            <div>Tepndue wanko</div>
                                            <div>Oswald Dubien</div>
                                            <div>670857806  32ans</div>
                                        </div>
                
                                        <div style="height:10px;width:2px; background:black; margin-left:64px;" ></div>
                
                                    </div>
                                ';
                            }
                
                
                            if (nbreconjoint($idMembre)>=1) {
                                $nbreconjoint = (nbreconjoint($idMembre))*110;
                            
                
                                echo'
                
                                    <div id="couple" >
                                       
                
                                        <div style="width:110px; text-align:center;   id="">
                                            <div style="width:120px; height:1px; background:black; z-index:999;" ></div>

                                            <div id="tof" style="text-align:center;  background:rgb(207, 207, 226);">
                                                <img src="images/IMG-20210803-WA0005.jpg" alt=""  style="text-align:center;border-radius:50%; width:70px; height:70px;">
                                            </div>
                
                                            <div id="informationPersonne" style="background:rgb(231, 231, 240); width:110px; font-size: x-small; ">
                                                <div>Tepndue wanko</div>
                                                <div>Oswald Dubien</div>
                                                <div>670857806  32ans</div>
                                            </div>
                
                                            <div style="height:10px;width:2px; background:black; margin-left:64px;" ></div>


                                            <div style="width:121px; height:1px; background:black; margin-left:64px; "></div>
                                            <div style="width:2px; height:10px; background:black; margin-left: 120px;"></div>
                
                                        </div>

                                        <div style="width:10px; height: 2px; background:black; margin-top:50px; "></div>
                                ';
                
                
                                    
                                    $requetteConjoint = "select * from conjoint where idMembre ='$idMembre'";
                                    $donneeConjoint = $connectionBD->query($requetteConjoint);
                                    while ($resultatConjoint = $donneeConjoint->fetch()) {
                                        if ($resultatConjoint['idMembre']== $idMembre) {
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
                
                                            $infomembre = $infomembre."|CJ.".$idConjoint.":".$sexeConjoint;
                                        
                                
                                    
                                            echo'
                
                                            <div style="width:110px; text-align:center;margin-right:10px;"  id="" >

                                                <div style="width:'.$nbreconjoint.'px; height:1px; background:black; z-index:999;" ></div>  

                                                <div id="tof" style="text-align:center;  background:rgb(207, 207, 226);">
                                                    <img src="images/IMG-20210803-WA0005.jpg" alt=""  style="text-align:center;border-radius:50%; width:70px; height:70px;">
                                                </div>
                
                                                <div id="informationPersonne" style="background:rgb(231, 231, 240); width:110px; font-size: x-small; ">
                                                    <div>Tepndue wanko</div>
                                                    <div>Oswald Dubien</div>
                                                    <div>670857806  32ans</div>
                                                </div>
                
                                                <div style="height:10px;width:2px; background:black; margin-left:64px;" ></div>
                
                                            </div>
                                            
                                    
                                            ';
                
                                    
                                        }
                                    }
                
                                    echo'</div>';
                                    
                            }

                            $tableauMembreGenerationIntermediaire[$cmpt]  = $infomembre;
                            $infomembre = "";
                            $cmpt = $cmpt + 1;
                
                
                            


                        }
                    }
                }
                echo"</div>";


            }
        

            $tableauMembreGeneration=[];
            $tableauMembreGeneration = $tableauMembreGenerationIntermediaire;
            
            $tableauMembreGenerationIntermediaire=[];

            echo"
                    </div>
                </div>

            
            ";
        }

        
        

        

    
    var_dump($tableauMembreGeneration);
    echo sizeof($tableauMembreGeneration);
    
    }


?>