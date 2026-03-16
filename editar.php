
<?php
include("conexion.php");

$id=$_GET['id'];

$sql="SELECT * FROM usuarios WHERE id='$id'";
$resultado=mysqli_query($conexion,$sql);
$row=mysqli_fetch_array($resultado);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Editar Usuario</title>
<link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="container">

<h1>Editar Usuario</h1>

<form action="actualizar.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']?>">

<input type="text" name="nombre" value="<?php echo $row['nombre']?>" required>

<input type="email" name="correo" value="<?php echo $row['correo']?>" required>

<input type="text" name="telefono" value="<?php echo $row['telefono']?>" required>

<button type="submit">Actualizar Usuario</button>

</form>

<br>

<a href="index.php">Volver</a>

</div>

</body>
</html>
