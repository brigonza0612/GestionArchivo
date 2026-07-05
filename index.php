<?php
require_once "includes/config.php";

if (isset($_SESSION["usuario"])) {
    header("Location: panel.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Gestión de Archivos</title>

<link rel="stylesheet" href="estilos.css">

</head>

<body>

<header>

<h1>Sistema de Gestión de Archivos</h1>

</header>

<main>

<section class="login">

<h2>Iniciar Sesión</h2>

<?php
if (isset($_SESSION["error"])) {

    echo "<p class='error'>" . $_SESSION["error"] . "</p>";

    unset($_SESSION["error"]);
}
?>

<form action="validar.php" method="POST">

<label>Usuario</label>

<input
type="text"
name="usuario"
required
autocomplete="off">

<label>Contraseña</label>

<input
type="password"
name="contrasena"
required>

<button type="submit">

Ingresar

</button>

</form>

</section>

</main>

<footer>

<p>

Desarrollo Web - Brigitte Gonzabay 

</p>

</footer>

</body>

</html>