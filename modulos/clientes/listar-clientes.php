<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

// Obtener el id_zona del usuario actual
$id_usuario = $_SESSION['id_usuario'];
$rol_usuario = $_SESSION['rol'];

// Construir la consulta base
$where_zona = "";
$params = [];

// Si el usuario NO es admin, filtrar por su zona
if ($rol_usuario !== 'admin') {
    // Obtener la zona del vendedor
    $stmt_zona = $conexion->prepare("SELECT id_zona FROM usuarios WHERE id_usuario = ?");
    $stmt_zona->execute([$id_usuario]);
    $usuario_zona = $stmt_zona->fetch();
    
    if ($usuario_zona && $usuario_zona['id_zona']) {
        $where_zona = " AND c.id_zona = :id_zona";
        $params[':id_zona'] = $usuario_zona['id_zona'];
    } else {
        // Si el vendedor no tiene zona asignada, no mostrar clientes
        $where_zona = " AND 1=0";
    }
}

// Obtener TODOS los clientes (sin paginación)
$sql = "SELECT c.*, z.nombre_zona
        FROM clientes c
        INNER JOIN zonas z ON c.id_zona = z.id_zona
        WHERE 1=1" . $where_zona . "
        ORDER BY c.nombre_cliente";

$stmt = $conexion->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->execute();
$clientes = $stmt->fetchAll();

$total_clientes = count($clientes);
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-users"></i> Clientes</h1>
        <div>
            <?php if ($rol_usuario !== 'admin' && isset($usuario_zona) && $usuario_zona['id_zona']): ?>
                <span class="badge badge-info mr-2">
                    <i class="fas fa-map-marker-alt"></i> 
                    Zona: <?php 
                        $stmt_nombre = $conexion->prepare("SELECT nombre_zona FROM zonas WHERE id_zona = ?");
                        $stmt_nombre->execute([$usuario_zona['id_zona']]);
                        echo htmlspecialchars($stmt_nombre->fetch()['nombre_zona']); 
                    ?>
                </span>
            <?php endif; ?>
            <a href="crear-cliente.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo Cliente
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if ($total_clientes > 0): ?>
            
            <!-- Barra de búsqueda -->
            <div class="search-box-container mb-3">
                <div class="search-input-wrapper">
                    <i class="fas fa-search search-icon-input"></i>
                    <input 
                        type="text" 
                        id="buscarCliente" 
                        class="search-input" 
                        placeholder="Buscar por nombre, zona, teléfono o dirección..." 
                        autocomplete="off"
                    >
                    <button id="limpiarBusqueda" class="btn-clear-search" style="display: none;" title="Limpiar búsqueda">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <small class="search-hint">
                    <i class="fas fa-info-circle"></i> 
                    <span id="contadorResultados">
                        <?php echo $total_clientes; ?> cliente<?php echo $total_clientes !== 1 ? 's' : ''; ?> total<?php echo $total_clientes !== 1 ? 'es' : ''; ?>
                        <?php if ($rol_usuario !== 'admin'): ?>
                            <span>(de tu zona)</span>
                        <?php endif; ?>
                    </span>
                </small>
            </div>
            
            <table class="table" id="tablaClientes">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Zona</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="cuerpoTabla">
                    <?php foreach ($clientes as $cliente): ?>
                    <tr class="fila-cliente" 
                        data-nombre="<?php echo strtolower(htmlspecialchars($cliente['nombre_cliente'])); ?>"
                        data-zona="<?php echo strtolower(htmlspecialchars($cliente['nombre_zona'])); ?>"
                        data-telefono="<?php echo strtolower(htmlspecialchars($cliente['telefono'])); ?>"
                        data-direccion="<?php echo strtolower(htmlspecialchars($cliente['direccion'])); ?>">
                        <td>#<?php echo htmlspecialchars($cliente['id_cliente']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['nombre_cliente']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['nombre_zona']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['telefono']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['direccion']); ?></td>
                        <td class="acciones">
                            <a href="editar-cliente.php?id=<?php echo (int)$cliente['id_cliente']; ?>" 
                               class="btn-icon" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if (esAdmin()): ?>
                            <a href="eliminar-cliente.php?id=<?php echo (int)$cliente['id_cliente']; ?>" 
                               class="btn-icon btn-delete" title="Eliminar" 
                               onclick="return confirm('¿Seguro que deseas eliminar este cliente?')">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <!-- Mensaje cuando no hay resultados en el filtro -->
            <div id="noResultadosFiltro" class="alert-no-results" style="display: none;">
                <i class="fas fa-search"></i>
                <p><strong>No se encontraron resultados</strong> que coincidan con tu búsqueda.</p>
                <p class="text-muted">Intenta con otros términos.</p>
            </div>
            
            <?php else: ?>
            <p class="text-center">
                <?php if ($rol_usuario !== 'admin'): ?>
                    No hay clientes registrados en tu zona.
                <?php else: ?>
                    No hay clientes registrados.
                <?php endif; ?>
            </p>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* ==========================================
   ESTILOS DEL BUSCADOR (complementan tus estilos)
   ========================================== */
