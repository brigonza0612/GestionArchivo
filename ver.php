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

$mime = mime_content_type($ruta);

$permitidos = [

    "application/pdf",

    "image/jpeg",

    "image/png"

];

if (!in_array($mime, $permitidos)) {

    die("Formato no permitido.");
}

header("Content-Type: " . $mime);
header("Content-Disposition: inline; filename=\"$archivo\"");

readfile($ruta);

exit();

?>