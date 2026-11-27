<?php

// MUESTRA TODOS LOS PRODUCTOS
function mostrarDatos (){
    
    $titulos = [ "Código","Nombre","Stock","Stock mínimo","Precio"];
    $msg = "<table>\n";
    $msg .= "<tr>";
    for ($j=0; $j < count($titulos); $j++){
        $msg .= "<th>$titulos[$j]</th>";
    }  
    $msg .= "</tr>";
    $auto = $_SERVER['PHP_SELF'];
    $db = AccesoDatos::getModelo();
    $tprod = $db->getProductos();
    foreach ($tprod as $prod) {
        // Marco en rojo los productos con stock por debajo del mínimo
        $clase = ($prod->STOCK < $prod->STOCK_MIN) ? " class='bajo'" : "";
        $msg .= "<tr$clase>";
        $msg .= "<td>$prod->CODIGO</td>";
        $msg .= "<td>$prod->NOMBRE</td>";
        $msg .= "<td>$prod->STOCK</td>";
        $msg .= "<td>$prod->STOCK_MIN</td>";
        $msg .= "<td>".number_format($prod->PRECIO, 2, ',', '.')." €</td>";
        $msg .="<td><a href=\"#\" onclick=\"confirmarBorrar('".addslashes($prod->NOMBRE)."','$prod->CODIGO');\" >🗑️</a></td>\n";
        $msg .="<td><a href=\"".$auto."?orden=Modificar&id=$prod->CODIGO\">✏️</a></td>\n";
        $msg .="<td><a href=\"".$auto."?orden=Detalles&id=$prod->CODIGO\" >👁️</a></td>\n";
        $msg .="</tr>\n";
    }
    $msg .= "</table>";
   
    return $msg;    
}

// Comprueba los datos de un producto. Devuelve "" si son correctos o el mensaje de error
function validarProducto(Producto $prod): string{
    if (filter_var($prod->CODIGO, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 9999]]) === false) {
        return "ERROR: el código debe ser un número entero entre 1 y 9999.";
    }
    if ($prod->NOMBRE == "" || mb_strlen($prod->NOMBRE) > 30) {
        return "ERROR: el nombre es obligatorio y tiene como máximo 30 caracteres.";
    }
    if (filter_var($prod->STOCK, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        return "ERROR: el stock debe ser un número entero mayor o igual que 0.";
    }
    if (filter_var($prod->STOCK_MIN, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
        return "ERROR: el stock mínimo debe ser un número entero mayor o igual que 0.";
    }
    if (!is_numeric($prod->PRECIO) || $prod->PRECIO < 0) {
        return "ERROR: el precio debe ser un número mayor o igual que 0.";
    }
    return "";
}

/*
 *  Funciones para limpiar la entrada de posibles inyecciones
 */
function limpiarEntrada(string $entrada):string{
    $salida = trim($entrada); // Elimina espacios antes y después de los datos
    $salida = strip_tags($salida); // Elimina marcas
    return $salida;
}
// Función para limpiar todos elementos de un array
function limpiarArrayEntrada(array &$entrada){
    foreach ($entrada as $key => $value ) {
        $entrada[$key] = limpiarEntrada($value);
    }
}
