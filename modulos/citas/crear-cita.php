<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Obtener información del usuario actual
$id_usuario = $_SESSION['id_usuario'];
$rol_usuario = $_SESSION['rol'];

// Obtener la zona del usuario si no es admin
$zona_usuario = null;
if ($rol_usuario !== 'admin') {
    $stmt_zona = $conexion->prepare("SELECT id_zona FROM usuarios WHERE id_usuario = ?");
    $stmt_zona->execute([$id_usuario]);
    $zona_usuario = $stmt_zona->fetch();
}

// Obtener clientes (filtrados por zona si no es admin)
if ($rol_usuario === 'admin') {
    $stmtClientes = $conexion->query("SELECT id_cliente, nombre_cliente FROM clientes ORDER BY nombre_cliente");
} else {
    if ($zona_usuario && $zona_usuario['id_zona']) {
        $stmtClientes = $conexion->prepare("
            SELECT id_cliente, nombre_cliente 
            FROM clientes 
            WHERE id_zona = ? 
            ORDER BY nombre_cliente
        ");
        $stmtClientes->execute([$zona_usuario['id_zona']]);
    } else {
        $stmtClientes = $conexion->prepare("SELECT id_cliente, nombre_cliente FROM clientes WHERE 1=0");
        $stmtClientes->execute();
    }
}
$clientes = $stmtClientes->fetchAll();

// Obtener vendedores (solo para admin)
$stmtVendedores = $conexion->query("SELECT id_usuario, nombre FROM usuarios WHERE rol = 'vendedor' AND estado = 'activo' ORDER BY nombre");
$vendedores = $stmtVendedores->fetchAll();

// Obtener información del vendedor actual si no es admin
$vendedor_actual = null;
if ($rol_usuario === 'vendedor') {
    $stmt_vendedor = $conexion->prepare("SELECT id_usuario, nombre FROM usuarios WHERE id_usuario = ?");
    $stmt_vendedor->execute([$id_usuario]);
    $vendedor_actual = $stmt_vendedor->fetch();
}
?>
<head>
    <link rel="stylesheet" href="../../css/crear-cita.css">
</head>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-plus-circle"></i> Nueva Cita / Evento</h1>
        <a href="calendario.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
    
    <!-- Pestañas de Tipo de Cita -->
    <div class="tabs-container">
        <div class="tabs">
            <button class="tab-btn active" data-tab="cliente">
                <i class="fas fa-user"></i> Cita con Cliente
            </button>
            <button class="tab-btn" data-tab="evento">
                <i class="fas fa-calendar-alt"></i> Evento / Reunión
            </button>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            
            <!-- ================================ -->
            <!-- FORMULARIO: CITA CON CLIENTE -->
            <!-- ================================ -->
            <form action="procesar-cita.php" method="POST" class="form tab-content active" id="form-cliente">
                <input type="hidden" name="accion" value="crear">
                <input type="hidden" name="tipo_cita" value="cliente">
                
                <div class="form-section-title">
                    <i class="fas fa-user-circle"></i> Información del Cliente
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Cliente *</label>
                        <?php if (count($clientes) > 0): ?>
                            <input 
                                type="text" 
                                id="buscarCliente" 
                                placeholder="Buscar cliente por nombre..." 
                                autocomplete="off"
                            >
                            <select name="id_cliente" id="selectCliente" required size="5">
                                <option value="">Selecciona un cliente</option>
                                <?php foreach ($clientes as $cliente): ?>
                                    <option value="<?php echo htmlspecialchars($cliente['id_cliente']); ?>">
                                        <?php echo htmlspecialchars($cliente['nombre_cliente']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-hint" id="clienteCount">
                                <?php echo count($clientes); ?> clientes disponibles
                                <?php if ($rol_usuario !== 'admin'): ?>
                                    <span>(de tu zona)</span>
                                <?php endif; ?>
                            </small>
                        <?php else: ?>
                            <input type="text" value="No hay clientes disponibles" disabled class="input-disabled">
                            <small class="form-text text-danger">
                                <i class="fas fa-exclamation-triangle"></i> 
                                <?php if ($rol_usuario !== 'admin'): ?>
                                    No tienes clientes en tu zona asignada
                                <?php else: ?>
                                    No hay clientes registrados en el sistema
                                <?php endif; ?>
                            </small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-user-tie"></i> Vendedor *</label>
                        
                        <?php if ($rol_usuario === 'admin'): ?>
                            <input 
                                type="text" 
                                id="buscarVendedor" 
                                placeholder="Buscar vendedor por nombre..." 
                                autocomplete="off"
                            >
                            <select name="id_vendedor" id="selectVendedor" required size="5">
                                <option value="">Selecciona un vendedor</option>
                                <?php foreach ($vendedores as $vendedor): ?>
                                    <option value="<?php echo htmlspecialchars($vendedor['id_usuario']); ?>">
                                        <?php echo htmlspecialchars($vendedor['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="form-hint" id="vendedorCount">
                                <?php echo count($vendedores); ?> vendedores disponibles
                            </small>
                        <?php else: ?>
                            <?php if ($vendedor_actual): ?>
                                <input type="hidden" name="id_vendedor" value="<?php echo htmlspecialchars($vendedor_actual['id_usuario']); ?>">
                                <input type="text" value="<?php echo htmlspecialchars($vendedor_actual['nombre']); ?>" 
                                       disabled class="input-disabled">
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Asignado automáticamente
                                </small>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-section-title">
                    <i class="fas fa-calendar-check"></i> Fecha y Hora
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Fecha *</label>
                        <input type="date" name="fecha" id="fecha-cliente" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Hora *</label>
                        <input type="time" name="hora" id="hora-cliente" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-comment"></i> Observaciones</label>
                    <textarea name="observaciones" rows="4" placeholder="Detalles de la visita, temas a tratar, productos de interés..."></textarea>
                </div>
                
                <div class="form-actions">
                    <?php if (count($clientes) > 0): ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Crear Cita
                        </button>
                        <a href="listar-citas.php" class="btn btn-secondary">Cancelar</a>
                    <?php else: ?>
                        <button type="button" class="btn btn-secondary" disabled>
                            <i class="fas fa-ban"></i> No puedes crear citas sin clientes
                        </button>
                        <a href="listar-citas.php" class="btn btn-secondary">Volver</a>
                    <?php endif; ?>
                </div>
            </form>
            
            <!-- ================================ -->
            <!-- FORMULARIO: EVENTO / REUNIÓN -->
            <!-- ================================ -->
            <form action="procesar-cita.php" method="POST" class="form tab-content" id="form-evento">
                <input type="hidden" name="accion" value="crear">
                <input type="hidden" name="tipo_cita" value="evento">
                
                <div class="form-section-title">
                    <i class="fas fa-info-circle"></i> Información del Evento
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Nombre del Evento *</label>
                        <input 
                            type="text" 
                            name="nombre_evento" 
                            placeholder="Ej: Reunión de Ventas, Capacitación, Evento Corporativo..." 
                            maxlength="200"
                            class="input-evento"
                        >
                        <small class="form-hint">Máximo 200 caracteres</small>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Ubicación (opcional)</label>
                        <input 
                            type="text" 
                            name="ubicacion_evento" 
                            placeholder="Ej: Sala de conferencias, Hotel Plaza, Oficina Central..." 
                            maxlength="255"
                            class="input-evento"
                        >
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-user-tie"></i> Organizador / Responsable *</label>
                    
                    <?php if ($rol_usuario === 'admin'): ?>
                        <input 
                            type="text" 
                            id="buscarVendedorEvento" 
                            placeholder="Buscar vendedor por nombre..." 
                            autocomplete="off"
                        >
                        <select name="id_vendedor_evento" id="selectVendedorEvento" required size="5">
                            <option value="">Selecciona un organizador</option>
                            <?php foreach ($vendedores as $vendedor): ?>
                                <option value="<?php echo htmlspecialchars($vendedor['id_usuario']); ?>">
                                    <?php echo htmlspecialchars($vendedor['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-hint" id="vendedorEventoCount">
                            <?php echo count($vendedores); ?> vendedores disponibles
                        </small>
                    <?php else: ?>
                        <?php if ($vendedor_actual): ?>
                            <input type="hidden" name="id_vendedor_evento" value="<?php echo htmlspecialchars($vendedor_actual['id_usuario']); ?>">
                            <input type="text" value="<?php echo htmlspecialchars($vendedor_actual['nombre']); ?>" 
                                   disabled class="input-disabled">
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle"></i> Serás el organizador de este evento
                            </small>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                
                <div class="form-section-title">
                    <i class="fas fa-calendar-check"></i> Fecha y Hora
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Fecha *</label>
                        <input type="date" name="fecha" id="fecha-evento" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Hora *</label>
                        <input type="time" name="hora" id="hora-evento" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-comment-alt"></i> Descripción / Agenda</label>
                    <textarea name="observaciones" rows="4" placeholder="Describe el evento, agenda, participantes esperados, objetivos..."></textarea>
                </div>
                
                <div class="info-box">
                    <i class="fas fa-lightbulb"></i>
                    <div>
                        <strong>Nota sobre eventos:</strong>
                        <p>Los eventos son útiles para agendar reuniones grupales, capacitaciones, presentaciones o cualquier actividad que no esté vinculada directamente con un cliente específico.</p>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-calendar-plus"></i> Crear Evento
                    </button>
                    <a href="listar-citas.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
            
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ==========================================
    // SISTEMA DE TABS
    // ==========================================
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remover active de todos
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            
            // Agregar active al seleccionado
            this.classList.add('active');
            document.getElementById('form-' + targetTab).classList.add('active');
            
            // Limpiar formulario no activo
            tabContents.forEach(form => {
                if (!form.classList.contains('active')) {
                    // Resetear el formulario que se oculta
                    if (form.tagName === 'FORM') {
                        form.reset();
                        // Limpiar búsquedas
                        const searchInputs = form.querySelectorAll('[id^="buscar"]');
                        searchInputs.forEach(input => input.value = '');
                    }
                }
            });
        });
    });
    
    // ==========================================
    // FUNCIÓN GENÉRICA PARA BÚSQUEDA EN TIEMPO REAL
    // ==========================================
    function inicializarBusqueda(inputId, selectId, countId, tipoElemento) {
        const buscarInput = document.getElementById(inputId);
        const select = document.getElementById(selectId);
        const count = document.getElementById(countId);
        
        if (!buscarInput || !select || !count) return;
        
        const todasOpciones = Array.from(select.options);
        const opcionesOriginales = todasOpciones.slice(1);
        
        buscarInput.addEventListener('input', function() {
            const filtro = this.value.toLowerCase().trim();
            
            select.innerHTML = `<option value="">Selecciona un ${tipoElemento}</option>`;
            
            if (filtro === '') {
                opcionesOriginales.forEach(opcion => {
                    select.appendChild(opcion.cloneNode(true));
                });
                count.innerHTML = count.innerHTML.replace(/^\d+/, opcionesOriginales.length);
            } else {
                const opcionesFiltradas = opcionesOriginales.filter(opcion => {
                    return opcion.textContent.toLowerCase().includes(filtro);
                });
                
                if (opcionesFiltradas.length > 0) {
                    opcionesFiltradas.forEach(opcion => {
                        select.appendChild(opcion.cloneNode(true));
                    });
                    
                    const textoBase = count.textContent.includes('(de tu zona)') ? ' (de tu zona)' : '';
                    count.textContent = `${opcionesFiltradas.length} ${tipoElemento}${opcionesFiltradas.length !== 1 ? 's' : ''} encontrado${opcionesFiltradas.length !== 1 ? 's' : ''}${textoBase}`;
                } else {
                    const optionNoResultados = document.createElement('option');
                    optionNoResultados.textContent = `❌ No se encontraron ${tipoElemento}s`;
                    optionNoResultados.disabled = true;
                    optionNoResultados.className = 'no-resultados';
                    select.appendChild(optionNoResultados);
                    count.textContent = `0 ${tipoElemento}s encontrados`;
                }
            }
        });
        
        select.addEventListener('change', function() {
            if (this.value) {
                const textoSeleccionado = this.options[this.selectedIndex].text;
                buscarInput.value = textoSeleccionado;
                count.innerHTML = `✓ ${tipoElemento.charAt(0).toUpperCase() + tipoElemento.slice(1)} seleccionado: <strong>${textoSeleccionado}</strong>`;
            }
        });
    }
    
    // ==========================================
    // INICIALIZAR BÚSQUEDAS
    // ==========================================
    inicializarBusqueda('buscarCliente', 'selectCliente', 'clienteCount', 'cliente');
    inicializarBusqueda('buscarVendedor', 'selectVendedor', 'vendedorCount', 'vendedor');
    inicializarBusqueda('buscarVendedorEvento', 'selectVendedorEvento', 'vendedorEventoCount', 'vendedor');
    
    // ==========================================
    // VALIDACIÓN DE FORMULARIOS
    // ==========================================
    const formCliente = document.getElementById('form-cliente');
    const formEvento = document.getElementById('form-evento');
    
    // Validar antes de enviar
    if (formEvento) {
        formEvento.addEventListener('submit', function(e) {
            const nombreEvento = this.querySelector('[name="nombre_evento"]');
            if (nombreEvento && nombreEvento.value.trim() === '') {
                e.preventDefault();
                alert('❌ Debes escribir el nombre del evento');
                nombreEvento.focus();
                return false;
            }
        });
    }
});
</script>

<?php require_once '../../includes/footer.php'; ?>