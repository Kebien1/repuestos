<?php
include("../conexion.php");

$id_producto = $_POST['id_producto'];
$cantidad = $_POST['cantidad'];

// 1. Obtener producto
$producto = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM producto WHERE id_producto=$id_producto")
);

$precio = $producto['precio'];
$stock = $producto['stock'];

// 2. Validar stock
if($cantidad > $stock){
    die("No hay suficiente stock");
}

// 3. Calcular total
$subtotal = $precio * $cantidad;

// 4. Insertar venta
mysqli_query($conn, "INSERT INTO venta(total) VALUES($subtotal)");

$id_venta = mysqli_insert_id($conn);

// 5. Insertar detalle
mysqli_query($conn, "
    INSERT INTO detalle_venta 
    (id_venta,id_producto,cantidad,precio_unitario,subtotal)
    VALUES 
    ($id_venta,$id_producto,$cantidad,$precio,$subtotal)
");

// 6. Actualizar stock
mysqli_query($conn, "
    UPDATE producto 
    SET stock = stock - $cantidad 
    WHERE id_producto = $id_producto
");

echo "Venta registrada correctamente";
?>