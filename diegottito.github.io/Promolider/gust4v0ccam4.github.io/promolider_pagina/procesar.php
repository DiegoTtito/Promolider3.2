<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "masterclass_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$nombre = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$whatsapp = $conn->real_escape_string($_POST['whatsapp']);

$sql = "INSERT INTO registros (nombre, email, whatsapp, fecha_registro) 
        VALUES ('$nombre', '$email', '$whatsapp', NOW())";


if ($conn->query($sql) === TRUE) {

    header("Location: gracias.html");
    exit();
} else {

    echo "Error al registrar: " . $conn->error;
}

$conn->close();

?>