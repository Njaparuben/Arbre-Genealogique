<?php

	

    function connectionBDDynamique($nomBd){
        $connectionD=null;
        try {
            //$connectionD = new PDO("mysql:host=localhost; dbname=easytech_gestionfamilliale".$nomBd, "root", "");
             $connectionD = new PDO("mysql:host=localhost; dbname=easytech_".$nomBd, "root", "");
           
            
            //$connection = new PDO("mysql:host=localhost; dbname=masterpi2021_transaction_financiere", "masterpi2021", "H@.mastowld/21");
           
        } catch (PDOException $e) {
            
            $connectionD=null;
            
        }


        return $connectionD;

    }
	
?>