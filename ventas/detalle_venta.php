<?php
include("../conexion.php");

$id = $_GET['id'];

$detalle = mysqli_query($conn, "
SELECT dv.*, p.nombre 
FROM detalle_venta dv
JOIN producto p ON dv.id_producto = p.id_producto
WHERE dv.id_venta=$id
");
?>

<h2>Detalle Venta #<?= $id ?></h2>

<table border="1">
<tr>
    <th>Producto</th>
    <th>Cantidad</th>
    <th>Precio</th>
    <th>Subtotal</th>
</tr>

<?php while($d = mysqli_fetch_assoc($detalle)) { ?>
<tr>
    <td><?= $d['nombre'] ?></td>
    <td><?= $d['cantidad'] ?></td>
    <td><?= $d['precio_unitario'] ?></td>
    <td><?= $d['subtotal'] ?></td>
</tr>
<?php } ?>
</table>