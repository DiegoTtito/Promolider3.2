<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "masterclass_db";


$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$fecha_export = date("Ymd_His");
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="registros_masterclass_' . $fecha_export . '.csv"');

$output = fopen('php://output', 'w');


fputcsv($output, array('ID', 'Nombre', 'Email', 'Whatsapp', 'Fecha de Registro'), ';');


$query = "SELECT id, nombre, email, whatsapp, fecha_registro FROM registros ORDER BY fecha_registro DESC";
$result = $conn->query($query);


if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        fputcsv($output, $row, ';');
    }
}

fclose($output);
$conn->close();

exit();
?>