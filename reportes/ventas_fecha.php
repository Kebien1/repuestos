<?php
include("../conexion.php");

$inicio = $_GET['inicio'] ?? '';
$fin = $_GET['fin'] ?? '';

$sql = null;

if($inicio && $fin){
    $sql = mysqli_query($conn, "
        SELECT * FROM venta
        WHERE fecha BETWEEN '$inicio' AND '$fin'
        ORDER BY fecha DESC
    ");
}
?>

<h2>Reporte: Ventas por Fecha</h2>

<form method="GET">
    <label>Desde:</label>
    <input type="date" name="inicio" required>

    <label>Hasta:</label>
    <input type="date" name="fin" required>

    <button type="submit">Filtrar</button>
</form>

<br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Fecha</th>
    <th>Total</th>
    <th>Estado</th>
</tr>

<?php if($sql){ ?>
    <?php while($v = mysqli_fetch_assoc($sql)) { ?>
    <tr>
        <td><?= $v['id_venta'] ?></td>
        <td><?= $v['fecha'] ?></td>
        <td><?= $v['total'] ?></td>
        <td><?= $v['estado'] ?></td>
    </tr>
    <?php } ?>
<?php } ?>

</table>