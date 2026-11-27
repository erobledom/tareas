<?php

/*
 * Clase que mapea la tabla Productos.
 * Los atributos se llaman igual que las columnas (en mayúsculas)
 * para que PDO::FETCH_CLASS los rellene automáticamente.
 */
class Producto
{
    private $CODIGO;
    private $NOMBRE;
    private $STOCK;
    private $STOCK_MIN;
    private $PRECIO;

    // Getter con método mágico
    public function __get($atributo){
        if(property_exists($this, $atributo)) {
            return $this->$atributo;
        }
    }
    // Setter con método mágico
    public function __set($atributo,$valor){
        if(property_exists($this, $atributo)) {
            $this->$atributo = $valor;
        }
    }
}
