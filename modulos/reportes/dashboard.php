<?php

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// ========================================
// ESTADÍSTICAS GENERALES
// ========================================

// Citas pendientes
$stmt = $conexion->query("SELECT COUNT(*) as total FROM citas WHERE estado_visita = 'pendiente'");
$citasPendientes = $stmt->fetch()['total'];

// Citas realizadas
$stmt = $conexion->query("SELECT COUNT(*) as total FROM citas WHERE estado_visita = 'realizada'");
$citasRealizadas = $stmt->fetch()['total'];

// Total clientes (solo para admin)
$stmt = $conexion->query("SELECT COUNT(*) as total FROM clientes");
$totalClientes = $stmt->fetch()['total'];

// Usuarios activos (solo para admin)
$stmt = $conexion->query("SELECT COUNT(*) as total FROM usuarios WHERE estado = 'activo'");
$usuariosActivos = $stmt->fetch()['total'];

// NUEVO: Estadísticas por tipo
$stmt = $conexion->query("
    SELECT 
        SUM(CASE WHEN tipo_cita = 'cliente' THEN 1 ELSE 0 END) as total_citas_clientes,
        SUM(CASE WHEN tipo_cita = 'evento' THEN 1 ELSE 0 END) as total_eventos,
        SUM(CASE WHEN tipo_cita = 'cliente' AND estado_visita = 'pendiente' THEN 1 ELSE 0 END) as citas_pendientes,
        SUM(CASE WHEN tipo_cita = 'evento' AND estado_visita = 'pendiente' THEN 1 ELSE 0 END) as eventos_pendientes
    FROM citas
");
$estadisticasTipo = $stmt->fetch();

// ========================================
// CONFIGURACIÓN DE PAGINACIÓN
// ========================================
$registros_por_pagina = 5;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$pagina_actual = max(1, $pagina_actual);
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// ========================================
// CONTAR PRÓXIMAS CITAS/EVENTOS
// ========================================
$stmt_count = $conexion->query("
    SELECT COUNT(*) as total 
    FROM citas 
    WHERE fecha >= CURDATE() AND estado_visita = 'pendiente'
");
$total_citas = $stmt_count->fetch()['total'];
$total_paginas = ceil($total_citas / $registros_por_pagina);

// ========================================
// OBTENER PRÓXIMAS CITAS Y EVENTOS
// ========================================
$stmt = $conexion->prepare("
    SELECT c.*, 
           cl.nombre_cliente, 
           u.nombre as vendedor 
    FROM citas c
    LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
    INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
    WHERE c.fecha >= CURDATE() AND c.estado_visita = 'pendiente'
    ORDER BY c.fecha, c.hora
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $registros_por_pagina, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$proximasCitas = $stmt->fetchAll();

// ========================================
// ACTIVIDAD RECIENTE (últimas 5 realizadas)
// ========================================
$stmt = $conexion->prepare("
    SELECT c.*, 
           cl.nombre_cliente, 
           u.nombre as vendedor 
    FROM citas c
    LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
    INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
    WHERE c.estado_visita = 'realizada'
    ORDER BY c.fecha_realizada DESC
    LIMIT 5
");
$stmt->execute();
$actividadReciente = $stmt->fetchAll();
?>
<head>
    <link rel="stylesheet" href="../../css/dashboard.css">
</head>
<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-chart-line"></i> Panel de Control</h1>
        <p class="welcome-text">Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong></p>
    </div>
    
    <!-- ========================================
         ACCIONES RÁPIDAS (AHORA PRIMERO)
         ======================================== -->
    <div class="quick-actions">
        <a href="../citas/crear-cita.php" class="quick-action-btn quick-action-primary">
            <i class="fas fa-plus-circle"></i>
            <span>Nueva Cita</span>
        </a>
        <a href="../citas/calendario.php" class="quick-action-btn quick-action-info">
            <i class="fas fa-calendar"></i>
            <span>Calendario</span>
        </a>
        <a href="../citas/listar-citas.php" class="quick-action-btn quick-action-success">
            <i class="fas fa-list"></i>
            <span>Ver Todas</span>
        </a>
        <?php if ($_SESSION['rol'] === 'admin'): ?>
        <a href="../clientes/listar-clientes.php" class="quick-action-btn quick-action-warning">
            <i class="fas fa-users"></i>
            <span>Clientes</span>
        </a>
        <?php endif; ?>
    </div>
    
    <!-- ========================================
         TARJETAS DE ESTADÍSTICAS COMPACTAS
         ======================================== -->
    <div class="stats-grid">
        <!-- Citas Pendientes -->
        <div class="stat-card stat-warning">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <h3><?php echo $citasPendientes; ?></h3>
                <p>Pendientes</p>
            </div>
        </div>
        
        <!-- Citas Realizadas -->
        <div class="stat-card stat-success">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <h3><?php echo $citasRealizadas; ?></h3>
                <p>Realizadas</p>
            </div>
        </div>
        
        <!-- Citas con Clientes -->
        <div class="stat-card stat-info">
            <div class="stat-icon"><i class="fas fa-user"></i></div>
            <div class="stat-info">
                <h3><?php echo $estadisticasTipo['total_citas_clientes']; ?></h3>
                <p>Citas</p>
            </div>
        </div>
        
        <!-- Eventos -->
        <div class="stat-card stat-purple">
            <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
            <div class="stat-info">
                <h3><?php echo $estadisticasTipo['total_eventos']; ?></h3>
                <p>Eventos</p>
            </div>
        </div>
        
        <?php if ($_SESSION['rol'] === 'admin'): ?>
        <!-- Total Clientes (solo admin) -->
        <div class="stat-card stat-primary">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <h3><?php echo $totalClientes; ?></h3>
                <p>Clientes</p>
            </div>
        </div>
        
        <!-- Usuarios Activos (solo admin) -->
        <div class="stat-card stat-dark">
            <div class="stat-icon"><i class="fas fa-user-check"></i></div>
            <div class="stat-info">
                <h3><?php echo $usuariosActivos; ?></h3>
                <p>Usuarios</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="dashboard-grid">
        
        <!-- ========================================
             PRÓXIMAS CITAS Y EVENTOS
             ======================================== -->
        <div class="card dashboard-card-full">
            <div class="card-header">
                <h2><i class="fas fa-calendar-day"></i> Próximas Citas y Eventos</h2>
            </div>
            <div class="card-body">
                <?php if (count($proximasCitas) > 0): ?>
                    
                    <!-- Información de registros -->
                    <div class="info-registros mb-3">
                        <p class="text-muted">
                            <i class="fas fa-info-circle"></i>
                            Mostrando <?php echo $offset + 1; ?> - <?php echo min($offset + $registros_por_pagina, $total_citas); ?> 
                            de <?php echo $total_citas; ?> pendientes
                        </p>
                    </div>
                    
                    <!-- VISTA ESCRITORIO -->
                    <div class="table-responsive desktop-view">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th>Acciones</th>
                                    <th>Tipo</th>
                                    <th>Cliente / Evento</th>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Responsable</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($proximasCitas as $cita): ?>
                                <tr class="row-tipo-<?php echo $cita['tipo_cita']; ?>">
                                    <!-- ACCIONES PRIMERO -->
                                    <td class="acciones">
                                        <a href="../citas/detalle-cita.php?id=<?php echo (int)$cita['id_cita']; ?>" 
                                           class="btn-icon btn-view" title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                    
                                    <!-- TIPO -->
                                    <td>
                                        <?php if ($cita['tipo_cita'] === 'cliente'): ?>
                                            <span class="badge badge-tipo badge-tipo-cliente">
                                                <i class="fas fa-user"></i> Cita
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-tipo badge-tipo-evento">
                                                <i class="fas fa-calendar-alt"></i> Evento
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <!-- NOMBRE -->
                                    <td>
                                        <?php if ($cita['tipo_cita'] === 'cliente'): ?>
                                            <strong><?php echo htmlspecialchars($cita['nombre_cliente']); ?></strong>
                                        <?php else: ?>
                                            <strong><?php echo htmlspecialchars($cita['nombre_evento']); ?></strong>
                                            <?php if ($cita['ubicacion_evento']): ?>
                                                <br><small class="text-muted">
                                                    <i class="fas fa-map-marker-alt"></i> 
                                                    <?php echo htmlspecialchars($cita['ubicacion_evento']); ?>
                                                </small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <!-- FECHA -->
                                    <td>
                                        <?php 
                                        $fecha = formatearFecha($cita['fecha']);
                                        $esHoy = ($cita['fecha'] === date('Y-m-d'));
                                        $esManana = ($cita['fecha'] === date('Y-m-d', strtotime('+1 day')));
                                        ?>
                                        <?php if ($esHoy): ?>
                                            <span class="badge badge-danger badge-pulse">HOY</span>
                                        <?php elseif ($esManana): ?>
                                            <span class="badge badge-warning">MAÑANA</span>
                                        <?php else: ?>
                                            <?php echo $fecha; ?>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <!-- HORA -->
                                    <td class="hora-cell">
                                        <strong><?php echo formatearHora($cita['hora']); ?></strong>
                                    </td>
                                    
                                    <!-- VENDEDOR -->
                                    <td><?php echo htmlspecialchars($cita['vendedor']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- VISTA MÓVIL (CARDS) -->
                    <div class="mobile-view">
                        <?php foreach ($proximasCitas as $cita): ?>
                        <div class="mobile-card card-tipo-<?php echo $cita['tipo_cita']; ?>">
                            <div class="mobile-card-header">
                                <?php if ($cita['tipo_cita'] === 'cliente'): ?>
                                    <span class="badge badge-tipo badge-tipo-cliente">
                                        <i class="fas fa-user"></i> Cita
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-tipo badge-tipo-evento">
                                        <i class="fas fa-calendar-alt"></i> Evento
                                    </span>
                                <?php endif; ?>
                                
                                <a href="../citas/detalle-cita.php?id=<?php echo (int)$cita['id_cita']; ?>" 
                                   class="btn-icon btn-view">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                            
                            <div class="mobile-card-body">
                                <h4>
                                    <?php echo $cita['tipo_cita'] === 'cliente' 
                                        ? htmlspecialchars($cita['nombre_cliente']) 
                                        : htmlspecialchars($cita['nombre_evento']); ?>
                                </h4>
                                
                                <?php if ($cita['tipo_cita'] === 'evento' && $cita['ubicacion_evento']): ?>
                                    <p class="mobile-ubicacion">
                                        <i class="fas fa-map-marker-alt"></i> 
                                        <?php echo htmlspecialchars($cita['ubicacion_evento']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="mobile-info">
                                    <div class="mobile-info-item">
                                        <i class="fas fa-calendar"></i>
                                        <?php 
                                        $esHoy = ($cita['fecha'] === date('Y-m-d'));
                                        $esManana = ($cita['fecha'] === date('Y-m-d', strtotime('+1 day')));
                                        ?>
                                        <?php if ($esHoy): ?>
                                            <span class="badge badge-danger badge-pulse">HOY</span>
                                        <?php elseif ($esManana): ?>
                                            <span class="badge badge-warning">MAÑANA</span>
                                        <?php else: ?>
                                            <?php echo formatearFecha($cita['fecha']); ?>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="mobile-info-item">
                                        <i class="fas fa-clock"></i>
                                        <strong><?php echo formatearHora($cita['hora']); ?></strong>
                                    </div>
                                </div>
                                
                                <div class="mobile-vendedor">
                                    <i class="fas fa-user-tie"></i>
                                    <?php echo htmlspecialchars($cita['vendedor']); ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Paginación -->
                    <?php if ($total_paginas > 1): ?>
                    <nav aria-label="Paginación de citas" class="mt-4">
                        <ul class="pagination justify-content-center">
                            
                            <?php if ($pagina_actual > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?pagina=<?php echo $pagina_actual - 1; ?>">
                                        <i class="fas fa-chevron-left"></i> Anterior
                                    </a>
                                </li>
                            <?php else: ?>
                                <li class="page-item disabled">
                                    <span class="page-link"><i class="fas fa-chevron-left"></i> Anterior</span>
                                </li>
                            <?php endif; ?>
                            
                            <?php
                            $rango = 2;
                            $inicio = max(1, $pagina_actual - $rango);
                            $fin = min($total_paginas, $pagina_actual + $rango);
                            
                            if ($inicio > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?pagina=1">1</a>
                                </li>
                                <?php if ($inicio > 2): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <?php for ($i = $inicio; $i <= $fin; $i++): ?>
                                <li class="page-item <?php echo ($i == $pagina_actual) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?pagina=<?php echo $i; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            
                            <?php if ($fin < $total_paginas): ?>
                                <?php if ($fin < $total_paginas - 1): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                                <li class="page-item">
                                    <a class="page-link" href="?pagina=<?php echo $total_paginas; ?>">
                                        <?php echo $total_paginas; ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            
                            <?php if ($pagina_actual < $total_paginas): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?pagina=<?php echo $pagina_actual + 1; ?>">
                                        Siguiente <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php else: ?>
                                <li class="page-item disabled">
                                    <span class="page-link">Siguiente <i class="fas fa-chevron-right"></i></span>
                                </li>
                            <?php endif; ?>
                            
                        </ul>
                    </nav>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-calendar-check"></i>
                        <h3>¡Todo al día!</h3>
                        <p>No hay citas ni eventos pendientes programados.</p>
                        <a href="../citas/crear-cita.php" class="btn btn-primary mt-3">
                            <i class="fas fa-plus"></i> Crear Nueva Cita / Evento
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- ========================================
             ACTIVIDAD RECIENTE
             ======================================== -->
        <div class="card dashboard-card-sidebar">
            <div class="card-header">
                <h2><i class="fas fa-history"></i> Actividad Reciente</h2>
            </div>
            <div class="card-body">
                <?php if (count($actividadReciente) > 0): ?>
                    <div class="activity-list">
                        <?php foreach ($actividadReciente as $actividad): ?>
                        <div class="activity-item">
                            <div class="activity-icon <?php echo $actividad['tipo_cita'] === 'cliente' ? 'icon-client' : 'icon-event'; ?>">
                                <i class="fas fa-<?php echo $actividad['tipo_cita'] === 'cliente' ? 'user' : 'calendar-alt'; ?>"></i>
                            </div>
                            <div class="activity-content">
                                <strong>
                                    <?php echo $actividad['tipo_cita'] === 'cliente' 
                                        ? htmlspecialchars($actividad['nombre_cliente']) 
                                        : htmlspecialchars($actividad['nombre_evento']); ?>
                                </strong>
                                <p class="activity-meta">
                                    <i class="fas fa-check-circle text-success"></i> Realizada
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i> <?php echo formatearFecha($actividad['fecha']); ?> • 
                                        <i class="fas fa-user-tie"></i> <?php echo htmlspecialchars($actividad['vendedor']); ?>
                                    </small>
                                </p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="../citas/listar-citas.php?estado=realizada" class="btn btn-sm btn-outline-secondary btn-block mt-3">
                        Ver todas las realizadas
                    </a>
                <?php else: ?>
                    <p class="text-center text-muted">No hay actividad reciente.</p>
                <?php endif; ?>
            </div>
        </div>
        
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>