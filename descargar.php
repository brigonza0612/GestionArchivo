<?php

require_once "includes/auth.php";
require_once "includes/funciones.php";

if (!isset($_GET["archivo"])) {

    die("Archivo inválido.");
}

$archivo = nombreSeguro($_GET["archivo"]);

$ruta = CARPETA_UPLOADS . $archivo;

if (!file_exists($ruta)) {

    die("Archivo no encontrado.");
}

header("Content-Description: File Transfer");
header("Content-Type: application/octet-stream");
header("X-Content-Type-Options: nosniff");
header("Content-Disposition: attachment; filename=\"" . $archivo . "\"");
header("Content-Length: " . filesize($ruta));

readfile($ruta);

exit();

?>