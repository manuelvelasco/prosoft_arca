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
        $ano = sanitiza($conexion, filter_input(INPUT_GET, "ano"));

        // Consulta base de datos

        $versiones_BD = consulta($conexion, "SELECT * FROM ("
                . "SELECT DISTINCT version FROM version WHERE marca = '" . $marca . "' AND modelo = '" . $modelo . "' AND ano= '" . $ano . "'"
                . " UNION ALL"
                . " SELECT DISTINCT version FROM vehiculo WHERE marca = '" . $marca . "' AND modelo = '" . $modelo . "' AND ano= '" . $ano . "' AND version NOT IN (SELECT DISTINCT version FROM version WHERE marca = '" . $marca . "' AND modelo = '" . $modelo . "' AND ano= '" . $ano . "')"
                . ") AS consulta ORDER BY version");

        $resultado .= "<versiones>";

        while ($version = obtenResultado($versiones_BD)) {
            $resultado .= "<version>";
            $resultado .= "<nombre>" . trim($version["version"]) . "</nombre>";
            $resultado .= "</version>";
        }

        $resultado .= "</versiones>";
    } catch (Exception $e) {
        $resultado = $e->getMessage();
    }

    echo $resultado;
?>
