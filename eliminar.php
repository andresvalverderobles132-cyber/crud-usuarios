
<?php
include("conexion.php");

$id=$_GET['id'];

$sql="UPDATE usuarios SET estado='inactivo' WHERE id='$id'";

mysqli_query($conexion,$sql);

header("Location:index.php");
?>
