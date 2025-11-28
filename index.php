<?php
// web/index.php

// 1. ACTIVAMOS REPORTE DE ERRORES (Para que no salga pantalla gris si algo falla)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. CARGA DEL MODELO Y CONTROLADORES (RUTAS CORREGIDAS)
// Hemos quitado el "/../" porque 'app' está al lado, no atrás.
require_once __DIR__ . '/app/Config.php';
require_once __DIR__ . '/app/Model.php';
require_once __DIR__ . '/app/Controller.php';

// 3. ENRUTAMIENTO
$map = array(
    'inicio' => array('controller' =>'Controller', 'action' =>'inicio'),
    'listar' => array('controller' =>'Controller', 'action' =>'listar'),
    'insertar' => array('controller' =>'Controller', 'action' =>'insertar'),
    'buscar' => array('controller' =>'Controller', 'action' =>'buscarPorNombre'),
    'buscarE' => array('controller' =>'Controller', 'action' =>'buscarPorEnergia'),
    'buscarAlimentosCombinada' => array('controller' =>'Controller', 'action' =>'buscarAlimentosCombinada'),
    'wiki' => array('controller' =>'Controller', 'action' =>'wiki'),
    'ver' => array('controller' =>'Controller', 'action' =>'ver')
);

// 4. PARSEO DE LA RUTA
if (isset($_GET['ctl'])) {
    if (isset($map[$_GET['ctl']])) {
        $ruta = $_GET['ctl'];
    } else {
        header('Status: 404 Not Found');
        echo '<html><body><h1>Error 404: No existe la ruta <i>' .
             htmlspecialchars($_GET['ctl']) .
             '</i></h1></body></html>';
        exit;
    }
} else {
    $ruta = 'inicio';
}

$controlador = $map[$ruta];

// 5. EJECUCIÓN DEL CONTROLADOR
if (method_exists($controlador['controller'], $controlador['action'])) {
    call_user_func(array(new $controlador['controller'], $controlador['action']));
} else {
    header('Status: 404 Not Found');
    echo '<html><body><h1>Error 404: El controlador <i>' .
         $controlador['controller'] .
         '->' .
         $controlador['action'] .
         '</i> no existe</h1></body></html>';
}
?>