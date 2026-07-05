<?php

require_once "includes/auth.php";
require_once "clases/gestorArchivos.php";

$gestor = new GestorArchivos(CARPETA_UPLOADS);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verificar que exista el archivo
    if (!isset($_FILES["archivo"])) {

        $_SESSION["mensaje"] = "No se seleccionó ningún archivo.";
        $_SESSION["tipo"] = "error";

        header("Location: panel.php");
        exit();
    }

    // Verificar que llegue el nombre personalizado
    if (!isset($_POST["nombreArchivo"]) || trim($_POST["nombreArchivo"]) == "") {

        $_SESSION["mensaje"] = "Debe ingresar un nombre para el archivo.";
        $_SESSION["tipo"] = "error";

        header("Location: panel.php");
        exit();
    }

    // Obtener el nombre escrito por el usuario
    $nombre = trim($_POST["nombreArchivo"]);

    // Enviar el archivo y el nombre al método subir()
    $resultado = $gestor->subir($_FILES["archivo"], $nombre);

    if ($resultado === true) {

        $_SESSION["mensaje"] = "Archivo subido correctamente.";
        $_SESSION["tipo"] = "correcto";

    } else {

        $_SESSION["mensaje"] = $resultado;
        $_SESSION["tipo"] = "error";
    }
}

header("Location: panel.php");
exit();

?>