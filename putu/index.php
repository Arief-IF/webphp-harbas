<?php 

$mnu=""; 
if(isset($_GET["mnu"])) {
	$mnu=$_GET["mnu"] ;
	}
	
require_once "layout/head.php" ;
require_once "layout/header.php" ;
	
if($mnu=="profil"){include"profil.php";}
else if($mnu=="prestasi"){include"prestasi.php";}
else if($mnu=="struktur"){include"struktur.php";}
else {include"home.php";}

include "layout/footer.php";
include "layout/js.php";

?>
	
	
	
	
	
	
	
	
	
	
	
	
	