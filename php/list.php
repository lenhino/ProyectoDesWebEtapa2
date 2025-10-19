<?php
include 'conex.php';

// Obtener datos de contactos
$sql = "SELECT nombre, email, mensaje, fecha FROM contactos ORDER BY fecha DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    echo "<tr><th>Nombre</th><th>Email</th><th>Mensaje</th><th>Fecha</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".htmlspecialchars($row['nombre'])."</td>";
        echo "<td>".htmlspecialchars($row['email'])."</td>";
        echo "<td>".htmlspecialchars($row['mensaje'])."</td>";
        echo "<td>".$row['fecha']."</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No hay mensajes registrados.";
}

$conn->close();
?>

