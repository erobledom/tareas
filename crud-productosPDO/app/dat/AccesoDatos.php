<?php
include_once "app/dat/Producto.php";
include_once "app/config.php";

/*
 * Acceso a datos con BD ProductosDB y Patrón Singleton 
 * Un único objeto para la clase
 */
class AccesoDatos {
    
    private static $modelo = null;
    private $dbh = null;
    
    public static function getModelo(){
        // Si no existe lo crea el acceso de a la BD
        if (self::$modelo == null){
            self::$modelo = new AccesoDatos();
        }
        return self::$modelo;
    }

   // Constructor privado  Patron singleton, se accede por getModelo
    private function __construct(){
        try {
            $dsn = "mysql:host=".SERVER_DB.";dbname=".DATABASE.";charset=utf8";
            $this->dbh = new PDO($dsn,DB_USER,DB_PASSWD);
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e){
            echo "Error de conexión ".$e->getMessage();
            exit();
        }   
    }

    // Cierro la conexión
    public static function closeModelo(){
        if (self::$modelo != null){
            $obj = self::$modelo;
            $obj->dbh = null;     // Cierro la conexión
            self::$modelo = null; // Borro el objeto.
        }
    }

    // Devuelvo un array de objetos Producto ordenados por código
    public function getProductos ():array {
        $tprod = [];
        $stmt_productos = $this->dbh->prepare("select * from Productos order by CODIGO");
        $stmt_productos->setFetchMode(PDO::FETCH_CLASS, 'Producto');
        if ( $stmt_productos->execute() ){
            while ( $prod = $stmt_productos->fetch()){
               $tprod[]= $prod;
            }
        }
        return $tprod;
    }
    
    // Devuelvo un producto o false
    public function getProducto (int $codigo) {
        $prod = false;
        $stmt_producto = $this->dbh->prepare("select * from Productos where CODIGO=:codigo");
        $stmt_producto->setFetchMode(PDO::FETCH_CLASS, 'Producto');
        $stmt_producto->bindValue(':codigo', $codigo, PDO::PARAM_INT);
        if ( $stmt_producto->execute() ){
             if ( $obj = $stmt_producto->fetch()){
                $prod= $obj;
            }
        }
        return $prod;
    }
    
    // UPDATE
    public function modProducto($prod):bool{
        $stmt_modprod = $this->dbh->prepare("update Productos set NOMBRE=:nombre, STOCK=:stock, STOCK_MIN=:stock_min, PRECIO=:precio where CODIGO=:codigo");
        $stmt_modprod->bindValue(':codigo',    $prod->CODIGO, PDO::PARAM_INT);
        $stmt_modprod->bindValue(':nombre',    $prod->NOMBRE);
        $stmt_modprod->bindValue(':stock',     $prod->STOCK, PDO::PARAM_INT);
        $stmt_modprod->bindValue(':stock_min', $prod->STOCK_MIN, PDO::PARAM_INT);
        $stmt_modprod->bindValue(':precio',    $prod->PRECIO);
        $stmt_modprod->execute();
        // El número de filas modificadas debe ser 1 (0 si no se ha cambiado nada)
        $resu = ($stmt_modprod->rowCount () == 1);
        return $resu;
    }

    // INSERT
    public function addProducto($prod):bool{
        $stmt_creaprod = $this->dbh->prepare("insert into Productos (CODIGO,NOMBRE,STOCK,STOCK_MIN,PRECIO) Values(?,?,?,?,?)");
        try {
            $stmt_creaprod->execute( [$prod->CODIGO, $prod->NOMBRE, $prod->STOCK, $prod->STOCK_MIN, $prod->PRECIO]);
        } catch (PDOException $e) {
            // Por ejemplo: código duplicado (clave primaria)
            return false;
        }
        $resu = ($stmt_creaprod->rowCount () == 1);
        return $resu;
    }

    // DELETE
    public function borrarProducto(int $codigo):bool {
        $stmt_borprod = $this->dbh->prepare("delete from Productos where CODIGO =:codigo");
        $stmt_borprod->bindValue(':codigo', $codigo, PDO::PARAM_INT);
        $stmt_borprod->execute();
        $resu = ($stmt_borprod->rowCount () == 1);
        return $resu;
    }   
    
     // Evito que se pueda clonar el objeto. (SINGLETON)
    public function __clone()
    { 
        trigger_error('La clonación no permitida', E_USER_ERROR); 
    }
}
