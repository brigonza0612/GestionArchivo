<?php

class GestorArchivos
{
    // Carpeta donde se almacenan los archivos
    private $directorio;

    // Tipos permitidos
    private $tiposPermitidos = ["application/pdf", "image/jpeg", "image/png"];

    // Extensiones permitidas
    private $extensionesPermitidas = ["pdf", "jpg", "png"];

    // Tamaño máximo (5 MB)
    private $tamanoMaximo = 5 * 1024 * 1024;

    public function __construct($directorio)
    {
        $this->directorio = $directorio;

        if (!is_dir($this->directorio)) {
            mkdir($this->directorio, 0777, true);
        }
    }


public function subir($archivo, $nombrePersonalizado)
{

    // Verificar si hubo errores al subir
    if ($archivo["error"] != UPLOAD_ERR_OK) {
        return "Error al subir el archivo.";
    }

    // Verificar tamaño máximo
    if ($archivo["size"] > $this->tamanoMaximo) {
        return "El archivo supera el tamaño permitido (5 MB).";
    }

    // Obtener el tipo MIME real
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $archivo["tmp_name"]);
    finfo_close($finfo);

    if (!in_array($mime, $this->tiposPermitidos)) {
        return "Solo se permiten archivos PDF, JPG y PNG.";
    }

    // Obtener extensión original
    $extension = strtolower(pathinfo($archivo["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $this->extensionesPermitidas)) {
        return "La extensión del archivo no está permitida.";
    }

    // Limpiar el nombre ingresado por el usuario
    $nombrePersonalizado = trim($nombrePersonalizado);

    // Reemplazar espacios por guiones bajos
    $nombrePersonalizado = str_replace(" ", "_", $nombrePersonalizado);

    // Eliminar caracteres especiales
    $nombrePersonalizado = preg_replace('/[^A-Za-z0-9_-]/', '', $nombrePersonalizado);

    // Validar que no quede vacío
    if (empty($nombrePersonalizado)) {
        return "Debe ingresar un nombre válido para el archivo.";
    }

    // Crear nombre final
    $nuevoNombre = $nombrePersonalizado . "." . $extension;

    // Evitar sobrescribir archivos
    $contador = 1;

    while (file_exists($this->directorio . $nuevoNombre)) {

        $nuevoNombre = $nombrePersonalizado . "_" . $contador . "." . $extension;

        $contador++;
    }

    if (move_uploaded_file(
        $archivo["tmp_name"],
        $this->directorio . $nuevoNombre
    )) {

        return true;
    }

    return "No fue posible guardar el archivo.";
}

    public function listar()
    {

        $lista = [];

        $archivos = scandir($this->directorio);

        foreach ($archivos as $archivo) {

            if ($archivo == "." || $archivo == "..") {
                continue;
            }

            $ruta = $this->directorio . $archivo;

            $lista[] = [

                "nombre" => $archivo,

                "tamano" => filesize($ruta),

                "fecha" => date(
                    "d/m/Y H:i:s",
                    filemtime($ruta)
                )

            ];
        }

        return $lista;
    }

    public function eliminar($archivo)
    {

        $archivo = basename($archivo);

        $ruta = $this->directorio . $archivo;

        if (file_exists($ruta)) {

            unlink($ruta);

            return true;
        }

        return false;
    }

    public function formatoTamano($bytes)
    {

        if ($bytes >= 1048576) {

            return round($bytes / 1048576, 2) . " MB";
        }

        if ($bytes >= 1024) {

            return round($bytes / 1024, 2) . " KB";
        }

        return $bytes . " Bytes";
    }

}

?>