<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

$mesActual = isset($_GET['mes']) ? (int)$_GET['mes'] : date('n');
$anioActual = isset($_GET['anio']) ? (int)$_GET['anio'] : date('Y');

$primerDia = mktime(0, 0, 0, $mesActual, 1, $anioActual);
$diasEnMes = date('t', $primerDia);
$primerDiaSemana = date('w', $primerDia);

// LEFT JOIN para soportar eventos sin cliente
$stmt = $conexion->prepare("
    SELECT c.*, 
           cl.nombre_cliente, 
           u.nombre as vendedor
    FROM citas c
    LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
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

$ultimoDiaMesAnterior = date('t', mktime(0, 0, 0, $mesAnterior, 1, $anioActual));
$diasMesAnterior = [];
for ($i = $primerDiaSemana - 1; $i >= 0; $i--) {
    $diasMesAnterior[] = $ultimoDiaMesAnterior - $i;
}

$totalCeldas = $primerDiaSemana + $diasEnMes;
$celdasRestantes = (7 - ($totalCeldas % 7)) % 7;
$diasMesSiguiente = range(1, $celdasRestantes);

// Estadísticas del mes
$stmtStats = $conexion->prepare("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN estado_visita = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
        SUM(CASE WHEN estado_visita = 'realizada' THEN 1 ELSE 0 END) as realizadas,
        SUM(CASE WHEN tipo_cita = 'cliente' THEN 1 ELSE 0 END) as citas,
        SUM(CASE WHEN tipo_cita = 'evento' THEN 1 ELSE 0 END) as eventos
    FROM citas
    WHERE MONTH(fecha) = :mes AND YEAR(fecha) = :anio
");
$stmtStats->execute([':mes' => $mesActual, ':anio' => $anioActual]);
$stats = $stmtStats->fetch();
?>

<head>
    <link rel="stylesheet" href="../../css/calendario.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<div class="cal-wrapper">

    <!-- ========================================
         ESTADÍSTICAS COMPACTAS (ARRIBA)
         ======================================== -->
    <div class="cal-stats">
        <div class="cal-stat cal-stat-total">
            <i class="fas fa-calendar-alt"></i>
            <div class="cal-stat-data">
                <span class="cal-stat-num"><?php echo $stats['total']; ?></span>
                <span class="cal-stat-label">Total</span>
            </div>
        </div>
        <div class="cal-stat cal-stat-pending">
            <i class="fas fa-clock"></i>
            <div class="cal-stat-data">
                <span class="cal-stat-num"><?php echo $stats['pendientes']; ?></span>
                <span class="cal-stat-label">Pendientes</span>
            </div>
        </div>
        <div class="cal-stat cal-stat-done">
            <i class="fas fa-check-circle"></i>
            <div class="cal-stat-data">
                <span class="cal-stat-num"><?php echo $stats['realizadas']; ?></span>
                <span class="cal-stat-label">Realizadas</span>
            </div>
        </div>
        <div class="cal-stat cal-stat-citas">
            <i class="fas fa-user"></i>
            <div class="cal-stat-data">
                <span class="cal-stat-num"><?php echo $stats['citas']; ?></span>
                <span class="cal-stat-label">Citas</span>
            </div>
        </div>
        <div class="cal-stat cal-stat-eventos">
            <i class="fas fa-users"></i>
            <div class="cal-stat-data">
                <span class="cal-stat-num"><?php echo $stats['eventos']; ?></span>
                <span class="cal-stat-label">Eventos</span>
            </div>
        </div>
    </div>

    <!-- ========================================
         BOTÓN NUEVA CITA
         ======================================== -->
    <a href="crear-cita.php" class="btn-nueva-cita">
        <i class="fas fa-plus-circle"></i> Nueva Cita / Evento
    </a>

    <!-- ========================================
         NAVEGACIÓN MES
         ======================================== -->
    <div class="cal-nav">
        <a href="?mes=<?php echo $mesAnterior; ?>&anio=<?php echo $anioAnterior; ?>" class="cal-nav-btn" aria-label="Mes anterior">
            <i class="fas fa-chevron-left"></i>
        </a>
        <h2 class="cal-titulo"><?php echo nombreMes($mesActual) . ' ' . $anioActual; ?></h2>
        <a href="?mes=<?php echo $mesSiguiente; ?>&anio=<?php echo $anioSiguiente; ?>" class="cal-nav-btn" aria-label="Mes siguiente">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>

    <!-- ========================================
         GRILLA DEL CALENDARIO
         ======================================== -->
    <div class="cal-grid-container">
        <!-- Días de la semana -->
        <div class="cal-dias-semana">
            <span>DOM</span><span>LUN</span><span>MAR</span>
            <span>MIÉ</span><span>JUE</span><span>VIE</span><span>SÁB</span>
        </div>

        <!-- Celdas -->
        <div class="cal-grid">
            <?php
            // Días mes anterior
            foreach ($diasMesAnterior as $dia):
            ?>
                <div class="cal-celda cal-celda-otro">
                    <span class="cal-num"><?php echo $dia; ?></span>
                </div>
            <?php endforeach; ?>

            <!-- Días del mes actual -->
            <?php
            for ($dia = 1; $dia <= $diasEnMes; $dia++):
                $fechaCompleta = sprintf('%04d-%02d-%02d', $anioActual, $mesActual, $dia);
                $esHoy = ($fechaCompleta === date('Y-m-d'));
                $tiene = isset($citasPorDia[$dia]);
            ?>
                <div class="cal-celda cal-celda-actual <?php echo $esHoy ? 'cal-celda-hoy' : ''; ?> <?php echo $tiene ? 'cal-celda-tappable' : ''; ?>"
                     <?php echo $tiene ? 'data-dia="' . $dia . '"' : ''; ?>>
                    <span class="cal-num"><?php echo $dia; ?></span>

                    <?php if ($tiene): ?>
                        <div class="cal-puntos">
                            <?php
                            $total = count($citasPorDia[$dia]);
                            $mostrar = min($total, 3);

                            for ($i = 0; $i < $mostrar; $i++):
                                $cita   = $citasPorDia[$dia][$i];
                                $estado = $cita['estado_visita'];
                                $tipo   = $cita['tipo_cita'];
                                $clases = "cal-punto cal-punto-{$estado} cal-punto-{$tipo}";
                            ?>
                                <span class="<?php echo $clases; ?>"></span>
                            <?php endfor; ?>

                            <?php if ($total > 3): ?>
                                <span class="cal-punto-mas">+<?php echo $total - 3; ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>

            <!-- Días mes siguiente -->
            <?php foreach ($diasMesSiguiente as $dia): ?>
                <div class="cal-celda cal-celda-otro">
                    <span class="cal-num"><?php echo $dia; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ========================================
         LEYENDA
         ======================================== -->
    <div class="cal-leyenda">
        <div class="cal-leyenda-grupo">
            <span class="cal-leyenda-titulo">Estado:</span>
            <div class="cal-leyenda-items">
                <span class="cal-leyenda-item"><span class="cal-punto cal-punto-pendiente cal-punto-cliente"></span> Pendiente</span>
                <span class="cal-leyenda-item"><span class="cal-punto cal-punto-realizada cal-punto-cliente"></span> Realizada</span>
                <span class="cal-leyenda-item"><span class="cal-punto cal-punto-cancelada cal-punto-cliente"></span> Cancelada</span>
            </div>
        </div>
        <div class="cal-leyenda-grupo">
            <span class="cal-leyenda-titulo">Tipo:</span>
            <div class="cal-leyenda-items">
                <span class="cal-leyenda-item"><span class="cal-punto cal-punto-pendiente cal-punto-cliente"></span> Cita</span>
                <span class="cal-leyenda-item"><span class="cal-punto cal-punto-pendiente cal-punto-evento"></span> Evento</span>
            </div>
        </div>
    </div>
</div>

<!-- ========================================
     PANEL INFERIOR — se desliza desde abajo al tocar un día
     ======================================== -->
<div class="panel-overlay" id="panelOverlay"></div>

<div class="panel-inferior" id="panelInferior">
    <!-- Ficha de arrastre visual -->
    <div class="panel-ficha"></div>

    <!-- Header del panel -->
    <div class="panel-header">
        <div class="panel-header-info">
            <span class="panel-fecha" id="panelFecha"></span>
            <span class="panel-cantidad" id="panelCantidad"></span>
        </div>
        <button class="panel-cierre" id="panelCierre"><i class="fas fa-times"></i></button>
    </div>

    <!-- Lista de citas del día -->
    <div class="panel-lista" id="panelLista">
        <!-- Se rellena con JS -->
    </div>
</div>

<script>
// ========================================
// DATOS DE CITAS POR DÍA (para popup día completo)
// ========================================
const citasPorDia = <?php
    $datos = [];
    foreach ($citasPorDia as $dia => $citasArr) {
        $datos[$dia] = array_map(function($c) {
            return [
                'id'       => (int)$c['id_cita'],
                'nombre'   => ($c['tipo_cita'] === 'cliente') ? $c['nombre_cliente'] : $c['nombre_evento'],
                'hora'     => formatearHora($c['hora']),
                'vendedor' => $c['vendedor'],
                'tipo'     => $c['tipo_cita'],
                'estado'   => $c['estado_visita'],
            ];
        }, $citasArr);
    }
    echo json_encode($datos);
?>;

// Nombres de meses en español
const MESES = ['enero','febrero','marzo','abril','mayo','junio',
               'julio','agosto','septiembre','octubre','noviembre','diciembre'];
const mesActual = <?php echo $mesActual; ?>;

// ========================================
// REFERENCIAS DOM
// ========================================
const panelOverlay  = document.getElementById('panelOverlay');
const panelInferior = document.getElementById('panelInferior');
const panelFecha    = document.getElementById('panelFecha');
const panelCantidad = document.getElementById('panelCantidad');
const panelLista    = document.getElementById('panelLista');
const panelCierre   = document.getElementById('panelCierre');

let celda_activa = null;

// ========================================
// ABRIR PANEL
// ========================================
function abrirPanel(dia) {
    const citas = citasPorDia[dia];
    if (!citas || citas.length === 0) return;

    // Marcar celda activa visualmente
    if (celda_activa) celda_activa.classList.remove('panel-activo');
    celda_activa = document.querySelector('.cal-celda[data-dia="' + dia + '"]');
    if (celda_activa) celda_activa.classList.add('panel-activo');

    // Header
    panelFecha.textContent = dia + ' de ' + MESES[mesActual - 1];
    panelCantidad.textContent = citas.length === 1
        ? '1 cita programada'
        : citas.length + ' citas programadas';

    // Construir lista
    panelLista.innerHTML = '';

    citas.forEach(function(c) {
        const iconoClase = (c.tipo === 'cliente') ? 'fa-user' : 'fa-calendar-alt';
        const iconoColor = (c.tipo === 'cliente') ? 'panel-icono-cliente' : 'panel-icono-evento';
        const iconoFondo = 'panel-icono-' + c.estado;
        const badgeClase = 'panel-item-badge panel-badge-' + c.estado;
        const badgeTexto = c.estado.charAt(0).toUpperCase() + c.estado.slice(1);

        panelLista.innerHTML +=
            '<a href="detalle-cita.php?id=' + c.id + '" class="panel-item">' +
                '<div class="panel-item-icono ' + iconoFondo + ' ' + iconoColor + '">' +
                    '<i class="fas ' + iconoClase + '"></i>' +
                '</div>' +
                '<div class="panel-item-info">' +
                    '<div class="panel-item-nombre">' + c.nombre + '</div>' +
                    '<div class="panel-item-meta">' +
                        '<i class="fas fa-clock"></i> ' + c.hora +
                        ' <i class="fas fa-user-tie"></i> ' + c.vendedor +
                    '</div>' +
                '</div>' +
                '<span class="' + badgeClase + '">' + badgeTexto + '</span>' +
                '<i class="fas fa-chevron-right panel-item-arrow"></i>' +
            '</a>';
    });

    // Mostrar panel
    panelOverlay.classList.add('activo');
    panelInferior.classList.add('activo');
}

// ========================================
// CERRAR PANEL
// ========================================
function cerrarPanel() {
    panelOverlay.classList.remove('activo');
    panelInferior.classList.remove('activo');
    if (celda_activa) {
        celda_activa.classList.remove('panel-activo');
        celda_activa = null;
    }
}

// ========================================
// EVENTOS: tap en celdas con citas
// ========================================
document.querySelectorAll('.cal-celda-tappable').forEach(function(celda) {
    celda.addEventListener('click', function(e) {
        e.stopPropagation();
        const dia = this.getAttribute('data-dia');
        if (dia) abrirPanel(parseInt(dia, 10));
    });
});

// Overlay → cerrar
panelOverlay.addEventListener('click', cerrarPanel);

// Botón X → cerrar
panelCierre.addEventListener('click', cerrarPanel);

// Teclado Escape → cerrar
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') cerrarPanel();
});

// ========================================
// SWIPE DOWN para cerrar en móvil
// ========================================
(function() {
    let startY    = 0;
    let isDragging = false;

    panelInferior.addEventListener('touchstart', function(e) {
        const touch = e.touches[0];
        const rect  = panelInferior.getBoundingClientRect();
        // Solo arrastrar desde los primeros 50px del panel (ficha + header)
        if ((touch.clientY - rect.top) < 50) {
            startY     = touch.clientY;
            isDragging = true;
        }
    }, { passive: true });

    panelInferior.addEventListener('touchmove', function(e) {
        if (!isDragging) return;
        const diff = e.touches[0].clientY - startY;
        if (diff > 0) {
            panelInferior.style.transform = 'translateY(' + diff + 'px)';
            e.preventDefault();
        }
    }, { passive: false });

    panelInferior.addEventListener('touchend', function() {
        if (!isDragging) return;
        const match = panelInferior.style.transform.match(/translateY\((.+)px\)/);
        const dy    = match ? parseFloat(match[1]) : 0;
        panelInferior.style.transform = ''; // quitar inline para que la transición CSS mande

        if (dy > 60) {
            cerrarPanel();
        }
        isDragging = false;
    });
})();
</script>

<?php require_once '../../includes/footer.php'; ?>