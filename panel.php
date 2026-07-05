<?php

require_once "includes/auth.php";
require_once "clases/gestorArchivos.php";

$gestor = new GestorArchivos(CARPETA_UPLOADS);
$lista = $gestor->listar();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel Principal</title>

    <link rel="stylesheet" href="estilos.css">

</head>

<body>

<header>

    <h1>Sistema de Gestión de Archivos</h1>

    <nav>

        <p>
            Bienvenido,
            <strong><?php echo $_SESSION["usuario"]; ?></strong>
        </p>

        <a href="logout.php">Cerrar sesión</a>

    </nav>

</header>

<main>

    <?php
    if (isset($_SESSION["mensaje"])) {
    ?>

        <div class="<?= $_SESSION["tipo"]; ?>">

            <?= $_SESSION["mensaje"]; ?>

        </div>

    <?php

        unset($_SESSION["mensaje"]);
        unset($_SESSION["tipo"]);
    }
    ?>

    <section>

        <h2>Subir nuevo archivo</h2>

        <form action="subir.php" method="POST" enctype="multipart/form-data">

            <label>Seleccionar archivo</label>

            <input type="file" id="archivo" name="archivo" accept=".pdf,.jpg,.png" required>
           
            <label>Nombre del archivo</label>

            <input type="text" id="nombreArchivo" name="nombreArchivo" required>

            <button type="submit">

                Subir Archivo

            </button>

        </form>

        <script>
        document.getElementById("archivo").addEventListener("change", function(){

            let nombre = this.files[0].name;

            nombre = nombre.substring(0,nombre.lastIndexOf('.'));

            document.getElementById("nombreArchivo").value = nombre;

        });

        </script>

    </section>

    <section>

        <h2>Archivos registrados</h2>

        <table>

            <tr>

                <th>Nombre</th>

                <th>Tamaño</th>

                <th>Fecha</th>

                <th>Acciones</th>

            </tr>

            <?php foreach ($lista as $archivo) { ?>

                <tr>

                    <td><?= $archivo["nombre"] ?></td>

                    <td><?= $gestor->formatoTamano($archivo["tamano"]) ?></td>

                    <td><?= $archivo["fecha"] ?></td>

                <td>

                    <div class="acciones">

                    <a class="btn btn-ver"
                    href="ver.php?archivo=<?= urlencode($archivo["nombre"]) ?>"
                    target="_blank"
                    rel="noopener noreferrer">
                    Ver 👀
                  
                    </a>

                    <a class="btn btn-descargar"
                    href="descargar.php?archivo=<?= urlencode($archivo["nombre"]) ?>">
                    Descargar ⬇️

                    </a>

                    <a class="btn btn-eliminar"
                    href="eliminar.php?archivo=<?= urlencode($archivo["nombre"]) ?>"
                    onclick="return confirm('¿Está seguro de eliminar este archivo?')">
                    Eliminar 🗑️

                    </a>

                    </div>

                </td>

                </tr>

            <?php } ?>

        </table>

    </section>

</main>

<footer>

    <p>

        Desarrollo Web - Brigitte Gonzabay

    </p>

</footer>

</body>

</html>