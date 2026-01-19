<?php
/**
 * vistas/ventas/recibo.php
 * Vista para generar recibo de venta
 * CORREGIDO: Sin mezcla de lógica admin/cliente
 */

// Verificar que tengamos los datos necesarios
if (!isset($venta) || !isset($detalles)) {
    die('Error: No se han cargado los datos de la venta');
}

// Determinar si es admin o cliente
$es_admin = isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo de Venta #<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?> - Tienda de Fiestas</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
                margin: 0;
            }
            .container {
                max-width: 100%;
                border: none;
            }
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }
        
        .container {
            max-width: 800px;
            margin: 20px auto;
            background: white;
            padding: 30px;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #3498db;
            padding-bottom: 20px;
        }
        
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #3498db;
            margin-bottom: 10px;
        }
        
        .titulo-recibo {
            font-size: 20px;
            font-weight: bold;
            margin: 20px 0;
            color: #2c3e50;
            text-align: center;
            background-color: #f8f9fa;
            padding: 10px;
            border-left: 4px solid #3498db;
        }
        
        .info-seccion {
            margin-bottom: 25px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        
        .info-seccion h4 {
            margin-bottom: 15px;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 8px;
            font-size: 14px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 5px 0;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
        }
        
        .info-value {
            color: #333;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        thead th {
            background-color: #3498db;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-weight: bold;
            border: none;
        }
        
        tbody td {
            border: 1px solid #dee2e6;
            padding: 10px 8px;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .total-row {
            font-size: 13px;
            font-weight: bold;
            background-color: #e9ecef !important;
        }
        
        .total-final {
            font-size: 16px;
            background-color: #3498db !important;
            color: white !important;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #ddd;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
        
        .notas {
            margin-top: 30px;
            padding: 20px;
            background-color: #fff3cd;
            border-left: 5px solid #ffc107;
            font-size: 11px;
        }
        
        .notas h4 {
            color: #856404;
            font-size: 13px;
            margin-bottom: 10px;
        }
        
        .notas ul {
            margin-bottom: 0;
            padding-left: 20px;
        }
        
        .notas li {
            margin-bottom: 5px;
        }
        
        .badge-estado {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 12px;
        }
        
        .badge-completado {
            background-color: #28a745;
            color: white;
        }
        
        .badge-pendiente {
            background-color: #ffc107;
            color: #000;
        }
        
        .badge-cancelado {
            background-color: #dc3545;
            color: white;
        }
        
        .verificado {
            text-align: center;
            padding: 20px;
            background-color: #d4edda;
            border: 2px solid #28a745;
            border-radius: 5px;
            margin: 20px 0;
        }
        
        .verificado i {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Encabezado -->
        <div class="header">
            <div class="logo">🎉 TIENDA DE FIESTAS</div>
            <div style="font-size: 14px; color: #555;">Todo para tus celebraciones especiales</div>
            <div style="margin-top: 10px;">
                <strong>Dirección:</strong> Av. Principal 123, Guayaquil, Ecuador<br>
                <strong>Teléfono:</strong> (04) 123-4567 | 
                <strong>Email:</strong> info@tiendafiestas.com<br>
                <strong>RUC:</strong> 1234567890001
            </div>
        </div>
        
        <!-- Título del recibo -->
        <div class="titulo-recibo">
            RECIBO DE VENTA #<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?>
        </div>
        
        <!-- Información en dos columnas -->
        <div class="row">
            <div class="col-md-6">
                <div class="info-seccion">
                    <h4><i class="fas fa-building me-2"></i>DATOS DE LA EMPRESA</h4>
                    <div class="info-row">
                        <span class="info-label">Razón Social:</span>
                        <span class="info-value">Tienda de Fiestas S.A.</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">RUC:</span>
                        <span class="info-value">1234567890001</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Dirección:</span>
                        <span class="info-value">Av. Principal 123</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Teléfono:</span>
                        <span class="info-value">(04) 123-4567</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="info-seccion">
                    <h4><i class="fas fa-user me-2"></i>DATOS DEL CLIENTE</h4>
                    <div class="info-row">
                        <span class="info-label">Cliente:</span>
                        <span class="info-value">
                            <?php echo htmlspecialchars(($venta['nombre'] ?? '') . ' ' . ($venta['apellido'] ?? '')); ?>
                        </span>
                    </div>
                    <?php if (isset($venta['cedula'])): ?>
                    <div class="info-row">
                        <span class="info-label">Cédula/RUC:</span>
                        <span class="info-value"><?php echo htmlspecialchars($venta['cedula']); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($venta['email'])): ?>
                    <div class="info-row">
                        <span class="info-label">Email:</span>
                        <span class="info-value"><?php echo htmlspecialchars($venta['email']); ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="info-row">
                        <span class="info-label">Fecha de Venta:</span>
                        <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($venta['fecha'])); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Estado de la venta -->
        <div class="text-center mb-3">
            <span class="badge-estado badge-<?php echo $venta['estado']; ?>">
                <?php if ($venta['estado'] === 'completado'): ?>
                    <i class="fas fa-check-circle me-1"></i>VENTA COMPLETADA
                <?php elseif ($venta['estado'] === 'pendiente'): ?>
                    <i class="fas fa-clock me-1"></i>VENTA PENDIENTE
                <?php else: ?>
                    <i class="fas fa-times-circle me-1"></i>VENTA CANCELADA
                <?php endif; ?>
            </span>
        </div>
        
        <!-- Detalle de productos -->
        <table>
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="45%">DESCRIPCIÓN</th>
                    <th width="12%" class="text-center">CANT.</th>
                    <th width="19%" class="text-right">P. UNIT.</th>
                    <th width="19%" class="text-right">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $contador = 1;
                $subtotalGeneral = 0;
                
                if (!empty($detalles)):
                    foreach ($detalles as $detalle): 
                        $subtotalItem = $detalle['precio_unitario'] * $detalle['cantidad'];
                        $subtotalGeneral += $subtotalItem;
                ?>
                <tr>
                    <td class="text-center"><?php echo $contador++; ?></td>
                    <td><?php echo htmlspecialchars($detalle['producto_nombre']); ?></td>
                    <td class="text-center"><strong><?php echo $detalle['cantidad']; ?></strong></td>
                    <td class="text-right">$<?php echo number_format($detalle['precio_unitario'], 2); ?></td>
                    <td class="text-right"><strong>$<?php echo number_format($subtotalItem, 2); ?></strong></td>
                </tr>
                <?php 
                    endforeach;
                else:
                ?>
                <tr>
                    <td colspan="5" class="text-center">No hay detalles disponibles</td>
                </tr>
                <?php endif; ?>
                
                <!-- Totales -->
                <tr class="total-row">
                    <td colspan="4" class="text-right">SUBTOTAL:</td>
                    <td class="text-right">$<?php echo number_format($subtotalGeneral, 2); ?></td>
                </tr>
                <tr class="total-row">
                    <td colspan="4" class="text-right">IVA 12%:</td>
                    <td class="text-right">$<?php echo number_format($subtotalGeneral * 0.12, 2); ?></td>
                </tr>
                <tr class="total-final">
                    <td colspan="4" class="text-right"><strong>TOTAL A PAGAR:</strong></td>
                    <td class="text-right"><strong>$<?php echo number_format($venta['total'], 2); ?></strong></td>
                </tr>
            </tbody>
        </table>
        
        <!-- Método de pago -->
        <div class="info-seccion">
            <h4><i class="fas fa-credit-card me-2"></i>INFORMACIÓN DE PAGO</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="info-row">
                        <span class="info-label">Método de Pago:</span>
                        <span class="info-value">
                            <?php 
                            echo $venta['metodo_pago'] === 'efectivo' 
                                ? '<i class="fas fa-money-bill-wave me-1"></i>Efectivo' 
                                : '<i class="fas fa-university me-1"></i>Transferencia';
                            ?>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Estado del Pago:</span>
                        <span class="info-value">
                            <?php echo $venta['estado'] === 'completado' ? 'Pagado' : 'Pendiente'; ?>
                        </span>
                    </div>
                </div>
                <div class="col-md-6">
                    <?php if ($venta['estado'] === 'completado'): ?>
                    <div class="verificado">
                        <i class="fas fa-check-circle"></i>
                        <div><strong>PAGO VERIFICADO</strong></div>
                        <div style="font-size: 10px; margin-top: 5px;">
                            Código: <?php echo strtoupper(substr(md5($venta['id'] . $venta['fecha']), 0, 10)); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Notas importantes -->
        <div class="notas">
            <h4><i class="fas fa-info-circle me-2"></i>NOTAS IMPORTANTES:</h4>
            <ul>
                <li>Este recibo es un comprobante de venta válido.</li>
                <li>Para cambios o devoluciones, presentar este recibo dentro de los 7 días.</li>
                <li>Los productos de alquiler tienen políticas diferentes.</li>
                <li>Conserve este documento para cualquier reclamo.</li>
                <li>Para consultas: soporte@tiendafiestas.com o (04) 123-4567.</li>
            </ul>
        </div>
        
        <!-- Pie de página -->
        <div class="footer">
            <div><strong>🎉 TIENDA DE FIESTAS</strong> - "Todo para tus celebraciones especiales"</div>
            <div style="margin-top: 5px;">
                Av. Principal 123, Guayaquil | Tel: (04) 123-4567 | Email: info@tiendafiestas.com
            </div>
            <div style="margin-top: 10px; font-size: 9px;">
                Documento generado el <?php echo date('d/m/Y H:i:s'); ?> | 
                Recibo #<?php echo str_pad($venta['id'], 6, '0', STR_PAD_LEFT); ?> | 
                Sistema de Gestión v1.0
            </div>
        </div>
        
        <!-- Botones de acción (NO SE IMPRIMEN) -->
        <div class="no-print" style="margin-top: 30px; padding-top: 20px; border-top: 2px solid #ddd;">
            <div class="d-flex justify-content-center gap-2">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print me-2"></i>Imprimir Recibo
                </button>
                
                <?php if ($es_admin): ?>
                    <!-- Botones solo para ADMIN -->
                    <a href="index.php?c=Venta&a=listar" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver a Lista de Ventas
                    </a>
                <?php else: ?>
                    <!-- Botones solo para CLIENTE -->
                    <a href="index.php?c=Venta&a=misCompras" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Volver a Mis Compras
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mensaje antes de imprimir
        window.addEventListener('beforeprint', function() {
            console.log('Generando recibo para impresión...');
        });
        
        // Auto-focus en el botón de imprimir cuando se carga
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Recibo cargado correctamente');
        });
    </script>
</body>
</html>