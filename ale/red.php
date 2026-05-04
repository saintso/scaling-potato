<?php
session_start();
$tel= $_POST['num'];
$pass= $_POST['pass'];
$con = mysqli_connect("localhost", "ale","123","adoines");
$da ="SELECT * FROM adoines WHERE numero = '$tel'";
$datito= mysqli_query($con,$da);
$dat1= mysqli_fetch_array($datito, MYSQLI_NUM);
if($dat1[0] == $tel){
	if($dat1[1] == $pass){
		$_SESSION['tel']=$dat1[0];
		echo "HOLAAAAAAAAAAA GOAP@";
	echo"<a href='res.php'> ver imagen good</a>";
	}
	else {
		echo"no es esa la contra";
	}
}
else{
	echo"usuario incorect0";
	}
?>