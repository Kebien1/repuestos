<?php
include("../conexion.php");

$sql = mysqli_query($conn, "
SELECT 
    p.nombre,
    SUM(dv.cantidad) as total_vendido,
    SUM(dv.subtotal) as total_dinero
FROM detalle_venta dv
JOIN producto p ON dv.id_producto = p.id_producto
GROUP BY dv.id_producto
ORDER BY total_vendido DESC
");
?>

<h2>Productos Más Vendidos</h2>

<table border="1">
<tr>
    <th>Producto</th>
    <th>Cantidad Vendida</th>
    <th>Total Bs</th>
</tr>

<?php while($p = mysqli_fetch_assoc($sql)) { ?>
<tr>
    <td><?= $p['nombre'] ?></td>
    <td><?= $p['total_vendido'] ?></td>
    <td><?= $p['total_dinero'] ?></td>
</tr>
<?php } ?>
</table>