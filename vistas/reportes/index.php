<!-- vistas/reportes/index.php -->
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-chart-bar"></i> Panel de Reportes
            </h2>
            <p class="text-muted">Selecciona el tipo de reporte que deseas visualizar</p>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Reporte de Productos -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm hover-card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-boxes fa-3x text-primary"></i>
                    </div>
                    <h5 class="card-title">Productos</h5>
                    <p class="card-text text-muted">
                        Inventario, stock bajo y categorías
                    </p>
                    <a href="index.php?c=Reporte&a=productos" class="btn btn-primary">
                        <i class="fas fa-eye"></i> Ver Reporte
                    </a>
                </div>
            </div>
        </div>

        <!-- Reporte de Ventas -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm hover-card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-shopping-cart fa-3x text-success"></i>
                    </div>
                    <h5 class="card-title">Ventas</h5>
                    <p class="card-text text-muted">
                        Estadísticas y productos más vendidos
                    </p>
                    <a href="index.php?c=Reporte&a=ventas" class="btn btn-success">
                        <i class="fas fa-eye"></i> Ver Reporte
                    </a>
                </div>
            </div>
        </div>

        <!-- Reporte de Alquileres -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm hover-card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-calendar-alt fa-3x text-warning"></i>
                    </div>
                    <h5 class="card-title">Alquileres</h5>
                    <p class="card-text text-muted">
                        Activos, vencidos y estadísticas
                    </p>
                    <a href="index.php?c=Reporte&a=alquileres" class="btn btn-warning">
                        <i class="fas fa-eye"></i> Ver Reporte
                    </a>
                </div>
            </div>
        </div>

        <!-- Reporte de Clientes -->
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm hover-card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas fa-users fa-3x text-info"></i>
                    </div>
                    <h5 class="card-title">Clientes</h5>
                    <p class="card-text text-muted">
                        Actividad y compras de clientes
                    </p>
                    <a href="index.php?c=Reporte&a=clientes" class="btn btn-info">
                        <i class="fas fa-eye"></i> Ver Reporte
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Resumen Rápido -->
    <div class="row mt-5">
        <div class="col-12">
            <h4 class="mb-3">
                <i class="fas fa-tachometer-alt"></i> Resumen del Día
            </h4>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Ventas Hoy</h6>
                    <h3 class="card-title mb-0">
                        <i class="fas fa-dollar-sign text-success"></i> 
                        <span id="ventas-hoy">0.00</span>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Alquileres Activos</h6>
                    <h3 class="card-title mb-0">
                        <i class="fas fa-handshake text-warning"></i> 
                        <span id="alquileres-activos">0</span>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Productos Bajo Stock</h6>
                    <h3 class="card-title mb-0">
                        <i class="fas fa-exclamation-triangle text-danger"></i> 
                        <span id="productos-stock-bajo">0</span>
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card bg-light">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted">Clientes Registrados</h6>
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user-friends text-info"></i> 
                        <span id="total-clientes">0</span>
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de Exportación General -->
    <div class="row mt-4 mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-download"></i> Exportar Reportes
                    </h5>
                    <p class="text-muted">Descarga reportes completos en diferentes formatos</p>
                    <div class="btn-group" role="group">
                        <a href="index.php?c=Reporte&a=exportarPDF&tipo=general" 
                           class="btn btn-danger">
                            <i class="fas fa-file-pdf"></i> Exportar PDF
                        </a>
                        <a href="index.php?c=Reporte&a=exportarExcel&tipo=general" 
                           class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Exportar Excel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.card-body i.fa-3x {
    opacity: 0.8;
}

.hover-card:hover .card-body i.fa-3x {
    opacity: 1;
}
</style>

<script>
// Opcional: Cargar estadísticas rápidas con AJAX
document.addEventListener('DOMContentLoaded', function() {
    // Aquí puedes agregar llamadas AJAX para cargar las estadísticas
    // Por ejemplo:
    // fetch('api/estadisticas.php')
    //     .then(response => response.json())
    //     .then(data => {
    //         document.getElementById('ventas-hoy').textContent = data.ventas_hoy;
    //         // etc...
    //     });
});
</script>