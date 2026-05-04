<?php
session_start();
if(isset($_SESSION['tel'])){
	echo "<a href='indext.php'> cerrar sesion </a>" ;
    session_destroy();
}
else{
	echo "no se puede cerrar sesion";
}
?>