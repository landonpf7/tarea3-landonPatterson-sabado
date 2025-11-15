<?php
require_once("../includes/conexion.php"); 

$resultado = $mysqli->query("SELECT * FROM productos");
if($resultado && $resultado->num_rows > 0){
    while($producto = $resultado->fetch_assoc()){
        $estado = $producto['estado'] == 1 ? 'Activo' : 'Inactivo';
        echo "<tr>
                <td>". htmlspecialchars($producto['codigo']) . "</td>
                <td>". htmlspecialchars($producto['nombre']) . "</td>
                <td>". htmlspecialchars($producto['descripcion']) . "</td>
                <td>$". number_format($producto['precio_compra'], 2) . "</td>
                <td>$". number_format($producto['precio_venta'], 2) . "</td>
                <td>". htmlspecialchars($producto['stock']) . "</td>
                <td>". $estado . "</td>
                <td>
                    <a href='#' 
                       data-id='{$producto['id_producto']}'
                       data-codigo='{$producto['codigo']}'
                       data-nombre='{$producto['nombre']}'
                       data-descripcion='{$producto['descripcion']}'
                       data-precio_compra='{$producto['precio_compra']}'
                       data-precio_venta='{$producto['precio_venta']}'
                       data-stock='{$producto['stock']}'
                       data-estado='{$producto['estado']}'
                       class='btn btn-warning btn-sm btnEditar'>Editar</a>
                    <a href='#' data-id='{$producto['id_producto']}' class='btn btn-danger btn-sm btnEliminar'>Eliminar</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='8' class='text-center'>No hay productos registrados</td></tr>";
}
$mysqli->close();
?>