<?php
$conexion = mysqli_connect("localhost","root","","sitio_energia");

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$consulta = "SELECT * FROM alumnos WHERE correo='$correo' AND contrasena='$contrasena'";
$resultado = mysqli_query($conexion,$consulta);

if(mysqli_num_rows($resultado) == 1){
header("Location: tema1.php");
}else{
echo "<h2>Datos incorrectos</h2>";
echo "<a href='../index.html'>Volver</a>";
}
?>
