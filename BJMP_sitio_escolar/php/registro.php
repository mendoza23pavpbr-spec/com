<?php
$conexion = mysqli_connect("localhost","root","","sitio_energia");

if(isset($_POST['registrar'])){
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];
$edad = $_POST['edad'];
$grupo = $_POST['grupo'];
$turno = $_POST['turno'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];

$verificar = "SELECT * FROM alumnos WHERE correo='$correo'";
$resultado = mysqli_query($conexion,$verificar);

if(mysqli_num_rows($resultado) > 0){
echo "<h2>El correo ya está registrado</h2>";
echo "<a href='registro.php'>Volver</a>";
}else{
$insertar = "INSERT INTO alumnos 
(nombre, apellido, correo, contrasena, edad, grupo, turno, telefono, direccion )
VALUES
('$nombre','$apellido','$correo','$contrasena',$edad,'$grupo','$turno','$telefono','$direccion')";

mysqli_query($conexion,$insertar);
echo "<h2>Registro exitoso</h2>";
echo "<a href='../index.html'>Ir al inicio</a>";
}
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro de alumnos</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/styles.css">
</head>
<body id="inicio">

<div class="contenedor">
<h1 class="titulo">Registro de alumnos</h1>

<div class="caja">
<form method="post">

<label>Nombre</label>
<input type="text" name="nombre" required>

<label>Apellido</label>
<input type="text" name="apellido" required>

<label>Correo electrónico</label>
<input type="email" name="correo" required>

<label>Contraseña</label>
<input type="password" name="contrasena" required>

<label>Edad</label>
<input type="number" name="edad" required>

<label>Grupo</label>
<input type="text" name="grupo" required>

<label>Turno</label>
<input type="text" name="turno" required>

<label>Teléfono</label>
<input type="text" name="telefono" required>

<label>Dirección</label>
<input type="text" name="direccion" required>

<input type="submit" name="registrar" value="Registrar">
</form>

<p class="enlace">
<a href="../index.html">Volver al inicio</a>
</p>
</div>
</div>

</body>
</html>
