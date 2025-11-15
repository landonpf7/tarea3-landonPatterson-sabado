<?php
require_once("../includes/conexion.php"); 

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = $_POST['producto_id'] ?? '';
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio_compra = $_POST['precio_compra'];
    $precio_venta = $_POST['precio_venta'];
    $stock = $_POST['stock'];
    $estado = $_POST['estado'];

    if($precio_venta <= $precio_compra){
        echo "El precio de venta debe ser mayor al precio de compra";
        exit();
    }

    if(!empty($id)){
        $sql = "UPDATE productos SET codigo=?, nombre=?, descripcion=?, precio_compra=?, precio_venta=?, stock=?, estado=? WHERE id_producto=?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('sssdddii', $codigo, $nombre, $descripcion, $precio_compra, $precio_venta, $stock, $estado, $id);
    } else {
        $sql = "INSERT INTO productos (codigo, nombre, descripcion, precio_compra, precio_venta, stock, estado) VALUES (?,?,?,?,?,?,?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('sssdddi', $codigo, $nombre, $descripcion, $precio_compra, $precio_venta, $stock, $estado);
    }

    $stmt->execute();
    
    if($stmt->affected_rows > 0){
        echo !empty($id) ? "Producto actualizado correctamente" : "Producto creado correctamente";
    } else {
        echo "Error al guardar el producto";
    }
    
    $stmt->close();
    $mysqli->close();
    exit();
}

if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM productos WHERE id_producto = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()){
        echo "Producto eliminado correctamente";
    } else {
        echo "Error al eliminar el producto";
    }
    
    $stmt->close();
    $mysqli->close();
    exit();
}
?>