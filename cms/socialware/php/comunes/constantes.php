<?php
    $charset = "utf-8";

    //$modo = "Desarrollo";
    $modo = "Produccion";

    if ($modo == "Desarrollo") {
        $rutaBase = "/Users/mvelasco/Socialware/Proyectos/Web/arca/";
        $urlBase = "http://localhost/web/arca/";
    } else {
        $rutaBase = "/home/1678977.cloudwaysapps.com/zxkxdcbsvk/public_html/";
        $urlBase = "https://seminuevosarca.com.mx/";
    }

    $constante_rutaConcesionarios = $rutaBase . "concesionarios/";
    $constante_urlConcesionarios = $urlBase . "concesionarios/";

    $constante_rutaMensajeros = $rutaBase . "mensajeros/";
    $constante_urlMensajeros = $urlBase . "mensajeros/";

    $constante_rutaPosts = $rutaBase . "posts/";
    $constante_urlPosts = $urlBase . "posts/";

    $constante_rutaTramites = $rutaBase . "tramites/";
    $constante_urlTramites = $urlBase . "tramites/";

    $constante_rutaVehiculos = $rutaBase . "vehiculos/";
    $constante_urlVehiculos = $urlBase . "vehiculos/";
?>
