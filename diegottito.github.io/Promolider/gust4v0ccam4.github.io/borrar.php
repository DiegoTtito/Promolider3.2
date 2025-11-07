<?php
// === 1. CONFIGURACIÓN DE LA BASE DE DATOS ===
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "masterclass_db";
$tableName = "registros";

// === 2. VERIFICAR QUE EL ID EXISTE ===
if (!isset($_GET['id']) || empty($_GET['id'])) {
    // Si no hay ID, volvemos al dashboard
    header("Location: registros.php");
    exit();
}

// Obtener el ID del registro a borrar (Sanitización importante)
$id_a_borrar = intval($_GET['id']); // intval() asegura que sea un número entero

// === 3. CONEXIÓN ===
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// === 4. SENTENCIA SQL DE ELIMINACIÓN ===
// Usamos un WHERE para asegurarnos de que solo se borre la fila con ese ID específico.
$sql = "DELETE FROM " . $tableName . " WHERE id = $id_a_borrar";

// === 5. EJECUTAR Y BORRAR ===
if ($conn->query($sql) === TRUE) {
    // Éxito: Registro borrado.
} else {
    // Opcional: Manejo de error si la eliminación falla
    // echo "Error al borrar registro: " . $conn->error;
}

// === 6. CERRAR CONEXIÓN Y REDIRIGIR ===
$conn->close();

// Volvemos a la página de registros para ver el resultado actualizado
header("Location: registros.php");
exit();
?>