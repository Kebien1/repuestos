<?php
include("../conexion.php");

// Total general
$total = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT SUM(total) as total FROM venta WHERE estado='ACTIVA'")
);

// Cantidad de ventas
$cantidad = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) as cantidad FROM venta WHERE estado='ACTIVA'")
);

// Venta más alta
$max = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT MAX(total) as maximo FROM venta")
);
?>

<h2>Resumen General</h2>

<ul>
    <li>Total vendido: Bs <?= $total['total'] ?? 0 ?></li>
    <li>Número de ventas: <?= $cantidad['cantidad'] ?? 0 ?></li>
    <li>Venta más alta: Bs <?= $max['maximo'] ?? 0 ?></li>
</ul>