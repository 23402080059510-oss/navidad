
<?php
$conexion = new mysqli("localhost", "root", "", "navidad_db");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$mensaje = $_POST['mensaje'];

$sql = "INSERT INTO visitantes (nombre, correo, mensaje) 
        VALUES ('$nombre', '$correo', '$mensaje')";

if ($conexion->query($sql) === TRUE) {
    echo "<h2>🎄 Gracias por registrarte. ¡Feliz Navidad! 🎅</h2>";
    echo "<a href='index.php'>Regresar</a>";
} else {
    echo "Error: " . $conexion->error;
}

$conexion->close();
?>
