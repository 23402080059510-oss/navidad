
<?php
$conexion = new mysqli("localhost", "root", "", "navidad_db");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$resultado = $conexion->query("SELECT * FROM visitantes ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registros</title>
<style>
    body {
        background: #fff3f3;
        font-family: Arial;
        padding: 20px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }
    th, td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }
    th {
        background: #b30000;
        color: white;
    }
</style>
</head>

<body>
<h1>🎄 Registros de Visitantes</h1>

<table>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Correo</th>
    <th>Mensaje</th>
    <th>Fecha</th>
</tr>

<?php
while ($fila = $resultado->fetch_assoc()) {
    echo "<tr>
            <td>{$fila['id']}</td>
            <td>{$fila['nombre']}</td>
            <td>{$fila['correo']}</td>
            <td>{$fila['mensaje']}</td>
            <td>{$fila['fecha']}</td>
          </tr>";
}
?>

</table>

</body>
</html>
