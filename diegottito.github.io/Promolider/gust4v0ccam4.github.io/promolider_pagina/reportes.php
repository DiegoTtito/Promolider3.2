<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "masterclass_db";
$tableName = "registros";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Error de Conexión: " . $conn->connect_error);
}

$sql = "SELECT id, nombre, email, whatsapp, fecha_registro FROM " . $tableName . " ORDER BY fecha_registro DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard de Registros</title>
    <style>

        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .action-button { 
            padding: 10px 15px; 
            background-color: #007bff; 
            color: white; 
            text-decoration: none; 
            border-radius: 5px; 
            margin-right: 10px;
        }
        .delete-button { 
            color: white; 
            background-color: #dc3545; 
            padding: 5px 10px; 
            text-decoration: none; 
            border-radius: 3px;
        }
    </style>
</head>
<body>

    <h1>Tabla de Registros - Masterclass</h1>
    <p>Total de Registros: <?php echo $result->num_rows; ?></p>
    
    <a href="exportar.php" class="action-button">Descargar Excel (CSV)</a>

    <?php
    if ($result->num_rows > 0) {

        echo "<table>";
        echo "<thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>WhatsApp</th><th>Fecha de Registro</th><th>Acciones</th></tr></thead>"; 
        echo "<tbody>";
        
 
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["nombre"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["whatsapp"] . "</td>";
            echo "<td>" . $row["fecha_registro"] . "</td>";
            echo "<td><a href='borrar.php?id=" . $row["id"] . "' class='delete-button'>Borrar</a></td>";
            
            echo "</tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<p>No hay registros aún.</p>";
    }

    $conn->close();
    ?>

</body>
</html>