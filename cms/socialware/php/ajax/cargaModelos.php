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

        // Consulta base de datos

        $versiones_BD = consulta($conexion, "SELECT DISTINCT modelo FROM version WHERE marca = '" . $marca . "' ORDER BY modelo");

        $resultado .= "<modelos>";

        while ($version = obtenResultado($versiones_BD)) {
            $resultado .= "<modelo>";
            $resultado .= "<nombre>" . trim($version["modelo"]) . "</nombre>";
            $resultado .= "</modelo>";
        }

        $resultado .= "</modelos>";
    } catch (Exception $e) {
        $resultado = $e->getMessage();
    }

    echo $resultado;
?>
