<?php
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';

$id_cita = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id_cita) {
    header('Location: listar-citas.php');
    exit;
}

$stmt = $conexion->prepare("
    SELECT c.*, 
           cl.nombre_cliente, cl.telefono, cl.direccion, 
           u.nombre as vendedor, 
           z.nombre_zona,
           uc.nombre as creador
    FROM citas c
    LEFT JOIN clientes cl ON c.id_cliente = cl.id_cliente
    INNER JOIN usuarios u ON c.id_vendedor = u.id_usuario
    LEFT JOIN zonas z ON cl.id_zona = z.id_zona
    LEFT JOIN usuarios uc ON c.creada_por = uc.id_usuario
    WHERE c.id_cita = :id
");
$stmt->execute([':id' => $id_cita]);
$cita = $stmt->fetch();

if (!$cita) {
    header('Location: listar-citas.php');
    exit;
}

$esCliente = ($cita['tipo_cita'] === 'cliente');
$esEvento  = ($cita['tipo_cita'] === 'evento');
$esAdmin   = ($_SESSION['rol'] === 'admin');
?>
<head>
    <link rel="stylesheet" href="../../css/detalle-cita.css">
</head>
<div class="container">
    <div class="page-header">
        <h1>
            <?php if ($esCliente): ?>
                <i class="fas fa-user-circle"></i> Detalle de Cita #<?php echo $id_cita; ?>
            <?php else: ?>
                <i class="fas fa-calendar-alt"></i> Detalle de Evento #<?php echo $id_cita; ?>
            <?php endif; ?>
        </h1>
        <div class="header-actions">
            <a href="editar-cita.php?id=<?php echo $id_cita; ?>" class="btn btn-primary">
                <i class="fas fa-edit"></i> Editar
            </a>
            <a href="calendario.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
    
    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-<?php echo $_SESSION['tipo_mensaje']; ?>">
            <i class="fas fa-<?php echo $_SESSION['tipo_mensaje'] === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
            <?php 
            echo $_SESSION['mensaje']; 
            unset($_SESSION['mensaje']);
            unset($_SESSION['tipo_mensaje']);
            ?>
        </div>
    <?php endif; ?>
    
    <!-- Badge de Tipo -->
    <div class="tipo-badge-container">
        <?php if ($esCliente): ?>
            <span class="badge-tipo badge-tipo-cliente-large">
                <i class="fas fa-user"></i> Cita con Cliente
            </span>
        <?php else: ?>
            <span class="badge-tipo badge-tipo-evento-large">
                <i class="fas fa-calendar-alt"></i> Evento / Reunión
            </span>
        <?php endif; ?>
        
        <span class="badge badge-estado-<?php echo $cita['estado_visita']; ?> badge-large">
            <?php 
            $iconos = ['pendiente' => 'clock', 'realizada' => 'check-circle', 'cancelada' => 'times-circle'];
            echo '<i class="fas fa-' . $iconos[$cita['estado_visita']] . '"></i> ';
            echo ucfirst($cita['estado_visita']);
            ?>
        </span>
    </div>
    
    <div class="detalle-grid">
        
        <!-- ===================================== -->
        <!-- INFORMACIÓN PRINCIPAL                  -->
        <!-- ===================================== -->
        <?php if ($esCliente): ?>
        <div class="card">
            <div class="card-header bg-primary">
                <h3><i class="fas fa-user"></i> Cliente</h3>
            </div>
            <div class="card-body">
                <div class="detalle-item">
                    <strong><i class="fas fa-id-card"></i> Nombre:</strong>
                    <span class="valor-destacado"><?php echo htmlspecialchars($cita['nombre_cliente']); ?></span>
                </div>
                <div class="detalle-item">
                    <strong><i class="fas fa-phone"></i> Teléfono:</strong>
                    <span>
                        <a href="tel:<?php echo htmlspecialchars($cita['telefono']); ?>" class="link-phone">
                            <?php echo htmlspecialchars($cita['telefono']); ?>
                        </a>
                    </span>
                </div>
                <div class="detalle-item">
                    <strong><i class="fas fa-map-marker-alt"></i> Dirección:</strong>
                    <span><?php echo htmlspecialchars($cita['direccion']); ?></span>
                </div>
                <div class="detalle-item">
                    <strong><i class="fas fa-map-signs"></i> Zona:</strong>
                    <span class="zona-badge"><?php echo htmlspecialchars($cita['nombre_zona']); ?></span>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="card">
            <div class="card-header bg-purple">
                <h3><i class="fas fa-calendar-alt"></i> Evento</h3>
            </div>
            <div class="card-body">
                <div class="detalle-item">
                    <strong><i class="fas fa-tag"></i> Nombre:</strong>
                    <span class="valor-destacado"><?php echo htmlspecialchars($cita['nombre_evento']); ?></span>
                </div>
                <?php if ($cita['ubicacion_evento']): ?>
                <div class="detalle-item">
                    <strong><i class="fas fa-map-marker-alt"></i> Ubicación:</strong>
                    <span><?php echo htmlspecialchars($cita['ubicacion_evento']); ?></span>
                </div>
                <?php endif; ?>
                <div class="detalle-item">
                    <strong><i class="fas fa-user-tie"></i> Organizador:</strong>
                    <span><?php echo htmlspecialchars($cita['vendedor']); ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- ===================================== -->
        <!-- FECHA Y HORA                           -->
        <!-- ===================================== -->
        <div class="card">
            <div class="card-header bg-success">
                <h3><i class="fas fa-calendar-check"></i> Fecha y Hora</h3>
            </div>
            <div class="card-body">
                <div class="detalle-item">
                    <strong><i class="fas fa-calendar"></i> Fecha:</strong>
                    <span class="valor-destacado"><?php echo formatearFecha($cita['fecha']); ?></span>
                </div>
                <div class="detalle-item">
                    <strong><i class="fas fa-clock"></i> Hora:</strong>
                    <span class="valor-destacado"><?php echo formatearHora($cita['hora']); ?></span>
                </div>
                <div class="detalle-item">
                    <strong><i class="fas fa-user-plus"></i> Creada por:</strong>
                    <span><?php echo htmlspecialchars($cita['creador'] ?? 'Sistema'); ?></span>
                </div>
                <div class="detalle-item">
                    <strong><i class="fas fa-calendar-plus"></i> Fecha de creación:</strong>
                    <span><?php echo formatearFecha($cita['fecha_creacion']); ?></span>
                </div>
                <?php if ($cita['estado_visita'] === 'realizada' && $cita['fecha_realizada']): ?>
                <div class="detalle-item highlight-success">
                    <strong><i class="fas fa-check-double"></i> Realizada el:</strong>
                    <span><?php echo formatearFecha($cita['fecha_realizada']); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- ===================================== -->
        <!-- OBSERVACIONES                          -->
        <!-- ===================================== -->
        <?php if ($cita['observaciones']): ?>
        <div class="card full-width">
            <div class="card-header bg-info">
                <h3><i class="fas fa-comment-alt"></i> <?php echo $esEvento ? 'Descripción / Agenda' : 'Observaciones'; ?></h3>
            </div>
            <div class="card-body">
                <div class="observaciones-content">
                    <?php echo nl2br(htmlspecialchars($cita['observaciones'])); ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- ===================================== -->
        <!-- UBICACIÓN GPS (si está realizada)      -->
        <!-- ===================================== -->
        <?php if ($cita['estado_visita'] === 'realizada' && ($cita['latitud'] && $cita['longitud'])): ?>
        <div class="card full-width">
            <div class="card-header bg-warning">
                <h3><i class="fas fa-map-marked-alt"></i> Ubicación de Realización</h3>
            </div>
            <div class="card-body">
                <div class="detalle-item">
                    <strong><i class="fas fa-crosshairs"></i> Coordenadas:</strong>
                    <span class="coordenadas">
                        <code>Lat: <?php echo number_format($cita['latitud'], 6); ?></code>
                        <code>Lon: <?php echo number_format($cita['longitud'], 6); ?></code>
                    </span>
                </div>
                <div class="map-actions">
                    <a href="https://www.google.com/maps?q=<?php echo $cita['latitud']; ?>,<?php echo $cita['longitud']; ?>" 
                       target="_blank" class="btn btn-map btn-google">
                        <i class="fab fa-google"></i> Google Maps
                    </a>
                    <a href="https://www.openstreetmap.org/?mlat=<?php echo $cita['latitud']; ?>&mlon=<?php echo $cita['longitud']; ?>&zoom=15" 
                       target="_blank" class="btn btn-map btn-osm">
                        <i class="fas fa-map"></i> OpenStreetMap
                    </a>
                    <a href="https://www.waze.com/ul?ll=<?php echo $cita['latitud']; ?>,<?php echo $cita['longitud']; ?>&navigate=yes" 
                       target="_blank" class="btn btn-map btn-waze">
                        <i class="fab fa-waze"></i> Waze
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- ===================================== -->
        <!-- EVIDENCIA FOTOGRÁFICA (realizada)      -->
        <!-- Se muestra solo cuando ya tiene foto   -->
        <!-- ===================================== -->
        <?php if ($cita['estado_visita'] === 'realizada' && !empty($cita['evidencia_foto'])): ?>
        <div class="card full-width">
            <div class="card-header bg-evidencia">
                <h3><i class="fas fa-camera"></i> Evidencia Fotográfica</h3>
            </div>
            <div class="card-body">
                <div class="evidencia-container">
                    <img src="<?php echo htmlspecialchars($cita['evidencia_foto']); ?>" 
                         alt="Evidencia de la cita #<?php echo $id_cita; ?>" 
                         class="evidencia-img"
                         onclick="abrirImagenModal(this.src)">
                    <p class="evidencia-hint"><i class="fas fa-search-plus"></i> Toca la imagen para ver en tamaño completo</p>
                </div>

                <!-- Botón eliminar: solo admin -->
                <?php if ($esAdmin): ?>
                <div class="evidencia-actions">
                    <form action="eliminar-evidencia.php" method="POST" id="formEliminarEvidencia">
                        <input type="hidden" name="id_cita" value="<?php echo $id_cita; ?>">
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmarEliminarEvidencia()">
                            <i class="fas fa-trash-alt"></i> Eliminar Evidencia
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        
    </div>
    
    <!-- ===================================== -->
    <!-- ACCIONES RÁPIDAS (pendiente)            -->
    <!-- ===================================== -->
    <?php if ($cita['estado_visita'] === 'pendiente'): ?>
    <div class="acciones-rapidas">
        <!-- enctype="multipart/form-data" necesario para el archivo -->
        <form id="formMarcarRealizada" action="marcar-realizada.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_cita" value="<?php echo $id_cita; ?>">
            <input type="hidden" name="latitud"  id="latitud">
            <input type="hidden" name="longitud" id="longitud">

            <!-- ============================================ -->
            <!-- SECCIÓN EVIDENCIA (opcional)                  -->
            <!-- ============================================ -->
            <div class="evidencia-upload-section">
                <label class="evidencia-label">
                    <i class="fas fa-camera"></i> Evidencia fotográfica <span class="badge-opcional">opcional</span>
                </label>

                <!-- Zona de drag & drop / click -->
                <div class="evidencia-dropzone" id="evidenciaDropzone">
                    <div class="dropzone-inner" id="dropzoneInner">
                        <i class="fas fa-cloud-upload-alt dropzone-icon"></i>
                        <p class="dropzone-text">Arrastra una imagen aquí o <strong>haz clic</strong> para seleccionar</p>
                        <p class="dropzone-sub">JPEG, PNG, WebP · máximo 5 MB</p>
                    </div>
                    <!-- Preview (oculto hasta que se seleccione archivo) -->
                    <div class="dropzone-preview" id="dropzonePreview" style="display:none;">
                        <img id="previewImg" src="" alt="Preview">
                        <button type="button" class="btn-quitar-preview" id="btnQuitarPreview">
                            <i class="fas fa-times"></i> Quitar
                        </button>
                    </div>
                </div>

                <!-- Botón de cámara -->
                <button type="button" class="btn-camara" id="btnCamara">
                    <i class="fas fa-camera"></i> Tomar foto con cámara
                </button>

                <!-- inputs ocultos -->
                <input type="file" name="evidencia" id="inputEvidencia" accept="image/*" style="display:none;">
                <input type="file" id="inputCamara" accept="image/*" capture="environment" style="display:none;">
                <p class="evidencia-nota" id="evidenciaNota" style="display:none;"></p>
            </div>
            <!-- ============================================ -->

            <button type="button" id="btnMarcarRealizada" class="btn btn-success btn-lg">
                <i class="fas fa-check-circle"></i> Marcar como Realizada
            </button>
        </form>
        <div id="estadoUbicacion"></div>
    </div>
    <?php endif; ?>
</div>

<!-- ===================================== -->
<!-- MODAL: imagen en tamaño completo       -->
<!-- ===================================== -->
<div class="modal-evidencia" id="modalEvidencia" style="display:none;" onclick="cerrarImagenModal()">
    <div class="modal-evidencia-content" onclick="event.stopPropagation()">
        <button class="modal-evidencia-cerrar" onclick="cerrarImagenModal()">&times;</button>
        <img id="modalImg" src="" alt="Evidencia">
    </div>
</div>
<!-- ===================================== -->
<!-- SCRIPTS                                -->
<!-- ===================================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {

    console.log('[JS-INICIO] DOMContentLoaded – script de evidencia cargó');

    // ============================================================
    // A) MÓDULO EVIDENCIA – drag/drop + preview + cámara
    // ============================================================
    const dropzone      = document.getElementById('evidenciaDropzone');
    const dropzoneInner = document.getElementById('dropzoneInner');
    const dropPreview   = document.getElementById('dropzonePreview');
    const previewImg    = document.getElementById('previewImg');
    const inputFile     = document.getElementById('inputEvidencia');
    const inputCamara   = document.getElementById('inputCamara');
    const btnCamara     = document.getElementById('btnCamara');
    const btnQuitar     = document.getElementById('btnQuitarPreview');
    const notaNota      = document.getElementById('evidenciaNota');

    console.log('[JS-INICIO] dropzone:', dropzone ? 'existe' : 'NULL');
    console.log('[JS-INICIO] inputFile:', inputFile ? 'existe' : 'NULL');

    if (dropzone) {
        dropzone.addEventListener('click', function(e) {
            if (e.target.closest('.btn-quitar-preview')) return;
            if (dropPreview.style.display === 'block') return;
            console.log('[JS-CLICK] Abriendo selector de archivo...');
            inputFile.click();
        });

        ['dragenter','dragover','dragleave','drop'].forEach(function(evt) {
            dropzone.addEventListener(evt, function(e) {
                e.preventDefault();
                e.stopPropagation();
            });
        });
        dropzone.addEventListener('dragover', function() { dropzone.classList.add('dragover'); });
        dropzone.addEventListener('dragleave', function() { dropzone.classList.remove('dragover'); });
        dropzone.addEventListener('drop', function(e) {
            dropzone.classList.remove('dragover');
            const file = e.dataTransfer.files[0];
            console.log('[JS-DROP] Archivo por drag&drop:', file ? file.name + ' | type=' + file.type + ' | size=' + file.size : 'NULL');
            if (file) aplicarPreview(file);
        });

        inputFile.addEventListener('change', function() {
            console.log('[JS-CHANGE] inputFile cambió. files.length=' + this.files.length);
            if (this.files[0]) {
                console.log('[JS-CHANGE] Archivo:', this.files[0].name, '| type=', this.files[0].type, '| size=', this.files[0].size);
                aplicarPreview(this.files[0]);
            }
        });

        btnQuitar.addEventListener('click', function() {
            console.log('[JS-QUITAR] Preview eliminado');
            inputFile.value   = '';
            inputCamara.value = '';
            previewImg.src    = '';
            dropPreview.style.display = 'none';
            dropzoneInner.style.display = 'flex';
            ocultarNota();
        });

        // Botón de cámara
        if (btnCamara) {
            btnCamara.addEventListener('click', function() {
                console.log('[JS-CAMARA] Abriendo cámara...');
                inputCamara.click();
            });
        }

        // Input de cámara (capture)
        if (inputCamara) {
            inputCamara.addEventListener('change', function() {
                console.log('[JS-CAMARA-CHANGE] Foto capturada. files.length=' + this.files.length);
                if (this.files[0]) {
                    const file = this.files[0];
                    console.log('[JS-CAMARA-CHANGE] Foto:', file.name, '| type=', file.type, '| size=', file.size);
                    
                    // Transferir el archivo del inputCamara al inputFile (el que se envía al servidor)
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    inputFile.files = dt.files;
                    
                    // Mostrar preview
                    aplicarPreview(file);
                }
            });
        }
    }

    function aplicarPreview(file) {
        console.log('[JS-PREVIEW] Llamada con:', file.name, '| type=', file.type, '| size=', file.size);

        const tipos = ['image/jpeg','image/jpg','image/png','image/webp'];
        if (!tipos.includes(file.type)) {
            console.log('[JS-PREVIEW] ❌ Tipo no permitido:', file.type);
            mostrarNota('Solo se aceptan imágenes JPEG, PNG o WebP.');
            return;
        }
        if (file.size > 5242880) {
            console.log('[JS-PREVIEW] ❌ Excede 5MB');
            mostrarNota('El archivo excede 5 MB.');
            return;
        }
        ocultarNota();

        // Leer la imagen para verificar/redimensionar dimensiones
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                console.log('[JS-PREVIEW] Dimensiones originales:', img.width, 'x', img.height);

                // Si excede 1920x1920, redimensionar
                if (img.width > 1920 || img.height > 1920) {
                    console.log('[JS-PREVIEW] ⚠️ Redimensionando imagen...');
                    mostrarNota('Optimizando imagen...', 'info');
                    
                    redimensionarImagen(img, file.type, function(nuevoFile) {
                        console.log('[JS-PREVIEW] ✅ Imagen redimensionada. Nuevo size:', nuevoFile.size);
                        ocultarNota();
                        asignarYMostrar(nuevoFile, e.target.result);
                    });
                } else {
                    // No necesita redimensionar
                    asignarYMostrar(file, e.target.result);
                }
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function redimensionarImagen(img, mimeType, callback) {
        const maxDim = 1920;
        let width = img.width;
        let height = img.height;

        // Calcular nuevas dimensiones manteniendo aspect ratio
        if (width > height) {
            if (width > maxDim) {
                height = Math.round((height * maxDim) / width);
                width = maxDim;
            }
        } else {
            if (height > maxDim) {
                width = Math.round((width * maxDim) / height);
                height = maxDim;
            }
        }

        // Crear canvas y redimensionar
        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0, width, height);

        // Convertir a Blob
        canvas.toBlob(function(blob) {
            const nuevoFile = new File([blob], 'imagen_optimizada.jpg', {
                type: mimeType === 'image/png' ? 'image/png' : 'image/jpeg',
                lastModified: Date.now()
            });
            callback(nuevoFile);
        }, mimeType === 'image/png' ? 'image/png' : 'image/jpeg', 0.92);
    }

    function asignarYMostrar(file, dataUrl) {
        // Asignar al input oculto
        const dt = new DataTransfer();
        dt.items.add(file);
        inputFile.files = dt.files;
        console.log('[JS-PREVIEW] Archivo asignado al input. inputFile.files.length=' + inputFile.files.length);

        // Mostrar preview
        previewImg.src = dataUrl;
        dropzoneInner.style.display = 'none';
        dropPreview.style.display   = 'block';
        console.log('[JS-PREVIEW] ✅ Preview mostrado');
    }

    function mostrarNota(msg, tipo = 'error') {
        notaNota.textContent = msg;
        notaNota.className   = 'evidencia-nota ' + tipo;
        notaNota.style.display = 'block';
    }
    function ocultarNota() {
        notaNota.style.display = 'none';
        notaNota.className     = 'evidencia-nota';
    }
    function mostrarSubiendo() {
        notaNota.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subiendo imagen, esto puede tardar unos segundos...';
        notaNota.className = 'evidencia-nota info';
        notaNota.style.display = 'block';
    }

    // ============================================================
    // B) GEOLOCALIZACIÓN + submit
    // ============================================================
    const btnMarcarRealizada  = document.getElementById('btnMarcarRealizada');
    const formMarcarRealizada = document.getElementById('formMarcarRealizada');
    const estadoUbicacion     = document.getElementById('estadoUbicacion');
    const inputLatitud        = document.getElementById('latitud');
    const inputLongitud       = document.getElementById('longitud');
    
    if (!btnMarcarRealizada) {
        console.log('[JS] btnMarcarRealizada no existe');
        return;
    }

    // Interceptar submit para mostrar indicador de carga
    formMarcarRealizada.addEventListener('submit', function(e) {
        console.log('[JS-SUBMIT] ⚡ Form se envía...');
        console.log('[JS-SUBMIT] enctype:', formMarcarRealizada.enctype);
        console.log('[JS-SUBMIT] inputFile.files.length:', inputFile ? inputFile.files.length : 'inputFile NULL');
        
        if (inputFile && inputFile.files[0]) {
            console.log('[JS-SUBMIT] ✅ Archivo presente:', inputFile.files[0].name, '| size=', inputFile.files[0].size);
            // Mostrar indicador de subida
            mostrarSubiendo();
            btnMarcarRealizada.disabled = true;
            btnMarcarRealizada.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subiendo...';
        } else {
            console.log('[JS-SUBMIT] ⚠️ SIN archivo en el input – NO va a llegar al servidor');
        }
    });
    
    btnMarcarRealizada.addEventListener('click', function() {
        console.log('[JS-BTN] Botón clickado. inputFile.files.length=' + (inputFile ? inputFile.files.length : 'NULL'));

        if (!navigator.geolocation) {
            console.log('[JS-BTN] Sin geolocation');
            if (confirm('Tu navegador no soporta geolocalización.\n\n¿Deseas marcar como realizada sin coordenadas?')) {
                formMarcarRealizada.submit();
            }
            return;
        }
        
        estadoUbicacion.style.display = 'block';
        estadoUbicacion.style.background = '#17a2b8';
        estadoUbicacion.style.color = 'white';
        estadoUbicacion.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Obteniendo ubicación...';
        btnMarcarRealizada.disabled = true;
        
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;
                
                inputLatitud.value  = lat;
                inputLongitud.value = lon;

                console.log('[JS-GEO] ✅ lat=' + lat + ' lon=' + lon);
                console.log('[JS-GEO] inputFile.files.length antes de submit:', inputFile.files.length);
                
                estadoUbicacion.style.background = '#28a745';
                estadoUbicacion.innerHTML = '<i class="fas fa-check"></i> Ubicación obtenida';
                
                const mensaje = '✓ Ubicación obtenida correctamente\n\n' +
                               'Latitud: ' + lat.toFixed(6) + '\n' +
                               'Longitud: ' + lon.toFixed(6) + '\n' +
                               'Precisión: ±' + Math.round(position.coords.accuracy) + ' metros\n\n' +
                               '¿Confirmar y marcar como realizada?';
                
                if (confirm(mensaje)) {
                    console.log('[JS-GEO] Haciendo submit');
                    formMarcarRealizada.submit();
                } else {
                    btnMarcarRealizada.disabled = false;
                    estadoUbicacion.style.display = 'none';
                    inputLatitud.value  = '';
                    inputLongitud.value = '';
                }
            },
            function(error) {
                console.log('[JS-GEO] ❌ Error:', error.code, error.message);
                let mensaje = '';
                let mensajeHTML = '';
                
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        mensaje = 'Permiso denegado.\n\nPor favor, permite el acceso a tu ubicación.';
                        mensajeHTML = '<i class="fas fa-times"></i> Permiso denegado';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        mensaje = 'Ubicación no disponible.';
                        mensajeHTML = '<i class="fas fa-times"></i> Ubicación no disponible';
                        break;
                    case error.TIMEOUT:
                        mensaje = 'Tiempo de espera agotado.';
                        mensajeHTML = '<i class="fas fa-times"></i> Tiempo agotado';
                        break;
                    default:
                        mensaje = 'Error desconocido.';
                        mensajeHTML = '<i class="fas fa-times"></i> Error';
                }
                
                estadoUbicacion.style.background = '#dc3545';
                estadoUbicacion.innerHTML = mensajeHTML;
                btnMarcarRealizada.disabled = false;
                
                setTimeout(function() {
                    if (confirm(mensaje + '\n\n¿Deseas marcar como realizada sin coordenadas?')) {
                        console.log('[JS-GEO] Submit sin coordenadas');
                        formMarcarRealizada.submit();
                    } else {
                        estadoUbicacion.style.display = 'none';
                    }
                }, 500);
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    });
});

