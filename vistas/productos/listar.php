<?php
/**
 * vistas/productos/listar.php
 * SOLUCIÓN DEFINITIVA - Script inline sin conflictos de comillas
 */
?>
<?php if (!isset($esCatalogo) || !$esCatalogo): ?>
<!-- Vista de administrador -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-box me-2"></i><?php echo $titulo; ?></h2>
    <a href="index.php?c=Producto&a=agregar" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Agregar Producto
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tablaProductos">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Categoría</th>
                        <th>Tipo Evento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productos)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No hay productos registrados</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?php echo $producto['id']; ?></td>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 50)) . '...'; ?></td>
                            <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                            <td>
                                <span class="badge <?php echo $producto['stock'] > 10 ? 'bg-success' : ($producto['stock'] > 0 ? 'bg-warning' : 'bg-danger'); ?>">
                                    <?php echo $producto['stock']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo $producto['categoria'] === 'alquiler' ? 'bg-info' : 'bg-primary'; ?>">
                                    <?php echo ucfirst($producto['categoria']); ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                $eventos = [
                                    'cumpleanos' => 'Cumpleaños',
                                    'baby_shower' => 'Baby Shower',
                                    'matrimonio' => 'Matrimonio',
                                    'general' => 'General'
                                ];
                                echo $eventos[$producto['tipo_evento']] ?? 'General';
                                ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="index.php?c=Producto&a=editar&id=<?php echo $producto['id']; ?>" 
                                       class="btn btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger" 
                                            onclick="confirmarEliminarProducto(<?php echo $producto['id']; ?>, '<?php echo addslashes(htmlspecialchars($producto['nombre'])); ?>', <?php echo $producto['stock']; ?>)"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SCRIPT INLINE PARA ADMIN -->
<script>
function confirmarEliminarProducto(id, nombre, stock) {
    stock = stock || 0;
    
    console.log('🗑️ Eliminar producto:', {id: id, nombre: nombre, stock: stock});
    
    // Validar stock
    if (stock >= 5) {
        alert('❌ NO SE PUEDE ELIMINAR\n\n' +
              'El producto "' + nombre + '" tiene ' + stock + ' unidades en stock.\n\n' +
              '📦 Solo se pueden eliminar productos con stock MENOR a 5 unidades.\n\n' +
              '💡 Sugerencia: Reduce el stock primero.');
        return false;
    }
    
    // Confirmar eliminación
    var mensaje = '⚠️ ¿ESTÁ SEGURO DE ELIMINAR ESTE PRODUCTO?\n\n' +
                  '📦 Producto: ' + nombre + '\n' +
                  '📊 Stock actual: ' + stock + ' unidades\n\n' +
                  '⚡ VALIDACIONES AUTOMÁTICAS:\n' +
                  '✓ Stock menor a 5 unidades\n' +
                  '✓ Sin pedidos/ventas registrados\n' +
                  '✓ Sin alquileres activos\n\n' +
                  '❌ Esta acción NO se puede deshacer.\n\n' +
                  '¿Desea continuar?';
    
    if (confirm(mensaje)) {
        console.log('✅ Confirmado - Redirigiendo...');
        window.location.href = 'index.php?c=Producto&a=eliminar&id=' + id;
        return true;
    } else {
        console.log('❌ Cancelado');
        return false;
    }
}

// Búsqueda y filtros
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Script de productos admin cargado');
    
    const tabla = document.getElementById('tablaProductos');
    if (tabla) {
        const filtroContainer = document.createElement('div');
        filtroContainer.className = 'row mb-3';
        
        filtroContainer.innerHTML = 
            '<div class="col-md-6">' +
            '<input type="text" class="form-control" id="buscarProducto" placeholder="🔍 Buscar producto...">' +
            '</div>' +
            '<div class="col-md-3">' +
            '<select class="form-select" id="filtroCategoria">' +
            '<option value="">Todas las categorías</option>' +
            '<option value="fiesta">Fiesta</option>' +
            '<option value="alquiler">Alquiler</option>' +
            '</select>' +
            '</div>' +
            '<div class="col-md-3">' +
            '<select class="form-select" id="filtroEvento">' +
            '<option value="">Todos los eventos</option>' +
            '<option value="cumpleanos">Cumpleaños</option>' +
            '<option value="baby_shower">Baby Shower</option>' +
            '<option value="matrimonio">Matrimonio</option>' +
            '<option value="general">General</option>' +
            '</select>' +
            '</div>';
        
        tabla.parentNode.insertBefore(filtroContainer, tabla);
        
        function filtrarTabla() {
            const termino = document.getElementById('buscarProducto').value.toLowerCase();
            const categoria = document.getElementById('filtroCategoria').value;
            const evento = document.getElementById('filtroEvento').value;
            const filas = tabla.querySelectorAll('tbody tr');
            
            filas.forEach(fila => {
                if (fila.cells.length < 7) return;
                
                const textoFila = fila.textContent.toLowerCase();
                const celdaCategoria = fila.cells[5].textContent.toLowerCase();
                const celdaEvento = fila.cells[6].textContent.toLowerCase();
                
                const coincideBusqueda = textoFila.includes(termino);
                const coincideCategoria = !categoria || celdaCategoria.includes(categoria);
                const coincideEvento = !evento || celdaEvento.toLowerCase().includes(evento.toLowerCase());
                
                fila.style.display = (coincideBusqueda && coincideCategoria && coincideEvento) ? '' : 'none';
            });
        }
        
        document.getElementById('buscarProducto').addEventListener('input', filtrarTabla);
        document.getElementById('filtroCategoria').addEventListener('change', filtrarTabla);
        document.getElementById('filtroEvento').addEventListener('change', filtrarTabla);
    }
});
</script>

