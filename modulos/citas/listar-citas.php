<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Obtener filtros
$filtroEstado = isset($_GET['estado']) ? $_GET['estado'] : '';
$filtroFecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
$filtroTipo = isset($_GET['tipo']) ? $_GET['tipo'] : ''; // NUEVO

// Configuración de paginación
$registros_por_pagina = 15;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$pagina_actual = max(1, $pagina_actual);
$offset = ($pagina_actual - 1) * $registros_por_pagina;

// Construir query base para contar
$sql_count = "SELECT COUNT(*) as total
              FROM citas c
              LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
              INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
              LEFT JOIN zonas z ON cl.id_zona = z.id_zona
              WHERE 1=1";

// Construir query para obtener datos
$sql = "SELECT c.*, 
               cl.nombre_cliente, 
               u.nombre as vendedor, 
               z.nombre_zona
        FROM citas c
        LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
        INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
        LEFT JOIN zonas z ON cl.id_zona = z.id_zona
        WHERE 1=1";

// Aplicar filtros
$params = [];
if ($filtroEstado) {
    $sql .= " AND c.estado_visita = :estado";
    $sql_count .= " AND c.estado_visita = :estado";
    $params[':estado'] = $filtroEstado;
}
if ($filtroFecha) {
    $sql .= " AND c.fecha = :fecha";
    $sql_count .= " AND c.fecha = :fecha";
    $params[':fecha'] = $filtroFecha;
}
if ($filtroTipo) {
    $sql .= " AND c.tipo_cita = :tipo";
    $sql_count .= " AND c.tipo_cita = :tipo";
    $params[':tipo'] = $filtroTipo;
}

$sql .= " ORDER BY c.fecha DESC, c.hora DESC";
$sql .= " LIMIT :limit OFFSET :offset";

// Contar total de registros
$stmt_count = $conexion->prepare($sql_count);
$stmt_count->execute($params);
$total_registros = $stmt_count->fetch()['total'];
$total_paginas = ceil($total_registros / $registros_por_pagina);

// Obtener registros paginados
$stmt = $conexion->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':limit', $registros_por_pagina, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$citas = $stmt->fetchAll();

// Obtener estadísticas
$stats = [
    'total' => 0,
    'pendientes' => 0,
    'realizadas' => 0,
    'clientes' => 0,
    'eventos' => 0
];

$stmtStats = $conexion->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN estado_visita = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
        SUM(CASE WHEN estado_visita = 'realizada' THEN 1 ELSE 0 END) as realizadas,
        SUM(CASE WHEN tipo_cita = 'cliente' THEN 1 ELSE 0 END) as clientes,
        SUM(CASE WHEN tipo_cita = 'evento' THEN 1 ELSE 0 END) as eventos
    FROM citas
");
$stats = $stmtStats->fetch();

// Función para construir URL con filtros
function construirUrlPaginacion($pagina, $filtroEstado, $filtroFecha, $filtroTipo) {
    $params = array('pagina' => $pagina);
    if ($filtroEstado) $params['estado'] = $filtroEstado;
    if ($filtroFecha) $params['fecha'] = $filtroFecha;
    if ($filtroTipo) $params['tipo'] = $filtroTipo;
    return '?' . http_build_query($params);
}
?>

<head>
    <link rel="stylesheet" href="../../css/listar-citas.css">
