<?php
include_once "../utils/funciones.php";

require "../control/encrypt.php";
$datos = datasubmited();
$handler = new encrypt();
// 2. Encriptar
$textoCifrado = $handler->encriptar($datos["clave"], $datos["texto"]);

echo $textoCifrado;