<?php else: ?>
    
<!-- Vista de catálogo para clientes -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-store me-2"></i><?php echo $titulo; ?></h2>
    
    <div class="btn-group" role="group">
        <a href="index.php?c=Producto&a=catalogo" class="btn btn-outline-primary <?php echo !isset($_GET['tipo']) ? 'active' : ''; ?>">
            Todos
        </a>
        <a href="index.php?c=Producto&a=catalogo&tipo=cumpleanos" class="btn btn-outline-primary <?php echo (isset($_GET['tipo']) && $_GET['tipo'] === 'cumpleanos') ? 'active' : ''; ?>">
            Cumpleaños
        </a>
        <a href="index.php?c=Producto&a=catalogo&tipo=baby_shower" class="btn btn-outline-primary <?php echo (isset($_GET['tipo']) && $_GET['tipo'] === 'baby_shower') ? 'active' : ''; ?>">
            Baby Shower
        </a>
        <a href="index.php?c=Producto&a=catalogo&tipo=matrimonio" class="btn btn-outline-primary <?php echo (isset($_GET['tipo']) && $_GET['tipo'] === 'matrimonio') ? 'active' : ''; ?>">
            Matrimonio
        </a>
    </div>
</div>

<?php if (empty($productos)): ?>
<div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i>No hay productos disponibles en este momento.
</div>
<?php else: ?>
<div class="row">
    <?php foreach ($productos as $producto): 
        if ($producto['stock'] > 0):
    ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm producto-card">
            <?php if (!empty($producto['imagen'])): ?>
            <img src="<?php echo $producto['imagen']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" style="height: 200px; object-fit: cover;">
            <?php else: ?>
            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                <i class="fas fa-box fa-3x text-muted"></i>
            </div>
            <?php endif; ?>
            
            <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                <p class="card-text flex-grow-1"><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 100)) . '...'; ?></p>
                
                <div class="mt-auto">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-primary"><?php echo ucfirst($producto['categoria']); ?></span>
                        <span class="badge bg-info">
                            <?php 
                            $eventos = [
                                'cumpleanos' => '🎂 Cumpleaños',
                                'baby_shower' => '👶 Baby Shower', 
                                'matrimonio' => '💍 Matrimonio',
                                'general' => '🎉 General'
                            ];
                            echo $eventos[$producto['tipo_evento']] ?? '🎉 General';
                            ?>
                        </span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="text-success mb-0">$<?php echo number_format($producto['precio'], 2); ?></h4>
                        <span class="badge <?php echo $producto['stock'] > 10 ? 'bg-success' : 'bg-warning'; ?>">
                            Stock: <?php echo $producto['stock']; ?>
                        </span>
                    </div>
                    
                    <?php if ($producto['categoria'] === 'fiesta'): ?>
                    <div class="d-grid gap-2 mt-3">
                        <button class="btn btn-primary btn-agregar-carrito" 
                                data-id="<?php echo $producto['id']; ?>"
                                data-nombre="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                data-precio="<?php echo $producto['precio']; ?>"
                                data-stock="<?php echo $producto['stock']; ?>">
                            <i class="fas fa-cart-plus me-2"></i>Agregar al Carrito
                        </button>
                    </div>
                    <?php else: ?>
                    <div class="d-grid gap-2 mt-3">
                        <a href="index.php?c=Alquiler&a=registrar&producto=<?php echo $producto['id']; ?>" class="btn btn-info">
                            <i class="fas fa-calendar-alt me-2"></i>Solicitar Alquiler
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; endforeach; ?>
</div>
<?php endif; ?>

<!-- SCRIPT INLINE PARA CATÁLOGO -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('✅ Script de catálogo cliente cargado');
    
    if (typeof Carrito !== 'undefined') {
        Carrito.actualizarContador();
        
        document.querySelectorAll('.btn-agregar-carrito').forEach(boton => {
            boton.addEventListener('click', function() {
                const producto = {
                    id: parseInt(this.dataset.id),
                    nombre: this.dataset.nombre,
                    precio: parseFloat(this.dataset.precio),
                    stock: parseInt(this.dataset.stock)
                };
                
                Carrito.agregar(producto);
            });
        });
    }
});
</script>

<?php endif; ?>