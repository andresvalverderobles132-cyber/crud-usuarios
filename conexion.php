
<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "crud_usuarios";

$conexion = mysqli_connect($host,$user,$password,$db);

if(!$conexion){
    die("Error de conexión a la base de datos");
}
?>