// ============================================================
// C) MODAL imagen completa
// ============================================================
function abrirImagenModal(src) {
    document.getElementById('modalImg').src = src;
    document.getElementById('modalEvidencia').style.display = 'flex';
}
function cerrarImagenModal() {
    document.getElementById('modalEvidencia').style.display = 'none';
}
// Cerrar modal con tecla Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') cerrarImagenModal();
});

// ============================================================
// D) Confirmar eliminación de evidencia (admin)
// ============================================================
function confirmarEliminarEvidencia() {
    if (confirm('¿Estás seguro de que quieres eliminar la evidencia fotográfica?\n\nEsta acción no puede ser revertida.')) {
        document.getElementById('formEliminarEvidencia').submit();
    }
}
</script>

<style>
    
/* ======================================== 
   HEADER 
   ======================================== */
.header-actions {
    display: flex;
    gap: 10px;
}

/* ======================================== 
   BADGES DE TIPO Y ESTADO 
   ======================================== */
.tipo-badge-container {
    display: flex;
    gap: 15px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.badge-tipo-cliente-large,
.badge-tipo-evento-large {
    padding: 12px 24px;
    border-radius: 25px;
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.badge-tipo-cliente-large {
    background: linear-gradient(135deg, #00A651 0%, #008F3D 100%);
    color: white;
}

.badge-tipo-evento-large {
    background: linear-gradient(135deg, #E30613 0%, #C50511 100%);
    color: white;
}

.badge-large {
    padding: 12px 24px;
    border-radius: 25px;
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.badge-estado-pendiente {
    background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
    color: #2d3436;
}

.badge-estado-realizada {
    background: linear-gradient(135deg, #27ae60 0%, #00A651 100%);
    color: white;
}

.badge-estado-cancelada {
    background: linear-gradient(135deg, #E30613 0%, #C50511 100%);
    color: white;
}

/* ======================================== 
   GRID DE DETALLES 
   ======================================== */
.detalle-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.card.full-width {
    grid-column: 1 / -1;
}

.card-header {
    background: #f8f9fa;
    padding: 15px 20px;
    border-bottom: 3px solid #dee2e6;
    border-radius: 8px 8px 0 0;
}

.card-header.bg-primary {
    background: linear-gradient(135deg, #008F3D 0%, #00A651 100%);
    color: white;
    border-bottom-color: #008F3D;
}

.card-header.bg-purple {
    background: linear-gradient(135deg, #E30613 0%, #C50511 100%);
    color: white;
    border-bottom-color: #C50511;
}

.card-header.bg-success {
    background: linear-gradient(135deg, #27ae60 0%, #00A651 100%);
    color: white;
    border-bottom-color: #00A651;
}

.card-header.bg-info {
    background: linear-gradient(135deg, #00A651 0%, #27ae60 100%);
    color: white;
    border-bottom-color: #00A651;
}

.card-header.bg-warning {
    background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
    color: #2d3436;
    border-bottom-color: #FFD700;
}

.card-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* ======================================== 
   ITEMS DE DETALLE 
   ======================================== */
.detalle-item {
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.detalle-item:last-child {
    border-bottom: none;
}

.detalle-item strong {
    color: #495057;
    min-width: 180px;
    font-weight: 600;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.detalle-item strong i {
    color: #00A651;
    width: 20px;
}

.detalle-item span {
    text-align: right;
    flex: 1;
}

.valor-destacado {
    font-size: 18px;
    font-weight: 700;
    color: #2c3e50;
}

.highlight-success {
    background: #d4f4dd;
    padding: 15px;
    border-radius: 8px;
    border: 2px solid #00A651;
}

/* ======================================== 
   ELEMENTOS ESPECIALES 
   ======================================== */
.link-phone {
    color: #00A651;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.link-phone:hover {
    text-decoration: underline;
    color: #008F3D;
}

.zona-badge {
    background: #e9ecef;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    color: #495057;
    text-transform: uppercase;
}

.coordenadas {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.coordenadas code {
    background: #f8f9fa;
    padding: 6px 12px;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    color: #E30613;
    font-weight: 600;
}

/* ======================================== 
   OBSERVACIONES 
   ======================================== */
.observaciones-content {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    line-height: 1.8;
    color: #495057;
    font-size: 15px;
}

/* ======================================== 
   BOTONES DE MAPA 
   ======================================== */
.map-actions {
    margin-top: 15px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-map {
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-google {
    background: #4285F4;
    color: white;
}

.btn-google:hover {
    background: #357ae8;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(66, 133, 244, 0.3);
}

.btn-osm {
    background: #27ae60;
    color: white;
}

.btn-osm:hover {
    background: #00A651;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 166, 81, 0.3);
}

.btn-waze {
    background: #33CCFF;
    color: white;
}

.btn-waze:hover {
    background: #00aae7;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(51, 204, 255, 0.3);
}

/* ======================================== 
   ACCIONES RÁPIDAS 
   ======================================== */
.acciones-rapidas {
    margin-top: 30px;
    padding: 25px;
    background: linear-gradient(135deg, #008F3D 0%, #00A651 100%);
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 8px 16px rgba(0, 166, 81, 0.3);
}

.btn-lg {
    padding: 15px 40px;
    font-size: 18px;
}

#estadoUbicacion {
    margin-top: 15px;
    padding: 12px;
    border-radius: 8px;
    display: none;
}

/* ======================================== 
   ALERTS 
   ======================================== */
.alert {
    padding: 15px 20px;
    margin-bottom: 20px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 600;
}

.alert i {
    font-size: 20px;
}

.alert-success {
    background: #d4f4dd;
    color: #155724;
    border: 2px solid #00A651;
}

.alert-error {
    background: #fdd7d9;
    color: #721c24;
    border: 2px solid #E30613;
}

/* ======================================== 
   RESPONSIVE 
   ======================================== */
@media (max-width: 768px) {
    .detalle-grid {
        grid-template-columns: 1fr;
    }
    
    .detalle-item {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .detalle-item span {
        text-align: left;
    }
    
    .header-actions {
        flex-direction: column;
    }
    
    .tipo-badge-container {
        flex-direction: column;
    }
}

/* ---------- Upload (pendiente) ---------- */
.evidencia-upload-section {
    margin-bottom: 20px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 12px;
    border: 1px solid #e9ecef;
}
.evidencia-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 12px;
    font-size: 15px;
}
.badge-opcional {
    font-size: 11px;
    font-weight: 600;
    background: #17a2b8;
    color: #fff;
    padding: 2px 8px;
    border-radius: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Dropzone */
.evidencia-dropzone {
    border: 2px dashed #ced4da;
    border-radius: 10px;
    background: #fff;
    cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
    overflow: hidden;
}
.evidencia-dropzone:hover,
.evidencia-dropzone.dragover {
    border-color: #00A651;
    background: #f0fff4;
}
.dropzone-inner {
    padding: 28px 16px;
    text-align: center;
}
.dropzone-icon {
    font-size: 36px;
    color: #adb5bd;
    margin-bottom: 8px;
}
.dropzone-text {
    margin: 0 0 4px;
    color: #495057;
    font-size: 14px;
}
.dropzone-sub {
    margin: 0;
    color: #6c757d;
    font-size: 12px;
}

/* Preview dentro del dropzone */
.dropzone-preview {
    position: relative;
}
.dropzone-preview img {
    width: 100%;
    max-height: 220px;
    object-fit: cover;
    display: block;
}
.btn-quitar-preview {
    position: absolute;
    top: 8px;
    right: 8px;
    background: rgba(220,53,69,0.88);
    color: #fff;
    border: none;
    border-radius: 20px;
    padding: 4px 12px;
    font-size: 13px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: background 0.2s;
}
.btn-quitar-preview:hover { background: #dc3545; }

/* Nota de error / info debajo del dropzone */
.evidencia-nota {
    margin-top: 8px;
    font-size: 13px;
    border-radius: 6px;
    padding: 6px 10px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.evidencia-nota.error {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffc107;
}
.evidencia-nota.info {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

/* Botón de cámara */
.btn-camara {
    width: 100%;
    margin-top: 12px;
    padding: 12px 16px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
}
.btn-camara:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}
.btn-camara:active {
    transform: translateY(0);
}
.btn-camara i {
    font-size: 16px;
}

/* ---------- Display (realizada) ---------- */
.card-header.bg-evidencia {
    background: linear-gradient(135deg, #6f42c1, #5a2d82);
    color: #fff;
}
.evidencia-container {
    text-align: center;
}
.evidencia-img {
    max-width: 100%;
    max-height: 340px;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.12);
    cursor: zoom-in;
    transition: transform 0.2s;
}
.evidencia-img:hover { transform: scale(1.02); }
.evidencia-hint {
    margin-top: 8px;
    font-size: 12px;
    color: #6c757d;
}
.evidencia-actions {
    margin-top: 14px;
    text-align: right;
}

/* ---------- Modal imagen ---------- */
.modal-evidencia {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.82);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.modal-evidencia-content {
    position: relative;
    max-width: 95vw;
    max-height: 90vh;
}
.modal-evidencia-content img {
    max-width: 100%;
    max-height: 85vh;
    object-fit: contain;
    border-radius: 6px;
}
.modal-evidencia-cerrar {
    position: absolute;
    top: -12px;
    right: -12px;
    background: #333;
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    font-size: 20px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
}

</style>

<?php require_once '../../includes/footer.php'; ?>