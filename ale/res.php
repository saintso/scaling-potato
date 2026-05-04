<?php
session_start();
if(isset($_SESSION['tel'])){
echo "<img src='ado.png'>";
echo "<a href='rep.php'> cerrar sesion </a>" ;

}
else{
	echo "seccion no iniciada";
}
?>