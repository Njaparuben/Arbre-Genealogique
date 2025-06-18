<?php
	$connectionS;
	try {
		//$connectionS = new PDO("mysql:host=localhost; dbname=easytech_wetou-699849430", "root", "");
		$connectionS = new PDO("mysql:host=localhost; dbname=easytech_gestionfamilliale", "root", "");
		
		//$connection = new PDO("mysql:host=localhost; dbname=masterpi2021_transaction_financiere", "masterpi2021", "H@.mastowld/21");
	} catch (PDOException $e) {
		
		echo "Echec de connection a la base de donnée";
	}
	



	// $dbhost     = "localhost";
	// $dbuser     = "root";
	// $dbpass     = "dbpass";
	// $dbname     = "gestion_familliale";

	// $connectionS = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
	// mysqli_query($conn,"SET CHARACTER SET 'utf8'");
	// mysqli_query($conn,"SET SESSION collation_connection ='utf8_unicode_ci'");
?>