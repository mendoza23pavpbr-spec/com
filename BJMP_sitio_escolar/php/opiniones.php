<?php
$conexion = mysqli_connect("localhost","root","","sitio_energia");

if(isset($_POST['enviar'])){
$correo = $_POST['correo'];
$opinion = $_POST['opinion'];

$insertar = "INSERT INTO opiniones (correo, opinion) VALUES ('$correo','$opinion')";
mysqli_query($conexion,$insertar);

echo "<h2>Opinión enviada correctamente</h2>";
echo "<a href='tema1.php'>Volver al menú</a>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Opiniones</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/styles.css">
</head>

<body id="inicio">

<header class="menu">
<h2 class="titulo">La energía en los procesos de la vida diaria</h2>
<nav>
<a href="tema1.php">Inicio</a>
<a href="tema2.php">cuidado energia</a>
<a href="tema3.php">ahorro enrgia</a>
<a href="tema4.php">energia diaria</a>
<a href="opiniones.php">Opiniones</a>
<a href="biografia.php">autor</a>
</nav>
</header>

<div class="contenedor">

<section class="caja">
<h3 class="titulo">Opiniones del sitio</h3>

<form method="post">

<label>Correo electrónico</label>
<input type="email" name="correo" required>

<label>Opinión</label>
<textarea name="opinion" rows="5" required></textarea>

<input type="submit" name="enviar" value="Enviar opinión">

</form>
</section>

<p class="enlace">
<a href="#inicio">Subir al inicio</a>
</p>

</div>

</body>
</html>
