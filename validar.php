<?php
require_once "includes/config.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

$usuario = trim($_POST["usuario"]);
$contrasena = trim($_POST["contrasena"]);

if ($usuario == USUARIO_ADMIN && $contrasena == CLAVE_ADMIN_HASH) {

    $_SESSION["usuario"] = $usuario;

    header("Location: panel.php");
    exit();

} else {

    $_SESSION["error"] = "Usuario o contraseña incorrectos.";

    header("Location: index.php");
    exit();
}
?>