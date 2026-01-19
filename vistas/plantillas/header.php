<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ADZ Negocio & Importaciones - Todo para tus celebraciones especiales">
    <meta name="keywords" content="fiestas, celebración, decoración, alquiler, venta">
    <meta name="author" content="ADZ Negocio & Importaciones">
    
    <title>ADZ Negocio & Importaciones - <?php echo $titulo ?? 'Inicio'; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Estilos personalizados (modularizados) -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/estilos.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/header-footer.css">
    
    <!-- CSS específico por página -->
    <?php if (isset($css_adicional)): ?>
        <?php foreach($css_adicional as $css_file): ?>
            <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/<?php echo $css_file; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-birthday-cake"></i>
                <span class="ms-2">ADZ Negocio & Importaciones</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <!-- Usuario logueado -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" 
                               id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-2"></i>
                                <span class="me-2"><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></span>
                                <span class="badge <?php echo $_SESSION['usuario_rol'] === 'admin' ? 'bg-danger' : 'bg-success'; ?>">
                                    <?php echo $_SESSION['usuario_rol']; ?>
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                
                                <li><hr class="dropdown-divider"></li>
                                <?php if ($_SESSION['usuario_rol'] === 'admin'): ?>
                                    <li><a class="dropdown-item" href="index.php?c=Producto&a=listar">
                                        <i class="fas fa-box me-2"></i>Productos
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?c=Usuario&a=listar">
                                        <i class="fas fa-users me-2"></i>Usuarios
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?c=Venta&a=listar">
                                        <i class="fas fa-shopping-cart me-2"></i>Ventas
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?c=Alquiler&a=listar">
                                        <i class="fas fa-calendar-alt me-2"></i>Alquileres
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?c=Reporte&a=index">
                                        <i class="fas fa-chart-bar me-2"></i>Reportes
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="index.php?c=Producto&a=catalogo">
                                        <i class="fas fa-store me-2"></i>Catálogo
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?c=Venta&a=verCarrito">
                                        <i class="fas fa-shopping-cart me-2"></i>Carrito
                                        <span id="contadorCarrito" class="badge bg-danger ms-2">0</span>
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?c=Venta&a=misCompras">
                                        <i class="fas fa-history me-2"></i>Mis Compras
                                    </a></li>
                                    <li><a class="dropdown-item" href="index.php?c=Alquiler&a=misAlquileres">
                                        <i class="fas fa-calendar-check me-2"></i>Mis Alquileres
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item text-danger" href="index.php?c=Usuario&a=logout">
                                    <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                               
                    <!-- En la parte de usuario no logueado -->
<?php if (!isset($_SESSION['usuario_id'])): ?>
    <li class="nav-item">
        <a class="nav-link" href="#" onclick="showLoginModal(); return false;">
            <i class="fas fa-sign-in-alt me-2"></i>
            <span>Iniciar Sesión</span>
        </a>
    </li>
    <li class="nav-item ms-2">
        <a class="nav-link btn btn-outline-light px-4" href="#" onclick="showRegisterModal(); return false;">
            <i class="fas fa-user-plus me-2"></i>
            <span>Registrarse</span>
        </a>
    </li>
<?php endif; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <div class="container mt-4">
            <!-- Mostrar mensajes de error/éxito -->
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-circle me-3 fs-4"></i>
                    <div class="flex-grow-1"><?php echo $_SESSION['error']; ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fas fa-check-circle me-3 fs-4"></i>
                    <div class="flex-grow-1"><?php echo $_SESSION['success']; ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>