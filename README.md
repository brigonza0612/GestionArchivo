# Gestor de Archivos — Módulo de Seguridad y POO en PHP

Módulo web para **subir, listar, ver, descargar y eliminar archivos**,
desarrollado en PHP con Programación Orientada a Objetos y protegido
con inicio de sesión, aplicando buenas prácticas de seguridad web.

## 1. Descripción del sistema

El sistema permite a un usuario autenticado:

- Subir archivos **PDF, JPG o PNG** desde un formulario, con validación
  de tipo, tamaño y contenido real del archivo.
- Ver un **listado en tabla** con nombre, tamaño y fecha de subida.
- **Ver** (previsualizar) o **descargar** cualquier archivo subido.
- **Eliminar** archivos de forma segura, sin exponer la ruta real del
  servidor y sin permitir *path traversal*.

Todo el acceso al módulo requiere haber iniciado sesión previamente;
nadie puede subir ni ver archivos sin autenticarse.

### Estructura del proyecto

GestionArchivos/ 

│── clases/ 
│   └── GestorArchivos.php │ 
│ 
│── includes/ 
│   ├── auth.php 
│   ├── config.php 
│   └── funciones.php 
│ 
│── uploads/ 
│   └── .htaccess 
│ 
│── index.php 
│── validar.php 
│── panel.php 
│── subir.php 
│── eliminar.php 
│── descargar.php 
│── ver.php 
│── logout.php 
│── estilos.css 
│── README.md

## 2. Instrucciones de uso

## Requisitos
- PHP 8 o superior.
- Servidor Apache (XAMPP, WAMP o Laragon).
- Extensión FileInfo habilitada en PHP.

## Instalación
1. Copiar la carpeta del proyecto dentro del servidor web (por ejemplo, htdocs en XAMPP).
2. Iniciar Apache.
3. brir el navegador.
4. Ingresar a:
http://localhost/GestionArchivo/index.php
5. Iniciar sesión utilizando las credenciales configuradas en el archivo includes/config.php.
- Usuario: admin
- Contraseña: utpl123

Una vez autenticado, el usuario podrá:
- Subir archivos.
- Asignar un nombre personalizado.
- Visualizar los archivos.
- Descargar archivos.
- Eliminar archivos.

## 3. Explicación de la clase utilizada

### `GestorArchivos` (`GestorArchivos.php`)

La clase GestorArchivos concentra toda la lógica relacionada con la administración de archivos del sistema.

Cuenta con los siguientes métodos:

# __construct($directorio)

Inicializa el directorio donde se almacenarán los archivos y lo crea automáticamente si no existe.

subir($archivo, $nombrePersonalizado)

Permite subir un archivo al servidor realizando diferentes validaciones de seguridad antes de almacenarlo.

Durante este proceso se verifica:

- Tamaño máximo permitido.
- Tipo MIME del archivo.
- Extensión permitida.
- Nombre personalizado ingresado por el usuario.
- Que no existan archivos con el mismo nombre.

Si el archivo ya existe, el sistema agrega automáticamente un número consecutivo para evitar sobrescribirlo.

# listar()

Obtiene todos los archivos almacenados en la carpeta uploads y devuelve la siguiente información:

- Nombre.
- Tamaño.
- Fecha de modificación.

Estos datos son utilizados para construir la tabla del panel principal.

# eliminar($archivo)

Elimina un archivo seleccionado por el usuario después de validar su nombre mediante basename(), evitando accesos a rutas no autorizadas.

# formatoTamano($bytes)

Convierte el tamaño de los archivos desde bytes a KB o MB para facilitar su lectura.

### `Medidas de seguridad implementadas`

Durante el desarrollo del sistema se aplicaron las siguientes medidas de seguridad:

- Inicio de sesión obligatorio para acceder al módulo.
- Validación del tipo MIME mediante la extensión FileInfo.
- Validación de la extensión del archivo.
- Restricción de archivos únicamente a PDF, JPG y PNG.
- Límite máximo de carga de 5 MB.
- Limpieza del nombre personalizado eliminando caracteres especiales.
- Prevención de sobrescritura de archivos mediante nombres consecutivos.
- Protección contra ataques de Path Traversal utilizando la función basename().
- Protección de la carpeta uploads mediante un archivo .htaccess.
- Desactivación de la ejecución de archivos PHP dentro de la carpeta uploads.
- Restricción del listado de directorios dentro de uploads.



## 4. Tecnologías utilizadas
- PHP
- HTML5
- CSS3
- Programación Orientada a Objetos (POO)
- Apache
- JavaScript

## 4. Funcionamiento del sistema
El funcionamiento del módulo sigue el siguiente proceso:

- El usuario inicia sesión.
- Accede al panel principal.
- Selecciona un archivo.
- Puede modificar el nombre del archivo antes de subirlo.
- El sistema valida el tamaño, la extensión y el tipo MIME.
- El archivo se almacena en la carpeta uploads.
- El sistema actualiza automáticamente el listado de archivos.
- El usuario puede visualizar, descargar o eliminar cualquiera de los archivos registrados.

## Autor

Brigitte Estefanía Gonzabay

Universidad Técnica Particular de Loja (UTPL)

Carrera de Tecnologías de la Información

Desarrollo Web
