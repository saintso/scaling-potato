<?php
setcookie("idioma", "español", time() + 3600, "/");

if (isset($_COOKIE["idioma"])) {
    echo "Cookie establecida: " . $_COOKIE["idioma"];
} else {
    echo "Cookie no disponible todavía.";
}
?>