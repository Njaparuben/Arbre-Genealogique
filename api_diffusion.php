<?php
    session_start();
    include "connexionBdSatique.php";
    include "connexionBdDynamique.php";
    
    include "api_sms/API_Nexah.php";

    $nomBD = strtolower($_SESSION['nomFamille'].'-'.$_SESSION['numeroResponsable']);//fabrication du nom de la base de donnee
    $connectionBD = connectionBDDynamique($nomBD);


    /**
     * Ce programme permet d'envoyer les sms
     */
    if (isset($_POST['envoieMsgDiffusion'])) {

        $message = $_POST['message'];
        $usersms = $_SESSION['usersms'];
        $passwordsms = $_SESSION['passwordsms'];
        $senderId = $_SESSION['nomFamille'];

        if (str_replace(" ","",$message)!="") {
            
        
            $requette = "select nomMembre as nom, prenomMembre as prenom,  numerotelephone as numero ,autreNumeroTelephone as numerosecondaire  from membre where numerotelephone<>'aucun' or autreNumeroTelephone<>'aucun'
                        union
                        select nomConjoint as nom, prenomConjoint  as prenom, numerotelephoneConjoint as numero ,autreNumeroTelephoneConjoint as numerosecondaire from conjoint where numerotelephoneConjoint<>'aucun' or autreNumeroTelephoneConjoint<>'aucun'";

            $donnee = $connectionBD->query($requette);
            while ($resultat = $donnee->fetch()) {
                $numero = $resultat['numero'];
                $numerosecondaire = $resultat['numerosecondaire'];
                $nom = $resultat['nom'];
                $prenom = $resultat['prenom'];

                
                if ($numero == "aucun" && $numerosecondaire!="aucun") {
                    $numerovalide = $numerosecondaire;
                }
                
                if ($numero != "aucun" && $numerosecondaire=="aucun") {
                    $numerovalide = $numero;
                }


                if ($numero != "aucun" && $numerosecondaire!="aucun") {
                    $numerovalide = $numero;
                }

                sendSMS($usersms,$passwordsms,$senderId,$message,$numerovalide);
                echo"
                <div class='alert alert-success' id=''>
                    <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                    <span class='glyphicon glyphicon-ok'></span> <strong>$nom-$numerovalide</strong> 
                </div>
                ";

                
            }
            echo"
                <script>
                    $('#messageDiffusion').val('');
                </script>
            ";
        }else{
            echo"
            <div class='alert alert-danger' id=''>
                <a href='#' class = 'close' data-dismiss='alert' aria-label='close'> &times; </a> 
                <span class='glyphicon glyphicon-ok'></span> <strong>Impossible de diffuser un message vide !</strong> 
            </div>
            ";
        }
    }


    /**
     * Ce programme permet d'annuler la difusion de sms
     */
    if (isset($_POST['annulationDiffusionMessage'])) {
        echo"<div> </div>";
    }
?>