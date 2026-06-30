<?php
include("../conexion.php");

$productos = mysqli_query($conn, "SELECT * FROM producto");
?>

<h2>Nueva Venta</h2>

<form action="guardar_venta.php" method="POST">

    <label>Producto:</label>
    <select name="id_producto" required>
        <?php while($p = mysqli_fetch_assoc($productos)) { ?>
            <option value="<?= $p['id_producto'] ?>">
                <?= $p['nombre'] ?> - Bs <?= $p['precio'] ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <label>Cantidad:</label>
    <input type="number" name="cantidad" required>

    <br><br>

    <button type="submit">Registrar Venta</button>

</form>