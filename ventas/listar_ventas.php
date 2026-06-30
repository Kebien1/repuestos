<?php
include("../conexion.php");

$sql = mysqli_query($conn, "SELECT * FROM venta ORDER BY id_venta DESC");
?>

<h2>Lista de Ventas</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Fecha</th>
    <th>Total</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php while($v = mysqli_fetch_assoc($sql)) { ?>
<tr>
    <td><?= $v['id_venta'] ?></td>
    <td><?= $v['fecha'] ?></td>
    <td><?= $v['total'] ?></td>
    <td><?= $v['estado'] ?></td>
    <td>
        <a href="detalle_venta.php?id=<?= $v['id_venta'] ?>">Ver</a> |
        <a href="anular_venta.php?id=<?= $v['id_venta'] ?>">Anular</a>
    </td>
</tr>
<?php } ?>
</table>