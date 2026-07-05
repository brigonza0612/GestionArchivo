<?php

require_once "includes/auth.php";
require_once "includes/funciones.php";
require_once "clases/gestorArchivos.php";

$gestor = new GestorArchivos(CARPETA_UPLOADS);

if (isset($_GET["archivo"])) {

    $archivo = nombreSeguro($_GET["archivo"]);

    if ($gestor->eliminar($archivo)) {

        $_SESSION["mensaje"] = "Archivo eliminado correctamente.";

        $_SESSION["tipo"] = "correcto";

    } else {

        $_SESSION["mensaje"] = "No fue posible eliminar el archivo.";

        $_SESSION["tipo"] = "error";
    }

}

header("Location: panel.php");
exit();

?>