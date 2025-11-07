<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "masterclass_db";
$tableName = "registros";


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: reportes.php");
    exit();
}


$id_a_borrar = intval($_GET['id']);


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$sql = "DELETE FROM " . $tableName . " WHERE id = $id_a_borrar";


if ($conn->query($sql) === TRUE) {
} else {

}


$conn->close();

header("Location: reportes.php");
exit();

?>' para evitar problemas de cabeceras.