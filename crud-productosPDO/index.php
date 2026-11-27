<?php
session_start();

include_once 'app/dat/AccesoDatos.php';
include_once 'app/funciones.php';
include_once 'app/acciones.php';

// Div con contenido y mensaje de resultado
$contenido="";
$msg = "";
if ($_SERVER['REQUEST_METHOD'] == "GET" ){
    
    if ( isset($_GET['orden'])){
        switch ($_GET['orden']) {
            case "Nuevo"    : accionAlta(); break;
            case "Borrar"   : $msg = accionBorrar   ($_GET['id']); break;
            case "Modificar": $msg = accionModificar($_GET['id']); break;
            case "Detalles" : $msg = accionDetalles ($_GET['id']); break;
            case "Terminar" : accionTerminar(); break;
        }
    }
} 
// POST Formulario de alta o de modificación
else {
    if (  isset($_POST['orden'])){
        limpiarArrayEntrada($_POST); //Evito la posible inyección de código
         switch($_POST['orden']) {
             case "Nuevo"    : $msg = accionPostAlta(); break;
             case "Modificar": $msg = accionPostModificar(); break;
             case "Detalles":; // No hago nada
         }
    }
}
$contenido .= mostrarDatos();
// Muestro la página principal
include_once "app/layout/principal.php";