.search-box-container {
    background: linear-gradient(135deg, #f8fffe 0%, #ffffff 100%);
    border: 2px solid #e9f5f0;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}

.search-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}

.search-icon-input {
    position: absolute;
    left: 15px;
    color: var(--color-primary);
    font-size: 16px;
    pointer-events: none;
    z-index: 2;
}

.search-input {
    width: 100%;
    padding: 12px 45px 12px 45px;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s ease;
    background-color: white;
    font-family: inherit;
}

.search-input:focus {
    outline: none;
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px rgba(0, 166, 81, 0.1);
}

.search-input::placeholder {
    color: #adb5bd;
}

.btn-clear-search {
    position: absolute;
    right: 10px;
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    padding: 5px 10px;
    border-radius: 5px;
    transition: all 0.2s ease;
    z-index: 2;
}

.btn-clear-search:hover {
    background-color: #fee;
    color: var(--color-danger);
}

.search-hint {
    display: block;
    color: #6c757d;
    font-size: 13px;
    font-style: italic;
}

.search-hint i {
    margin-right: 5px;
}

#contadorResultados {
    font-weight: 600;
    color: var(--color-primary);
    transition: all 0.3s ease;
}

/* Filas de tabla ocultas por filtro */
.fila-cliente.oculta-filtro {
    display: none !important;
}

/* Mensaje de sin resultados */
.alert-no-results {
    text-align: center;
    padding: 40px 20px;
    background: linear-gradient(135deg, #fff9e6 0%, #ffffff 100%);
    border: 2px dashed #f39c12;
    border-radius: 10px;
    margin: 20px 0;
}

.alert-no-results i {
    font-size: 48px;
    color: #f39c12;
    margin-bottom: 15px;
    display: block;
}

.alert-no-results p {
    margin: 10px 0;
    color: #666;
}

.alert-no-results strong {
    color: #333;
}

/* Animación sutil en filas filtradas */
@keyframes fadeInRow {
    from {
        opacity: 0;
        transform: translateX(-10px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.fila-cliente:not(.oculta-filtro) {
    animation: fadeInRow 0.3s ease;
}

/* Animación en contador cuando cambia */
@keyframes pulseCounter {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

#contadorResultados.actualizado {
    animation: pulseCounter 0.4s ease;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ==========================================
    // ELEMENTOS DEL DOM
    // ==========================================
    const buscarInput = document.getElementById('buscarCliente');
    const limpiarBtn = document.getElementById('limpiarBusqueda');
    const contadorResultados = document.getElementById('contadorResultados');
    const cuerpoTabla = document.getElementById('cuerpoTabla');
    const noResultados = document.getElementById('noResultadosFiltro');
    const todasFilas = Array.from(document.querySelectorAll('.fila-cliente'));
    
    const totalClientes = <?php echo $total_clientes; ?>;
    const esAdmin = <?php echo $rol_usuario === 'admin' ? 'true' : 'false'; ?>;
    const textoZona = esAdmin ? '' : ' (de tu zona)';
    
    // ==========================================
    // FUNCIÓN DE FILTRADO EN TIEMPO REAL
    // ==========================================
    function filtrarClientes() {
        const filtro = buscarInput.value.toLowerCase().trim();
        
        // Mostrar/ocultar botón de limpiar
        limpiarBtn.style.display = filtro !== '' ? 'block' : 'none';
        
        let contador = 0;
        
        todasFilas.forEach(fila => {
            const nombre = fila.dataset.nombre || '';
            const zona = fila.dataset.zona || '';
            const telefono = fila.dataset.telefono || '';
            const direccion = fila.dataset.direccion || '';
            
            // Buscar en todos los campos
            const coincide = nombre.includes(filtro) || 
                            zona.includes(filtro) || 
                            telefono.includes(filtro) || 
                            direccion.includes(filtro);
            
            if (coincide) {
                fila.classList.remove('oculta-filtro');
                contador++;
            } else {
                fila.classList.add('oculta-filtro');
            }
        });
        
        // Actualizar contador con animación
        contadorResultados.classList.add('actualizado');
        setTimeout(() => {
            contadorResultados.classList.remove('actualizado');
        }, 400);
        
        if (filtro === '') {
            const plural = totalClientes !== 1 ? 's' : '';
            const pluralEs = totalClientes !== 1 ? 'es' : '';
            contadorResultados.innerHTML = `${totalClientes} cliente${plural} total${pluralEs}${textoZona}`;
        } else {
            const plural = contador !== 1 ? 's' : '';
            const pluralDos = contador !== 1 ? 's' : '';
            contadorResultados.innerHTML = `${contador} cliente${plural} encontrado${pluralDos}`;
        }
        
        // Mostrar/ocultar mensaje de sin resultados
        if (contador === 0 && filtro !== '') {
            cuerpoTabla.style.display = 'none';
            noResultados.style.display = 'block';
        } else {
            cuerpoTabla.style.display = '';
            noResultados.style.display = 'none';
        }
    }
    
    // ==========================================
    // EVENT LISTENERS
    // ==========================================
    
    // Búsqueda en tiempo real
    buscarInput.addEventListener('input', filtrarClientes);
    
    // Limpiar búsqueda
    limpiarBtn.addEventListener('click', function() {
        buscarInput.value = '';
        buscarInput.focus();
        filtrarClientes();
    });
    
    // Limpiar con ESC
    buscarInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            buscarInput.value = '';
            filtrarClientes();
        }
    });
    
    // Atajo de teclado Ctrl/Cmd + F
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            buscarInput.focus();
            buscarInput.select();
        }
    });
    
    // Focus automático al cargar
    buscarInput.focus();
    
    console.log('✅ Sistema de filtrado inicializado');
    console.log(`📊 Total de clientes: ${totalClientes}`);
    console.log(`🔍 Búsqueda en tiempo real activada`);
});
</script>

<?php require_once '../../includes/footer.php'; ?>