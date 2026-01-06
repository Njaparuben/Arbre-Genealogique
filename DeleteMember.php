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
// Amélioration par LeslyAs - Janvier 2026
// Module de suppression de membres
        include "navbar.php";
    ?>

    <div class="form-group container" style="">
        <input type="text" class="form-control" placeholder="Rechercher"  id="namemember">

    </div>

    <div id="afficheAlert"></div>

    

    <div style="overflow:scroll;" id="tableMembre">

    </div>

    <div class="">
        <center>
            <ul class="pagination" id="get_pagination">
                <!--le Ajax gere le reste ici  (cest lui qui remplira les pqginqtion)-->
            </ul>
        </center>
	</div>





</body>





<div class="modal fade" id="popupOptionMembre" tabindex="-1" role="dialog" aria-labelledby="titrePopUp" aria-hidden="true"> 
                
                <div class="modal-dialog"> 

                <div class="modal-content" id="zonneChangeable"> 
                   <!-- ici ajax complet le reste de la popup -->

                </div> 

                </div> 

                </div><br><br>

            
                <!-- Fin du pop modal  creation compte banque-->

</html>