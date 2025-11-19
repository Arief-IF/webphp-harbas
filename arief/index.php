
<?php
if (version_compare(phpversion(), "5.3.0", ">=")  == 1)
  error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
else
  error_reporting(E_ALL & ~E_NOTICE);


$mnu="";
if(isset($_GET["mnu"])){
    $mnu=$_GET["mnu"];
	}


require_once"layout/head.php";
require_once"layout/header.php";

if($mnu=="home" || $mnu==""){
   require_once"layout/banner.php";
}


if($mnu=="profil"){include"profil.php";}
else if($mnu=="prestasi"){include"prestasi.php";}
else if($mnu=="struktur"){include"struktur.php";}
else if($mnu=="kontak"){include"kontak.php";}
else{include"home.php";}


include'layout/footer.php';
include"layout/js.php";
 ?>