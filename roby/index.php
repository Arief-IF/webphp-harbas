<?php 
if (version_compare(phpversion(), "5.3.0", ">=")  == 1)
  error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
else
  error_reporting(E_ALL & ~E_NOTICE);

require_once"konmysqli.php";


$mnu="";
if(isset($_GET["mnu"])){
	$mnu=$_GET["mnu"];
}

include"layout/head.php";
include"layout/navbar.php";
include"layout/header.php";

if($mnu=="profil"){require_once"profil.php";}
else if($mnu=="tentang"){require_once"tentang.php";}
else if($mnu=="stafguru"){require_once"stafguru.php";}
else if($mnu=="kontak"){require_once"kontak.php";}
else if($mnu=="login"){require_once"login.php";}
else { require_once"home.php";}	

include"layout/footer.php";	
include"layout/js.php";
?>