</head>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-list-alt"></i> Agenda Completa</h1>
        <a href="crear-cita.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva Cita / Evento
        </a>
    </div>
    
    <!-- Estadísticas Rápidas -->
    <div class="stats-container">
        <div class="stat-card">
            <i class="fas fa-calendar-alt"></i>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['total']; ?></span>
                <span class="stat-label">Total</span>
            </div>
        </div>
        <div class="stat-card stat-pending">
            <i class="fas fa-clock"></i>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['pendientes']; ?></span>
                <span class="stat-label">Pendientes</span>
            </div>
        </div>
        <div class="stat-card stat-completed">
            <i class="fas fa-check-circle"></i>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['realizadas']; ?></span>
                <span class="stat-label">Realizadas</span>
            </div>
        </div>
        <div class="stat-card stat-client">
            <i class="fas fa-user"></i>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['clientes']; ?></span>
                <span class="stat-label">Citas</span>
            </div>
        </div>
        <div class="stat-card stat-event">
            <i class="fas fa-users"></i>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['eventos']; ?></span>
                <span class="stat-label">Eventos</span>
            </div>
        </div>
    </div>
    
    <!-- Filtros -->
    <div class="filtros-card">
        <form method="GET" class="filtros-form">
            <div class="filtro-group">
                <label><i class="fas fa-filter"></i> Tipo:</label>
                <select name="tipo" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <option value="cliente" <?php echo $filtroTipo === 'cliente' ? 'selected' : ''; ?>>Citas con Clientes</option>
                    <option value="evento" <?php echo $filtroTipo === 'evento' ? 'selected' : ''; ?>>Eventos / Reuniones</option>
                </select>
            </div>
            
            <div class="filtro-group">
                <label><i class="fas fa-tasks"></i> Estado:</label>
                <select name="estado" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <option value="pendiente" <?php echo $filtroEstado === 'pendiente' ? 'selected' : ''; ?>>Pendientes</option>
                    <option value="realizada" <?php echo $filtroEstado === 'realizada' ? 'selected' : ''; ?>>Realizadas</option>
                    <option value="cancelada" <?php echo $filtroEstado === 'cancelada' ? 'selected' : ''; ?>>Canceladas</option>
                </select>
            </div>
            
            <div class="filtro-group">
                <label><i class="fas fa-calendar"></i> Fecha:</label>
                <input type="date" name="fecha" value="<?php echo htmlspecialchars($filtroFecha); ?>" onchange="this.form.submit()">
            </div>
            
            <?php if ($filtroEstado || $filtroFecha || $filtroTipo): ?>
                <a href="listar-citas.php" class="btn btn-clear">
                    <i class="fas fa-times"></i> Limpiar
                </a>
            <?php endif; ?>
        </form>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if (count($citas) > 0): ?>
            
            <!-- Información de registros -->
            <div class="info-registros">
                <p>
                    <i class="fas fa-info-circle"></i>
                    Mostrando <strong><?php echo $offset + 1; ?></strong> - <strong><?php echo min($offset + $registros_por_pagina, $total_registros); ?></strong> 
                    de <strong><?php echo $total_registros; ?></strong> registros
                    <?php if ($filtroEstado || $filtroFecha || $filtroTipo): ?>
                        <span class="badge-filtrado">(filtrados)</span>
                    <?php endif; ?>
                </p>
            </div>
            
            <div class="table-responsive">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Cliente / Evento</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Responsable</th>
                            <th>Zona / Ubicación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($citas as $cita): ?>
                        <tr class="row-tipo-<?php echo htmlspecialchars($cita['tipo_cita']); ?>">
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
                            
                            <!-- CLIENTE / EVENTO -->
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
                            
                            <!-- ESTADO -->
                            <td>
                                <span class="badge badge-<?php echo htmlspecialchars($cita['estado_visita']); ?>">
                                    <?php 
                                    $estados = [
                                        'pendiente' => '<i class="fas fa-clock"></i> Pendiente',
                                        'realizada' => '<i class="fas fa-check"></i> Realizada',
                                        'cancelada' => '<i class="fas fa-times"></i> Cancelada'
                                    ];
                                    echo $estados[$cita['estado_visita']] ?? ucfirst($cita['estado_visita']);
                                    ?>
                                </span>
                            </td>
                            
                            <!-- FECHA -->
                            <td><?php echo formatearFecha($cita['fecha']); ?></td>
                            
                            <!-- HORA -->
                            <td class="hora-cell"><?php echo formatearHora($cita['hora']); ?></td>
                            
                            <!-- RESPONSABLE -->
                            <td><?php echo htmlspecialchars($cita['vendedor']); ?></td>
                            
                            <!-- ZONA / UBICACIÓN -->
                            <td>
                                <?php if ($cita['tipo_cita'] === 'cliente'): ?>
                                    <span class="zona-badge">
                                        <?php echo htmlspecialchars($cita['nombre_zona'] ?? 'N/A'); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            
                            <!-- ACCIONES -->
                            <td class="acciones">
                                <a href="detalle-cita.php?id=<?php echo (int)$cita['id_cita']; ?>" 
                                   class="btn-icon btn-view" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="editar-cita.php?id=<?php echo (int)$cita['id_cita']; ?>" 
                                   class="btn-icon btn-edit" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if (esAdmin()): ?>
                                <a href="eliminar-cita.php?id=<?php echo (int)$cita['id_cita']; ?>" 
                                   class="btn-icon btn-delete" title="Eliminar" 
                                   onclick="return confirm('¿Seguro que deseas eliminar este registro?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Paginación -->
            <?php if ($total_paginas > 1): ?>
            <nav aria-label="Paginación" class="mt-4">
                <ul class="pagination">
                    
                    <?php if ($pagina_actual > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo construirUrlPaginacion($pagina_actual - 1, $filtroEstado, $filtroFecha, $filtroTipo); ?>">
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
                            <a class="page-link" href="<?php echo construirUrlPaginacion(1, $filtroEstado, $filtroFecha, $filtroTipo); ?>">1</a>
                        </li>
                        <?php if ($inicio > 2): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php for ($i = $inicio; $i <= $fin; $i++): ?>
                        <li class="page-item <?php echo ($i == $pagina_actual) ? 'active' : ''; ?>">
                            <a class="page-link" href="<?php echo construirUrlPaginacion($i, $filtroEstado, $filtroFecha, $filtroTipo); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if ($fin < $total_paginas): ?>
                        <?php if ($fin < $total_paginas - 1): ?>
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        <?php endif; ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo construirUrlPaginacion($total_paginas, $filtroEstado, $filtroFecha, $filtroTipo); ?>">
                                <?php echo $total_paginas; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php if ($pagina_actual < $total_paginas): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo construirUrlPaginacion($pagina_actual + 1, $filtroEstado, $filtroFecha, $filtroTipo); ?>">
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
                <i class="fas fa-inbox"></i>
                <h3>No se encontraron registros</h3>
                <p>No hay citas ni eventos con los filtros seleccionados.</p>
                <?php if ($filtroEstado || $filtroFecha || $filtroTipo): ?>
                    <a href="listar-citas.php" class="btn btn-primary">
                        <i class="fas fa-times"></i> Limpiar Filtros
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>