<?php
    header("Access-Control-Allow-Origin: *");

    include("../comunes/funciones.php");

    // Inicializa variable de salida

    $resultado = "";

    try {

        // Obtiene conexion a base de datos

        $conexion = obtenConexion();

        // Obtiene parametros de request

        $marca = sanitiza($conexion, filter_input(INPUT_GET, "marca"));
        $modelo = sanitiza($conexion, filter_input(INPUT_GET, "modelo"));

        // Consulta base de datos

        $versiones_BD = consulta($conexion, "SELECT * FROM ("
                . "SELECT DISTINCT ano FROM version WHERE marca = '" . $marca . "' AND modelo = '" . $modelo . "'"
                . " UNION ALL"
                . " SELECT DISTINCT ano FROM vehiculo WHERE marca = '" . $marca . "' AND modelo = '" . $modelo . "' AND ano NOT IN (SELECT DISTINCT ano FROM version WHERE marca = '" . $marca . "' AND modelo = '" . $modelo . "')"
                . ") AS consulta ORDER BY ano");

        $resultado .= "<anos>";

        while ($version = obtenResultado($versiones_BD)) {
            $resultado .= "<ano>";
            $resultado .= "<nombre>" . trim($version["ano"]) . "</nombre>";
            $resultado .= "</ano>";
        }

        $resultado .= "</anos>";
    } catch (Exception $e) {
        $resultado = $e->getMessage();
    }

    echo $resultado;
?>
