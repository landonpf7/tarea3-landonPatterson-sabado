document.addEventListener('DOMContentLoaded', function() {
    const modalElement = document.getElementById('modalProducto');
    const modal = new bootstrap.Modal(modalElement);
    const modalTitle = document.getElementById('modalProductoLabel');
    const form = document.getElementById('formularioProductos');

    cargarProductos();

    $(document).on('click', '.btnEditar', function(){
        const id = $(this).data('id');
        const codigo = $(this).data('codigo');
        const nombre = $(this).data('nombre');
        const descripcion = $(this).data('descripcion');
        const precio_compra = $(this).data('precio_compra');
        const precio_venta = $(this).data('precio_venta');
        const stock = $(this).data('stock');
        const estado = $(this).data('estado');

        modalTitle.textContent = 'Editar Producto';

        $('#producto_id').val(id);
        $('#codigo').val(codigo);
        $('#nombre').val(nombre);
        $('#descripcion').val(descripcion);
        $('#precio_compra').val(precio_compra);
        $('#precio_venta').val(precio_venta);
        $('#stock').val(stock);
        $('#estado').val(estado);

        modal.show();
    });

    $('#btnAgregar').on('click', function() {
        form.reset();
        $('#producto_id').val('');
        modalTitle.textContent = 'Agregar Producto';
    });

    function cargarProductos(){
        $.get('./api/obtener_productos.php', function(data){
            $('#tablaProductos tbody').html(data);
        });
    }

    $('#formularioProductos').on('submit', function (e) {
        e.preventDefault();

        const datos = $(this).serialize();

        $.post('./api/procesar_producto.php', datos, function(respuesta) {
            const alerta = `<div class="alert alert-info alert-dismissible fade show" role="alert">
                ${respuesta}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>`;

            $('.modal-body').prepend(alerta);

            setTimeout(() => {
                modal.hide();
                cargarProductos();
                $('.alert').alert('close');
            }, 2000);
        });
    });

    $(document).on('click', '.btnEliminar', function(e){
        e.preventDefault();
        if(!confirm('¿Está seguro de eliminar este producto?')) return;
        
        const id = $(this).data('id');
        $.get(`./api/procesar_producto.php?eliminar=${id}`, function(respuesta){
            alert(respuesta);
            cargarProductos();
        });
    });
});