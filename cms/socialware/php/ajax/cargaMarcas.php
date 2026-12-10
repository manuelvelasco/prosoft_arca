<?php
    header("Access-Control-Allow-Origin: *");

    include("../comunes/funciones.php");

    // Inicializa variable de salida

    $resultado = "";

    try {

        // Obtiene conexion a base de datos

        $conexion = obtenConexion();

        // Consulta base de datos

        $versiones_BD = consulta($conexion, "SELECT DISTINCT marca FROM version ORDER BY marca");

        $resultado .= "<marcas>";

        while ($version = obtenResultado($versiones_BD)) {
            $resultado .= "<marca>";
            $resultado .= "<nombre>" . trim($version["marca"]) . "</nombre>";
            $resultado .= "</marca>";
        }

        $resultado .= "</marcas>";
    } catch (Exception $e) {
        $resultado = $e->getMessage();
    }

    echo $resultado;
?>