<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

$mesActual = isset($_GET['mes']) ? (int)$_GET['mes'] : date('n');
$anioActual = isset($_GET['anio']) ? (int)$_GET['anio'] : date('Y');

$primerDia = mktime(0, 0, 0, $mesActual, 1, $anioActual);
$diasEnMes = date('t', $primerDia);
$primerDiaSemana = date('w', $primerDia);

$stmt = $conexion->prepare("
    SELECT c.*, cl.nombre_cliente, u.nombre as vendedor
    FROM citas c
    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
    INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
    WHERE MONTH(c.fecha) = :mes AND YEAR(c.fecha) = :anio
    ORDER BY c.fecha, c.hora
");
$stmt->execute([':mes' => $mesActual, ':anio' => $anioActual]);
$citas = $stmt->fetchAll();

$citasPorDia = [];
foreach ($citas as $cita) {
    $dia = (int) date('j', strtotime($cita['fecha']));
    if (!isset($citasPorDia[$dia])) $citasPorDia[$dia] = [];
    $citasPorDia[$dia][] = $cita;
}

$mesSiguiente = $mesActual + 1;
$anioSiguiente = $anioActual;
if ($mesSiguiente > 12) { $mesSiguiente = 1; $anioSiguiente++; }

$mesAnterior = $mesActual - 1;
$anioAnterior = $anioActual;
if ($mesAnterior < 1) { $mesAnterior = 12; $anioAnterior--; }
?>

<div class="container calendario-responsive">
    <div class="page-header">
        <h1><i class="fas fa-calendar-alt"></i> Calendario de Citas</h1>
        <a href="crear-cita.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva Cita
        </a>
    </div>

    <div class="calendario-container">
        <div class="calendario-header">
            <a href="?mes=<?php echo $mesAnterior; ?>&anio=<?php echo $anioAnterior; ?>" class="btn-nav" aria-label="Mes anterior">
                <i class="fas fa-chevron-left"></i>
            </a>

            <h2 class="calendario-titulo"><?php echo nombreMes($mesActual) . ' ' . $anioActual; ?></h2>

            <a href="?mes=<?php echo $mesSiguiente; ?>&anio=<?php echo $anioSiguiente; ?>" class="btn-nav" aria-label="Mes siguiente">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>

        <!-- VISTA COMPACTA (MÓVIL) - mostrada por defecto -->
        <div class="calendario-lista" aria-hidden="false">
            <?php for ($dia = 1; $dia <= $diasEnMes; $dia++): 
                $fechaCompleta = sprintf('%04d-%02d-%02d', $anioActual, $mesActual, $dia);
                $esHoy = ($fechaCompleta === date('Y-m-d'));
                ?>
                <div class="item-dia <?php echo $esHoy ? 'hoy' : ''; ?>">
                    <div class="item-dia-header">
                        <strong><?php echo $dia . ' ' . nombreMes($mesActual); ?></strong>
                    </div>

                    <?php if (!empty($citasPorDia[$dia])): ?>
                        <ul class="lista-citas-dia">
                            <?php foreach ($citasPorDia[$dia] as $cita): ?>
                                <li class="cita-item <?php echo 'cita-' . $cita['estado_visita']; ?>" 
                                    onclick="window.location.href='detalle-cita.php?id=<?php echo $cita['id_cita']; ?>'" 
                                    style="cursor: pointer;">
                                    <div class="cita-item-row">
                                        <span class="cita-hora"><?php echo formatearHora($cita['hora']); ?></span>
                                        <span class="cita-text"><?php echo htmlspecialchars(substr($cita['nombre_cliente'],0,40)); ?></span>
                                    </div>
                                    <div class="cita-meta">
                                        <span class="cita-vendedor"><?php echo htmlspecialchars($cita['vendedor']); ?></span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="sin-citas">Sin citas</p>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>
        </div>

        <!-- VISTA GRID (ESCRITORIO / TABLET grande) -->
        <div class="calendario-grid" aria-hidden="true">
            <div class="dia-semana">Dom</div>
            <div class="dia-semana">Lun</div>
            <div class="dia-semana">Mar</div>
            <div class="dia-semana">Mié</div>
            <div class="dia-semana">Jue</div>
            <div class="dia-semana">Vie</div>
            <div class="dia-semana">Sáb</div>

            <?php
            // Espacios vacíos antes del primer día
            for ($i = 0; $i < $primerDiaSemana; $i++) echo '<div class="dia-vacio"></div>';

            for ($dia = 1; $dia <= $diasEnMes; $dia++) {
                $esHoy = ($dia == date('j') && $mesActual == date('n') && $anioActual == date('Y'));
                $claseHoy = $esHoy ? 'dia-actual' : '';

                echo '<div class="dia-celda ' . $claseHoy . '">';
                echo '<div class="dia-numero">' . $dia . '</div>';

                if (isset($citasPorDia[$dia])) {
                    echo '<div class="citas-dia">';
                    foreach ($citasPorDia[$dia] as $cita) {
                        $claseEstado = 'cita-' . $cita['estado_visita'];
                        $texto = formatearHora($cita['hora']) . ' - ' . substr($cita['nombre_cliente'], 0, 15);
                        echo '<a href="detalle-cita.php?id=' . $cita['id_cita'] . '" class="cita-mini ' . $claseEstado . '" title="' . htmlspecialchars($cita['nombre_cliente']) . '">';
                        echo htmlspecialchars($texto);
                        echo '</a>';
                    }
                    echo '</div>';
                }

                echo '</div>';
            }
            ?>
        </div>

        <div class="leyenda">
            <div class="leyenda-item"><span class="leyenda-color cita-pendiente"></span> Pendiente</div>
            <div class="leyenda-item"><span class="leyenda-color cita-realizada"></span> Realizada</div>
            <div class="leyenda-item"><span class="leyenda-color cita-cancelada"></span> Cancelada</div>
        </div>
    </div>
</div>

<style>
/* Estilos adicionales para mejorar la interacción con las citas */
.cita-item:hover {
    transform: translateX(5px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.cita-mini {
    text-decoration: none;
    color: white;
    display: block;
}

.cita-mini:hover {
    opacity: 0.9;
    transform: scale(1.02);
}
</style>

<?php require_once '../../includes/footer.php'; ?>