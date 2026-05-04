<?php
setcookie("idioma", "español", time() + 1, "/");

if (isset($_COOKIE["idioma"])) {
    echo "Cookie establecida: " . $_COOKIE["idioma"];
} else {
    echo "Cookie no disponible todavía.";
}
?>
<html>
<html>
<head>
</head>
<body>
bienvenido a fans de ado
<form action="red.php" method="POST">
    ingresa tu numero <input type="number" name="num"><br>
    ingresa tu contraseña <input type="password" name="pass"><br>
    <input type="submit" value="enviar">
</form>
</body>