<?php
    header("Access-Control-Allow-Origin: *");

    //include("/Users/mvelasco/Socialware/Proyectos/Web/arca/cms/socialware/php/comunes/funciones.php");
    //include("/var/www/html/arca/cms/socialware/php/comunes/funciones.php");
    include("/home/1678977.cloudwaysapps.com/zxkxdcbsvk/public_html/cms/socialware/php/comunes/funciones.php");

    try {
        $intelimotor_apiKey = "89e42108c0292fdab98c7725d557ac5ac7b031c7dbfd5e4a8fc957f6c576e40a";
        $intelimotor_apiSecret = "df7d14926120badf19783f88b4b453cb37b681fbcbc8717a1df0f1c6e9b5aeb5";

        // Obtiene conexion a base de datos

        $conexion = obtenConexion();

        // Obtiene versiones

        $canal = curl_init();

        curl_setopt_array($canal, array(
            CURLOPT_URL => 'https://app.intelimotor.com/api/trims?apiKey=' . $intelimotor_apiKey . '&apiSecret=' . $intelimotor_apiSecret . '&getAll=true/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0
        ));

        $respuesta = curl_exec($canal);

        curl_close($canal);

        // Procesa versiones

        $respuesta = json_decode($respuesta);

        foreach ($respuesta->trims as $version) {
            $marca_id = $version->brand->id;
            $marca_nombre = $version->brand->name;

            $modelo_id = $version->model->id;
            $modelo_nombre = $version->model->name;

            $ano_id = $version->year->id;
            $ano_nombre = $version->year->name;

            $version_id = $version->trim->id;
            $version_nombre = $version->trim->name;

            consulta($conexion, "INSERT IGNORE INTO version (idMarca, marca, idModelo, modelo, idAno, ano, idVersion, version) VALUES ('" . $marca_id . "', '" . $marca_nombre . "', '" . $modelo_id . "', '" . $modelo_nombre . "', '" . $ano_id . "', '" . $ano_nombre . "', '" . $version_id . "', '" . $version_nombre . "')");
        }
    } catch (Error $e) {
    } catch (Exception $e) {
    }
?>
