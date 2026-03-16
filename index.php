
<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mantenimiento de Usuarios</title>
<link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="container">

<h1>Mantenimiento de Usuarios</h1>

<div class="form-box">
<h2>Crear Usuario</h2>

<form action="guardar.php" method="POST">

<input type="text" name="nombre" placeholder="Nombre" required>
<input type="email" name="correo" placeholder="Correo" required>
<input type="text" name="telefono" placeholder="Teléfono" required>

<button type="submit">Guardar Usuario</button>

</form>
</div>

<h2>Lista de Usuarios</h2>

<table>

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Correo</th>
<th>Teléfono</th>
<th>Acciones</th>
</tr>

<?php
$sql="SELECT * FROM usuarios WHERE estado='activo'";
$resultado=mysqli_query($conexion,$sql);

while($row=mysqli_fetch_array($resultado)){
?>

<tr>
<td><?php echo $row['id']?></td>
<td><?php echo $row['nombre']?></td>
<td><?php echo $row['correo']?></td>
<td><?php echo $row['telefono']?></td>

<td>
<a class="editar" href="editar.php?id=<?php echo $row['id']?>">Editar</a>
<a class="eliminar" href="eliminar.php?id=<?php echo $row['id']?>">Eliminar</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
