 <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$host = "sql201.infinityfree.com"; // Cambiar
$user = "if0_39701483"; // Cambiar
$pass = "A1nkYxzHc6zJgh"; // Cambiar
$db   = "if0_39701483_usuario"; // Cambiar
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?