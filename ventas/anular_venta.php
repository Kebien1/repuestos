<?php
include("../conexion.php");

$id = $_GET['id'];

// 1. Obtener detalles
$detalles = mysqli_query($conn, "SELECT * FROM detalle_venta WHERE id_venta=$id");

while($d = mysqli_fetch_assoc($detalles)){
    // devolver stock
    mysqli_query($conn, "
        UPDATE producto 
        SET stock = stock + {$d['cantidad']}
        WHERE id_producto = {$d['id_producto']}
    ");
}

// 2. Cambiar estado
mysqli_query($conn, "
    UPDATE venta 
    SET estado='ANULADA' 
    WHERE id_venta=$id
");

echo "Venta anulada";
?>