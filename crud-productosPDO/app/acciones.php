<?php
require_once "app/dat/Producto.php";
require_once 'app/dat/AccesoDatos.php';

function accionBorrar ($codigo){    
    $db = AccesoDatos::getModelo();
    if ($db->borrarProducto((int) $codigo)) {
        return "Producto $codigo eliminado.";
    }
    return "No se ha podido eliminar el producto $codigo.";
}

function accionTerminar(){
    AccesoDatos::closeModelo();
    session_destroy();
    header("Refresh:0 url='./index.php'");
}
 
function accionAlta(){
    $prod = new Producto();
    $prod->CODIGO    = "";
    $prod->NOMBRE    = "";
    $prod->STOCK     = "";
    $prod->STOCK_MIN = "";
    $prod->PRECIO    = "";
    $orden= "Nuevo";
    include_once "layout/formulario.php";
}

function accionDetalles($codigo){
    $db = AccesoDatos::getModelo();
    $prod = $db->getProducto((int) $codigo);
    if (!$prod) return "No existe el producto $codigo.";
    $orden = "Detalles";
    include_once "layout/formulario.php";
}

function accionModificar($codigo){
    $db = AccesoDatos::getModelo();
    $prod = $db->getProducto((int) $codigo);
    if (!$prod) return "No existe el producto $codigo.";
    $orden="Modificar";
    include_once "layout/formulario.php";
}

// Crea un Producto con los datos del formulario
function productoDesdePost(): Producto{
    $prod = new Producto();
    $prod->CODIGO    = $_POST['codigo'];
    $prod->NOMBRE    = $_POST['nombre'];
    $prod->STOCK     = $_POST['stock'];
    $prod->STOCK_MIN = $_POST['stock_min'];
    $prod->PRECIO    = $_POST['precio'];
    return $prod;
}

function accionPostAlta(){
    $prod = productoDesdePost();
    $error = validarProducto($prod);
    if ($error != "") return $error;
    $db = AccesoDatos::getModelo();
    if ($db->addProducto($prod)) {
        return "Producto $prod->CODIGO dado de alta.";
    }
    return "ERROR: no se ha podido dar de alta. ¿Ya existe el código $prod->CODIGO?";
}

function accionPostModificar(){
    $prod = productoDesdePost();
    $error = validarProducto($prod);
    if ($error != "") return $error;
    $db = AccesoDatos::getModelo();
    if ($db->modProducto($prod)) {
        return "Producto $prod->CODIGO modificado.";
    }
    return "No se ha modificado ningún dato del producto $prod->CODIGO.";
}
