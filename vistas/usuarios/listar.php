<?php
/**
 * vistas/usuarios/listar.php
 * Vista para listar SOLO CLIENTES (admin)
 * CORREGIDO: Solo muestra clientes, acciones de eliminar y email
 */
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-users me-2"></i>Gestión de Clientes</h2>
    <a href="index.php?c=Usuario&a=agregar" class="btn btn-primary">
        <i class="fas fa-user-plus me-2"></i>Agregar Cliente
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <!-- Buscador -->
        <div class="mb-3">
            <input type="text" class="form-control" id="buscarCliente" placeholder="🔍 Buscar cliente por nombre, cédula o email...">
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover" id="tablaClientes">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>Cédula</th>
                        <th>Email</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($usuarios)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No hay clientes registrados</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $usuario): ?>
                            <?php if ($usuario['rol'] === 'cliente'): // SOLO MOSTRAR CLIENTES ?>
                        <tr>
                            <td><?php echo $usuario['id']; ?></td>
                            <td>
                                <i class="fas fa-user-circle text-primary me-2"></i>
                                <?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']); ?>
                            </td>
                            <td>
                                <i class="fas fa-id-card text-muted me-1"></i>
                                <?php echo $usuario['cedula']; ?>
                            </td>
                            <td>
                                <i class="fas fa-envelope text-muted me-1"></i>
                                <?php echo htmlspecialchars($usuario['email']); ?>
                            </td>
                            <td>
                                <i class="fas fa-calendar text-muted me-1"></i>
                                <?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- Botón de Email -->
                                    <button type="button" class="btn btn-info" 
                                            onclick="enviarEmailCliente('<?php echo htmlspecialchars($usuario['email']); ?>', '<?php echo htmlspecialchars($usuario['nombre']); ?>')"
                                            title="Enviar Email">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                    
                                    <!-- Botón de Eliminar -->
                                    <button type="button" class="btn btn-danger" 
                                            onclick="confirmarEliminarUsuario(<?php echo $usuario['id']; ?>, '<?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']); ?>')"
                                            title="Eliminar Cliente">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Estadísticas de clientes -->
<?php if (!empty($usuarios)): 
    $total_clientes = count(array_filter($usuarios, function($u) { return $u['rol'] === 'cliente'; }));
?>
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-users me-2"></i>Total Clientes</h6>
                <h3 class="mb-0"><?php echo $total_clientes; ?></h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-user-check me-2"></i>Clientes Activos</h6>
                <h3 class="mb-0"><?php echo $total_clientes; ?></h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-calendar-plus me-2"></i>Este Mes</h6>
                <h3 class="mb-0">
                    <?php 
                    $este_mes = count(array_filter($usuarios, function($u) {
                        return $u['rol'] === 'cliente' && 
                               date('Y-m', strtotime($u['fecha_registro'])) === date('Y-m');
                    }));
                    echo $este_mes;
                    ?>
                </h3>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
/**
 * Enviar email al cliente
 */
function enviarEmailCliente(email, nombre) {
    const asunto = encodeURIComponent(`Consulta - Tienda de Fiestas`);
    const cuerpo = encodeURIComponent(`Estimado/a ${nombre},\n\n`);
    window.location.href = `mailto:${email}?subject=${asunto}&body=${cuerpo}`;
}

/**
 * Búsqueda en tiempo real
 */
document.addEventListener('DOMContentLoaded', function() {
    const inputBuscar = document.getElementById('buscarCliente');
    const tabla = document.getElementById('tablaClientes');
    
    if (inputBuscar && tabla) {
        inputBuscar.addEventListener('input', function() {
            const termino = this.value.toLowerCase();
            const filas = tabla.querySelectorAll('tbody tr');
            
            filas.forEach(fila => {
                // Skip si es la fila de "no hay registros"
                if (fila.cells.length < 6) return;
                
                const textoFila = fila.textContent.toLowerCase();
                fila.style.display = textoFila.includes(termino) ? '' : 'none';
            });
        });
    }
});
</script>